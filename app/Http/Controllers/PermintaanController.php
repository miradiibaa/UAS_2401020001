<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use App\Models\Ruang;
use Illuminate\Http\Request;

class PermintaanController extends Controller
{
    public function index()
    {
        return view('permintaan.index', ['permintaans' => Permintaan::all(), 'ruangs' => Ruang::all()]);
    }

    public function store(Request $request)
    {
        Permintaan::create($request->all() + ['kode' => Permintaan::kodeBaru()]);

        return redirect()->route('permintaan.index');
    }

    public function show(Permintaan $permintaan)
    {
        return view('permintaan.show', compact('permintaan'));
    }
}
