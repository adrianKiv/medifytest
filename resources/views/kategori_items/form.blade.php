@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <a href="{{ route('kategori-items.index') }}" class="btn btn-secondary mb-3">
                    Kembali ke Kategori
                </a>

                <div class="card">
                    <div class="card-header">
                        {{ $kategoriItem->exists ? 'Edit Kategori' : 'Tambah Kategori' }}
                    </div>
                    <div class="card-body">
                        <form method="POST"
                            action="{{ $kategoriItem->exists
                                ? route('kategori-items.update', $kategoriItem)
                                : route('kategori-items.store') }}">
                            @csrf
                            @if ($kategoriItem->exists)
                                @method('PUT')
                            @endif

                            <div class="form-group">
                                <label for="nama">Nama kategori</label>
                                <input id="nama" name="nama" class="form-control" required
                                    value="{{ old('nama', $kategoriItem->nama) }}">
                                @error('nama')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="kode">Kode kategori</label>
                                <input id="kode" name="kode" class="form-control" required
                                    value="{{ old('kode', $kategoriItem->kode) }}">
                                @error('kode')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
