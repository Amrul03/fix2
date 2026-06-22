<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    // GET: Menampilkan semua data lapangan (Lengkap dengan jadwal untuk user)
    public function index()
    {
        // Tarik data lapangan, beserta relasi 'facilityType' dan 'schedules' sekaligus
        $facilities = Facility::with(['facilityType', 'schedules'])->get();

        $formattedData = $facilities->map(function ($facility) {
            return [
                'id' => $facility->id,
                'facility_type_id' => $facility->facility_type_id,
                'olahraga' => $facility->facilityType ? $facility->facilityType->name : 'Tidak diketahui',
                'nama lapangan' => $facility->name, 
                
                // Cek deskripsi lapangan dulu, kalau kosong baru pakai deskripsi umum dari kategori
                'deskripsi' => $facility->description ?? ($facility->facilityType ? $facility->facilityType->description : '-'),
                
                'harga' => $facility->price_per_hour,
                
                // Status fisik lapangan
                'kondisi_lapangan' => $facility->status === 'available' ? 'Bisa Dipakai' : 'Sedang Perbaikan',
                
                // Menampilkan daftar jam dan status bookingnya langsung di bawah lapangan
                'jadwal_tersedia' => $facility->schedules->map(function ($schedule) {
                    return [
                        'id_jadwal' => $schedule->id,
                        'jam' => $schedule->start_time . ' s/d ' . $schedule->end_time,
                        'status_booking' => $schedule->status === 'available' ? 'Kosong' : 'Dipesan'
                    ];
                })
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $formattedData
        ]);
    }

    // POST: Menambahkan data lapangan baru (Sudah ditambah validasi description)
    public function store(Request $request)
    {
        $request->validate([
            'facility_type_id' => 'required|integer',
            'name' => 'required|string',
            'description' => 'nullable|string', // Tambahkan ini
            'price_per_hour' => 'required|numeric'
        ]);

        $facility = Facility::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Fasilitas berhasil ditambahkan!',
            'data' => $facility
        ], 201);
    }

    // PUT/PATCH: Mengubah data lapangan (Sudah ditambah validasi description)
    public function update(Request $request, $id)
    {
        $request->validate([
            'facility_type_id' => 'integer',
            'name' => 'string',
            'description' => 'nullable|string', // Tambahkan ini
            'price_per_hour' => 'numeric'
        ]);

        $facility = Facility::findOrFail($id);
        $facility->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Data lapangan berhasil diubah!',
            'data' => $facility
        ]);
    }

    // DELETE: Menghapus data lapangan
    public function destroy($id)
    {
        $facility = Facility::findOrFail($id);
        $facility->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Fasilitas lapangan berhasil dihapus!'
        ]);
    }
}