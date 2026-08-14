import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import '../config.dart';
import 'auth_service.dart';

class FavoriteService {
  /// Global ValueNotifier holding the set of favorited ad IDs (as ints)
  static final ValueNotifier<Set<int>> favoriteIdsNotifier =
      ValueNotifier<Set<int>>({});

  /// Check if a specific ad is favorited
  static bool isFavorite(dynamic adId) {
    if (adId == null) return false;
    final int parsed = int.tryParse(adId.toString()) ?? 0;
    return favoriteIdsNotifier.value.contains(parsed);
  }

  /// Fetch user's favorite IDs from backend API
  static Future<void> fetchUserFavorites() async {
    try {
      final userId = await AuthService.getUserId();
      if (userId == null || userId <= 0) {
        favoriteIdsNotifier.value = {};
        return;
      }

      final url = '${AppConfig.getFavouritesUrl}?user_id=$userId';
      final response = await http.get(Uri.parse(url));

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['success'] == true && data['fav_ids'] != null) {
          final List<dynamic> rawIds = data['fav_ids'];
          final Set<int> ids =
              rawIds.map((e) => int.tryParse(e.toString()) ?? 0).toSet();
          ids.remove(0);
          favoriteIdsNotifier.value = ids;
        }
      }
    } catch (e) {
      debugPrint('Error fetching user favorites: $e');
    }
  }

  /// Toggle favorite status of an ad
  static Future<bool> toggleFavorite(BuildContext context, dynamic adIdParam) async {
    final userId = await AuthService.getUserId();
    if (!context.mounted) return false;

    if (userId == null || userId <= 0) {
      ScaffoldMessenger.of(context).clearSnackBars();
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text(
            'Fadlan marka hore gal (Login) si aad alaabta ugu dartid Favourites-ka.',
          ),
          backgroundColor: Colors.orange,
        ),
      );
      return false;
    }

    final int adId = int.tryParse(adIdParam.toString()) ?? 0;
    if (adId <= 0) return false;

    final Set<int> currentSet = Set<int>.from(favoriteIdsNotifier.value);
    final bool wasFavorite = currentSet.contains(adId);

    // Optimistic UI update
    if (wasFavorite) {
      currentSet.remove(adId);
    } else {
      currentSet.add(adId);
    }
    favoriteIdsNotifier.value = currentSet;

    try {
      final response = await http.post(
        Uri.parse(AppConfig.toggleFavoriteUrl),
        body: {
          'user_id': userId.toString(),
          'post_id': adId.toString(),
        },
      );

      if (!context.mounted) return false;

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['success'] == true) {
          if (data['fav_ids'] != null) {
            final List<dynamic> serverFavIds = data['fav_ids'];
            final Set<int> updatedSet = serverFavIds
                .map((e) => int.tryParse(e.toString()) ?? 0)
                .toSet();
            updatedSet.remove(0);
            favoriteIdsNotifier.value = updatedSet;
          }

          final String msg = data['message'] ??
              (wasFavorite
                  ? 'Xayeysiiska waa ka saartay Favourites-kaaga.'
                  : 'Xayeysiiska waa ku dartay Favourites-kaaga.');

          ScaffoldMessenger.of(context).clearSnackBars();
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(msg),
              duration: const Duration(seconds: 2),
              backgroundColor: wasFavorite ? Colors.grey[800] : const Color(0xFF131F3D),
            ),
          );
          return data['is_favorite'] ?? !wasFavorite;
        }
      }

      // Revert state if server returned error
      if (wasFavorite) {
        currentSet.add(adId);
      } else {
        currentSet.remove(adId);
      }
      favoriteIdsNotifier.value = currentSet;

      if (context.mounted) {
        ScaffoldMessenger.of(context).clearSnackBars();
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Cillad ayaa ka dhacday server-ka.'),
            backgroundColor: Colors.red,
          ),
        );
      }
      return wasFavorite;
    } catch (e) {
      // Revert state if network exception
      if (wasFavorite) {
        currentSet.add(adId);
      } else {
        currentSet.remove(adId);
      }
      favoriteIdsNotifier.value = currentSet;

      if (context.mounted) {
        ScaffoldMessenger.of(context).clearSnackBars();
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Qadku ma wanaagsana: $e'),
            backgroundColor: Colors.red,
          ),
        );
      }
      return wasFavorite;
    }
  }

  /// Get list of favorite products for the My Favourites screen
  static Future<List<dynamic>> getFavoriteAds() async {
    final userId = await AuthService.getUserId();
    if (userId == null || userId <= 0) return [];

    try {
      final url = '${AppConfig.getFavouritesUrl}?user_id=$userId';
      final response = await http.get(Uri.parse(url));

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['success'] == true) {
          if (data['fav_ids'] != null) {
            final List<dynamic> rawIds = data['fav_ids'];
            final Set<int> ids =
                rawIds.map((e) => int.tryParse(e.toString()) ?? 0).toSet();
            ids.remove(0);
            favoriteIdsNotifier.value = ids;
          }
          return data['favourites'] ?? [];
        }
      }
    } catch (e) {
      debugPrint('Error getting favorite ads list: $e');
    }
    return [];
  }
}
