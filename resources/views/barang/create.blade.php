<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Barang</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input, select { width: 320px; padding: 8px; }
        .error { color: #b91c1c; font-size: 13px; margin-top: 4px; }
        .btn { padding: 8px 16px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Form Tambah Data Barang</h2>

    <form action="{{ url('/barang') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="kode_barang">Kode Barang</label>
            <input type="text" id="kode_barang" name="kode_barang" value="{{ old('kode_barang') }}" placeholder="Contoh: BRG-001" required>
            @error('kode_barang')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="nama_barang">Nama Barang</label>
            <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" required>
            @error('nama_barang')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="kategori_barang">Kategori Barang</label>
            <select id="kategori_barang" name="kategori_barang" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori }}" {{ old('kategori_barang') == $kategori ? 'selected' : '' }}>
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori_barang')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Status</label>
            <label style="display:inline; font-weight:normal; margin-right:16px;">
                <input type="radio" name="status" value="Aktif" style="width:auto;" {{ old('status', 'Aktif') == 'Aktif' ? 'checked' : '' }}> Aktif
            </label>
            <label style="display:inline; font-weight:normal;">
                <input type="radio" name="status" value="Tidak Aktif" style="width:auto;" {{ old('status') == 'Tidak Aktif' ? 'checked' : '' }}> Tidak Aktif
            </label>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">Simpan</button>
        <a href="{{ url('/barang') }}" style="margin-left: 10px;">Kembali</a>
    </form>
</body>
</html>