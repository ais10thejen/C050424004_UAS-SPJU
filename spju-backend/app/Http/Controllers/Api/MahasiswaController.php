<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MahasiswaController extends Controller
{
    /**
     * Get authenticated student profile.
     */
    public function profil(Request $request)
    {
        $user = $request->user();

        // Load relations for prodi, kelas, and jurusan
        $user->load(['programStudi.jurusan', 'kelas']);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'nim' => $user->nim,
                'nama' => $user->nama,
                'email' => $user->email,
                'no_hp' => $user->no_hp,
                'prodi' => [
                    'nama_prodi' => $user->programStudi->nama_prodi ?? null,
                ],
                'kelas' => [
                    'nama_kelas' => $user->kelas->nama_kelas ?? null,
                ],
                'jurusan' => [
                    'nama_jurusan' => $user->programStudi->jurusan->nama_jurusan ?? null,
                ]
            ],
            'message' => 'Profile retrieved successfully.'
        ]);
    }

    /**
     * Get registered exam schedules.
     */
    public function jadwalUjian(Request $request)
    {
        $user = $request->user();
        $semua = $request->query('semua') == '1';

        $query = $user->jadwalUjian()
            ->with(['mataKuliah', 'dosenPengampu', 'pengawas']);

        if (!$semua) {
            $query->where('tanggal_ujian', '>=', Carbon::today()->toDateString());
        }

        $jadwals = $query->orderBy('tanggal_ujian', 'asc')->get();

        $formatted = $jadwals->map(function ($j) {
            return [
                'id' => $j->id,
                'mata_kuliah' => [
                    'nama_mk' => $j->mataKuliah->nama_mk ?? null,
                ],
                'dosen_pengampu' => [
                    'nama' => $j->dosenPengampu->nama ?? null,
                ],
                'pengawas' => $j->pengawas->map(function ($p) {
                    return [
                        'nama' => $p->nama,
                    ];
                }),
                'tanggal_ujian' => $j->tanggal_ujian,
                'jam_mulai' => $j->jam_mulai,
                'jam_selesai' => $j->jam_selesai,
                'ruangan' => $j->ruangan,
                'jenis_ujian' => $j->jenis_ujian,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $formatted,
            'message' => 'Exam schedules retrieved successfully.'
        ]);
    }

    /**
     * Get details of a single exam schedule.
     */
    public function detailJadwal(Request $request, $id)
    {
        $user = $request->user();

        $jadwal = $user->jadwalUjian()
            ->with(['mataKuliah', 'dosenPengampu', 'pengawas', 'kelas', 'programStudi.jurusan'])
            ->find($id);

        if (!$jadwal) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'Exam schedule not found or access denied.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $jadwal->id,
                'mata_kuliah' => [
                    'kode_mk' => $jadwal->mataKuliah->kode_mk ?? null,
                    'nama_mk' => $jadwal->mataKuliah->nama_mk ?? null,
                    'sks' => $jadwal->mataKuliah->sks ?? null,
                ],
                'dosen_pengampu' => [
                    'nama' => $jadwal->dosenPengampu->nama ?? null,
                    'email' => $jadwal->dosenPengampu->email ?? null,
                ],
                'pengawas' => $jadwal->pengawas->map(function ($p) {
                    return [
                        'nama' => $p->nama,
                        'email' => $p->email,
                    ];
                }),
                'kelas' => [
                    'nama_kelas' => $jadwal->kelas->nama_kelas ?? null,
                ],
                'prodi' => [
                    'nama_prodi' => $jadwal->programStudi->nama_prodi ?? null,
                ],
                'jurusan' => [
                    'nama_jurusan' => $jadwal->programStudi->jurusan->nama_jurusan ?? null,
                ],
                'tanggal_ujian' => $jadwal->tanggal_ujian,
                'jam_mulai' => $jadwal->jam_mulai,
                'jam_selesai' => $jadwal->jam_selesai,
                'ruangan' => $jadwal->ruangan,
                'jenis_ujian' => $jadwal->jenis_ujian,
            ],
            'message' => 'Exam schedule details retrieved successfully.'
        ]);
    }

    /**
     * Get student notifications.
     */
    public function notifikasi(Request $request)
    {
        $user = $request->user();

        $notifications = $user->notifikasi()
            ->with('jadwalUjian')
            ->orderBy('created_at', 'desc')
            ->get();

        $formatted = $notifications->map(function ($n) {
            return [
                'id' => $n->id,
                'judul' => $n->judul,
                'pesan' => $n->pesan,
                'status' => $n->status,
                'sent_at' => $n->sent_at ? $n->sent_at->toIso8601String() : null,
                'read_at' => $n->read_at ? $n->read_at->toIso8601String() : null,
                'jadwal_ujian' => $n->jadwalUjian ? [
                    'id' => $n->jadwalUjian->id,
                    'tanggal_ujian' => $n->jadwalUjian->tanggal_ujian,
                    'jam_mulai' => $n->jadwalUjian->jam_mulai,
                ] : null,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $formatted,
            'message' => 'Notifications retrieved successfully.'
        ]);
    }

    /**
     * Mark a notification as read.
     */
    public function readNotifikasi(Request $request, $id)
    {
        $user = $request->user();

        $notification = $user->notifikasi()->find($id);

        if (!$notification) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'Notification not found or access denied.'
            ], 404);
        }

        $notification->update([
            'status' => 'dibaca',
            'read_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $notification->id,
                'status' => $notification->status,
                'read_at' => $notification->read_at->toIso8601String(),
            ],
            'message' => 'Notification marked as read.'
        ]);
    }

    /**
     * Get unread notifications count.
     */
    public function unreadCount(Request $request)
    {
        $user = $request->user();

        $count = $user->notifikasi()->where('status', 'terkirim')->count();

        return response()->json([
            'success' => true,
            'data' => [
                'count' => $count,
            ],
            'message' => 'Unread notifications count retrieved successfully.'
        ]);
    }
}
