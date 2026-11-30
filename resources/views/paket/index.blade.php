@extends('layouts.admin')

@section('title', 'Daftar Paket Rental')

@section('content')

<div class="header-title">
    <div>
        <h1>Daftar Paket Rental</h1>
        <p>Kelola semua paket rental mobil di sini</p>
    </div>
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('paket.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Tambah Paket Baru
        </a>
    @endif
</div>

<div class="stats">
    <div class="stat">
        <div class="stat-icon indigo"><i class="bi bi-box-seam"></i></div>
        <div>
            <small>Total Paket</small>
            <strong>{{ $stats['total'] }}</strong>
        </div>
    </div>
    <div class="stat">
        <div class="stat-icon green"><i class="bi bi-arrow-down-circle"></i></div>
        <div>
            <small>Harga Termurah</small>
            <strong>Rp {{ number_format($stats['termurah'], 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="stat">
        <div class="stat-icon orange"><i class="bi bi-arrow-up-circle"></i></div>
        <div>
            <small>Harga Termahal</small>
            <strong>Rp {{ number_format($stats['termahal'], 0, ',', '.') }}</strong>
        </div>
    </div>
</div>

<div class="card">

    <form method="GET" action="{{ route('paket.index') }}" class="toolbar">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama paket...">
        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
        @if ($q)
            <a href="{{ route('paket.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Paket</th>
                    <th>Jenis Paket</th>
                    <th>Durasi</th>
                    <th>Harga</th>
                    <th>Ketentuan</th>
                    @if (auth()->user()->role === 'admin')
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($pakets as $paket)
                    <tr>
                        <td>{{ $pakets->firstItem() + $loop->index }}</td>
                        <td><strong>{{ $paket->nama_paket }}</strong></td>
                        <td>
                            <span class="badge badge-{{ Str::slug($paket->jenis_paket) }}">
                                {{ $paket->jenis_paket }}
                            </span>
                        </td>
                        <td>{{ $paket->durasi }} Hari</td>
                        <td>Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                        <td>{{ $paket->ketentuan ?: '-' }}</td>
                        @if (auth()->user()->role === 'admin')
                            <td>
                                <div class="actions">
                                    <a href="{{ route('paket.edit', $paket) }}" class="edit">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('paket.destroy', $paket) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="hapus">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" class="empty">Belum ada data paket rental.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $pakets->links() }}
    </div>
</div>

@endsection