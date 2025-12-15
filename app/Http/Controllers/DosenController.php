<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::paginate(10);
        return view('dosen.index', compact('dosens'));
    }

    public function create(Dosen $dosen)
    {
        return view('dosen.create', compact('dosen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|min:2',
            'nip' => 'required|string|unique:dosens,nip',
            'email' => 'required|email|unique:dosens,email',
            'bidang_keahlian' => 'required|string',
        ]);

        Dosen::create($request->only(['nama', 'nip', 'email', 'bidang_keahlian']));

        return redirect()->route('dosen.index')->with('success', 'Dosen berhasil ditambahkan.');
    }

    public function show(Dosen $dosen)
    {
        return view('dosen.show', compact('dosen'));
    }

    public function edit(Dosen $dosen)
    {
        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $request->validate([
            'nama' => 'required|string|min:2',
            'nip' => 'required|string|unique:dosens,nip,' . $dosen->id,
            'email' => 'required|email|unique:dosens,email,' . $dosen->id,
            'bidang_keahlian' => 'required|string',
        ]);

        $dosen->update($request->only(['nama', 'nip', 'email', 'bidang_keahlian']));

        return redirect()->route('dosen.index')->with('success', 'Dosen berhasil diupdate.');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();
        return redirect()->route('dosen.index')->with('success', 'Dosen berhasil dihapus.');
    }
}
