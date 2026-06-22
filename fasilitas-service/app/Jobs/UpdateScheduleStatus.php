<?php

namespace App\Jobs;

use App\Models\Schedule; // Pastikan ini sesuai dengan nama Model jadwalmu
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateScheduleStatus implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;

    // Menangkap pesan dari RabbitMQ
    public function __construct($data)
    {
        $this->data = $data;
    }

    // Mengeksekusi perubahan status di database PostgreSQL
    public function handle(): void
    {
        // Ubah string JSON menjadi array (jika layanan booking mengirim raw JSON)
        $payload = is_string($this->data) ? json_decode($this->data, true) : $this->data;

        // Cari jadwal berdasarkan schedule_id yang dikirim
        if (isset($payload['schedule_id'])) {
            $schedule = Schedule::find($payload['schedule_id']);

            if ($schedule) {
                // Ubah status menjadi status yang dikirim (misal: 'booked')
                $schedule->status = $payload['status'] ?? 'booked';
                $schedule->save();
            }
        }
    }
}