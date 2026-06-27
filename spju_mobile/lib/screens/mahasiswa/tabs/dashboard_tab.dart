import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../providers/auth_provider.dart';
import '../../../providers/jadwal_provider.dart';
import '../../../providers/notifikasi_provider.dart';
import '../notifikasi_screen.dart';
import '../jadwal_detail_screen.dart';

class MahasiswaDashboardTab extends StatelessWidget {
  const MahasiswaDashboardTab({super.key});

  @override
  Widget build(BuildContext context) {
    final authProvider = Provider.of<AuthProvider>(context);
    final user = authProvider.user;

    final token = authProvider.token ?? '';

    return RefreshIndicator(
      onRefresh: () async {
        if (token.isNotEmpty) {
          final jadwalProvider = Provider.of<JadwalProvider>(context, listen: false);
          final notifikasiProvider = Provider.of<NotifikasiProvider>(context, listen: false);
          await jadwalProvider.fetchMahasiswaJadwal(token);
          await notifikasiProvider.fetchMahasiswaNotifikasi(token);
          await notifikasiProvider.fetchMahasiswaUnreadCount(token);
        }
      },
      child: ListView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.all(16.0),
        children: [
          // Greeting Section
          _buildGreetingSection(user?.nama ?? 'Mahasiswa'),
          const SizedBox(height: 24),

          // Jadwal Ujian Mendatang Section
          _buildJadwalSection(context, token),
          const SizedBox(height: 24),

          // Notifikasi Terbaru Section
          _buildNotifikasiSection(context, token),
        ],
      ),
    );
  }

  Widget _buildGreetingSection(String name) {
    return Container(
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [Color(0xff1E3A5F), Color(0xff2A4D7C)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.1),
            blurRadius: 8,
            offset: const Offset(0, 4),
          )
        ],
      ),
      padding: const EdgeInsets.all(20.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Selamat Datang kembali,',
            style: TextStyle(color: Colors.white70, fontSize: 14),
          ),
          const SizedBox(height: 4),
          Text(
            'Halo, $name!',
            style: const TextStyle(
              color: Colors.white,
              fontSize: 22,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 8),
          const Text(
            'Tetap pantau jadwal ujian dan jangan lewatkan persiapan belajar Anda.',
            style: TextStyle(color: Colors.white60, fontSize: 12),
          ),
        ],
      ),
    );
  }

  Widget _buildJadwalSection(BuildContext context, String token) {
    final jadwalProvider = Provider.of<JadwalProvider>(context);

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            const Text(
              'Jadwal Ujian Mendatang',
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
                color: Color(0xff1E3A5F),
              ),
            ),
            Icon(Icons.calendar_today, size: 18, color: Colors.grey[600]),
          ],
        ),
        const SizedBox(height: 12),
        if (jadwalProvider.isLoading)
          const Center(
            child: Padding(
              padding: EdgeInsets.symmetric(vertical: 24.0),
              child: CircularProgressIndicator(),
            ),
          )
        else if (jadwalProvider.error != null)
          _buildErrorWidget(jadwalProvider.error!, () {
            if (token.isNotEmpty) {
              jadwalProvider.fetchMahasiswaJadwal(token);
            }
          })
        else
          _buildJadwalList(context, jadwalProvider),
      ],
    );
  }

  Widget _buildJadwalList(BuildContext context, JadwalProvider provider) {
    final today = DateTime.now();
    final todayStart = DateTime(today.year, today.month, today.day);

    // Filter: tanggal_ujian >= hari ini
    final upcomingList = provider.jadwalList.where((j) {
      try {
        final examDate = DateTime.parse(j.tanggalUjian);
        final examDay = DateTime(examDate.year, examDate.month, examDate.day);
        return examDay.isAtSameMomentAs(todayStart) || examDay.isAfter(todayStart);
      } catch (_) {
        return false;
      }
    }).toList();

    if (upcomingList.isEmpty) {
      return Container(
        width: double.infinity,
        padding: const EdgeInsets.symmetric(vertical: 32, horizontal: 16),
        decoration: BoxDecoration(
          color: Colors.grey[100],
          borderRadius: BorderRadius.circular(12),
        ),
        child: const Center(
          child: Text(
            'Tidak ada jadwal ujian mendatang',
            style: TextStyle(color: Colors.grey, fontStyle: FontStyle.italic),
          ),
        ),
      );
    }

    // Show maximum of 3 items
    final displayList = upcomingList.take(3).toList();

    return Column(
      children: displayList.map((jadwal) {
        return Card(
          margin: const EdgeInsets.only(bottom: 12),
          elevation: 2,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(12),
          ),
          child: InkWell(
            borderRadius: BorderRadius.circular(12),
            onTap: () {
              Navigator.push(
                context,
                MaterialPageRoute(
                  builder: (context) => MahasiswaDetailJadwalScreen(id: jadwal.id),
                ),
              );
            },
            child: Padding(
              padding: const EdgeInsets.all(16.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Expanded(
                        child: Text(
                          jadwal.namaMataKuliah,
                          style: const TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.bold,
                            color: Color(0xff1E3A5F),
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 8,
                          vertical: 4,
                        ),
                        decoration: BoxDecoration(
                          color: const Color(0xff1E3A5F).withValues(alpha: 0.1),
                          borderRadius: BorderRadius.circular(6),
                        ),
                        child: Text(
                          jadwal.jenisUjian.toUpperCase(),
                          style: const TextStyle(
                            fontSize: 10,
                            fontWeight: FontWeight.bold,
                            color: Color(0xff1E3A5F),
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      const Icon(Icons.access_time, size: 14, color: Colors.grey),
                      const SizedBox(width: 6),
                      Text(
                        '${jadwal.tanggalUjian} | ${jadwal.jamMulai} - ${jadwal.jamSelesai}',
                        style: const TextStyle(fontSize: 13, color: Colors.black87),
                      ),
                    ],
                  ),
                  const SizedBox(height: 6),
                  Row(
                    children: [
                      const Icon(Icons.room_outlined, size: 14, color: Colors.grey),
                      const SizedBox(width: 6),
                      Text(
                        'Ruangan: ${jadwal.ruangan}',
                        style: const TextStyle(fontSize: 13, color: Colors.black87),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ),
        );
      }).toList(),
    );
  }

  Widget _buildNotifikasiSection(BuildContext context, String token) {
    final notifikasiProvider = Provider.of<NotifikasiProvider>(context);

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            const Text(
              'Notifikasi Terbaru',
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
                color: Color(0xff1E3A5F),
              ),
            ),
            TextButton(
              onPressed: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(
                    builder: (context) => const MahasiswaNotifikasiScreen(),
                  ),
                );
              },
              child: const Text('Lihat Semua'),
            ),
          ],
        ),
        const SizedBox(height: 8),
        if (notifikasiProvider.isLoading)
          const Center(
            child: Padding(
              padding: EdgeInsets.symmetric(vertical: 16.0),
              child: CircularProgressIndicator(),
            ),
          )
        else
          _buildNotifikasiList(context, notifikasiProvider, token),
      ],
    );
  }

  Widget _buildNotifikasiList(
    BuildContext context,
    NotifikasiProvider provider,
    String token,
  ) {
    if (provider.notifList.isEmpty) {
      return Container(
        width: double.infinity,
        padding: const EdgeInsets.symmetric(vertical: 24, horizontal: 16),
        decoration: BoxDecoration(
          color: Colors.grey[100],
          borderRadius: BorderRadius.circular(12),
        ),
        child: const Center(
          child: Text(
            'Belum ada notifikasi',
            style: TextStyle(color: Colors.grey, fontStyle: FontStyle.italic),
          ),
        ),
      );
    }

    // Show maximum of 2 items
    final displayList = provider.notifList.take(2).toList();

    return Column(
      children: displayList.map((notif) {
        return Card(
          margin: const EdgeInsets.only(bottom: 10),
          elevation: 1,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(12),
            side: BorderSide(
              color: notif.sudahDibaca ? Colors.transparent : const Color(0xff1E3A5F).withValues(alpha: 0.2),
              width: 1,
            ),
          ),
          child: ListTile(
            contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            leading: CircleAvatar(
              backgroundColor: notif.sudahDibaca
                  ? Colors.grey[200]
                  : const Color(0xff1E3A5F).withValues(alpha: 0.1),
              child: Icon(
                notif.sudahDibaca ? Icons.notifications_none : Icons.notifications_active,
                color: notif.sudahDibaca ? Colors.grey : const Color(0xff1E3A5F),
              ),
            ),
            title: Text(
              notif.judul,
              style: TextStyle(
                fontWeight: notif.sudahDibaca ? FontWeight.normal : FontWeight.bold,
                fontSize: 14,
              ),
            ),
            subtitle: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const SizedBox(height: 4),
                Text(
                  notif.pesan,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(fontSize: 12),
                ),
              ],
            ),
            onTap: () {
              if (token.isNotEmpty) {
                provider.markRead(token, notif.id);
              }
              // Show notification detail in dialog
              _showNotificationDetail(context, notif);
            },
          ),
        );
      }).toList(),
    );
  }

  void _showNotificationDetail(BuildContext context, dynamic notif) {
    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: Text(notif.judul),
          content: Text(notif.pesan),
          actions: [
            TextButton(
              onPressed: () => Navigator.pop(context),
              child: const Text('Tutup'),
            ),
          ],
        );
      },
    );
  }

  Widget _buildErrorWidget(String errorMessage, VoidCallback onRetry) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.red[50],
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: Colors.red[200]!),
      ),
      child: Column(
        children: [
          Text(
            errorMessage,
            style: const TextStyle(color: Colors.red),
            textAlign: TextAlign.center,
          ),
          const SizedBox(height: 12),
          ElevatedButton.icon(
            onPressed: onRetry,
            icon: const Icon(Icons.refresh, size: 16),
            label: const Text('Coba Lagi'),
            style: ElevatedButton.styleFrom(
              backgroundColor: const Color(0xff1E3A5F),
              foregroundColor: Colors.white,
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(8),
              ),
            ),
          )
        ],
      ),
    );
  }
}
