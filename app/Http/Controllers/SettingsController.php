<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('settings.index', ['user' => auth()->user(), 'apkAvailable' => is_file(base_path('source_apk/notificationflow.apk'))]);
    }

    public function downloadApk()
    {
        $path = base_path('source_apk/notificationflow.apk');
        abort_unless(is_file($path), 404, 'APK belum tersedia.');
        return response()->download($path, 'notificationflow.apk', ['Content-Type' => 'application/vnd.android.package-archive']);
    }

    public function update(Request $request)
    {
        $data = $request->validate(['storage_mode' => ['required', 'in:database,google_sheets'], 'spreadsheet_url' => ['nullable', 'url', 'max:500', 'required_if:storage_mode,google_sheets'], 'notification_source' => ['required', 'in:email,push']]);
        if ($data['storage_mode'] === 'google_sheets' && ! str_contains($data['spreadsheet_url'], 'docs.google.com/spreadsheets')) return back()->withErrors(['spreadsheet_url' => 'Masukkan link Google Spreadsheet yang valid.'])->withInput();
        auth()->user()->update(['storage_mode' => $data['storage_mode'], 'spreadsheet_url' => $data['storage_mode'] === 'google_sheets' ? $data['spreadsheet_url'] : null, 'notification_source' => $data['notification_source']]);
        return back()->with('success', 'Pengaturan penyimpanan berhasil disimpan.');
    }

    public function connectGoogle()
    {
        $state = str()->random(40);
        session(['google_oauth_state' => $state]);
        $query = http_build_query(['client_id' => config('services.google.client_id'), 'redirect_uri' => url(config('services.google.redirect')), 'response_type' => 'code', 'scope' => 'https://www.googleapis.com/auth/spreadsheets', 'access_type' => 'offline', 'prompt' => 'consent', 'state' => $state]);
        return redirect('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function googleCallback(Request $request)
    {
        abort_unless(hash_equals((string) session('google_oauth_state'), (string) $request->state), 419);
        if ($request->filled('error')) return redirect()->route('settings.edit')->with('error', 'Koneksi Google dibatalkan.');
        $tokens = Http::asForm()->post('https://oauth2.googleapis.com/token', ['code' => $request->code, 'client_id' => config('services.google.client_id'), 'client_secret' => config('services.google.client_secret'), 'redirect_uri' => url(config('services.google.redirect')), 'grant_type' => 'authorization_code'])->throw()->json();
        auth()->user()->forceFill(['google_access_token' => $tokens['access_token'], 'google_refresh_token' => $tokens['refresh_token'] ?? auth()->user()->google_refresh_token, 'google_token_expires_at' => now()->addSeconds($tokens['expires_in'] ?? 3600)])->save();
        return redirect()->route('settings.edit')->with('success', 'Google berhasil dihubungkan.');
    }

    public function disconnectGoogle()
    {
        auth()->user()->forceFill(['google_id' => null, 'google_access_token' => null, 'google_refresh_token' => null, 'google_token_expires_at' => null])->save();
        return back()->with('success', 'Google berhasil diputuskan.');
    }
}
