<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use App\Models\Ruang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PermintaanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Permintaan::with(['ruang', 'user'])->orderBy('id');

        // Pemohon hanya melihat permintaan miliknya
        if (! Gate::allows('admin')) {
            $query->where('user_id', $request->user()->id);
        }

        return view('permintaan.index', [
            'permintaans' => $query->get(),
            'ruangs' => Ruang::orderBy('kode')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ruang_id' => ['required', 'integer', 'exists:ruangs,id'],
            'catatan' => ['required', 'string', 'max:200'],
        ]);

        // Pemohon, status, dan kode ditetapkan server
        $request->user()->permintaans()->create($data + [
            'kode' => Permintaan::kodeBaru(),
            'status' => 'menunggu',
        ]);

        return redirect()->route('permintaan.index')->with('status', 'Permintaan dikirim.');
    }

    public function show(Request $request, Permintaan $permintaan): View
    {
        abort_unless(Gate::allows('admin') || $permintaan->user_id === $request->user()->id, 403);

        return view('permintaan.show', compact('permintaan'));
    }

    public function putusan(Request $request, Permintaan $permintaan): RedirectResponse
    {
        abort_unless($permintaan->status === 'menunggu', 409, 'Putusan sudah final.');

        $data = $request->validate([
            'status' => ['required', Rule::in(['disetujui', 'ditolak'])],
            'catatan_admin' => ['required', 'string', 'max:200'],
        ]);

        // Syarat status di query mencegah dua putusan bersamaan
        $berubah = Permintaan::whereKey($permintaan->id)->where('status', 'menunggu')->update($data);
        abort_unless($berubah === 1, 409, 'Putusan sudah final.');

        return redirect()->route('permintaan.index')->with('status', 'Putusan disimpan.');
    }

    public function destroy(Request $request, Permintaan $permintaan): RedirectResponse
    {
        abort_unless($permintaan->user_id === $request->user()->id, 403);

        $terhapus = Permintaan::whereKey($permintaan->id)->where('status', 'menunggu')->delete();
        abort_unless($terhapus === 1, 409, 'Permintaan sudah diputuskan.');

        return redirect()->route('permintaan.index')->with('status', 'Permintaan dibatalkan.');
    }
}
