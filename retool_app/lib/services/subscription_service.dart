import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import '../config.dart';

class SubscriptionService {
  /// Hubi xaaladda rukumashada sanadlaha ah ee ardayga
  static Future<Map<String, dynamic>> checkSubscriptionStatus(int userId) async {
    try {
      final response = await http.get(
        Uri.parse('${AppConfig.checkSubscriptionUrl}?user_id=$userId'),
      ).timeout(const Duration(seconds: 15));

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return {
          'success': data['success'] ?? false,
          'is_verified': (data['is_verified'] ?? 0) == 1,
          'has_active_subscription': data['has_active_subscription'] == true,
          'subscription': data['subscription'],
          'user': data['user'],
          'message': data['message'] ?? '',
        };
      } else {
        return {
          'success': false,
          'is_verified': false,
          'has_active_subscription': false,
          'message': 'Server Error (${response.statusCode})',
        };
      }
    } catch (e) {
      debugPrint('Error checking subscription: $e');
      return {
        'success': false,
        'is_verified': false,
        'has_active_subscription': false,
        'message': 'Cilad Shabakadeed: $e',
      };
    }
  }

  /// Bixi lacagta rukumashada sanadlaha ah adigoo isticmaalaya EVC Plus / WaafiPay API
  static Future<Map<String, dynamic>> processPayment(int userId, String phone) async {
    try {
      final response = await http.post(
        Uri.parse(AppConfig.processSubscriptionUrl),
        body: {
          'user_id': userId.toString(),
          'phone': phone,
        },
      ).timeout(const Duration(seconds: 40));

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return {
          'success': data['success'] == true || data['status'] == 'success',
          'status': data['status'] ?? 'error',
          'message': data['message'] ?? 'Waxaa dhacday cilad aan la filayn.',
          'txn_id': data['txn_id'] ?? '',
          'expiry_date': data['expiry_date'] ?? '',
        };
      } else {
        return {
          'success': false,
          'status': 'error',
          'message': 'Server Error (${response.statusCode})',
        };
      }
    } catch (e) {
      debugPrint('Error processing payment: $e');
      return {
        'success': false,
        'status': 'error',
        'message': 'Cilad ka dhacday xiriirinta: $e',
      };
    }
  }

  /// Soo qaad xidhmooyinka xayeysiinta (Featured Ad Packages)
  static Future<List<Map<String, dynamic>>> getPromotionPackages() async {
    try {
      final response = await http
          .get(Uri.parse(AppConfig.getPackagesUrl))
          .timeout(const Duration(seconds: 15));

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'ok' && data['packages'] != null) {
          return List<Map<String, dynamic>>.from(data['packages']);
        }
      }
    } catch (e) {
      debugPrint('Error fetching packages: $e');
    }
    return [];
  }

  /// Bixi lacagta Xayeysiiska (Featured Ad Payment via EVC Plus)
  static Future<Map<String, dynamic>> processAdPromotionPayment({
    required int postId,
    required int packageId,
    required String phone,
    required double price,
  }) async {
    try {
      final response = await http.post(
        Uri.parse(AppConfig.processPaymentUrl),
        body: {
          'post_id': postId.toString(),
          'package_id': packageId.toString(),
          'phone': phone,
          'price': price.toString(),
        },
      ).timeout(const Duration(seconds: 40));

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return {
          'success': data['success'] == true || data['status'] == 'success',
          'status': data['status'] ?? 'error',
          'message': data['message'] ?? 'Waxaa dhacday cilad aan la filayn.',
          'txn_id': data['txn_id'] ?? '',
          'to_date': data['to_date'] ?? '',
        };
      } else {
        return {
          'success': false,
          'status': 'error',
          'message': 'Server Error (${response.statusCode})',
        };
      }
    } catch (e) {
      debugPrint('Error processing ad payment: $e');
      return {
        'success': false,
        'status': 'error',
        'message': 'Cilad ka dhacday xiriirinta: $e',
      };
    }
  }
}
