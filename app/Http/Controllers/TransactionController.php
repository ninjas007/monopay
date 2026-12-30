<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Services\GoogleSheetsService;

class TransactionController extends Controller
{
    public function index()
    {
        return view('transactions.index', ['transactions' => Transaction::where('user_id', auth()->id())->latest('occurred_at')->paginate(12)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['type' => ['required', 'in:income,expense'], 'category' => ['required', 'string', 'max:80'], 'description' => ['nullable', 'string', 'max:200'], 'amount' => ['required', 'numeric', 'min:1'], 'occurred_at' => ['required', 'date']]);
        if (auth()->user()->storage_mode === 'google_sheets') {
            try {
                app(GoogleSheetsService::class)->append(auth()->user(), [$data['occurred_at'], $data['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran', $data['category'], $data['description'] ?? '', $data['amount'], 'manual']);
            } catch (\Throwable $exception) {
                return back()->with('error', 'Google Sheets synchronisatie gagal: ' . $exception->getMessage())->withInput();
            }
        }
        auth()->user()->transactions()->create($data + ['source' => 'manual']);

        return back()->with('success', 'Transaksi berhasil disimpan.');
    }

    public function destroy(Transaction $transaction)
    {
        abort_unless($transaction->user_id === auth()->id(), 403);
        $transaction->delete();

        return back()->with('success', 'Transaksi dihapus.');
    }
}
