@extends('layouts.app')

@section('title', 'Transactions')

@section('content')
    <div class="mb-7">
        <p class="text-sm font-medium text-[#6f8277]">Catatan pemasukan dan pengeluaran</p>
        <div class="mt-1 flex items-end justify-between gap-4">
            <h1 class="text-3xl font-extrabold tracking-tight text-[#17231d]">Transactions</h1>
            <span class="rounded-full bg-[#eaf6ee] px-3 py-1 text-xs font-bold text-[#34724f]">{{ $transactions->count() }} catatan</span>
        </div>
    </div>

    <form method="post" action="{{ route('transactions.store') }}" class="rounded-3xl border border-[#dce8df] bg-white p-5 shadow-[0_12px_35px_rgba(23,35,29,0.06)]">
        @csrf
        <div class="mb-5 flex items-center gap-3">
            <span class="grid size-10 place-items-center rounded-2xl bg-[#eaf6ee] text-lg text-[#34724f]">＋</span>
            <div>
                <h2 class="font-extrabold text-[#17231d]">Tambah transaksi</h2>
                <p class="mt-0.5 text-xs text-[#6f8277]">Catat transaksi baru Anda</p>
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label for="type" class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-[#6f8277]">Jenis</label>
                <select id="type" name="type" class="w-full rounded-2xl border border-[#dce8df] bg-[#fbfdfb] px-4 py-3.5 text-[#17231d] outline-none transition focus:border-[#4e9f75] focus:ring-4 focus:ring-[#eaf6ee]">
                    <option value="expense">Pengeluaran</option>
                    <option value="income">Pemasukan</option>
                </select>
            </div>
            <div>
                <label for="category" class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-[#6f8277]">Kategori</label>
                <input id="category" name="category" list="category-options" placeholder="Pilih atau ketik kategori" required autocomplete="off" class="w-full rounded-2xl border border-[#dce8df] bg-[#fbfdfb] px-4 py-3.5 text-[#17231d] outline-none transition placeholder:text-[#a2b0a7] focus:border-[#4e9f75] focus:ring-4 focus:ring-[#eaf6ee]">
                <datalist id="category-options">
                    <option value="Makan">
                    <option value="Transportasi">
                    <option value="Belanja">
                    <option value="Tagihan">
                    <option value="Gaji">
                    <option value="Hiburan">
                    <option value="Kesehatan">
                    <option value="Lainnya">
                </datalist>
                <p class="mt-1.5 text-xs text-[#8a9b90]">Contoh: Makan, Transportasi, atau kategori buatan sendiri.</p>
            </div>
            <div>
                <label for="description" class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-[#6f8277]">Catatan <span class="font-normal normal-case tracking-normal">(opsional)</span></label>
                <input id="description" name="description" placeholder="Contoh: makan siang kantor" class="w-full rounded-2xl border border-[#dce8df] bg-[#fbfdfb] px-4 py-3.5 text-[#17231d] outline-none transition placeholder:text-[#a2b0a7] focus:border-[#4e9f75] focus:ring-4 focus:ring-[#eaf6ee]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="amount" class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-[#6f8277]">Nominal</label>
                    <input id="amount" name="amount" type="text" placeholder="199.999" required inputmode="numeric" autocomplete="off" class="w-full rounded-2xl border border-[#dce8df] bg-[#fbfdfb] px-4 py-3.5 text-[#17231d] outline-none transition placeholder:text-[#a2b0a7] focus:border-[#4e9f75] focus:ring-4 focus:ring-[#eaf6ee]">
                </div>
                <div>
                    <label for="occurred_at" class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-[#6f8277]">Tanggal</label>
                    <input id="occurred_at" name="occurred_at" type="date" value="{{ now()->toDateString() }}" required class="w-full rounded-2xl border border-[#dce8df] bg-[#fbfdfb] px-3 py-3.5 text-[#17231d] outline-none transition focus:border-[#4e9f75] focus:ring-4 focus:ring-[#eaf6ee]">
                </div>
            </div>
            <button type="submit" class="w-full rounded-2xl bg-[#17231d] py-3.5 font-bold text-white shadow-lg shadow-[#17231d]/10 transition hover:bg-[#294335] focus:outline-none focus:ring-4 focus:ring-[#d8f0df]">Simpan transaksi</button>
        </div>
    </form>

    <div class="mt-7 overflow-hidden rounded-3xl border border-[#dce8df] bg-white shadow-[0_12px_35px_rgba(23,35,29,0.04)]">
        <div class="border-b border-[#edf2ee] px-5 py-4"><h2 class="font-extrabold text-[#17231d]">Transaksi terbaru</h2></div>
        @forelse($transactions as $transaction)
            <div class="flex items-center justify-between gap-3 border-b border-[#edf2ee] px-5 py-4 last:border-0">
                <div class="min-w-0"><p class="truncate font-semibold text-[#17231d]">{{ $transaction->category }}</p><p class="mt-1 text-xs text-[#6f8277]">{{ $transaction->occurred_at->format('d M Y') }} · {{ $transaction->source }}</p></div>
                <div class="flex shrink-0 items-center gap-3"><strong class="text-sm {{ $transaction->type === 'income' ? 'text-[#34724f]' : 'text-[#b85c5c]' }}">{{ $transaction->type === 'income' ? '+' : '-' }} Rp {{ number_format($transaction->amount,0,',','.') }}</strong><form method="post" action="{{ route('transactions.destroy',$transaction) }}">@csrf @method('DELETE')<button type="submit" class="text-xs font-semibold text-[#b85c5c]">Hapus</button></form></div>
            </div>
        @empty
            <div class="px-5 py-12 text-center text-sm text-[#6f8277]">Belum ada transaksi.</div>
        @endforelse
    </div>
@endsection
