<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><title>Masuk · FinanceFlow</title>@vite(['resources/css/app.css'])</head>
<body class="min-h-screen bg-[#080d0a]">
<main class="mx-auto flex min-h-screen w-full max-w-[480px] flex-col bg-white shadow-2xl">
<section class="flex flex-1 flex-col px-6 py-8 sm:px-8">
<a href="{{ route('home') }}" class="flex items-center gap-3 text-lg font-extrabold text-[#17231d]"><span class="grid size-10 place-items-center rounded-xl bg-[#17231d] text-[#78c695]">F</span>FinanceFlow</a>
<div class="my-auto py-12"><p class="text-sm font-bold uppercase tracking-[.18em] text-[#4e9f75]">Selamat datang</p><h1 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight text-[#17231d] sm:text-4xl">Kelola uang dengan lebih tenang.</h1><p class="mt-4 leading-7 text-[#6f8277]">Catat, pahami, dan pantau keuangan pribadi Anda dari satu workspace sederhana.</p>
<form method="post" action="{{ route('login.store') }}" class="mt-10 space-y-5">@csrf
<div><label for="email" class="text-sm font-semibold text-[#17231d]">Email</label><input id="email" name="email" type="email" value="{{ old('email') ?? 'demo@financeflow.test' }}" required autofocus autocomplete="email" class="mt-2 w-full rounded-xl border border-[#dfe9e2] px-4 py-3 outline-none transition focus:border-[#4e9f75] focus:ring-4 focus:ring-[#eaf6ee]">@error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
<div><label for="password" class="text-sm font-semibold text-[#17231d]">Password</label><input id="password" name="password" type="password" required autocomplete="current-password" class="mt-2 w-full rounded-xl border border-[#dfe9e2] px-4 py-3 outline-none transition focus:border-[#4e9f75] focus:ring-4 focus:ring-[#eaf6ee]"></div>
<button type="submit" class="w-full rounded-xl bg-[#17231d] py-3.5 font-bold text-white transition hover:bg-[#294335] focus:outline-none focus:ring-4 focus:ring-[#d8f0df]">Masuk ke dashboard</button></form><p class="mt-6 text-sm text-[#6f8277]">Demo: <strong>demo@financeflow.test</strong> / <strong>password</strong></p></div>
</section></main></body></html>
