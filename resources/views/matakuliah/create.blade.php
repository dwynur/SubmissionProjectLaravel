<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah MataKuliah</title>
</head>

<body>
    <h1>Tambah Data MataKuliah</h1>

    <form action="{{ route('matakuliah.store') }}" method="post">
        @csrf
        <div>
            <label for="kode_matakulah">Kode Matakuliah</label>
            <input type="text" name="kode_matakulah" value="{{ old('kode_matakulah') }}">
            @error('kode_matakulah')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="nama_matakuliah">Nama Matakuliah</label>
            <input type="text" name="nama_matakuliah" value="{{ old('nama_matakuliah') }}">
            @error('nama_matakuliah')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="sks">SKS</label>
            <input type="text" name="sks" value="{{ old('sks') }}">
            @error('sks')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan</button>
        <a href="{{ route('matakuliah.index') }}">Kembali</a>
    </form>
</body>

</html>
