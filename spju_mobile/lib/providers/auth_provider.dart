import 'package:flutter/material.dart';
import '../models/user_model.dart';
import '../core/services/auth_service.dart';

class AuthProvider extends ChangeNotifier {
  final AuthService _authService = AuthService();

  UserModel? _user;
  String? _token;
  bool _isLoading = false;
  String? _errorMessage;

  UserModel? get user => _user;
  String? get token => _token;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;

  Future<void> initSession() async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final session = await _authService.getSession();
      if (session != null) {
        _token = session['token'] as String;
        final role = session['role'] as String;
        final userMap = session['user'] as Map<String, dynamic>;
        
        _user = UserModel.fromJson({
          ...userMap,
          'role': role,
        });
      }
    } catch (e) {
      _errorMessage = e.toString();
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<bool> login(String identifier, String password) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final data = await _authService.login(identifier, password);
      _token = data['token'] as String;
      final role = data['role'] as String;
      final userMap = data['user'] as Map<String, dynamic>;

      _user = UserModel.fromJson({
        ...userMap,
        'role': role,
      });

      await _authService.saveSession(_token!, role, userMap);
      _isLoading = false;
      notifyListeners();
      return true;
    } catch (e) {
      _errorMessage = e.toString();
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  Future<void> logout() async {
    _isLoading = true;
    notifyListeners();

    try {
      if (_token != null) {
        await _authService.logout(_token!);
      }
    } catch (_) {
      // Ignore network errors on logout to allow local session clearing
    } finally {
      await _authService.clearSession();
      _token = null;
      _user = null;
      _errorMessage = null;
      _isLoading = false;
      notifyListeners();
    }
  }
}
