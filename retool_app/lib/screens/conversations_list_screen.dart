import 'dart:async';
import 'package:flutter/material.dart';
import '../models/chat_models.dart';
import '../services/auth_service.dart';
import '../services/chat_service.dart';
import 'chat_detail_screen.dart';

class ConversationsListScreen extends StatefulWidget {
  const ConversationsListScreen({Key? key}) : super(key: key);

  @override
  State<ConversationsListScreen> createState() => _ConversationsListScreenState();
}

class _ConversationsListScreenState extends State<ConversationsListScreen> {
  List<ConversationModel> _conversations = [];
  List<ConversationModel> _filteredConversations = [];
  bool _isLoading = true;
  int? _currentUserId;
  Timer? _pollingTimer;
  final TextEditingController _searchController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _loadConversations(showLoading: true);
    // Dynamic polling for updates without locking UI
    _pollingTimer = Timer.periodic(const Duration(seconds: 4), (timer) {
      if (mounted) {
        _loadConversations(showLoading: false);
      }
    });
    _searchController.addListener(_filterConversations);
  }

  @override
  void dispose() {
    _pollingTimer?.cancel();
    _searchController.dispose();
    super.dispose();
  }

  Future<void> _loadConversations({bool showLoading = false}) async {
    if (showLoading) {
      setState(() => _isLoading = true);
    }
    final userId = await AuthService.getUserId();
    if (userId == null) {
      if (mounted) {
        setState(() {
          _isLoading = false;
          _conversations = [];
          _filteredConversations = [];
        });
      }
      return;
    }

    _currentUserId = userId;
    final list = await ChatService.getConversations(userId);

    if (mounted) {
      setState(() {
        _conversations = list;
        _isLoading = false;
        _filterConversations();
      });
    }
  }

  void _filterConversations() {
    final query = _searchController.text.trim().toLowerCase();
    if (query.isEmpty) {
      _filteredConversations = List.from(_conversations);
    } else {
      _filteredConversations = _conversations.where((conv) {
        final nameMatch = conv.otherUserName.toLowerCase().contains(query);
        final messageMatch = conv.lastMessage.toLowerCase().contains(query);
        return nameMatch || messageMatch;
      }).toList();
    }
  }

  String _formatTimestamp(String rawDate) {
    if (rawDate.isEmpty) return '';
    try {
      final dt = DateTime.parse(rawDate);
      final now = DateTime.now();
      final difference = now.difference(dt);

      if (difference.inDays == 0 && dt.day == now.day) {
        final hour = dt.hour % 12 == 0 ? 12 : dt.hour % 12;
        final minute = dt.minute.toString().padLeft(2, '0');
        final ampm = dt.hour >= 12 ? 'PM' : 'AM';
        return '$hour:$minute $ampm';
      } else if (difference.inDays < 2 && now.day - dt.day == 1) {
        return 'Yesterday';
      } else {
        return '${dt.day}/${dt.month}/${dt.year}';
      }
    } catch (_) {
      return rawDate;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF4F6F9),
      appBar: AppBar(
        backgroundColor: const Color(0xFF131F3D),
        elevation: 1,
        title: const Text(
          'Fariimaha (Messages)',
          style: TextStyle(
            color: Colors.white,
            fontWeight: FontWeight.bold,
            fontSize: 19,
          ),
        ),
        iconTheme: const IconThemeData(color: Colors.white),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh, color: Colors.white),
            onPressed: () => _loadConversations(showLoading: true),
            tooltip: 'Soo cusboonaysii',
          ),
        ],
      ),
      body: Column(
        children: [
          // Search box section
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
            color: Colors.white,
            child: TextField(
              controller: _searchController,
              decoration: InputDecoration(
                hintText: 'Raadi wadahadal...',
                hintStyle: TextStyle(color: Colors.grey.shade400, fontSize: 14),
                prefixIcon: const Icon(Icons.search, color: Color(0xFF131F3D)),
                suffixIcon: _searchController.text.isNotEmpty
                    ? IconButton(
                        icon: const Icon(Icons.clear, size: 18),
                        onPressed: () {
                          _searchController.clear();
                        },
                      )
                    : null,
                contentPadding: const EdgeInsets.symmetric(vertical: 0),
                filled: true,
                fillColor: const Color(0xFFF4F6F9),
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(25),
                  borderSide: BorderSide.none,
                ),
              ),
            ),
          ),

          // Main Conversation List Content
          Expanded(
            child: _isLoading
                ? const Center(
                    child: CircularProgressIndicator(color: Color(0xFF131F3D)),
                  )
                : _filteredConversations.isEmpty
                    ? RefreshIndicator(
                        onRefresh: () => _loadConversations(showLoading: true),
                        color: const Color(0xFF131F3D),
                        child: ListView(
                          physics: const AlwaysScrollableScrollPhysics(),
                          children: [
                            SizedBox(height: MediaQuery.of(context).size.height * 0.2),
                            Center(
                              child: Column(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  Container(
                                    padding: const EdgeInsets.all(20),
                                    decoration: BoxDecoration(
                                      color: const Color(0xFF131F3D).withOpacity(0.08),
                                      shape: BoxShape.circle,
                                    ),
                                    child: const Icon(
                                      Icons.chat_bubble_outline_rounded,
                                      size: 60,
                                      color: Color(0xFF131F3D),
                                    ),
                                  ),
                                  const SizedBox(height: 16),
                                  const Text(
                                    'Ma jiraan fariimo weli',
                                    style: TextStyle(
                                      fontSize: 18,
                                      fontWeight: FontWeight.bold,
                                      color: Color(0xFF131F3D),
                                    ),
                                  ),
                                  const SizedBox(height: 8),
                                  Text(
                                    'Wadahadalada aad la yeelato iibiyeyaasha ama iibsadayaasha halkan ayay ka muuqan doonaan.',
                                    textAlign: TextAlign.center,
                                    style: TextStyle(
                                      fontSize: 13,
                                      color: Colors.grey.shade600,
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ],
                        ),
                      )
                    : RefreshIndicator(
                        onRefresh: () => _loadConversations(showLoading: false),
                        color: const Color(0xFF131F3D),
                        child: ListView.separated(
                          physics: const AlwaysScrollableScrollPhysics(),
                          itemCount: _filteredConversations.length,
                          separatorBuilder: (context, index) => Divider(
                            height: 1,
                            indent: 72,
                            color: Colors.grey.shade200,
                          ),
                          itemBuilder: (context, index) {
                            final conv = _filteredConversations[index];
                            final isUnread = conv.unread > 0;

                            return Material(
                              color: isUnread ? const Color(0xFFEBF3FB) : Colors.white,
                              child: ListTile(
                                contentPadding: const EdgeInsets.symmetric(
                                  horizontal: 16,
                                  vertical: 6,
                                ),
                                leading: Stack(
                                  children: [
                                    CircleAvatar(
                                      radius: 26,
                                      backgroundColor: const Color(0xFF131F3D),
                                      backgroundImage: conv.otherUserProfileImg.isNotEmpty
                                          ? NetworkImage(conv.otherUserProfileImg)
                                          : null,
                                      child: conv.otherUserProfileImg.isEmpty
                                          ? Text(
                                              conv.otherUserName.isNotEmpty
                                                  ? conv.otherUserName[0].toUpperCase()
                                                  : 'U',
                                              style: const TextStyle(
                                                color: Colors.white,
                                                fontWeight: FontWeight.bold,
                                                fontSize: 18,
                                              ),
                                            )
                                          : null,
                                    ),
                                    if (isUnread)
                                      Positioned(
                                        right: 0,
                                        top: 0,
                                        child: Container(
                                          width: 13,
                                          height: 13,
                                          decoration: BoxDecoration(
                                            color: const Color(0xFF2ECC71),
                                            shape: BoxShape.circle,
                                            border: Border.all(
                                              color: Colors.white,
                                              width: 2,
                                            ),
                                          ),
                                        ),
                                      ),
                                  ],
                                ),
                                title: Row(
                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                  children: [
                                    Expanded(
                                      child: Text(
                                        conv.otherUserName,
                                        maxLines: 1,
                                        overflow: TextOverflow.ellipsis,
                                        style: TextStyle(
                                          fontWeight: isUnread
                                              ? FontWeight.bold
                                              : FontWeight.w600,
                                          fontSize: 15,
                                          color: const Color(0xFF131F3D),
                                        ),
                                      ),
                                    ),
                                    Text(
                                      _formatTimestamp(conv.lastMessageAt),
                                      style: TextStyle(
                                        fontSize: 12,
                                        fontWeight: isUnread
                                            ? FontWeight.bold
                                            : FontWeight.normal,
                                        color: isUnread
                                            ? const Color(0xFF0084FF)
                                            : Colors.grey.shade500,
                                      ),
                                    ),
                                  ],
                                ),
                                subtitle: Padding(
                                  padding: const EdgeInsets.only(top: 4.0),
                                  child: Row(
                                    children: [
                                      Expanded(
                                        child: Text(
                                          conv.lastMessage.isNotEmpty
                                              ? conv.lastMessage
                                              : 'Say hello!',
                                          maxLines: 1,
                                          overflow: TextOverflow.ellipsis,
                                          style: TextStyle(
                                            fontSize: 13.5,
                                            fontWeight: isUnread
                                                ? FontWeight.w600
                                                : FontWeight.normal,
                                            color: isUnread
                                                ? Colors.black87
                                                : Colors.grey.shade600,
                                          ),
                                        ),
                                      ),
                                      if (isUnread)
                                        Container(
                                          margin: const EdgeInsets.only(left: 6),
                                          padding: const EdgeInsets.symmetric(
                                            horizontal: 7,
                                            vertical: 2,
                                          ),
                                          decoration: BoxDecoration(
                                            color: const Color(0xFF0084FF),
                                            borderRadius: BorderRadius.circular(10),
                                          ),
                                          child: Text(
                                            '${conv.unread}',
                                            style: const TextStyle(
                                              color: Colors.white,
                                              fontSize: 11,
                                              fontWeight: FontWeight.bold,
                                            ),
                                          ),
                                        ),
                                    ],
                                  ),
                                ),
                                onTap: () async {
                                  if (_currentUserId == null) return;
                                  final recipientId = (conv.user1 == _currentUserId)
                                      ? conv.user2
                                      : conv.user1;

                                  await Navigator.push(
                                    context,
                                    MaterialPageRoute(
                                      builder: (context) => ChatDetailScreen(
                                        conversationId: conv.id,
                                        recipientId: recipientId,
                                        recipientName: conv.otherUserName,
                                        recipientAvatar: conv.otherUserProfileImg,
                                      ),
                                    ),
                                  );

                                  // Refresh after returning from chat
                                  _loadConversations(showLoading: false);
                                },
                              ),
                            );
                          },
                        ),
                      ),
          ),
        ],
      ),
    );
  }
}
