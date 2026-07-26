import '../config.dart';

class ConversationModel {
  final int id;
  final int user1;
  final int user2;
  final String lastMessageAt;
  final String otherUserName;
  final String otherUserProfileImg;
  final String lastMessage;
  final int unread;

  ConversationModel({
    required this.id,
    required this.user1,
    required this.user2,
    required this.lastMessageAt,
    required this.otherUserName,
    required this.otherUserProfileImg,
    required this.lastMessage,
    required this.unread,
  });

  factory ConversationModel.fromJson(Map<String, dynamic> json) {
    String rawImg = json['profile_img']?.toString() ?? '';
    String fullImgUrl = '';
    if (rawImg.isNotEmpty) {
      if (rawImg.startsWith('http://') || rawImg.startsWith('https://')) {
        fullImgUrl = rawImg;
      } else {
        fullImgUrl = '${AppConfig.profileImgPath}/$rawImg';
      }
    }

    return ConversationModel(
      id: int.tryParse(json['id']?.toString() ?? '0') ?? 0,
      user1: int.tryParse(json['user1']?.toString() ?? '0') ?? 0,
      user2: int.tryParse(json['user2']?.toString() ?? '0') ?? 0,
      lastMessageAt: json['last_message_at']?.toString() ?? '',
      otherUserName: json['uname']?.toString() ?? 'User',
      otherUserProfileImg: fullImgUrl,
      lastMessage: json['last_message']?.toString() ?? '',
      unread: int.tryParse(json['unread']?.toString() ?? '0') ?? 0,
    );
  }
}

class ChatMessageModel {
  final int id;
  final int conversationId;
  final int senderId;
  final String message;
  final int isRead;
  final String createdAt;
  final String senderName;
  final String senderProfileImg;

  ChatMessageModel({
    required this.id,
    required this.conversationId,
    required this.senderId,
    required this.message,
    required this.isRead,
    required this.createdAt,
    required this.senderName,
    required this.senderProfileImg,
  });

  factory ChatMessageModel.fromJson(Map<String, dynamic> json) {
    String rawImg = json['profile_img']?.toString() ?? '';
    String fullImgUrl = '';
    if (rawImg.isNotEmpty) {
      if (rawImg.startsWith('http://') || rawImg.startsWith('https://')) {
        fullImgUrl = rawImg;
      } else {
        fullImgUrl = '${AppConfig.profileImgPath}/$rawImg';
      }
    }

    return ChatMessageModel(
      id: int.tryParse(json['id']?.toString() ?? json['s_no']?.toString() ?? '0') ?? 0,
      conversationId: int.tryParse(json['conversation_id']?.toString() ?? '0') ?? 0,
      senderId: int.tryParse(json['sender_id']?.toString() ?? '0') ?? 0,
      message: json['message']?.toString() ?? '',
      isRead: int.tryParse(json['is_read']?.toString() ?? '0') ?? 0,
      createdAt: json['created_at']?.toString() ?? json['m_date']?.toString() ?? '',
      senderName: json['uname']?.toString() ?? 'User',
      senderProfileImg: fullImgUrl,
    );
  }

  bool isMe(int currentUserId) => senderId == currentUserId;
}
