<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProyekController extends Controller
{
    public function index()
    {
        $proyeks = Proyek::with(['mahasiswa', 'dosen'])->paginate(10);
        return view('proyek.index', compact('proyeks'));
    }

    public function create()
    {
        $mahasiswas = Mahasiswa::doesntHave('proyek')->get();
        $dosens = Dosen::all();
        return view('proyek.create', compact('mahasiswas', 'dosens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string',
            'deskripsi' => 'required|string',
            'mahasiswa_id' => 'required|exists:mahasiswas,id|unique:proyeks,mahasiswa_id',
            'dosen_id' => 'required|exists:dosens,id',
            'dokumen' => 'nullable|file|mimes:pdf,docx|max:2048',
            'status' => 'required|string',
        ]);

        $data = $request->only(['judul', 'deskripsi', 'mahasiswa_id', 'dosen_id', 'status']);
        if ($request->hasFile('dokumen')) {
            $data['dokumen'] = $request->file('dokumen')->store('dokumen_proyek', 'public');
        }

        Proyek::create($data);
        return redirect()->route('proyek.index')->with('success', 'Proyek berhasil dibuat.');
    }

    public function show(string $id)
    {
        $proyek = Proyek::with(['mahasiswa', 'dosen'])->findOrFail($id);
        return view('proyek.show', compact('proyek'));
    }

    public function edit(string $id)
    {
        $proyek = Proyek::findOrFail($id);
        $mahasiswas = Mahasiswa::doesntHave('proyek')->orWhere('id', $proyek->mahasiswa_id)->get();
        $dosens = Dosen::all();
        return view('proyek.edit', compact('proyek', 'mahasiswas', 'dosens'));
    }

    public function update(Request $request, string $id)
    {
        $proyek = Proyek::findOrFail($id);

        $request->validate([
            'judul' => 'required|string',
            'deskripsi' => 'required|string',
            'mahasiswa_id' => 'required|exists:mahasiswas,id|unique:proyeks,mahasiswa_id,' . $proyek->id,
            'dosen_id' => 'required|exists:dosens,id',
            'dokumen' => 'nullable|file|mimes:pdf,docx|max:2048',
            'status' => 'required|string',
        ]);

        $data = $request->only(['judul', 'deskripsi', 'mahasiswa_id', 'dosen_id', 'status']);
        if ($request->hasFile('dokumen')) {
            if ($proyek->dokumen && Storage::disk('public')->exists($proyek->dokumen)) {
                Storage::disk('public')->delete($proyek->dokumen);
            }
            $data['dokumen'] = $request->file('dokumen')->store('dokumen_proyek', 'public');
        }

        $proyek->update($data);
        return redirect()->route('proyek.index')->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $proyek = Proyek::findOrFail($id);
        if ($proyek->dokumen && Storage::disk('public')->exists($proyek->dokumen)) {
            Storage::disk('public')->delete($proyek->dokumen);
        }
        $proyek->delete();
        return redirect()->route('proyek.index')->with('success', 'Proyek berhasil dihapus.');
    }
}
