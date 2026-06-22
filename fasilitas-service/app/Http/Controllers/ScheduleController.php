<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    // GET: Melihat jadwal di lapangan tertentu
    public function index($facility_id)
    {
        $facility = Facility::findOrFail($facility_id);
        $schedules = Schedule::where('facility_id', $facility->id)->get();

        return response()->json([
            'status' => 'success',
            'facility' => $facility->name,
            'data' => $schedules
        ]);
    }

    // POST: Menambahkan slot jadwal baru
    public function store(Request $request, $facility_id)
    {
        $request->validate([
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        $facility = Facility::findOrFail($facility_id);

        $schedule = Schedule::create([
            'facility_id' => $facility->id,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'available'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Jadwal berhasil ditambahkan!',
            'data' => $schedule
        ], 201);
    }

    // PATCH: Mengubah status jadwal (Akan dipanggil oleh Booking Service)
    public function updateStatus(Request $request, $schedule_id)
    {
        $request->validate([
            'status' => 'required|in:available,booked'
        ]);

        $schedule = Schedule::findOrFail($schedule_id);
        
        if ($schedule->status === 'booked' && $request->status === 'booked') {
            return response()->json([
                'status' => 'error',
                'message' => 'Jadwal ini sudah dipesan oleh orang lain.'
            ], 400);
        }

        $schedule->update([
            'status' => $request->status
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Status jadwal berhasil diperbarui menjadi ' . $request->status,
            'data' => $schedule
        ]);
    }
}