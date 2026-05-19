@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
    <div class="flex-between">
        <h1>Edit Buku</h1>
        <a href="{{ route('books.index') }}" class="btn btn-danger">Kembali</a>
    </div>

    <div class="glass-card" style="max-width: 600px;">
        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Judul Buku *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Penulis *</label>
                <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">ISBN</label>
                <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $book->isbn) }}">
            </div>
            <div class="form-group">
                <label class="form-label">Tahun Terbit</label>
                <input type="number" name="published_year" class="form-control" value="{{ old('published_year', $book->published_year) }}">
            </div>
            <div class="form-group">
                <label class="form-label">Stok Buku *</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock', $book->stock) }}" min="0" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Perbarui Buku</button>
        </form>
    </div>
@endsection
