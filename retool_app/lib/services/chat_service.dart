import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import '../config.dart';
import '../models/chat_models.dart';

class ChatService {
  /// Soo jiid dhammaan wadahadalada (Conversations List) ee uu leeyahay Isticmaaluhu
  static Future<List<ConversationModel>> getConversations(int userId) async {
    try {
      final response = await http.get(
        Uri.parse('${AppConfig.chatUrl}?action=list&user_id=$userId'),
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'ok' && data['conversations'] != null) {
          final List list = data['conversations'];
          return list.map((item) => ConversationModel.fromJson(item)).toList();
        }
      }
      return [];
    } catch (e) {
      debugPrint('Cilad lagu soo jiidanayo wadahadalada: $e');
      return [];
    }
  }

  /// Soo jiid fariimaha wadahadal gaar ah (Get Messages)
  static Future<List<ChatMessageModel>> getMessages(
    int conversationId,
    int userId,
  ) async {
    try {
      final response = await http.get(
        Uri.parse(
          '${AppConfig.chatUrl}?action=get_messages&conversation_id=$conversationId&user_id=$userId',
        ),
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'ok' && data['messages'] != null) {
          final List list = data['messages'];
          return list.map((item) => ChatMessageModel.fromJson(item)).toList();
        }
      }
      return [];
    } catch (e) {
      debugPrint('Cilad lagu soo jiidanayo fariimaha: $e');
      return [];
    }
  }

  /// Dir fariin cusub (Send Message)
  static Future<Map<String, dynamic>> sendMessage({
    required int conversationId,
    required int userId,
    required String message,
    int recipientId = 0,
  }) async {
    try {
      final response = await http.post(
        Uri.parse(AppConfig.chatUrl),
        body: {
          'action': 'send',
          'user_id': userId.toString(),
          'conversation_id': conversationId.toString(),
          'recipient_id': recipientId.toString(),
          'message': message,
        },
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return data;
      }
      return {'status': 'error', 'message': 'Server Error: ${response.statusCode}'};
    } catch (e) {
      return {'status': 'error', 'message': 'Cilad khadka ah: $e'};
    }
  }

  /// Ka bilaabid wadahadal cusub oo la xiriira Ad/Post (Create Conversation with Post)
  static Future<Map<String, dynamic>> createConversationWithPost({
    required int aid,
    required int userId,
  }) async {
    try {
      final response = await http.post(
        Uri.parse(AppConfig.chatUrl),
        body: {
          'action': 'create_with_post',
          'user_id': userId.toString(),
          'aid': aid.toString(),
        },
      );

      if (response.statusCode == 200) {
        return json.decode(response.body);
      }
      return {'status': 'error', 'message': 'Server Error: ${response.statusCode}'};
    } catch (e) {
      return {'status': 'error', 'message': 'Cilad khadka ah: $e'};
    }
  }

  /// Ka bilaabid wadahadal cusub oo toos ah (Create Conversation with User)
  static Future<Map<String, dynamic>> createConversationWithUser({
    required int recipientId,
    required int userId,
  }) async {
    try {
      final response = await http.post(
        Uri.parse(AppConfig.chatUrl),
        body: {
          'action': 'create_with_user',
          'user_id': userId.toString(),
          'recipient_id': recipientId.toString(),
        },
      );

      if (response.statusCode == 200) {
        return json.decode(response.body);
      }
      return {'status': 'error', 'message': 'Server Error: ${response.statusCode}'};
    } catch (e) {
      return {'status': 'error', 'message': 'Cilad khadka ah: $e'};
    }
  }
}
