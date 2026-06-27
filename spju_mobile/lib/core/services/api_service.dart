import 'dart:convert';
import 'package:http/http.dart' as http;
import '../constants/api_constants.dart';

class ApiService {
  Map<String, String> _headers(String token, {bool hasBody = false}) {
    final headers = {
      'Accept': 'application/json',
    };
    if (token.isNotEmpty) {
      headers['Authorization'] = 'Bearer $token';
    }
    if (hasBody) {
      headers['Content-Type'] = 'application/json';
    }
    return headers;
  }

  Future<Map<String, dynamic>> get(String endpoint, String token) async {
    final url = Uri.parse('${ApiConstants.baseUrl}$endpoint');
    final response = await http.get(
      url,
      headers: _headers(token),
    );
    return _handleResponse(response);
  }

  Future<Map<String, dynamic>> post(String endpoint, dynamic body, String token) async {
    final url = Uri.parse('${ApiConstants.baseUrl}$endpoint');
    final response = await http.post(
      url,
      headers: _headers(token, hasBody: body != null),
      body: body != null ? jsonEncode(body) : null,
    );
    return _handleResponse(response);
  }

  Future<Map<String, dynamic>> patch(String endpoint, dynamic body, String token) async {
    final url = Uri.parse('${ApiConstants.baseUrl}$endpoint');
    final response = await http.patch(
      url,
      headers: _headers(token, hasBody: body != null),
      body: body != null ? jsonEncode(body) : null,
    );
    return _handleResponse(response);
  }

  Map<String, dynamic> _handleResponse(http.Response response) {
    final statusCode = response.statusCode;
    dynamic decodedBody;
    try {
      decodedBody = jsonDecode(response.body);
    } catch (_) {
      decodedBody = response.body;
    }

    if (statusCode >= 200 && statusCode < 300) {
      if (decodedBody is Map<String, dynamic>) {
        return decodedBody;
      }
      return {'success': true, 'data': decodedBody};
    } else {
      String message = 'Request failed with status: $statusCode';
      if (decodedBody is Map && decodedBody['message'] != null) {
        message = decodedBody['message'].toString();
      }
      throw Exception(message);
    }
  }
}
