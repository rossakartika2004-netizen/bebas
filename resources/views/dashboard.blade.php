@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>

    <div class="dashboard-grid">
        <div class="stat-card">
            <div class="stat-icon books">
                <i data-lucide="book-open"></i>
            </div>
            <div class="stat-info">
                <h3>Total Buku</h3>
                <p>{{ $totalBooks }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon members">
                <i data-lucide="users"></i>
            </div>
            <div class="stat-info">
                <h3>Total Anggota</h3>
                <p>{{ $totalMembers }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon loans">
                <i data-lucide="book-key"></i>
            </div>
            <div class="stat-info">
                <h3>Sedang Dipinjam</h3>
                <p>{{ $activeLoans }}</p>
            </div>
        </div>
    </div>

    <div class="glass-card">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.25rem;">Transaksi Terbaru</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tenggat Waktu</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransactions as $tx)
                        <tr>
                            <td>{{ $tx->member->name }}</td>
                            <td>{{ $tx->book->title }}</td>
                            <td>{{ \Carbon\Carbon::parse($tx->borrow_date)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($tx->due_date)->format('d M Y') }}</td>
                            <td>
                                @if($tx->status == 'borrowed')
                                    <span class="badge borrowed">Dipinjam</span>
                                @else
                                    <span class="badge returned">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
