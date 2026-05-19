@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
    <div class="flex-between">
        <h1>Edit Anggota</h1>
        <a href="{{ route('members.index') }}" class="btn btn-danger">Kembali</a>
    </div>

    <div class="glass-card" style="max-width: 600px;">
        <form action="{{ route('members.update', $member->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Lengkap *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $member->name) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $member->email) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">No Handphone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $member->phone) }}">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Perbarui Anggota</button>
        </form>
    </div>
@endsection
