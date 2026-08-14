import 'package:flutter/material.dart';
import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:url_launcher/url_launcher.dart';
import '../config.dart';
import '../services/auth_service.dart';
import '../services/chat_service.dart';
import '../services/favorite_service.dart';
import 'chat_detail_screen.dart';

class ProductDetailScreen extends StatefulWidget {
  final String adId;

  const ProductDetailScreen({Key? key, required this.adId}) : super(key: key);

  @override
  State<ProductDetailScreen> createState() => _ProductDetailScreenState();
}

class _ProductDetailScreenState extends State<ProductDetailScreen> {
  Map<String, dynamic>? product;
  Map<String, dynamic>? seller;
  bool isLoading = true;
  String errorMessage = '';

  @override
  void initState() {
    super.initState();
    fetchDetails();
  }

  Future<void> fetchDetails() async {
    try {
      final response = await http.get(
        Uri.parse("${AppConfig.itemDetailUrl}?ad_id=${widget.adId}"),
      );
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'ok') {
          setState(() {
            product = data['product'];
            seller = data['seller'];
            isLoading = false;
          });
        } else {
          setState(() {
            errorMessage = data['message'] ?? 'Error occurred';
            isLoading = false;
          });
        }
      } else {
        setState(() {
          errorMessage = 'Server Error: ${response.statusCode}';
          isLoading = false;
        });
      }
    } catch (e) {
      setState(() {
        errorMessage = 'Khadka ayaa xun ama server-ka ayaa degan.';
        isLoading = false;
      });
    }
  }

  Future<void> _makePhoneCall() async {
    final userId = await AuthService.getUserId();
    if (userId == null) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Fadlan gal (Login) si aad u wacdo iibiyaha.'),
        ),
      );
      return;
    }

    final phone = seller?['phone']?.toString().trim() ?? '';
    if (phone.isEmpty) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Nambarka taleefanka iibiyaha ma jiro.'),
        ),
      );
      return;
    }

    final Uri phoneUri = Uri.parse('tel:$phone');

    try {
      if (await canLaunchUrl(phoneUri)) {
        await launchUrl(phoneUri);
      } else {
        if (!mounted) return;
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Taleefanku ma awoodo inuu furo nambarka ($phone).'),
          ),
        );
      }
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Cillad ayaa dhacday marka la furayay barnaamijka wicitaanka.'),
        ),
      );
    }
  }

  Future<void> _openChatWithSeller() async {
    final userId = await AuthService.getUserId();
    if (userId == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Fadlan gal (Login) si aad fariin u siiso iibiyaha.'),
        ),
      );
      return;
    }

    final aid = int.tryParse(widget.adId) ?? 0;
    if (aid == 0) return;

    final sellerId = int.tryParse(seller?['id']?.toString() ?? product?['users']?.toString() ?? '0') ?? 0;
    if (sellerId == userId) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Kuma siin kartid fariin adiga adigoo iibiyaha ah.'),
        ),
      );
      return;
    }

    final res = await ChatService.createConversationWithPost(
      aid: aid,
      userId: userId,
    );

    if (res['status'] == 'ok') {
      final convId = int.parse(res['conversation_id'].toString());
      if (mounted) {
        String avatar = seller?['profile_img']?.toString() ?? '';
        String avatarUrl = avatar.isNotEmpty ? '${AppConfig.profileImgPath}/$avatar' : '';

        Navigator.push(
          context,
          MaterialPageRoute(
            builder: (context) => ChatDetailScreen(
              conversationId: convId,
              recipientId: sellerId,
              recipientName: seller?['uname'] ?? 'Iibiyaha',
              recipientAvatar: avatarUrl,
            ),
          ),
        );
      }
    } else {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(res['message'] ?? 'Cilad ayaa dhacday marka chat-ka la furayay.'),
          ),
        );
      }
    }
  }

  Future<void> _showReportDialog() async {
    final userId = await AuthService.getUserId();

    if (userId == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text(
            'Fadlan Login samee marka hore si aad u gudbiso dacwad.',
          ),
        ),
      );
      return;
    }

    String selectedReason = 'Spam';
    TextEditingController descController = TextEditingController();
    bool isSubmitting = false;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setStateDialog) {
            return AlertDialog(
              title: const Text('Report this Ad'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text('Maxay tahay sababta aad u dacwaynayso?'),
                    const SizedBox(height: 8),
                    DropdownButtonFormField<String>(
                      value: selectedReason,
                      decoration: const InputDecoration(
                        border: OutlineInputBorder(),
                      ),
                      items: const [
                        DropdownMenuItem(
                          value: 'Spam',
                          child: Text('Waa Spam / Xayeysiis aan jirin'),
                        ),
                        DropdownMenuItem(
                          value: 'Fraud',
                          child: Text('Waa Khayaano / Scam'),
                        ),
                        DropdownMenuItem(
                          value: 'Illegal',
                          child: Text('Waxyaabo sharci darro ah'),
                        ),
                        DropdownMenuItem(
                          value: 'Sold',
                          child: Text('Waa la iibiyay horay'),
                        ),
                        DropdownMenuItem(
                          value: 'Other',
                          child: Text('Sabab kale'),
                        ),
                      ],
                      onChanged: (val) {
                        setStateDialog(() {
                          selectedReason = val!;
                        });
                      },
                    ),
                    const SizedBox(height: 15),
                    const Text('Faahfaahin dheeraad ah (Optional):'),
                    const SizedBox(height: 8),
                    TextField(
                      controller: descController,
                      maxLines: 3,
                      decoration: const InputDecoration(
                        border: OutlineInputBorder(),
                        hintText: 'Qor faahfaahin...',
                      ),
                    ),
                  ],
                ),
              ),
              actions: [
                TextButton(
                  onPressed: () => Navigator.pop(context),
                  child: const Text('Xir'),
                ),
                ElevatedButton(
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xFFD9534F),
                  ),
                  onPressed: isSubmitting
                      ? null
                      : () async {
                          setStateDialog(() {
                            isSubmitting = true;
                          });
                          try {
                            final response = await http.post(
                              Uri.parse(AppConfig.submitReportUrl),
                              body: {
                                'ad_id': widget.adId.toString(),
                                'user_id': userId.toString(),
                                'report_reason': selectedReason,
                                'report_desc': descController.text,
                              },
                            );
                            final data = json.decode(response.body);
                            Navigator.pop(context);
                            ScaffoldMessenger.of(context).showSnackBar(
                              SnackBar(
                                content: Text(
                                  data['message'] ?? 'Waa la diray',
                                ),
                              ),
                            );
                          } catch (e) {
                            setStateDialog(() {
                              isSubmitting = false;
                            });
                            ScaffoldMessenger.of(context).showSnackBar(
                              const SnackBar(
                                content: Text('Cillad ayaa dhacday!'),
                              ),
                            );
                          }
                        },
                  child: isSubmitting
                      ? const SizedBox(
                          height: 15,
                          width: 15,
                          child: CircularProgressIndicator(
                            color: Colors.white,
                            strokeWidth: 2,
                          ),
                        )
                      : const Text(
                          'Gudbi Dacwadda',
                          style: TextStyle(color: Colors.white),
                        ),
                ),
              ],
            );
          },
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (isLoading)
      return const Scaffold(body: Center(child: CircularProgressIndicator()));
    if (errorMessage.isNotEmpty)
      return Scaffold(body: Center(child: Text(errorMessage)));

    String mainImage = '';
    if (product?['ads_img'] != null &&
        product!['ads_img'].toString().isNotEmpty) {
      List<String> imgs = product!['ads_img'].toString().split(',');
      if (imgs.isNotEmpty) mainImage = imgs[0].trim();
    }

    return Scaffold(
      backgroundColor: const Color(0xFFF3F3F3),
      appBar: AppBar(
        title: Text(
          product?['ads_title'] ?? 'Detail',
          style: const TextStyle(
            color: Colors.white,
            fontWeight: FontWeight.bold,
          ),
        ),
        backgroundColor: const Color(0xFF131F3D),
        iconTheme: const IconThemeData(color: Colors.white),
        actions: [
          ValueListenableBuilder<Set<int>>(
            valueListenable: FavoriteService.favoriteIdsNotifier,
            builder: (context, favIds, child) {
              final int adId = int.tryParse(widget.adId) ?? 0;
              final bool isFav = favIds.contains(adId);
              return IconButton(
                icon: Icon(
                  isFav ? Icons.favorite : Icons.favorite_border,
                  color: isFav ? Colors.red : Colors.white,
                ),
                onPressed: () {
                  FavoriteService.toggleFavorite(context, widget.adId);
                },
              );
            },
          ),
        ],
      ),
      body: SingleChildScrollView(
        child: Column(
          children: [
            Container(
              margin: const EdgeInsets.all(12),
              padding: const EdgeInsets.all(4),
              decoration: BoxDecoration(
                color: Colors.white,
                border: Border.all(color: Colors.grey.shade300),
              ),
              child: mainImage.isNotEmpty
                  ? Image.network(
                      "${AppConfig.postImgPath}/$mainImage",
                      height: 250,
                      width: double.infinity,
                      fit: BoxFit.contain,
                    )
                  : const SizedBox(
                      height: 250,
                      child: Icon(Icons.image, size: 100, color: Colors.grey),
                    ),
            ),

            Container(
              width: double.infinity,
              margin: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.white,
                border: Border.all(color: Colors.grey.shade300),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    "Description",
                    style: TextStyle(
                      fontSize: 18,
                      color: Colors.grey,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const Divider(),
                  const SizedBox(height: 5),
                  Text(
                    product?['description'] ?? 'wa nadiif',
                    style: const TextStyle(fontSize: 16),
                  ),
                ],
              ),
            ),

            Container(
              width: double.infinity,
              margin: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.white,
                border: Border.all(color: Colors.grey.shade300),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    "\$ ${product?['price']}",
                    style: const TextStyle(
                      fontSize: 26,
                      fontWeight: FontWeight.bold,
                      color: Colors.black,
                    ),
                  ),
                  const SizedBox(height: 5),
                  Text(
                    product?['ads_title'] ?? '',
                    style: const TextStyle(fontSize: 18, color: Colors.grey),
                  ),
                  const SizedBox(height: 15),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        "${product?['city_name'] ?? ''}, ${product?['state_name'] ?? ''}",
                        style: const TextStyle(color: Colors.grey),
                      ),
                      Text(
                        product?['ads_date'] ?? '',
                        style: const TextStyle(color: Colors.grey),
                      ),
                    ],
                  ),
                ],
              ),
            ),

            Container(
              width: double.infinity,
              margin: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.white,
                border: Border.all(color: Colors.grey.shade300),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    "Seller Description",
                    style: TextStyle(
                      fontSize: 18,
                      color: Colors.grey,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const Divider(),
                  Row(
                    children: [
                      const CircleAvatar(
                        radius: 28,
                        backgroundColor: Color(0xFFD6DBDF),
                        child: Icon(
                          Icons.person,
                          size: 35,
                          color: Colors.white,
                        ),
                      ),
                      const SizedBox(width: 15),
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            seller?['uname'] ?? 'User',
                            style: const TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.bold,
                              color: Color(0xFF2E86C1),
                            ),
                          ),
                          Text(
                            "Member since ${seller?['join_date'] ?? ''}",
                            style: const TextStyle(color: Colors.grey),
                          ),
                          if (seller?['phone'] != null)
                            Text(
                              "📞 : ${seller?['phone']}",
                              style: const TextStyle(color: Colors.grey),
                            ),
                        ],
                      ),
                    ],
                  ),
                  const SizedBox(height: 20),

                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton(
                      onPressed: _openChatWithSeller,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: const Color(0xFF0084FF),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(4),
                        ),
                        padding: const EdgeInsets.symmetric(vertical: 12),
                      ),
                      child: const Text(
                        "CHAT",
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(height: 8),

                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton(
                      onPressed: _makePhoneCall,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: const Color(0xFF2ECC71),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(4),
                        ),
                        padding: const EdgeInsets.symmetric(vertical: 12),
                      ),
                      child: const Text(
                        "CALL",
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(height: 15),

                  Row(
                    children: [
                      Row(
                        children: List.generate(
                          5,
                          (index) => const Icon(
                            Icons.star_border,
                            color: Colors.grey,
                            size: 20,
                          ),
                        ),
                      ),
                      const SizedBox(width: 8),
                      const Text(
                        "(0 reviews)",
                        style: TextStyle(color: Colors.grey),
                      ),
                    ],
                  ),
                  const SizedBox(height: 10),
                  const Text(
                    "No reviews yet.",
                    style: TextStyle(color: Colors.grey),
                  ),
                ],
              ),
            ),

            Container(
              width: double.infinity,
              margin: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
              child: ElevatedButton.icon(
                onPressed: _showReportDialog,
                icon: const Icon(Icons.flag, color: Colors.white, size: 18),
                label: const Text(
                  "Report this Ad",
                  style: TextStyle(
                    color: Colors.white,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFFD9534F),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(4),
                  ),
                  padding: const EdgeInsets.symmetric(vertical: 14),
                ),
              ),
            ),
            const SizedBox(height: 20),
          ],
        ),
      ),
    );
  }
}
