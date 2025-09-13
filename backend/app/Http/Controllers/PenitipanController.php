<?php

namespace App\Http\Controllers;

use App\Models\Penitipan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PenitipanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penitipan::query();
        
        // Filter by jenis
        if ($request->has('jenis') && $request->jenis != '') {
            $query->where('jenis', $request->jenis);
        }
        
        // Filter by nama_hewan
        if ($request->has('nama_hewan') && $request->nama_hewan != '') {
            $query->where('nama_hewan', 'like', '%' . $request->nama_hewan . '%');
        }
        
        // Filter by nama_pemilik
        if ($request->has('nama_pemilik') && $request->nama_pemilik != '') {
            $query->where('nama_pemilik', 'like', '%' . $request->nama_pemilik . '%');
        }
        
        $data = $query->orderBy('waktu_masuk', 'desc')->get();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|string',
            'nama_hewan' => 'required|string',
            'nama_pemilik' => 'required|string',
            'hp' => 'required|string',
            'email' => 'required|email',
            'waktu_masuk' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('public/fotos');
            $validated['foto'] = Storage::url($path);
        }

        $Penitipan = Penitipan::create($validated);
        return response()->json($Penitipan, 201);
    }

    public function show($id)
    {
        $Penitipan = Penitipan::findOrFail($id);
        return response()->json($Penitipan);
    }

    public function update(Request $request, $id)
    {
        $Penitipan = Penitipan::findOrFail($id);
        
        $validated = $request->validate([
            'waktu_keluar' => 'nullable|date',
            'biaya' => 'nullable|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($Penitipan->foto) {
                $oldPath = str_replace('/storage', 'public', $Penitipan->foto);
                Storage::delete($oldPath);
            }
            
            $path = $request->file('foto')->store('public/fotos');
            $validated['foto'] = Storage::url($path);
        }

        $Penitipan->update($validated);
        return response()->json($Penitipan);
    }

    public function destroy($id)
    {
        $Penitipan = Penitipan::findOrFail($id);
        
        // Delete photo if exists
        if ($Penitipan->foto) {
            $path = str_replace('/storage', 'public', $Penitipan->foto);
            Storage::delete($path);
        }
        
        $Penitipan->delete();
        return response()->json(null, 204);
    }
    
    public function getJenisOptions()
    {
        $jenis = Penitipan::distinct()->pluck('jenis');
        return response()->json($jenis);
    }
}