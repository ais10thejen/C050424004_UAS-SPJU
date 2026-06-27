<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prodis = ProgramStudi::with('jurusan')->latest()->get();
        return view('admin.program-studi.index', compact('prodis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusans = Jurusan::all();
        return view('admin.program-studi.create', compact('jurusans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jurusan_id' => ['required', 'exists:jurusan,id'],
            'nama_prodi' => ['required', 'string', 'max:255'],
            'kode_prodi' => ['required', 'string', 'max:50', 'unique:program_studi,kode_prodi'],
        ]);

        ProgramStudi::create($validated);

        return redirect()->route('program-studi.index')->with('success', 'Program Studi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $prodi = ProgramStudi::findOrFail($id);
        $jurusans = Jurusan::all();
        return view('admin.program-studi.edit', compact('prodi', 'jurusans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $prodi = ProgramStudi::findOrFail($id);

        $validated = $request->validate([
            'jurusan_id' => ['required', 'exists:jurusan,id'],
            'nama_prodi' => ['required', 'string', 'max:255'],
            'kode_prodi' => ['required', 'string', 'max:50', 'unique:program_studi,kode_prodi,' . $prodi->id],
        ]);

        $prodi->update($validated);

        return redirect()->route('program-studi.index')->with('success', 'Program Studi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $prodi = ProgramStudi::findOrFail($id);

        try {
            $prodi->delete();
            return redirect()->route('program-studi.index')->with('success', 'Program Studi berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('program-studi.index')->with('error', 'Program Studi gagal dihapus karena masih digunakan di tabel lain.');
        }
    }
}
