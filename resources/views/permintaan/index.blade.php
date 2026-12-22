<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Daftar Permintaan</title></head>
<body>
<h1>Daftar Permintaan Ruang</h1>
<p>Masuk sebagai {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
<form method="POST" action="{{ route('logout') }}">@csrf <button type="submit">Keluar</button></form>

@if (session('status')) <p>{{ session('status') }}</p> @endif
@foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach

@can('pemohon')
<h2>Buat Permintaan</h2>
<form method="POST" action="{{ route('permintaan.store') }}">
    @csrf
    <p>Ruang <select name="ruang_id">
        @foreach ($ruangs as $ruang)
            <option value="{{ $ruang->id }}" @selected(old('ruang_id') == $ruang->id)>{{ $ruang->kode }} - {{ $ruang->nama }}</option>
        @endforeach
    </select></p>
    <p>Catatan <input name="catatan" maxlength="200" value="{{ old('catatan') }}"></p>
    <button type="submit">Kirim</button>
</form>
@endcan

<table border="1">
    <tr><th>Kode</th><th>Pemohon</th><th>Ruang</th><th>Catatan</th><th>Status</th><th>Catatan Admin</th><th>Aksi</th></tr>
    @forelse ($permintaans as $p)
        <tr>
            <td><a href="{{ route('permintaan.show', $p) }}">{{ $p->kode }}</a></td>
            <td>{{ $p->user->name }}</td>
            <td>{{ $p->ruang->nama }}</td>
            <td>{{ $p->catatan }}</td>
            <td>{{ $p->status }}</td>
            <td>{{ $p->catatan_admin ?? '-' }}</td>
            <td>
                @if ($p->status !== 'menunggu')
                    Final
                @else
                    @can('admin')
                        <form method="POST" action="{{ route('permintaan.putusan', $p) }}">
                            @csrf @method('PATCH')
                            <input name="catatan_admin" maxlength="200" placeholder="Catatan keputusan">
                            <button name="status" value="disetujui">Setujui</button>
                            <button name="status" value="ditolak">Tolak</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('permintaan.destroy', $p) }}">
                            @csrf @method('DELETE') <button type="submit">Batalkan</button>
                        </form>
                    @endcan
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="7">Belum ada permintaan.</td></tr>
    @endforelse
</table>
</body>
</html>
