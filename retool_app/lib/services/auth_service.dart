import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config.dart';

class AuthService {
  static Future<Map<String, dynamic>> login(
    String email,
    String password,
  ) async {
    try {
      String targetUrl = AppConfig.loginUrl;
      debugPrint("🌐 [LOGIN API] Requesting: $targetUrl");
      var response = await http.post(
        Uri.parse(targetUrl),
        body: {'email': email, 'password': password},
      ).timeout(const Duration(seconds: 12));

      debugPrint("📡 [LOGIN RESPONSE] Status Code: ${response.statusCode}");
      debugPrint("📡 [LOGIN RESPONSE] Body: ${response.body}");

      // Automatic 404 Fallback: if server root was launched inside /re_tool directory
      if (response.statusCode == 404 && targetUrl.contains('/re_tool/')) {
        final fallbackUrl = targetUrl.replaceAll('/re_tool/', '/');
        debugPrint("🔄 [LOGIN 404 FALLBACK] Retrying with: $fallbackUrl");
        response = await http.post(
          Uri.parse(fallbackUrl),
          body: {'email': email, 'password': password},
        ).timeout(const Duration(seconds: 12));
        debugPrint("📡 [LOGIN FALLBACK RESPONSE] Status: ${response.statusCode}, Body: ${response.body}");
      }

      if (response.statusCode == 200) {
        final data = json.decode(response.body);

        final bool isSuccess = parseBoolStatus(data['success']) || parseBoolStatus(data['status']);
        final bool isVerified = parseBoolStatus(data['is_verified']) ||
            (data['user'] != null && parseBoolStatus(data['user']['is_verified']));

        if (isSuccess && isVerified) {
          final prefs = await SharedPreferences.getInstance();

          await prefs.setString('token', data['token'] ?? 'active_token');

          if (data['user'] != null) {
            var user = data['user'];

            if (user['id'] != null) {
              await prefs.setInt('user_id', int.parse(user['id'].toString()));
            }

            await prefs.setString(
              'user_name',
              user['name'] ?? user['uname'] ?? '',
            );
            await prefs.setString('user_email', user['email'] ?? '');
            await prefs.setString(
              'user_avatar',
              user['avatar'] ?? user['image'] ?? user['profile_img'] ?? '',
            );
            await prefs.setString('student_id', user['student_id']?.toString() ?? '');
            await prefs.setInt('is_verified', 1);
          }

          return {
            'success': true,
            'status': 'success',
            'is_verified': 1,
            'user': data['user'],
            'message': data['message'] ?? 'Login Successful',
          };
        } else if (!isVerified) {
          return {
            'success': false,
            'status': 'error',
            'is_verified': 0,
            'message': data['message'] ??
                'Account-kaaga weli ma xaqiijin maamulaha (Verification Pending). Fadlan sug ilaa Admin-ku ka ansixiyo.',
          };
        } else {
          return {
            'success': false,
            'status': 'error',
            'is_verified': 1,
            'message': data['message'] ?? 'Login failed',
          };
        }
      } else {
        return {
          'success': false,
          'message': 'Server error: ${response.statusCode}',
        };
      }
    } catch (e) {
      return {'success': false, 'message': 'Cilad dhacday: $e'};
    }
  }

  static bool parseBoolStatus(dynamic val) {
    if (val == null) return false;
    if (val is bool) return val;
    final s = val.toString().trim().toLowerCase();
    return s == '1' || s == 'true' || s == 'active' || s == 'verified' || s == 'success';
  }

  static String stringOf(dynamic value) {
    if (value == null) return '';
    return value.toString();
  }

  // ---- Shaqooyin kale oo lagu soo aqriyo xogta ----
  static Future<int?> getUserId() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getInt('user_id');
  }

  static Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('token');
  }

  static Future<String?> getUserName() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('user_name');
  }

  static Future<String?> getUserEmail() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('user_email');
  }

  static Future<String?> getUserAvatar() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('user_avatar');
  }

  static Future<String?> getStudentId() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('student_id');
  }

  static Future<int?> getIsVerified() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getInt('is_verified');
  }

  static Future<void> updateStoredUser({String? name, String? avatar}) async {
    final prefs = await SharedPreferences.getInstance();
    if (name != null) {
      await prefs.setString('user_name', name);
    }
    if (avatar != null) {
      await prefs.setString('user_avatar', avatar);
    }
  }

  static Future<void> logout() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.clear();
  }
}
