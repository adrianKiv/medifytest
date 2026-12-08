@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Kategori Items</h1>
            <a href="{{ route('kategori-items.create') }}" class="btn btn-primary">Tambah Kategori</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('kategori-items.index') }}" class="card card-body mb-3">
            <div class="row">
                <div class="col-md-5 mb-2">
                    <label for="filter-nama">Nama kategori</label>
                    <input id="filter-nama" name="nama" class="form-control"
                        value="{{ request('nama') }}">
                </div>
                <div class="col-md-5 mb-2">
                    <label for="filter-kode">Kode kategori</label>
                    <input id="filter-kode" name="kode" class="form-control"
                        value="{{ request('kode') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end mb-2">
                    <button class="btn btn-outline-primary mr-2" type="submit">Filter</button>
                    <a href="{{ route('kategori-items.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kode</th>
                            <th>Jumlah Item</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kategoriItems as $kategoriItem)
                            <tr>
                                <td>{{ $kategoriItem->nama }}</td>
                                <td>{{ $kategoriItem->kode }}</td>
                                <td>{{ $kategoriItem->master_items_count }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('kategori-items.show', $kategoriItem) }}"
                                        class="btn btn-sm btn-info">Detail</a>
                                    <a href="{{ route('kategori-items.edit', $kategoriItem) }}"
                                        class="btn btn-sm btn-secondary">Edit</a>
                                    <form action="{{ route('kategori-items.destroy', $kategoriItem) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('Hapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Kategori tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-body">
                {{ $kategoriItems->links() }}
            </div>
        </div>
    </div>
@endsection
