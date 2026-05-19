<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['book', 'member'])->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function borrow()
    {
        $books = Book::where('stock', '>', 0)->get();
        $members = Member::all();
        return view('transactions.borrow', compact('books', 'members'));
    }

    public function storeBorrow(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if ($book->stock <= 0) {
            return back()->withErrors(['book_id' => 'Stok buku habis.']);
        }

        Transaction::create([
            'book_id' => $validated['book_id'],
            'member_id' => $validated['member_id'],
            'borrow_date' => Carbon::now(),
            'due_date' => $validated['due_date'],
            'status' => 'borrowed'
        ]);

        $book->decrement('stock');

        return redirect()->route('transactions.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function returnBook(Transaction $transaction)
    {
        if ($transaction->status === 'returned') {
            return back()->withErrors(['error' => 'Buku ini sudah dikembalikan.']);
        }

        $transaction->update([
            'return_date' => Carbon::now(),
            'status' => 'returned'
        ]);

        $transaction->book->increment('stock');

        return redirect()->route('transactions.index')->with('success', 'Pengembalian berhasil dicatat.');
    }
}
