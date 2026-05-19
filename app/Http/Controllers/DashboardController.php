<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Member;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalMembers = Member::count();
        $activeLoans = Transaction::where('status', 'borrowed')->count();
        $recentTransactions = Transaction::with(['book', 'member'])->latest()->take(5)->get();

        return view('dashboard', compact('totalBooks', 'totalMembers', 'activeLoans', 'recentTransactions'));
    }
}
