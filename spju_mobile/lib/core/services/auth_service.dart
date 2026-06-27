import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import 'api_service.dart';

class AuthService {
  final ApiService _apiService = ApiService();

  Future<Map<String, dynamic>> login(String identifier, String password) async {
    final response = await _apiService.post(
      '/auth/login',
      {
        'identifier': identifier,
        'password': password,
      },
      '',
    );

    if (response['success'] == true && response['data'] != null) {
      return response['data'] as Map<String, dynamic>;
    } else {
      throw Exception(response['message'] ?? 'Login failed');
    }
  }

  Future<void> logout(String token) async {
    await _apiService.post('/auth/logout', null, token);
  }

  Future<void> saveSession(String token, String role, Map<String, dynamic> userData) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('token', token);
    await prefs.setString('role', role);
    await prefs.setString('user_data', jsonEncode(userData));
  }

  Future<Map<String, dynamic>?> getSession() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('token');
    final role = prefs.getString('role');
    final userDataStr = prefs.getString('user_data');

    if (token == null || role == null || userDataStr == null) {
      return null;
    }

    try {
      final userData = jsonDecode(userDataStr) as Map<String, dynamic>;
      return {
        'token': token,
        'role': role,
        'user': userData,
      };
    } catch (_) {
      return null;
    }
  }

  Future<void> clearSession() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('token');
    await prefs.remove('role');
    await prefs.remove('user_data');
  }
}
