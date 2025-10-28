<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pegawai = Pegawai::all();
        return view('pegawai.index', compact('pegawai'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pegawai.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|max:16|unique:pegawai',
            'nama' => 'required|string|max:100',
            'jabatan' => 'nullable|string|max:50',
            'divisi' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:15',
            'email' => 'nullable|email',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P'
        ]);

        Pegawai::create($request->all());
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pegawai $pegawai)
    {
        return view('pegawai.show', compact('pegawai'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pegawai $pegawai)
    {
        return view('pegawai.edit', compact('pegawai'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'nik' => 'required|string|max:16|unique:pegawai,nik,' . $pegawai->id,
            'nama' => 'required|string|max:100',
            'jabatan' => 'nullable|string|max:50',
            'divisi' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:15',
            'email' => 'nullable|email',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P'
        ]);

        $pegawai->update($request->all());
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil dihapus.');
    }

    // ======== API METHODS ========
public function apiIndex()
{
    return response()->json(Pegawai::all());
}

public function apiShow($id)
{
    $pegawai = Pegawai::find($id);
    if (!$pegawai) {
        return response()->json(['message' => 'Pegawai tidak ditemukan'], 404);
    }
    return response()->json($pegawai);
}

public function apiStore(Request $request)
{
    $pegawai = Pegawai::create($request->all());
    return response()->json($pegawai, 201);
}

public function apiUpdate(Request $request, $id)
{
    $pegawai = Pegawai::find($id);
    if (!$pegawai) {
        return response()->json(['message' => 'Pegawai tidak ditemukan'], 404);
    }

    $pegawai->update($request->all());
    return response()->json($pegawai);
}

public function apiDestroy($id)
{
    $pegawai = Pegawai::find($id);
    if (!$pegawai) {
        return response()->json(['message' => 'Pegawai tidak ditemukan'], 404);
    }

    $pegawai->delete();
    return response()->json(['message' => 'Pegawai berhasil dihapus']);
}

}
