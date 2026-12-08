
<form method="POST"
    action="{{ $method === 'new' ? route('master-items.store') : route('master-items.update', $item->id) }}"
    enctype="multipart/form-data">

    @csrf

    @if ($method === 'edit')
        @method('PUT')

        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" class="form-control" name="kode_barang"
                readonly value="{{ $item->kode ?? '' }}">
        </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required
            value="{{ old('nama', $item->nama ?? '') }}">
        @error('nama')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli" required
            value="{{ old('harga_beli', $item->harga_beli ?? '') }}">
        @error('harga_beli')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control" name="laba" required
            value="{{ old('laba', $item->laba ?? '') }}">
        @error('laba')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    @php $selected = old('supplier', $item->supplier ?? ''); @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option value="" {{ $selected == '' ? 'selected' : '' }}>--Pilih--</option>
            @foreach (['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'] as $supplier)
                <option value="{{ $supplier }}" {{ $selected == $supplier ? 'selected' : '' }}>
                    {{ $supplier }}
                </option>
            @endforeach
        </select>
        @error('supplier')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    @php $selected = old('jenis', $item->jenis ?? ''); @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option value="" {{ $selected == '' ? 'selected' : '' }}>--Pilih--</option>
            @foreach (['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'] as $jenis)
                <option value="{{ $jenis }}" {{ $selected == $jenis ? 'selected' : '' }}>
                    {{ $jenis }}
                </option>
            @endforeach
        </select>
        @error('jenis')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    @php
        $selectedKategoriIds = (array) old(
            'kategori_ids',
            $item->exists ? $item->kategoriItems->modelKeys() : []
        );
    @endphp
    <div class="form-group">
        <label for="kategori_ids">Kategori</label>
        <select class="form-control" id="kategori_ids" name="kategori_ids[]" multiple>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ in_array($category->id, $selectedKategoriIds) ? 'selected' : '' }}>
                    {{ $category->nama }} ({{ $category->kode }})
                </option>
            @endforeach
        </select>
        <small class="form-text text-muted">Pilih satu atau beberapa kategori.</small>
        @error('kategori_ids')
            <div class="text-danger">{{ $message }}</div>
        @enderror
        @error('kategori_ids.*')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label>Gambar</label>
        <input type="file" class="form-control" name="foto"
            accept="image/*" @required($method === 'new')>

        @if ($item->foto)
            <div class="mt-2">
                <label>Foto Saat Ini:</label>
                <br>
                <img src="{{ asset('image/' . $item->foto) }}"
                    alt="{{ $item->nama }}"
                    width="200"
                    class="img-thumbnail">
            </div>
        @endif

        @error('foto')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-primary mt-3" type="submit">
        Submit
    </button>

</form>
