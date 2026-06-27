import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../providers/auth_provider.dart';
import '../../../providers/jadwal_provider.dart';
import '../../../providers/notifikasi_provider.dart';
import '../notifikasi_dosen_screen.dart';
import '../jadwal_detail_screen.dart';

class DosenDashboardTab extends StatelessWidget {
  const DosenDashboardTab({super.key});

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
          await jadwalProvider.fetchDosenJadwalMengajar(token);
          await jadwalProvider.fetchDosenJadwalMengawas(token);
          await notifikasiProvider.fetchDosenNotifikasi(token);
          await notifikasiProvider.fetchDosenUnreadCount(token);
        }
      },
      child: ListView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.all(16.0),
        children: [
          // Greeting Section
          _buildGreetingSection(user?.nama ?? 'Dosen'),
          const SizedBox(height: 24),

          // Jadwal Mengajar Section
          _buildMengajarSection(context, token),
          const SizedBox(height: 24),

          // Jadwal Mengawas Section
          _buildMengawasSection(context, token),
          const SizedBox(height: 24),

          // Notifikasi Section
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
            'Halo, Bapak/Ibu $name!',
            style: const TextStyle(
              color: Colors.white,
              fontSize: 22,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 8),
          const Text(
            'Kelola jadwal mengajar, pengawasan ujian, dan notifikasi Anda di sini.',
            style: TextStyle(color: Colors.white60, fontSize: 12),
          ),
        ],
      ),
    );
  }

  Widget _buildMengajarSection(BuildContext context, String token) {
    final jadwalProvider = Provider.of<JadwalProvider>(context);

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            const Text(
              'Jadwal Mengajar Mendatang',
              style: TextStyle(
                fontSize: 17,
                fontWeight: FontWeight.bold,
                color: Color(0xff1E3A5F),
              ),
            ),
            Icon(Icons.menu_book, size: 18, color: Colors.grey[600]),
          ],
        ),
        const SizedBox(height: 12),
        if (jadwalProvider.isLoading)
          const Center(child: CircularProgressIndicator())
        else if (jadwalProvider.error != null)
          _buildErrorWidget(jadwalProvider.error!, () {
            if (token.isNotEmpty) {
              jadwalProvider.fetchDosenJadwalMengajar(token);
            }
          })
        else
          _buildMengajarList(context, jadwalProvider),
      ],
    );
  }

  Widget _buildMengajarList(BuildContext context, JadwalProvider provider) {
    if (provider.jadwalMengajar.isEmpty) {
      return Container(
        width: double.infinity,
        padding: const EdgeInsets.all(20),
        decoration: BoxDecoration(
          color: Colors.grey[100],
          borderRadius: BorderRadius.circular(12),
        ),
        child: const Center(
          child: Text(
            'Tidak ada jadwal mengajar mendatang',
            style: TextStyle(color: Colors.grey, fontStyle: FontStyle.italic, fontSize: 13),
          ),
        ),
      );
    }

    final displayList = provider.jadwalMengajar.take(2).toList();

    return Column(
      children: displayList.map((jadwal) {
        return Card(
          margin: const EdgeInsets.only(bottom: 10),
          elevation: 2,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          child: InkWell(
            borderRadius: BorderRadius.circular(12),
            onTap: () {
              Navigator.push(
                context,
                MaterialPageRoute(
                  builder: (context) => DosenDetailJadwalScreen(id: jadwal.id),
                ),
              );
            },
            child: Padding(
              padding: const EdgeInsets.all(16.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    jadwal.namaMataKuliah,
                    style: const TextStyle(
                      fontSize: 15,
                      fontWeight: FontWeight.bold,
                      color: Color(0xff1E3A5F),
                    ),
                  ),
                  const SizedBox(height: 10),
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
                  const SizedBox(height: 4),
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

  Widget _buildMengawasSection(BuildContext context, String token) {
    final jadwalProvider = Provider.of<JadwalProvider>(context);

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            const Text(
              'Jadwal Mengawas Mendatang',
              style: TextStyle(
                fontSize: 17,
                fontWeight: FontWeight.bold,
                color: Color(0xff1E3A5F),
              ),
            ),
            Icon(Icons.remove_red_eye_outlined, size: 18, color: Colors.grey[600]),
          ],
        ),
        const SizedBox(height: 12),
        if (jadwalProvider.isLoading)
          const Center(child: CircularProgressIndicator())
        else if (jadwalProvider.error != null)
          _buildErrorWidget(jadwalProvider.error!, () {
            if (token.isNotEmpty) {
              jadwalProvider.fetchDosenJadwalMengawas(token);
            }
          })
        else
          _buildMengawasList(context, jadwalProvider),
      ],
    );
  }

  Widget _buildMengawasList(BuildContext context, JadwalProvider provider) {
    if (provider.jadwalMengawas.isEmpty) {
      return Container(
        width: double.infinity,
        padding: const EdgeInsets.all(20),
        decoration: BoxDecoration(
          color: Colors.grey[100],
          borderRadius: BorderRadius.circular(12),
        ),
        child: const Center(
          child: Text(
            'Tidak ada jadwal mengawas mendatang',
            style: TextStyle(color: Colors.grey, fontStyle: FontStyle.italic, fontSize: 13),
          ),
        ),
      );
    }

    final displayList = provider.jadwalMengawas.take(2).toList();

    return Column(
      children: displayList.map((jadwal) {
        return Card(
          margin: const EdgeInsets.only(bottom: 10),
          elevation: 2,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          child: InkWell(
            borderRadius: BorderRadius.circular(12),
            onTap: () {
              Navigator.push(
                context,
                MaterialPageRoute(
                  builder: (context) => DosenDetailJadwalScreen(id: jadwal.id),
                ),
              );
            },
            child: Padding(
              padding: const EdgeInsets.all(16.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    jadwal.namaMataKuliah,
                    style: const TextStyle(
                      fontSize: 15,
                      fontWeight: FontWeight.bold,
                      color: Color(0xff1E3A5F),
                    ),
                  ),
                  const SizedBox(height: 6),
                  Text(
                    'Dosen Pengampu: ${jadwal.namaDosenPengampu}',
                    style: const TextStyle(fontSize: 12, color: Colors.grey, fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 10),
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
                  const SizedBox(height: 4),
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
                fontSize: 17,
                fontWeight: FontWeight.bold,
                color: Color(0xff1E3A5F),
              ),
            ),
            TextButton(
              onPressed: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(
                    builder: (context) => const DosenNotifikasiScreen(),
                  ),
                );
              },
              child: const Text('Lihat Semua'),
            ),
          ],
        ),
        const SizedBox(height: 8),
        if (notifikasiProvider.isLoading)
          const Center(child: CircularProgressIndicator())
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
        padding: const EdgeInsets.all(20),
        decoration: BoxDecoration(
          color: Colors.grey[100],
          borderRadius: BorderRadius.circular(12),
        ),
        child: const Center(
          child: Text(
            'Belum ada notifikasi',
            style: TextStyle(color: Colors.grey, fontStyle: FontStyle.italic, fontSize: 13),
          ),
        ),
      );
    }

    final displayList = provider.notifList.take(2).toList();

    return Column(
      children: displayList.map((notif) {
        return Card(
          margin: const EdgeInsets.only(bottom: 8),
          elevation: 1,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(12),
            side: BorderSide(
              color: notif.sudahDibaca ? Colors.transparent : const Color(0xff1E3A5F).withValues(alpha: 0.2),
              width: 1,
            ),
          ),
          child: ListTile(
            contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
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
            subtitle: Text(
              notif.pesan,
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(fontSize: 12),
            ),
            onTap: () {
              if (token.isNotEmpty) {
                provider.markDosenRead(token, notif.id);
              }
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
            },
          ),
        );
      }).toList(),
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
          Text(errorMessage, style: const TextStyle(color: Colors.red), textAlign: TextAlign.center),
          const SizedBox(height: 12),
          ElevatedButton.icon(
            onPressed: onRetry,
            icon: const Icon(Icons.refresh, size: 16),
            label: const Text('Coba Lagi'),
            style: ElevatedButton.styleFrom(
              backgroundColor: const Color(0xff1E3A5F),
              foregroundColor: Colors.white,
            ),
          )
        ],
      ),
    );
  }
}
