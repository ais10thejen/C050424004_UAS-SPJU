class NotifikasiModel {
  final int id;
  final String judul;
  final String pesan;
  final String status; // 'terkirim' atau 'dibaca'
  final String? sentAt;
  final String? readAt;
  final int? jadwalUjianId;

  NotifikasiModel({
    required this.id,
    required this.judul,
    required this.pesan,
    required this.status,
    this.sentAt,
    this.readAt,
    this.jadwalUjianId,
  });

  bool get sudahDibaca => status == 'dibaca';

  factory NotifikasiModel.fromJson(Map<String, dynamic> json) {
    final jadwal = json['jadwal_ujian'];
    final int? jadwalId = jadwal is Map ? (jadwal['id'] as int?) : json['jadwal_ujian_id'] ?? json['jadwalUjianId'];

    return NotifikasiModel(
      id: json['id'] as int,
      judul: json['judul'] as String,
      pesan: json['pesan'] as String,
      status: json['status'] as String,
      sentAt: (json['sent_at'] ?? json['sentAt']) as String?,
      readAt: (json['read_at'] ?? json['readAt']) as String?,
      jadwalUjianId: jadwalId,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'judul': judul,
      'pesan': pesan,
      'status': status,
      'sent_at': sentAt,
      'read_at': readAt,
      'jadwal_ujian_id': jadwalUjianId,
    };
  }
}
