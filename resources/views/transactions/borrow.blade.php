@extends('layouts.app')

@section('title', 'Peminjaman Buku')

@section('content')
    <div class="flex-between">
        <h1>Peminjaman Buku</h1>
        <a href="{{ route('transactions.index') }}" class="btn btn-danger">Batal</a>
    </div>

    <div class="glass-card" style="max-width: 600px;">
        <form action="{{ route('transactions.storeBorrow') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Anggota Peminjam *</label>
                <select name="member_id" class="form-control" required>
                    <option value="">-- Pilih Anggota --</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->name }} ({{ $member->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Buku yang Dipinjam *</label>
                <select name="book_id" class="form-control" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->title }} (Stok: {{ $book->stock }})
                        </option>
                    @endforeach
                </select>
                @if($books->isEmpty())
                    <small style="color: var(--danger); display:block; margin-top: 5px;">* Tidak ada buku dengan stok tersedia.</small>
                @endif
            </div>

            <div class="form-group">
                <label class="form-label">Tenggat Waktu Pengembalian *</label>
                <input type="date" name="due_date" class="form-control" value="{{ old('due_date', \Carbon\Carbon::now()->addDays(7)->format('Y-m-d')) }}" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;" {{ $books->isEmpty() ? 'disabled' : '' }}>Proses Peminjaman</button>
        </form>
    </div>
@endsection
