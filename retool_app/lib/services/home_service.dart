import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import '../config.dart';

class HomeService {
  Future<Map<String, dynamic>> fetchHomeData() async {
    try {
      debugPrint("🌐 HomeService: Fetching home data from ${AppConfig.homeDataUrl}");
      final response = await http
          .get(Uri.parse(AppConfig.homeDataUrl))
          .timeout(const Duration(seconds: 12));
      debugPrint("📡 HomeService Status Code: ${response.statusCode}");
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return {
          'categories': data['categories'] ?? [],
          'products': data['products'] ?? data['recent_ads'] ?? [],
        };
      }
      debugPrint("❌ HomeService Error (${response.statusCode}): ${response.body}");
      return {'categories': [], 'products': []};
    } catch (e) {
      debugPrint("❌ HomeService Exception: $e");
      return {'categories': [], 'products': []};
    }
  }
}
