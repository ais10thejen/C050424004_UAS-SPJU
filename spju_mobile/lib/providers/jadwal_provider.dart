import 'package:flutter/material.dart';
import '../models/jadwal_ujian_model.dart';
import '../core/services/exam_service.dart';

class JadwalProvider extends ChangeNotifier {
  final ExamService _examService = ExamService();

  List<JadwalUjianModel> _jadwalList = [];
  List<JadwalUjianModel> _jadwalMengajar = [];
  List<JadwalUjianModel> _jadwalMengawas = [];
  bool _isLoading = false;
  String? _error;

  List<JadwalUjianModel> get jadwalList => _jadwalList;
  List<JadwalUjianModel> get jadwalMengajar => _jadwalMengajar;
  List<JadwalUjianModel> get jadwalMengawas => _jadwalMengawas;
  bool get isLoading => _isLoading;
  String? get error => _error;

  Future<void> fetchMahasiswaJadwal(String token, {bool semua = false}) async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      _jadwalList = await _examService.getMahasiswaJadwal(token, semua: semua);
    } catch (e) {
      _error = e.toString().replaceAll('Exception: ', '');
      _jadwalList = [];
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> fetchDosenJadwalMengajar(String token) async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      _jadwalMengajar = await _examService.getDosenJadwalMengajar(token);
    } catch (e) {
      _error = e.toString().replaceAll('Exception: ', '');
      _jadwalMengajar = [];
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> fetchDosenJadwalMengawas(String token) async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      _jadwalMengawas = await _examService.getDosenJadwalMengawas(token);
    } catch (e) {
      _error = e.toString().replaceAll('Exception: ', '');
      _jadwalMengawas = [];
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }
}
