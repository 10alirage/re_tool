import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config.dart'; // Hubi in la import gareeyay config.dart

class AuthService {
  static Future<Map<String, dynamic>> login(
    String email,
    String password,
  ) async {
    try {
      final response = await http.post(
        Uri.parse("${AppConfig.apiUrl}/api_login.php"),
        body: {'email': email, 'password': password},
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);

        if (data['success'] == true || data['token'] != null) {
          final prefs = await SharedPreferences.getInstance();

          // 1. Keydi xogta guud ee user-ka
          await prefs.setString('token', data['token'] ?? '');

          // Halkan waxaan ka hubineynaa ID-ga oo aan si toos ah u keydineynaa
          if (data['user'] != null) {
            var user = data['user'];

            // Keydi ID-ga dhabta ah (tusaale: 15, 16, iwm.)
            if (user['id'] != null) {
              await prefs.setInt('user_id', int.parse(user['id'].toString()));
            }

            await prefs.setString(
              'user_name',
              user['name'] ??
                  user['uname'] ??
                  '', // Waxaan ku darnay 'uname' sababtoo ah PHP-gaaga waxaa ku jira 'uname'
            );
            await prefs.setString('user_email', user['email'] ?? '');
            await prefs.setString(
              'user_avatar',
              user['avatar'] ?? user['image'] ?? '',
            );
          }

          // 2. MUHIM: Soo celi data-da oo dhan si login_screen.dart uu u isticmaali karo haddii loo baahdo
          return data; // Halkan waxaa horay ugu qornaa qayb yar, hadda waxaa la celinayaa JSON-kii oo dhan
        } else {
          return {
            'success': false,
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

  static Future<void> logout() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.clear();
  }
}
