@extends('layouts.app')

@section('title', 'Report')

@section('content')
    <div class="mb-7">
        <p class="text-sm font-medium text-[#6f8277]">Ringkasan transaksi Anda</p>
        <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-[#17231d]">Report</h1>
    </div>

    <form method="get" action="{{ route('reports.index') }}" class="rounded-3xl border border-[#dce8df] bg-white p-5 shadow-[0_12px_35px_rgba(23,35,29,0.06)]">
        <div class="mb-5 flex items-center gap-3"><span class="grid size-10 place-items-center rounded-2xl bg-[#eaf6ee] text-[#34724f]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M4 7h16M7 4v6M17 4v6M5 20h14a1 1 0 0 0 1-1V6H4v13a1 1 0 0 0 1 1Z"/></svg></span><div><h2 class="font-extrabold text-[#17231d]">Filter tanggal</h2><p class="mt-0.5 text-xs text-[#6f8277]">Pilih periode laporan</p></div></div>
        <div class="grid grid-cols-2 gap-3"><div><label for="from" class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-[#6f8277]">Dari</label><input id="from" name="from" type="date" value="{{ $from }}" class="w-full rounded-2xl border border-[#dce8df] bg-[#fbfdfb] px-3 py-3.5 text-sm text-[#17231d] outline-none focus:border-[#4e9f75] focus:ring-4 focus:ring-[#eaf6ee]"></div><div><label for="to" class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-[#6f8277]">Sampai</label><input id="to" name="to" type="date" value="{{ $to }}" class="w-full rounded-2xl border border-[#dce8df] bg-[#fbfdfb] px-3 py-3.5 text-sm text-[#17231d] outline-none focus:border-[#4e9f75] focus:ring-4 focus:ring-[#eaf6ee]"></div></div>
        <div class="mt-4 grid grid-cols-2 gap-3"><button type="submit" class="rounded-2xl bg-[#17231d] py-3.5 font-bold text-white">Terapkan</button><a href="{{ route('reports.export', request()->only(['from', 'to'])) }}" class="grid place-items-center rounded-2xl border border-[#b9d7c1] bg-[#eaf6ee] py-3.5 text-center font-bold text-[#34724f]">Export Excel</a></div>
    </form>

    <div class="mt-5 grid grid-cols-2 gap-3"><div class="rounded-2xl bg-[#eaf6ee] p-4"><p class="text-xs font-semibold text-[#6f8277]">Pemasukan</p><p class="mt-2 text-lg font-extrabold text-[#34724f]">Rp {{ number_format($income, 0, ',', '.') }}</p></div><div class="rounded-2xl bg-[#fbeeee] p-4"><p class="text-xs font-semibold text-[#6f8277]">Pengeluaran</p><p class="mt-2 text-lg font-extrabold text-[#b85c5c]">Rp {{ number_format($expense, 0, ',', '.') }}</p></div></div>

    <div class="mt-5 overflow-hidden rounded-3xl border border-[#dce8df] bg-white"><div class="border-b border-[#edf2ee] px-5 py-4"><h2 class="font-extrabold text-[#17231d]">Detail laporan</h2></div>@forelse($transactions as $transaction)<div class="flex items-center justify-between gap-3 border-b border-[#edf2ee] px-5 py-4 last:border-0"><div class="min-w-0"><p class="truncate font-semibold text-[#17231d]">{{ $transaction->category }}</p><p class="mt-1 text-xs text-[#6f8277]">{{ $transaction->occurred_at->format('d M Y') }} · {{ $transaction->description ?: 'Tanpa catatan' }}</p></div><strong class="shrink-0 text-sm {{ $transaction->type === 'income' ? 'text-[#34724f]' : 'text-[#b85c5c]' }}">{{ $transaction->type === 'income' ? '+' : '-' }} Rp {{ number_format($transaction->amount, 0, ',', '.') }}</strong></div>@empty<div class="px-5 py-12 text-center text-sm text-[#6f8277]">Tidak ada transaksi pada periode ini.</div>@endforelse</div>
@endsection
