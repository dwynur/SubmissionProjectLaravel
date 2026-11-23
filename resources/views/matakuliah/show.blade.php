<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Jurusan</title>
</head>

<body>
    <h1>Detail Matakuliah</h1>
    <ul>
        <li>{{ $matakuliah->kode_matakulah }}</li>
        <li>{{ $matakuliah->nama_matakuliah }}</li>
        <li>{{ $matakuliah->sks }}</li>
        <li>{{ $matakuliah->created_at->format('d-m-Y H:i') }}</li>
    </ul>
    <a href="{{ route('matakuliah.index') }}">Kembali</a>
</body>

</html>
