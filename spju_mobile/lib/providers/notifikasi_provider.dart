import 'package:flutter/material.dart';
import '../models/notifikasi_model.dart';
import '../core/services/notification_service.dart';

class NotifikasiProvider extends ChangeNotifier {
  final NotificationService _notificationService = NotificationService();

  List<NotifikasiModel> _notifList = [];
  int _unreadCount = 0;
  bool _isLoading = false;
  String? _error;

  List<NotifikasiModel> get notifList => _notifList;
  int get unreadCount => _unreadCount;
  bool get isLoading => _isLoading;
  String? get error => _error;

  Future<void> fetchMahasiswaNotifikasi(String token) async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      _notifList = await _notificationService.getMahasiswaNotifikasi(token);
    } catch (e) {
      _error = e.toString().replaceAll('Exception: ', '');
      _notifList = [];
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> fetchMahasiswaUnreadCount(String token) async {
    try {
      _unreadCount = await _notificationService.getMahasiswaUnreadCount(token);
      notifyListeners();
    } catch (_) {
      // Fail silently for count check to prevent blocking UI
    }
  }

  Future<void> markRead(String token, int id) async {
    try {
      await _notificationService.markMahasiswaRead(token, id);
      await fetchMahasiswaNotifikasi(token);
      await fetchMahasiswaUnreadCount(token);
    } catch (_) {
      // Catch exceptions gracefully
    }
  }

  Future<void> fetchDosenNotifikasi(String token) async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      _notifList = await _notificationService.getDosenNotifikasi(token);
    } catch (e) {
      _error = e.toString().replaceAll('Exception: ', '');
      _notifList = [];
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> fetchDosenUnreadCount(String token) async {
    try {
      _unreadCount = await _notificationService.getDosenUnreadCount(token);
      notifyListeners();
    } catch (_) {
      // Fail silently
    }
  }

  Future<void> markDosenRead(String token, int id) async {
    try {
      await _notificationService.markDosenRead(token, id);
      await fetchDosenNotifikasi(token);
      await fetchDosenUnreadCount(token);
    } catch (_) {
      // Catch exceptions gracefully
    }
  }
}
