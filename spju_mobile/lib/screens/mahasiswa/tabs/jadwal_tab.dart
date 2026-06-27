import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../providers/auth_provider.dart';
import '../../../providers/jadwal_provider.dart';
import '../jadwal_detail_screen.dart';

class MahasiswaJadwalTab extends StatefulWidget {
  const MahasiswaJadwalTab({super.key});

  @override
  State<MahasiswaJadwalTab> createState() => _MahasiswaJadwalTabState();
}

class _MahasiswaJadwalTabState extends State<MahasiswaJadwalTab> {
  bool _showSemua = false;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      _loadJadwal();
    });
  }

  void _loadJadwal() {
    final authProvider = Provider.of<AuthProvider>(context, listen: false);
    final token = authProvider.token ?? '';
    if (token.isNotEmpty) {
      Provider.of<JadwalProvider>(context, listen: false)
          .fetchMahasiswaJadwal(token, semua: _showSemua);
    }
  }

  @override
  Widget build(BuildContext context) {
    final authProvider = Provider.of<AuthProvider>(context);
    final token = authProvider.token ?? '';
    final jadwalProvider = Provider.of<JadwalProvider>(context);

    return Column(
      children: [
        // Toggle Button Bar
        Padding(
          padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 12.0),
          child: Row(
            children: [
              Expanded(
                child: SegmentedButton<bool>(
                  segments: const <ButtonSegment<bool>>[
                    ButtonSegment<bool>(
                      value: false,
                      label: Text('Mendatang'),
                      icon: Icon(Icons.upcoming),
                    ),
                    ButtonSegment<bool>(
                      value: true,
                      label: Text('Semua'),
                      icon: Icon(Icons.list),
                    ),
                  ],
                  selected: <bool>{_showSemua},
                  onSelectionChanged: (Set<bool> newSelection) {
                    setState(() {
                      _showSemua = newSelection.first;
                    });
                    _loadJadwal();
                  },
                  style: SegmentedButton.styleFrom(
                    selectedBackgroundColor: const Color(0xff1E3A5F),
                    selectedForegroundColor: Colors.white,
                  ),
                ),
              ),
            ],
          ),
        ),

        // List View
        Expanded(
          child: RefreshIndicator(
            onRefresh: () async {
              if (token.isNotEmpty) {
                await Provider.of<JadwalProvider>(context, listen: false)
                    .fetchMahasiswaJadwal(token, semua: _showSemua);
              }
            },
            child: _buildListContent(jadwalProvider),
          ),
        ),
      ],
    );
  }

  Widget _buildListContent(JadwalProvider provider) {
    if (provider.isLoading) {
      return const Center(
        child: CircularProgressIndicator(),
      );
    }

    if (provider.error != null) {
      return SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        child: Padding(
          padding: const EdgeInsets.all(24.0),
          child: Center(
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Text(
                  provider.error!,
                  style: const TextStyle(color: Colors.red),
                  textAlign: TextAlign.center,
                ),
                const SizedBox(height: 12),
                ElevatedButton.icon(
                  onPressed: _loadJadwal,
                  icon: const Icon(Icons.refresh),
                  label: const Text('Coba Lagi'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xff1E3A5F),
                    foregroundColor: Colors.white,
                  ),
                )
              ],
            ),
          ),
        ),
      );
    }

    if (provider.jadwalList.isEmpty) {
      return ListView(
        physics: const AlwaysScrollableScrollPhysics(),
        children: [
          Padding(
            padding: const EdgeInsets.symmetric(vertical: 64.0, horizontal: 24.0),
            child: Center(
              child: Text(
                _showSemua
                    ? 'Tidak ada riwayat jadwal ujian'
                    : 'Tidak ada jadwal ujian mendatang',
                style: const TextStyle(color: Colors.grey, fontStyle: FontStyle.italic),
                textAlign: TextAlign.center,
              ),
            ),
          ),
        ],
      );
    }

    return ListView.builder(
      physics: const AlwaysScrollableScrollPhysics(),
      padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 8.0),
      itemCount: provider.jadwalList.length,
      itemBuilder: (context, index) {
        final jadwal = provider.jadwalList[index];
        return Card(
          margin: const EdgeInsets.only(bottom: 12.0),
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
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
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
                      const Icon(Icons.calendar_month, size: 14, color: Colors.grey),
                      const SizedBox(width: 6),
                      Text(
                        jadwal.tanggalUjian,
                        style: const TextStyle(fontSize: 13, color: Colors.black87),
                      ),
                    ],
                  ),
                  const SizedBox(height: 6),
                  Row(
                    children: [
                      const Icon(Icons.access_time, size: 14, color: Colors.grey),
                      const SizedBox(width: 6),
                      Text(
                        '${jadwal.jamMulai} - ${jadwal.jamSelesai}',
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
      },
    );
  }
}
