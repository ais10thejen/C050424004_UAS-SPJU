import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../providers/auth_provider.dart';
import '../../core/services/exam_service.dart';
import '../../models/jadwal_ujian_model.dart';

class DosenDetailJadwalScreen extends StatefulWidget {
  final int id;

  const DosenDetailJadwalScreen({super.key, required this.id});

  @override
  State<DosenDetailJadwalScreen> createState() => _DosenDetailJadwalScreenState();
}

class _DosenDetailJadwalScreenState extends State<DosenDetailJadwalScreen> {
  final ExamService _examService = ExamService();
  JadwalUjianModel? _jadwal;
  bool _isLoading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _fetchDetail();
  }

  Future<void> _fetchDetail() async {
    final token = Provider.of<AuthProvider>(context, listen: false).token ?? '';
    if (token.isEmpty) return;

    setState(() {
      _isLoading = true;
      _error = null;
    });

    try {
      final detail = await _examService.getDosenJadwalDetail(token, widget.id);
      setState(() {
        _jadwal = detail;
      });
    } catch (e) {
      setState(() {
        _error = e.toString().replaceAll('Exception: ', '');
      });
    } finally {
      setState(() {
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Detail Jadwal Ujian'),
        backgroundColor: const Color(0xff1E3A5F),
        foregroundColor: Colors.white,
      ),
      body: _buildBody(),
    );
  }

  Widget _buildBody() {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }

    if (_error != null) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, color: Colors.red, size: 64),
              const SizedBox(height: 16),
              Text(
                _error!,
                style: const TextStyle(color: Colors.red, fontSize: 16),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 16),
              ElevatedButton.icon(
                onPressed: _fetchDetail,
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
      );
    }

    if (_jadwal == null) {
      return const Center(
        child: Text(
          'Jadwal tidak ditemukan',
          style: TextStyle(fontStyle: FontStyle.italic, color: Colors.grey),
        ),
      );
    }

    final j = _jadwal!;
    final authProvider = Provider.of<AuthProvider>(context, listen: false);
    final user = authProvider.user;

    final isPengampu = user != null && j.namaDosenPengampu.trim().toLowerCase() == user.nama.trim().toLowerCase();

    return ListView(
      padding: const EdgeInsets.all(16.0),
      children: [
        Card(
          elevation: 2,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(16),
          ),
          child: Padding(
            padding: const EdgeInsets.all(20.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                      decoration: BoxDecoration(
                        color: const Color(0xff1E3A5F).withValues(alpha: 0.1),
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Text(
                        j.jenisUjian.toUpperCase(),
                        style: const TextStyle(
                          color: Color(0xff1E3A5F),
                          fontWeight: FontWeight.bold,
                          fontSize: 12,
                        ),
                      ),
                    ),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                      decoration: BoxDecoration(
                        color: isPengampu ? Colors.teal.withValues(alpha: 0.1) : Colors.orange.withValues(alpha: 0.1),
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Text(
                        isPengampu ? 'DOSEN PENGAMPU' : 'DOSEN PENGAWAS',
                        style: TextStyle(
                          color: isPengampu ? Colors.teal : Colors.orange[800],
                          fontWeight: FontWeight.bold,
                          fontSize: 10,
                        ),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 16),
                Text(
                  j.namaMataKuliah,
                  style: const TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                    color: Color(0xff1E3A5F),
                  ),
                ),
                const SizedBox(height: 8),
                const Divider(),
                const SizedBox(height: 8),
                _buildInfoItem(Icons.class_outlined, 'Kelas', j.namaKelas ?? '-'),
                _buildInfoItem(Icons.calendar_today, 'Tanggal Ujian', j.tanggalUjian),
                _buildInfoItem(Icons.access_time, 'Waktu Ujian', '${j.jamMulai} - ${j.jamSelesai}'),
                _buildInfoItem(Icons.meeting_room, 'Ruangan', j.ruangan),
              ],
            ),
          ),
        ),
        const SizedBox(height: 16),

        const Text(
          'Detail Peran',
          style: TextStyle(
            fontSize: 16,
            fontWeight: FontWeight.bold,
            color: Color(0xff1E3A5F),
          ),
        ),
        const SizedBox(height: 8),

        Card(
          elevation: 1,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(12),
          ),
          child: Padding(
            padding: const EdgeInsets.all(16.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                if (isPengampu) ...[
                  const Text(
                    'Dosen Pengawas:',
                    style: TextStyle(fontSize: 13, color: Colors.grey, fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 8),
                  if (j.namaPengawas.isEmpty)
                    const Text(
                      'Belum ada dosen pengawas terdaftar',
                      style: TextStyle(fontStyle: FontStyle.italic, color: Colors.grey, fontSize: 13),
                    )
                  else
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: j.namaPengawas.map((p) {
                        return Padding(
                          padding: const EdgeInsets.symmetric(vertical: 4.0),
                          child: Row(
                            children: [
                              const Icon(Icons.check_circle_outline, color: Colors.green, size: 16),
                              const SizedBox(width: 8),
                              Text(
                                p,
                                style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w500),
                              ),
                            ],
                          ),
                        );
                      }).toList(),
                    ),
                ] else ...[
                  _buildDetailRow('Dosen Pengampu Utama', j.namaDosenPengampu),
                ],
              ],
            ),
          ),
        )
      ],
    );
  }

  Widget _buildInfoItem(IconData icon, String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        children: [
          Icon(icon, color: const Color(0xff1E3A5F), size: 20),
          const SizedBox(width: 12),
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(label, style: const TextStyle(fontSize: 12, color: Colors.grey)),
              const SizedBox(height: 2),
              Text(value, style: const TextStyle(fontSize: 14, fontWeight: FontWeight.bold)),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildDetailRow(String label, String value) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(label, style: const TextStyle(fontSize: 13, color: Colors.grey)),
        const SizedBox(height: 2),
        Text(value, style: const TextStyle(fontSize: 15, fontWeight: FontWeight.bold)),
      ],
    );
  }
}
