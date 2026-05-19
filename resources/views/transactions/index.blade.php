@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
    <div class="flex-between">
        <h1>Pengembalian & Riwayat Transaksi</h1>
        <a href="{{ route('transactions.borrow') }}" class="btn btn-primary">+ Pinjam Buku</a>
    </div>

    <div class="glass-card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tenggat</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $tx)
                        <tr>
                            <td>{{ $tx->member->name }}</td>
                            <td>{{ $tx->book->title }}</td>
                            <td>{{ \Carbon\Carbon::parse($tx->borrow_date)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($tx->due_date)->format('d M Y') }}</td>
                            <td>{{ $tx->return_date ? \Carbon\Carbon::parse($tx->return_date)->format('d M Y') : '-' }}</td>
                            <td>
                                @if($tx->status == 'borrowed')
                                    <span class="badge borrowed">Dipinjam</span>
                                @else
                                    <span class="badge returned">Dikembalikan</span>
                                @endif
                            </td>
                            <td>
                                @if($tx->status == 'borrowed')
                                    <form action="{{ route('transactions.return', $tx->id) }}" method="POST" onsubmit="return confirm('Proses pengembalian buku?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Kembalikan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--text-muted);">Belum ada riwayat transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
