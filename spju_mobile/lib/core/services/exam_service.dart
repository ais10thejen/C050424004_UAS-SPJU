import '../../models/jadwal_ujian_model.dart';
import 'api_service.dart';

class ExamService {
  final ApiService _apiService = ApiService();

  Future<List<JadwalUjianModel>> getMahasiswaJadwal(String token, {bool semua = false}) async {
    final response = await _apiService.get(
      '/mahasiswa/jadwal-ujian?semua=${semua ? 1 : 0}',
      token,
    );

    if (response['success'] == true && response['data'] != null) {
      final list = response['data'] as List;
      return list.map((item) => JadwalUjianModel.fromJson(item)).toList();
    }
    return [];
  }

  Future<JadwalUjianModel> getMahasiswaJadwalDetail(String token, int id) async {
    final response = await _apiService.get(
      '/mahasiswa/jadwal-ujian/$id',
      token,
    );

    if (response['success'] == true && response['data'] != null) {
      return JadwalUjianModel.fromJson(response['data'] as Map<String, dynamic>);
    } else {
      throw Exception(response['message'] ?? 'Failed to retrieve details');
    }
  }

  Future<List<JadwalUjianModel>> getDosenJadwalMengajar(String token) async {
    final response = await _apiService.get(
      '/dosen/jadwal-mengajar',
      token,
    );

    if (response['success'] == true && response['data'] != null) {
      final list = response['data'] as List;
      return list.map((item) => JadwalUjianModel.fromJson(item)).toList();
    }
    return [];
  }

  Future<List<JadwalUjianModel>> getDosenJadwalMengawas(String token) async {
    final response = await _apiService.get(
      '/dosen/jadwal-mengawas',
      token,
    );

    if (response['success'] == true && response['data'] != null) {
      final list = response['data'] as List;
      return list.map((item) => JadwalUjianModel.fromJson(item)).toList();
    }
    return [];
  }

  Future<JadwalUjianModel> getDosenJadwalDetail(String token, int id) async {
    final response = await _apiService.get(
      '/dosen/jadwal/$id',
      token,
    );

    if (response['success'] == true && response['data'] != null) {
      return JadwalUjianModel.fromJson(response['data'] as Map<String, dynamic>);
    } else {
      throw Exception(response['message'] ?? 'Failed to retrieve details');
    }
  }
}
