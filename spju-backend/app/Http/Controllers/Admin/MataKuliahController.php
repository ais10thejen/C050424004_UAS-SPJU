<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matakuliahs = MataKuliah::with('programStudi')->latest()->get();
        return view('admin.mata-kuliah.index', compact('matakuliahs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $prodis = ProgramStudi::all();
        return view('admin.mata-kuliah.create', compact('prodis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'prodi_id' => ['required', 'exists:program_studi,id'],
            'kode_mk' => ['required', 'string', 'max:50', 'unique:mata_kuliah,kode_mk'],
            'nama_mk' => ['required', 'string', 'max:255'],
            'sks' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        MataKuliah::create($validated);

        return redirect()->route('mata-kuliah.index')->with('success', 'Mata Kuliah berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $matakuliah = MataKuliah::findOrFail($id);
        $prodis = ProgramStudi::all();
        return view('admin.mata-kuliah.edit', compact('matakuliah', 'prodis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $matakuliah = MataKuliah::findOrFail($id);

        $validated = $request->validate([
            'prodi_id' => ['required', 'exists:program_studi,id'],
            'kode_mk' => ['required', 'string', 'max:50', 'unique:mata_kuliah,kode_mk,' . $matakuliah->id],
            'nama_mk' => ['required', 'string', 'max:255'],
            'sks' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $matakuliah->update($validated);

        return redirect()->route('mata-kuliah.index')->with('success', 'Mata Kuliah berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $matakuliah = MataKuliah::findOrFail($id);

        try {
            $matakuliah->delete();
            return redirect()->route('mata-kuliah.index')->with('success', 'Mata Kuliah berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('mata-kuliah.index')->with('error', 'Mata Kuliah gagal dihapus karena masih digunakan di tabel lain.');
        }
    }
}
