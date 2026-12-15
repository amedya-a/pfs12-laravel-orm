@extends('layouts.app')

@section('content')
    <h1>Daftar Produk</h1>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Tambah Produk</a>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th class="text-center" style="width: 45px;">#</th>
                    <th style="width: 20%;">Nama Produk</th>
                    <th style="width: 13%;">Kategori</th>
                    <th class="text-nowrap" style="width: 13%;">Harga</th>
                    <th style="width: 38%;">Deskripsi</th>
                    <th class="text-nowrap text-center" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td class="text-nowrap">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td style="max-width: 380px; white-space: normal; word-break: break-word;">
                            {{ $product->description ?? '-' }}
                        </td>
                        <td class="text-nowrap text-center">
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                style="display: inline-block;"
                                onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Data produk tidak tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection