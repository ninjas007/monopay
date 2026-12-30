<?php
namespace App\Http\Controllers;

use App\Models\NotificationDevice;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class NotificationApiController extends Controller
{
    private function device(Request $request): NotificationDevice
    {
        $token = $request->bearerToken();
        $device = $token ? NotificationDevice::query()->get()->first(fn ($item) => Hash::check($token, $item->token_hash)) : null;
        abort_unless($device, 401, 'Token perangkat tidak valid.');
        $device->update(['last_seen_at' => now()]);
        return $device;
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required'], 'device_name' => ['nullable', 'string', 'max:100']]);
        $user = User::where('email', $data['email'])->first();
        abort_unless($user && Hash::check($data['password'], $user->password), 422, 'Email atau password salah.');
        $token = bin2hex(random_bytes(32));
        $device = $user->notificationDevices()->create(['name' => $data['device_name'] ?? 'Android', 'token_hash' => Hash::make($token), 'enabled_sources' => []]);
        return response()->json(['token' => $token, 'device_id' => $device->id, 'enabled_sources' => []]);
    }

    public function settings(Request $request)
    {
        $device = $this->device($request);
        return response()->json(['notification_source' => $device->user->notification_source ?? 'push', 'enabled_sources' => $device->enabled_sources ?? []]);
    }

    public function updateSettings(Request $request)
    {
        $device = $this->device($request);
        $data = $request->validate(['enabled_sources' => ['required', 'array'], 'enabled_sources.*' => ['string', 'max:100']]);
        $device->update(['enabled_sources' => array_values(array_unique($data['enabled_sources']))]);
        return response()->json(['notification_source' => $device->user->notification_source ?? 'push', 'enabled_sources' => $device->enabled_sources]);
    }

    public function import(Request $request)
    {
        $device = $this->device($request);
        abort_unless(($device->user->notification_source ?? 'push') === 'push', 403, 'Sumber aktif saat ini adalah email. Ubah dari menu Settings.');
        $data = $request->validate(['source' => ['required', 'string', 'max:100'], 'type' => ['required', 'in:income,expense'], 'category' => ['nullable', 'string', 'max:80'], 'description' => ['nullable', 'string', 'max:200'], 'amount' => ['required', 'numeric', 'min:1'], 'occurred_at' => ['required', 'date'], 'external_id' => ['required', 'string', 'max:191']]);
        abort_unless(in_array($data['source'], $device->enabled_sources ?? [], true), 403, 'Sumber notifikasi belum diaktifkan.');
        $transaction = Transaction::firstOrCreate(['user_id' => $device->user_id, 'source' => 'notification:' . $data['source'], 'description' => $data['external_id']], $data + ['category' => $data['category'] ?? 'Lainnya']);
        return response()->json(['created' => $transaction->wasRecentlyCreated, 'transaction' => $transaction], $transaction->wasRecentlyCreated ? 201 : 200);
    }
}
