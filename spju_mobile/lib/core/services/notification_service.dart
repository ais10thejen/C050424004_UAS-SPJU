import 'package:flutter_local_notifications/flutter_local_notifications.dart';
import '../../models/notifikasi_model.dart';
import 'api_service.dart';

final FlutterLocalNotificationsPlugin flutterLocalNotificationsPlugin = FlutterLocalNotificationsPlugin();

class NotificationService {
  final ApiService _apiService = ApiService();

  Future<List<NotifikasiModel>> getMahasiswaNotifikasi(String token) async {
    final response = await _apiService.get('/mahasiswa/notifikasi', token);
    if (response['success'] == true && response['data'] != null) {
      final list = response['data'] as List;
      return list.map((item) => NotifikasiModel.fromJson(item)).toList();
    }
    return [];
  }

  Future<int> getMahasiswaUnreadCount(String token) async {
    final response = await _apiService.get('/mahasiswa/notifikasi/unread-count', token);
    if (response['success'] == true && response['data'] != null) {
      return response['data']['count'] as int? ?? 0;
    }
    return 0;
  }

  Future<void> markMahasiswaRead(String token, int id) async {
    await _apiService.patch('/mahasiswa/notifikasi/$id/read', null, token);
  }

  Future<List<NotifikasiModel>> getDosenNotifikasi(String token) async {
    final response = await _apiService.get('/dosen/notifikasi', token);
    if (response['success'] == true && response['data'] != null) {
      final list = response['data'] as List;
      return list.map((item) => NotifikasiModel.fromJson(item)).toList();
    }
    return [];
  }

  Future<int> getDosenUnreadCount(String token) async {
    final response = await _apiService.get('/dosen/notifikasi/unread-count', token);
    if (response['success'] == true && response['data'] != null) {
      return response['data']['count'] as int? ?? 0;
    }
    return 0;
  }

  Future<void> markDosenRead(String token, int id) async {
    await _apiService.patch('/dosen/notifikasi/$id/read', null, token);
  }

  Future<void> showLocalNotification(String judul, String pesan) async {
    const AndroidNotificationDetails androidNotificationDetails = AndroidNotificationDetails(
      'spju_reminder',
      'SPJU Pengingat Ujian',
      channelDescription: 'Channel untuk pengingat jadwal ujian SPJU',
      importance: Importance.high,
      priority: Priority.high,
      ticker: 'ticker',
    );

    const NotificationDetails notificationDetails = NotificationDetails(
      android: androidNotificationDetails,
    );

    final int id = DateTime.now().millisecondsSinceEpoch % 1000000;
    await flutterLocalNotificationsPlugin.show(
      id: id,
      title: judul,
      body: pesan,
      notificationDetails: notificationDetails,
    );
  }
}
