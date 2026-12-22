<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Detail Permintaan</title></head>
<body>
<h1>Detail {{ $permintaan->kode }}</h1>
<p>Pemohon: {{ $permintaan->user->name }}</p>
<p>Ruang: {{ $permintaan->ruang->kode }} - {{ $permintaan->ruang->nama }}</p>
<p>Catatan: {{ $permintaan->catatan }}</p>
<p>Status: {{ $permintaan->status }}</p>
<p>Catatan admin: {{ $permintaan->catatan_admin ?? '-' }}</p>
<p><a href="{{ route('permintaan.index') }}">Kembali</a></p>
</body>
</html>
