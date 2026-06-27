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
use App\Models\Notifikasi;
use Carbon\Carbon;

class MobileApiTest extends TestCase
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

    public function test_login_student_via_nim()
    {
        $response = $this->postJson('/api/auth/login', [
            'identifier' => '2415101010',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'role' => 'mahasiswa',
                    'user' => [
                        'nim' => '2415101010',
                        'nama' => 'Mahasiswa Test',
                    ]
                ]
            ]);

        $this->assertNotEmpty($response->json('data.token'));
    }

    public function test_login_student_via_email()
    {
        $response = $this->postJson('/api/auth/login', [
            'identifier' => 'mahasiswa@test.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'role' => 'mahasiswa'
                ]
            ]);
    }

    public function test_login_lecturer_via_nidn()
    {
        $response = $this->postJson('/api/auth/login', [
            'identifier' => '11111111',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'role' => 'dosen',
                    'user' => [
                        'nidn' => '11111111',
                        'nama' => 'Dosen Pengampu Satu',
                    ]
                ]
            ]);
    }

    public function test_login_invalid_credentials()
    {
        $response = $this->postJson('/api/auth/login', [
            'identifier' => '2415101010',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Invalid credentials.'
            ]);
    }

    public function test_unauthenticated_request_blocked()
    {
        $this->getJson('/api/mahasiswa/profil')->assertStatus(401);
    }

    public function test_dosen_blocked_from_mahasiswa_endpoints()
    {
        $dosenToken = $this->dosenPengampu->createToken('test')->plainTextToken;
        $this->getJson('/api/mahasiswa/profil', [
            'Authorization' => "Bearer {$dosenToken}"
        ])->assertStatus(403);
    }

    public function test_mahasiswa_blocked_from_dosen_endpoints()
    {
        $mhsToken = $this->mahasiswa->createToken('test')->plainTextToken;
        $this->getJson('/api/dosen/profil', [
            'Authorization' => "Bearer {$mhsToken}"
        ])->assertStatus(403);
    }

    public function test_mahasiswa_profile()
    {
        $token = $this->mahasiswa->createToken('test')->plainTextToken;
        $this->getJson('/api/mahasiswa/profil', ['Authorization' => "Bearer {$token}"])
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'nim' => '2415101010',
                    'nama' => 'Mahasiswa Test',
                    'prodi' => ['nama_prodi' => 'Teknik Informatika'],
                    'kelas' => ['nama_kelas' => 'TIF-A'],
                    'jurusan' => ['nama_jurusan' => 'Teknologi Informasi']
                ]
            ]);
    }

    public function test_mahasiswa_upcoming_schedules()
    {
        $token = $this->mahasiswa->createToken('test')->plainTextToken;
        $upcomingTime = now()->addDays(5);

        $jadwalUpcoming = JadwalUjian::create([
            'mata_kuliah_id' => $this->mataKuliah->id,
            'dosen_pengampu_id' => $this->dosenPengampu->id,
            'kelas_id' => $this->kelas->id,
            'prodi_id' => $this->prodi->id,
            'jurusan_id' => $this->jurusan->id,
            'tanggal_ujian' => $upcomingTime->format('Y-m-d'),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'ruangan' => 'R-201',
            'jenis_ujian' => 'UTS',
            'created_by' => $this->user->id,
        ]);
        $jadwalUpcoming->peserta()->attach($this->mahasiswa->id);

        $response = $this->getJson('/api/mahasiswa/jadwal-ujian', ['Authorization' => "Bearer {$token}"]);
        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
    }

    public function test_mahasiswa_all_schedules()
    {
        $token = $this->mahasiswa->createToken('test')->plainTextToken;
        $pastTime = now()->subDays(5);

        $jadwalPast = JadwalUjian::create([
            'mata_kuliah_id' => $this->mataKuliah->id,
            'dosen_pengampu_id' => $this->dosenPengampu->id,
            'kelas_id' => $this->kelas->id,
            'prodi_id' => $this->prodi->id,
            'jurusan_id' => $this->jurusan->id,
            'tanggal_ujian' => $pastTime->format('Y-m-d'),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'ruangan' => 'R-201',
            'jenis_ujian' => 'UTS',
            'created_by' => $this->user->id,
        ]);
        $jadwalPast->peserta()->attach($this->mahasiswa->id);

        // Without "semua=1", it should return 0 (since it is in the past)
        $response1 = $this->getJson('/api/mahasiswa/jadwal-ujian', ['Authorization' => "Bearer {$token}"]);
        $response1->assertStatus(200);
        $this->assertCount(0, $response1->json('data'));

        // With "semua=1", it should return 1
        $response2 = $this->getJson('/api/mahasiswa/jadwal-ujian?semua=1', ['Authorization' => "Bearer {$token}"]);
        $response2->assertStatus(200);
        $this->assertCount(1, $response2->json('data'));
    }

    public function test_mahasiswa_detail_schedule_success()
    {
        $token = $this->mahasiswa->createToken('test')->plainTextToken;
        $targetTime = now()->addDays(2);

        $jadwal = JadwalUjian::create([
            'mata_kuliah_id' => $this->mataKuliah->id,
            'dosen_pengampu_id' => $this->dosenPengampu->id,
            'kelas_id' => $this->kelas->id,
            'prodi_id' => $this->prodi->id,
            'jurusan_id' => $this->jurusan->id,
            'tanggal_ujian' => $targetTime->format('Y-m-d'),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'ruangan' => 'R-201',
            'jenis_ujian' => 'UTS',
            'created_by' => $this->user->id,
        ]);
        $jadwal->peserta()->attach($this->mahasiswa->id);

        $this->getJson("/api/mahasiswa/jadwal-ujian/{$jadwal->id}", ['Authorization' => "Bearer {$token}"])
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $jadwal->id,
                    'ruangan' => 'R-201',
                ]
            ]);
    }

    public function test_mahasiswa_detail_schedule_denied()
    {
        $targetTime = now()->addDays(2);
        $jadwal = JadwalUjian::create([
            'mata_kuliah_id' => $this->mataKuliah->id,
            'dosen_pengampu_id' => $this->dosenPengampu->id,
            'kelas_id' => $this->kelas->id,
            'prodi_id' => $this->prodi->id,
            'jurusan_id' => $this->jurusan->id,
            'tanggal_ujian' => $targetTime->format('Y-m-d'),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'ruangan' => 'R-201',
            'jenis_ujian' => 'UTS',
            'created_by' => $this->user->id,
        ]);

        // Create other student
        $otherMhs = Mahasiswa::create([
            'prodi_id' => $this->prodi->id,
            'kelas_id' => $this->kelas->id,
            'nim' => '2415101019',
            'nama' => 'Other Mahasiswa',
            'email' => 'other@test.com',
            'password' => 'password',
            'no_hp' => '08123456782',
        ]);
        $otherToken = $otherMhs->createToken('test')->plainTextToken;

        // Try to access, should be 404 since they are not enrolled
        $this->getJson("/api/mahasiswa/jadwal-ujian/{$jadwal->id}", [
            'Authorization' => "Bearer {$otherToken}"
        ])->assertStatus(404);
    }

    public function test_mahasiswa_notifications_flow()
    {
        $token = $this->mahasiswa->createToken('test')->plainTextToken;
        $authHeaders = ['Authorization' => "Bearer {$token}"];

        $jadwal = JadwalUjian::create([
            'mata_kuliah_id' => $this->mataKuliah->id,
            'dosen_pengampu_id' => $this->dosenPengampu->id,
            'kelas_id' => $this->kelas->id,
            'prodi_id' => $this->prodi->id,
            'jurusan_id' => $this->jurusan->id,
            'tanggal_ujian' => now()->addDays(2)->format('Y-m-d'),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'ruangan' => 'R-201',
            'jenis_ujian' => 'UTS',
            'created_by' => $this->user->id,
        ]);

        $notif = Notifikasi::create([
            'notifiable_type' => Mahasiswa::class,
            'notifiable_id' => $this->mahasiswa->id,
            'jadwal_ujian_id' => $jadwal->id,
            'peran' => 'peserta',
            'judul' => 'Tes Notif',
            'pesan' => 'Deskripsi tes notif',
            'status' => 'terkirim',
            'sent_at' => now(),
        ]);

        // unread-count
        $this->getJson('/api/mahasiswa/notifikasi/unread-count', $authHeaders)
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => ['count' => 1]
            ]);

        // list notifications
        $this->getJson('/api/mahasiswa/notifikasi', $authHeaders)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // mark as read
        $this->patchJson("/api/mahasiswa/notifikasi/{$notif->id}/read", [], $authHeaders)
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'status' => 'dibaca'
                ]
            ]);

        // unread count should be 0
        $this->getJson('/api/mahasiswa/notifikasi/unread-count', $authHeaders)
            ->assertStatus(200)
            ->assertJson([
                'data' => ['count' => 0]
            ]);
    }

    public function test_dosen_profile()
    {
        $token = $this->dosenPengampu->createToken('test')->plainTextToken;
        $this->getJson('/api/dosen/profil', ['Authorization' => "Bearer {$token}"])
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'nidn' => '11111111',
                    'nama' => 'Dosen Pengampu Satu',
                ]
            ]);
    }

    public function test_dosen_teaching_schedules()
    {
        $token = $this->dosenPengampu->createToken('test')->plainTextToken;
        $targetTime = now()->addDays(2);

        $jadwal = JadwalUjian::create([
            'mata_kuliah_id' => $this->mataKuliah->id,
            'dosen_pengampu_id' => $this->dosenPengampu->id,
            'kelas_id' => $this->kelas->id,
            'prodi_id' => $this->prodi->id,
            'jurusan_id' => $this->jurusan->id,
            'tanggal_ujian' => $targetTime->format('Y-m-d'),
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
            'ruangan' => 'R-305',
            'jenis_ujian' => 'UAS',
            'created_by' => $this->user->id,
        ]);

        $this->getJson('/api/dosen/jadwal-mengajar', ['Authorization' => "Bearer {$token}"])
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJson([
                'data' => [
                    [
                        'id' => $jadwal->id,
                        'ruangan' => 'R-305',
                    ]
                ]
            ]);
    }

    public function test_dosen_supervising_schedules()
    {
        $pengawasToken = $this->dosenPengawas->createToken('test')->plainTextToken;
        $targetTime = now()->addDays(2);

        $jadwal = JadwalUjian::create([
            'mata_kuliah_id' => $this->mataKuliah->id,
            'dosen_pengampu_id' => $this->dosenPengampu->id,
            'kelas_id' => $this->kelas->id,
            'prodi_id' => $this->prodi->id,
            'jurusan_id' => $this->jurusan->id,
            'tanggal_ujian' => $targetTime->format('Y-m-d'),
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
            'ruangan' => 'R-305',
            'jenis_ujian' => 'UAS',
            'created_by' => $this->user->id,
        ]);
        $jadwal->pengawas()->attach($this->dosenPengawas->id);

        $this->getJson('/api/dosen/jadwal-mengawas', ['Authorization' => "Bearer {$pengawasToken}"])
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJson([
                'data' => [
                    [
                        'id' => $jadwal->id,
                        'ruangan' => 'R-305',
                    ]
                ]
            ]);
    }

    public function test_dosen_detail_schedule()
    {
        $token = $this->dosenPengampu->createToken('test')->plainTextToken;
        $targetTime = now()->addDays(2);

        $jadwal = JadwalUjian::create([
            'mata_kuliah_id' => $this->mataKuliah->id,
            'dosen_pengampu_id' => $this->dosenPengampu->id,
            'kelas_id' => $this->kelas->id,
            'prodi_id' => $this->prodi->id,
            'jurusan_id' => $this->jurusan->id,
            'tanggal_ujian' => $targetTime->format('Y-m-d'),
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
            'ruangan' => 'R-305',
            'jenis_ujian' => 'UAS',
            'created_by' => $this->user->id,
        ]);

        $this->getJson("/api/dosen/jadwal/{$jadwal->id}", ['Authorization' => "Bearer {$token}"])
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $jadwal->id,
                    'ruangan' => 'R-305'
                ]
            ]);
    }
}
