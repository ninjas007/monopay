<?php
namespace App\Http\Controllers;
use App\Models\Transaction;
class DashboardController extends Controller { public function __invoke() { $query = Transaction::where('user_id', auth()->id()); $income = (clone $query)->where('type', 'income')->sum('amount'); $expense = (clone $query)->where('type', 'expense')->sum('amount'); return view('dashboard', ['income' => $income, 'expense' => $expense, 'balance' => $income - $expense, 'transactions' => $query->latest('occurred_at')->latest()->take(6)->get()]); } }
