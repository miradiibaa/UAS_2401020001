<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Detail Permintaan</title></head>
<body>
<h1>Detail {{ $permintaan->kode }}</h1>
<p>Catatan: {!! $permintaan->catatan !!}</p>
<p><a href="{{ route('permintaan.index') }}">Kembali</a></p>
</body>
</html>
