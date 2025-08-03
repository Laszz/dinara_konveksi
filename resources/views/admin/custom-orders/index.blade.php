@extends('layouts.admin')

@section('title', 'Kelola Custom Order')

@section('content')
<div class="container py-4">
    {{-- Judul --}}
    <h3 class="fw-bold mb-4 d-flex align-items-center gap-2">
        <i class="fas fa-box text-purple"></i> Daftar Custom Order
    </h3>

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tabel --}}
    @if ($orders->count())
        <div class="table-responsive shadow-sm">
            <table class="table table-bordered table-hover align-middle text-center bg-white">
                <thead class="table-dark text-nowrap">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Kontak</th>
                        <th>Deskripsi</th>
                        <th>File Desain</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $i => $order)
                        <tr>
                            <td>{{ $orders->firstItem() + $i }}</td>
                            <td>{{ $order->name }}</td>
                            <td>{{ $order->product_type }}</td>
                            <td>{{ $order->quantity }}</td>
                            <td>{{ $order->contact }}</td>
                            <td class="text-start">{{ $order->description ?? '-' }}</td>
                            <td>
                                @if ($order->design_file)
                                    <a href="{{ asset('storage/' . $order->design_file) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a>
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.custom-orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    @else
        <div class="alert alert-info text-center">
            Belum ada pesanan custom.
        </div>
    @endif

    {{-- Tombol Kembali di bagian bawah, kiri --}}
    <div class="mt-4">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
