<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data MataKuliah</title>
</head>

<body>
    <h1>Data MataKuliah</h1>
    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif
    <a href="{{ route('matakuliah.create') }}">Tambah Matakuliah</a>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Matakuliah</th>
                <th>Nama Matakuliah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($matakuliahs as $matakuliah)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $matakuliah->kode_matakulah }}</td>
                    <td>{{ $matakuliah->nama_matakuliah }}</td>
                    <td>
                        <a href="{{ url('/matakuliah/' . $matakuliah->id) }}">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada data matakuliah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
