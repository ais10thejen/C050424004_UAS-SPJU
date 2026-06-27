<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\ProgramStudi;
use App\Models\Kelas;
use App\Models\MataKuliah;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\JadwalUjian;
use App\Models\ReminderLog;
use App\Models\Notifikasi;
use Carbon\Carbon;

class CheckExamRemindersTest extends TestCase
{
    use RefreshDatabase;

    private $user;
    private $jurusan;
    private $prodi;
    private $kelas;
    private $mataKuliah;
    private $dosenPengampu;
    private $dosenPengawas;
    private $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();

        // Create standard pre-requisite records
        $this->user = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->jurusan = Jurusan::create([
            'nama_jurusan' => 'Teknologi Informasi',
            'kode_jurusan' => 'TI',
        ]);

        $this->prodi = ProgramStudi::create([
            'jurusan_id' => $this->jurusan->id,
            'nama_prodi' => 'Teknik Informatika',
            'kode_prodi' => 'TIF',
        ]);

        $this->kelas = Kelas::create([
            'prodi_id' => $this->prodi->id,
            'nama_kelas' => 'TIF-A',
            'angkatan' => 2024,
        ]);

        $this->mataKuliah = MataKuliah::create([
            'prodi_id' => $this->prodi->id,
            'kode_mk' => 'MK-101',
            'nama_mk' => 'Dasar Pemrograman',
            'sks' => 3,
        ]);

        $this->dosenPengampu = Dosen::create([
            'nidn' => '11111111',
            'nama' => 'Dosen Pengampu Satu',
            'email' => 'pengampu@test.com',
            'password' => 'password',
            'no_hp' => '08123456789',
        ]);

        $this->dosenPengawas = Dosen::create([
            'nidn' => '22222222',
            'nama' => 'Dosen Pengawas Satu',
            'email' => 'pengawas@test.com',
            'password' => 'password',
            'no_hp' => '08123456780',
        ]);

