@extends('layouts.app')

@section('content')
    <div class="container">
        <a href="{{ route('kategori-items.index') }}" class="btn btn-secondary mb-3">
            Kembali ke Kategori
        </a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card mb-3">
            <div class="card-header">Detail Kategori</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Nama</dt>
                    <dd class="col-sm-9">{{ $kategoriItem->nama }}</dd>
                    <dt class="col-sm-3">Kode</dt>
                    <dd class="col-sm-9">{{ $kategoriItem->kode }}</dd>
                </dl>
                <a href="{{ route('kategori-items.edit', $kategoriItem) }}" class="btn btn-primary mt-3">
                    Edit Kategori
                </a>
                <a href="{{ route('kategori-items.pdf', $kategoriItem) }}" class="btn btn-danger mt-3">
                    Download PDF
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Master Items dalam Kategori</div>
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Supplier</th>
                            <th>Harga Beli</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kategoriItem->masterItems as $item)
                            <tr>
                                <td>{{ $item->kode }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->supplier }}</td>
                                <td>{{ $item->harga_beli }}</td>
                                <td>
                                    <a href="{{ route('master-items.show', $item->kode) }}"
                                        class="btn btn-sm btn-info">Lihat Item</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada item pada kategori ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
