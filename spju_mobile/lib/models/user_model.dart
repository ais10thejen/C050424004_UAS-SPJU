class UserModel {
  final int id;
  final String nama;
  final String role; // 'mahasiswa' atau 'dosen'
  final String? nim;
  final String? nidn;
  final String? email;
  final String? noHp;
  final String? namaProdi; // khusus mahasiswa
  final String? namaKelas; // khusus mahasiswa
  final String? namaJurusan; // khusus mahasiswa

  UserModel({
    required this.id,
    required this.nama,
    required this.role,
    this.nim,
    this.nidn,
    this.email,
    this.noHp,
    this.namaProdi,
    this.namaKelas,
    this.namaJurusan,
  });

  factory UserModel.fromJson(Map<String, dynamic> json) {
    // Handle potential nested objects from profile response
    final prodiJson = json['prodi'];
    final kelasJson = json['kelas'];
    final jurusanJson = json['jurusan'];

    final prodiVal = prodiJson is Map ? prodiJson['nama_prodi'] : json['nama_prodi'] ?? json['namaProdi'];
    final kelasVal = kelasJson is Map ? kelasJson['nama_kelas'] : json['nama_kelas'] ?? json['namaKelas'];
    final jurusanVal = jurusanJson is Map ? jurusanJson['nama_jurusan'] : json['nama_jurusan'] ?? json['namaJurusan'];

    return UserModel(
      id: json['id'] as int,
      nama: json['nama'] as String,
      role: json['role'] as String,
      nim: json['nim'] as String?,
      nidn: json['nidn'] as String?,
      email: json['email'] as String?,
      noHp: (json['no_hp'] ?? json['noHp']) as String?,
      namaProdi: prodiVal as String?,
      namaKelas: kelasVal as String?,
      namaJurusan: jurusanVal as String?,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'nama': nama,
      'role': role,
      'nim': nim,
      'nidn': nidn,
      'email': email,
      'no_hp': noHp,
      'nama_prodi': namaProdi,
      'nama_kelas': namaKelas,
      'nama_jurusan': namaJurusan,
    };
  }
}
