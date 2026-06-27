class JadwalUjianModel {
  final int id;
  final String namaMataKuliah;
  final String namaDosenPengampu;
  final List<String> namaPengawas;
  final String tanggalUjian;
  final String jamMulai;
  final String jamSelesai;
  final String ruangan;
  final String jenisUjian;
  final String? namaKelas;

  JadwalUjianModel({
    required this.id,
    required this.namaMataKuliah,
    required this.namaDosenPengampu,
    required this.namaPengawas,
    required this.tanggalUjian,
    required this.jamMulai,
    required this.jamSelesai,
    required this.ruangan,
    required this.jenisUjian,
    this.namaKelas,
  });

  bool get isMendatang => DateTime.parse(tanggalUjian).isAfter(DateTime.now());

  factory JadwalUjianModel.fromJson(Map<String, dynamic> json) {
    final mk = json['mata_kuliah'];
    final mkName = mk is Map ? mk['nama_mk'] : json['nama_mata_kuliah'] ?? json['namaMataKuliah'];

    final dosen = json['dosen_pengampu'];
    final dosenName = dosen is Map ? dosen['nama'] : json['nama_dosen_pengampu'] ?? json['namaDosenPengampu'];

    final pengawasJson = json['pengawas'] as List? ?? [];
    final List<String> pengawasNames = pengawasJson.map((p) {
      if (p is Map) {
        return (p['nama'] ?? '').toString();
      }
      return p.toString();
    }).where((name) => name.isNotEmpty).toList();

    final kelas = json['kelas'];
    final kelasName = kelas is Map ? kelas['nama_kelas'] : json['nama_kelas'] ?? json['namaKelas'];

    return JadwalUjianModel(
      id: json['id'] as int,
      namaMataKuliah: (mkName ?? '').toString(),
      namaDosenPengampu: (dosenName ?? '').toString(),
      namaPengawas: pengawasNames,
      tanggalUjian: (json['tanggal_ujian'] ?? json['tanggalUjian'] ?? '').toString(),
      jamMulai: (json['jam_mulai'] ?? json['jamMulai'] ?? '').toString(),
      jamSelesai: (json['jam_selesai'] ?? json['jamSelesai'] ?? '').toString(),
      ruangan: (json['ruangan'] ?? '').toString(),
      jenisUjian: (json['jenis_ujian'] ?? json['jenisUjian'] ?? '').toString(),
      namaKelas: kelasName as String?,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'nama_mata_kuliah': namaMataKuliah,
      'nama_dosen_pengampu': namaDosenPengampu,
      'nama_pengawas': namaPengawas,
      'tanggal_ujian': tanggalUjian,
      'jam_mulai': jamMulai,
      'jam_selesai': jamSelesai,
      'ruangan': ruangan,
      'jenis_ujian': jenisUjian,
      'nama_kelas': namaKelas,
    };
  }
}
