<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\JadwalUjian;
use App\Models\Notifikasi;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SendExamReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The ID of the exam schedule.
     *
     * @var int
     */
    public $jadwalUjianId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $jadwalUjianId)
    {
        $this->jadwalUjianId = $jadwalUjianId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // 1. Idempotency Check: abort if notifications have already been generated for this schedule
        $alreadyCreated = Notifikasi::where('jadwal_ujian_id', $this->jadwalUjianId)->exists();
        if ($alreadyCreated) {
            Log::warning("SendExamReminderJob: Notifications already created for exam schedule ID: {$this->jadwalUjianId}. Aborting to prevent duplicate dispatch.");
            return;
        }

        // 2. Fetch the JadwalUjian record with complete relationships
        $jadwal = JadwalUjian::with(['peserta', 'dosenPengampu', 'pengawas', 'mataKuliah'])->find($this->jadwalUjianId);

        if (!$jadwal) {
            Log::error("SendExamReminderJob: Exam schedule with ID {$this->jadwalUjianId} not found.");
            return;
        }

        // 3. Prepare placeholders
        $namaMk = $jadwal->mataKuliah->nama_mk ?? 'N/A';
        $tanggal = Carbon::parse($jadwal->tanggal_ujian)->format('d-m-Y');
        $jamMulai = Carbon::parse($jadwal->jam_mulai)->format('H:i');
        $ruangan = $jadwal->ruangan;

        $now = now();
        $notifications = [];

        // 4. Construct Dosen Pengampu Notification
        if ($jadwal->dosen_pengampu_id) {
            $notifications[] = [
                'notifiable_type' => Dosen::class,
                'notifiable_id' => $jadwal->dosen_pengampu_id,
                'jadwal_ujian_id' => $jadwal->id,
                'peran' => 'pengampu',
                'judul' => 'Pengingat Ujian Pengampu',
                'pesan' => "Anda mengampu ujian {$namaMk} pada {$tanggal} pukul {$jamMulai} di ruang {$ruangan}.",
                'status' => 'terkirim',
                'sent_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // 5. Construct Dosen Pengawas Notifications
        foreach ($jadwal->pengawas as $pengawas) {
            $notifications[] = [
                'notifiable_type' => Dosen::class,
                'notifiable_id' => $pengawas->id,
                'jadwal_ujian_id' => $jadwal->id,
                'peran' => 'pengawas',
                'judul' => 'Pengingat Ujian Pengawas',
                'pesan' => "Anda bertugas mengawas ujian {$namaMk} pada {$tanggal} pukul {$jamMulai} di ruang {$ruangan}.",
                'status' => 'terkirim',
                'sent_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // 6. Construct Mahasiswa Peserta Notifications
        foreach ($jadwal->peserta as $peserta) {
            $notifications[] = [
                'notifiable_type' => Mahasiswa::class,
                'notifiable_id' => $peserta->id,
                'jadwal_ujian_id' => $jadwal->id,
                'peran' => 'peserta',
                'judul' => 'Pengingat Ujian',
                'pesan' => "Kamu memiliki ujian {$namaMk} pada {$tanggal} pukul {$jamMulai} di ruang {$ruangan}.",
                'status' => 'terkirim',
                'sent_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // 7. Bulk insert inside database transaction to ensure atomicity
        if (!empty($notifications)) {
            DB::transaction(function () use ($notifications) {
                Notifikasi::insert($notifications);
            });
            Log::info("SendExamReminderJob: Bulk inserted " . count($notifications) . " notifications for exam ID {$this->jadwalUjianId}.");
        }
    }
}