        $this->mahasiswa = Mahasiswa::create([
            'prodi_id' => $this->prodi->id,
            'kelas_id' => $this->kelas->id,
            'nim' => '2415101010',
            'nama' => 'Mahasiswa Test',
            'email' => 'mahasiswa@test.com',
            'password' => 'password',
            'no_hp' => '08123456781',
        ]);
    }

    /**
     * Test reminders are successfully sent for exams starting within 12 hours.
     */
    public function test_it_sends_reminders_for_upcoming_exams()
    {
        // 1. Create a schedule starting in 10 hours (within the 12 hours window)
        $targetTime = now()->addHours(10);
        $jadwal = JadwalUjian::create([
            'mata_kuliah_id' => $this->mataKuliah->id,
            'dosen_pengampu_id' => $this->dosenPengampu->id,
            'kelas_id' => $this->kelas->id,
            'prodi_id' => $this->prodi->id,
            'jurusan_id' => $this->jurusan->id,
            'tanggal_ujian' => $targetTime->format('Y-m-d'),
            'jam_mulai' => $targetTime->format('H:i:s'),
            'jam_selesai' => $targetTime->copy()->addHour()->format('H:i:s'),
            'ruangan' => 'Lab Komputer 1',
            'jenis_ujian' => 'UTS',
            'created_by' => $this->user->id,
        ]);

        // Attach supervisor and participant
        $jadwal->pengawas()->attach($this->dosenPengawas->id);
        $jadwal->peserta()->attach($this->mahasiswa->id);

        // 2. Execute the Artisan command
        $this->artisan('exam:check-reminders')
            ->assertExitCode(0);

        // 3. Verify reminder log was written
        $this->assertDatabaseHas('reminder_log', [
            'jadwal_ujian_id' => $jadwal->id,
        ]);

        // 4. Verify notifications are generated for Pengampu, Pengawas, and Peserta
        $this->assertDatabaseCount('notifikasi', 3);

        // Verify Pengampu notification content
        $this->assertDatabaseHas('notifikasi', [
            'notifiable_type' => Dosen::class,
            'notifiable_id' => $this->dosenPengampu->id,
            'jadwal_ujian_id' => $jadwal->id,
            'peran' => 'pengampu',
            'judul' => 'Pengingat Ujian Pengampu',
            'pesan' => "Anda mengampu ujian Dasar Pemrograman pada {$targetTime->format('d-m-Y')} pukul {$targetTime->format('H:i')} di ruang Lab Komputer 1.",
            'status' => 'terkirim',
        ]);

        // Verify Pengawas notification content
        $this->assertDatabaseHas('notifikasi', [
            'notifiable_type' => Dosen::class,
            'notifiable_id' => $this->dosenPengawas->id,
            'jadwal_ujian_id' => $jadwal->id,
            'peran' => 'pengawas',
            'judul' => 'Pengingat Ujian Pengawas',
            'pesan' => "Anda bertugas mengawas ujian Dasar Pemrograman pada {$targetTime->format('d-m-Y')} pukul {$targetTime->format('H:i')} di ruang Lab Komputer 1.",
            'status' => 'terkirim',
        ]);

        // Verify Peserta notification content
        $this->assertDatabaseHas('notifikasi', [
            'notifiable_type' => Mahasiswa::class,
            'notifiable_id' => $this->mahasiswa->id,
            'jadwal_ujian_id' => $jadwal->id,
            'peran' => 'peserta',
            'judul' => 'Pengingat Ujian',
            'pesan' => "Kamu memiliki ujian Dasar Pemrograman pada {$targetTime->format('d-m-Y')} pukul {$targetTime->format('H:i')} di ruang Lab Komputer 1.",
            'status' => 'terkirim',
        ]);
    }

    /**
     * Test that running the command multiple times is fully idempotent.
     */
    public function test_it_does_not_send_duplicate_reminders_on_subsequent_runs()
    {
        $targetTime = now()->addHours(5);
        $jadwal = JadwalUjian::create([
            'mata_kuliah_id' => $this->mataKuliah->id,
            'dosen_pengampu_id' => $this->dosenPengampu->id,
            'kelas_id' => $this->kelas->id,
            'prodi_id' => $this->prodi->id,
            'jurusan_id' => $this->jurusan->id,
            'tanggal_ujian' => $targetTime->format('Y-m-d'),
            'jam_mulai' => $targetTime->format('H:i:s'),
            'jam_selesai' => $targetTime->copy()->addHour()->format('H:i:s'),
            'ruangan' => 'Lab Komputer 1',
            'jenis_ujian' => 'UAS',
            'created_by' => $this->user->id,
        ]);

        $jadwal->pengawas()->attach($this->dosenPengawas->id);
        $jadwal->peserta()->attach($this->mahasiswa->id);

        // Run first time
        $this->artisan('exam:check-reminders')->assertExitCode(0);
        $this->assertDatabaseCount('reminder_log', 1);
        $this->assertDatabaseCount('notifikasi', 3);

        // Run second time
        $this->artisan('exam:check-reminders')->assertExitCode(0);
        $this->assertDatabaseCount('reminder_log', 1); // remains 1
        $this->assertDatabaseCount('notifikasi', 3);  // remains 3
    }

    /**
     * Test that exams outside the configured 12-hour threshold are not processed.
     */
    public function test_it_ignores_exams_outside_the_time_window()
    {
        // Create an exam starting in 15 hours (outside 12 hour window)
        $targetTime = now()->addHours(15);
        $jadwal = JadwalUjian::create([
            'mata_kuliah_id' => $this->mataKuliah->id,
            'dosen_pengampu_id' => $this->dosenPengampu->id,
            'kelas_id' => $this->kelas->id,
            'prodi_id' => $this->prodi->id,
            'jurusan_id' => $this->jurusan->id,
            'tanggal_ujian' => $targetTime->format('Y-m-d'),
            'jam_mulai' => $targetTime->format('H:i:s'),
            'jam_selesai' => $targetTime->copy()->addHour()->format('H:i:s'),
            'ruangan' => 'Lab Komputer 1',
            'jenis_ujian' => 'UAS',
            'created_by' => $this->user->id,
        ]);

        $jadwal->pengawas()->attach($this->dosenPengawas->id);
        $jadwal->peserta()->attach($this->mahasiswa->id);

        // Run check-reminders
        $this->artisan('exam:check-reminders')->assertExitCode(0);

        // Assert no reminders are sent or logged
        $this->assertDatabaseCount('reminder_log', 0);
        $this->assertDatabaseCount('notifikasi', 0);
    }
}
