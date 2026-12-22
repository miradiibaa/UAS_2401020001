<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Daftar Permintaan</title></head>
<body>
<h1>Daftar Permintaan</h1>
<table border="1">
    <tr><th>Kode</th><th>Ruang (ID)</th></tr>
    @foreach ($permintaans as $p)
        <tr><td><a href="{{ route('permintaan.show', $p) }}">{{ $p->kode }}</a></td><td>{{ $p->ruang_id }}</td></tr>
    @endforeach
</table>
</body>
</html>
