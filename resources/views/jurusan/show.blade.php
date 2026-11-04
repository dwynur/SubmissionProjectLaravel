<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Jurusan</title>
</head>

<body>
    <h1>Detail Jurusan</h1>
    <ul>
        <li>{{ $jurusan->kode }}</li>
        <li>{{ $jurusan->nama }}</li>
        <li>{{ $jurusan->created_at->format('d-m-Y H:i') }}</li>
    </ul>
</body>

</html>
