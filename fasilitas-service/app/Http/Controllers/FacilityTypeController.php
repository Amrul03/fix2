<?php

namespace App\Http\Controllers;

use App\Models\FacilityType;
use Illuminate\Http\Request;

class FacilityTypeController extends Controller
{
    // POST: Menambahkan kategori olahraga baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string'
        ]);

        $type = FacilityType::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori berhasil ditambahkan via Postman!',
            'data' => $type
        ], 201);
    }

    // GET: Menampilkan semua kategori olahraga
    public function index()
    {
        $types = FacilityType::all();

        return response()->json([
            'status' => 'success',
            'data' => $types
        ]);
    }

    // DELETE: Menghapus kategori olahraga
    public function destroy($id)
    {
        // Cari data berdasarkan ID
        $type = FacilityType::findOrFail($id);
        
        // Hapus data dari database
        $type->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori berhasil dihapus!'
        ]);
    }

    // PUT/PATCH: Mengubah nama atau deskripsi kategori
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'string',
            'description' => 'string'
        ]);

        $type = FacilityType::findOrFail($id);
        $type->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Deskripsi kategori berhasil diperbarui!',
            'data' => $type
        ]);
    }
}
