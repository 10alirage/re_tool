import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config.dart';
import '../services/subscription_service.dart';
import 'add_post_screen.dart';
import 'edit_post_screen.dart';
import 'product_detail_screen.dart';

class MyAdsScreen extends StatefulWidget {
  const MyAdsScreen({Key? key}) : super(key: key);

  @override
  _MyAdsScreenState createState() => _MyAdsScreenState();
}

class _MyAdsScreenState extends State<MyAdsScreen> {
  List adsList = [];
  bool isLoading = true;
  String errorMessage = '';
  String? currentUserId;

  @override
  void initState() {
    super.initState();
    _loadUserAndAds();
  }

  // 1. Load User ID from SharedPreferences and Fetch Ads
  Future<void> _loadUserAndAds() async {
    try {
      SharedPreferences prefs = await SharedPreferences.getInstance();
      dynamic rawUserId = prefs.get('user_id');

      setState(() {
        if (rawUserId != null) {
          currentUserId = rawUserId.toString();
        } else {
          currentUserId = null;
        }
      });

      if (currentUserId != null) {
        await fetchMyAds(currentUserId!);
      } else {
        setState(() {
          isLoading = false;
          errorMessage = 'Fadlan dib u soo gal (Login), User ID lama helin.';
        });
      }
    } catch (e) {
      setState(() {
        isLoading = false;
        errorMessage = 'Cilad ayaa dhacday: $e';
      });
    }
  }

  // 2. Fetch Ads from PHP backend
  Future<void> fetchMyAds(String userId) async {
    try {
      final url = Uri.parse(
        '${AppConfig.apiUrl}/get_my_ads.php?user_id=$userId',
      );
      final response = await http.get(url);

      if (response.statusCode == 200) {
        if (response.body.trim().startsWith('{') ||
            response.body.trim().startsWith('[')) {
          final data = json.decode(response.body);
          setState(() {
            if (data['status'] == true) {
              adsList = data['data'] ?? [];
            } else {
              adsList = [];
            }
            isLoading = false;
          });
        } else {
          setState(() {
            isLoading = false;
            errorMessage = 'Server-ku wuxuu soo celiyay qoraal aan ahayn JSON.';
          });
        }
      } else {
        setState(() {
          isLoading = false;
          errorMessage = 'Server error: ${response.statusCode}';
        });
      }
    } catch (e) {
      setState(() {
        isLoading = false;
        errorMessage = 'Cilad xiriirka ah: $e';
      });
    }
  }

  // 3. Toggle Status (Active / Sold) API Call
  Future<void> _toggleAdStatus(String aid, String currentStatus) async {
    // Haddii uu '1' yahay (Active) waxaa la ka dhigayaa '0' (Sold/Deactive) iyo caksigeeda
    String newStatus = (currentStatus.toString() == '1') ? '0' : '1';

    try {
      // Beddel URL-kan oo ku hagaaji halka uu ku jiro script-kaaga PHP ee badalaya status-ka
      final url = Uri.parse('${AppConfig.apiUrl}/update_ad_status.php');
      final response = await http.post(
        url,
        body: {'aid': aid, 'status': newStatus},
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == true) {
          // Dib u soo cajiib xogta si uu screen-ka u cusboonaado
          if (currentUserId != null) {
            fetchMyAds(currentUserId!);
          }
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(data['message'] ?? 'Status-kii waa la beddelay!'),
              backgroundColor: Colors.green,
            ),
          );
        } else {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(data['message'] ?? 'Waa la waayay guul!'),
              backgroundColor: Colors.red,
            ),
          );
        }
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Cilad ayaa dhacday: $e'),
          backgroundColor: Colors.red,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF4F6F8),
      appBar: AppBar(
        title: const Text(
          'My Ads',
          style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold),
        ),
        backgroundColor: const Color(0xFF16748C),
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: isLoading
          ? const Center(
              child: CircularProgressIndicator(color: Color(0xFF16748C)),
            )
          : errorMessage.isNotEmpty
          ? Center(
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Text(
                  errorMessage,
                  textAlign: TextAlign.center,
                  style: const TextStyle(
                    color: Colors.red,
                    fontSize: 16,
                    fontWeight: FontWeight.w600,
                  ),
                ),
              ),
            )
          : adsList.isEmpty
          ? Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  const Icon(
                    Icons.inbox_outlined,
                    size: 80,
                    color: Colors.grey,
                  ),
                  const SizedBox(height: 10),
                  const Text(
                    'Ma jiro xayeysiis aad soo gelisay halkan!',
                    style: TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                      color: Colors.black87,
                    ),
                  ),
                  const SizedBox(height: 15),
                  ElevatedButton(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: const Color(0xFF16748C),
                      padding: const EdgeInsets.symmetric(
                        horizontal: 24,
                        vertical: 12,
                      ),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(8),
                      ),
                    ),
                    onPressed: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(
                          builder: (context) => const AddPostScreen(),
                        ),
                      ).then((_) {
                        if (currentUserId != null) {
                          setState(() => isLoading = true);
                          fetchMyAds(currentUserId!);
                        }
                      });
                    },
                    child: const Text(
                      'Start Selling',
                      style: TextStyle(
                        color: Colors.white,
                        fontSize: 16,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ),
                ],
              ),
            )
          : ListView.builder(
              padding: const EdgeInsets.all(12),
              itemCount: adsList.length,
              itemBuilder: (context, index) {
                final ad = adsList[index];

                // Hubinta Status-ka (1 = Active, 0 ama wax kale = Sold/Deactive)
                bool isActive =
                    ad['ads_status'] == '1' || ad['ads_status'] == 1;

                // Hubinta haddii uu featured yahay (Backward Compatibility & Active Check)
                String? toDate = ad['to_date']?.toString();
                bool isFeatured = false;

                if (ad['is_featured'] == true ||
                    ad['is_featured'] == 1 ||
                    ad['is_featured'] == '1' ||
                    ad['isfeatured'] == true ||
                    ad['isfeatured'] == 1 ||
                    ad['isfeatured'] == '1') {
                  isFeatured = true;
                } else if (toDate != null && toDate.isNotEmpty) {
                  try {
                    DateTime endDate = DateTime.parse(toDate);
                    DateTime now = DateTime.now();
                    DateTime today = DateTime(now.year, now.month, now.day);
                    if (!endDate.isBefore(today)) {
                      isFeatured = true;
                    }
                  } catch (_) {
                    isFeatured = true;
                  }
                }

                return Container(
                  margin: const EdgeInsets.only(bottom: 15),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(15),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withOpacity(0.05),
                        blurRadius: 10,
                        offset: const Offset(0, 4),
                      ),
                    ],
                  ),
                  child: Padding(
                    padding: const EdgeInsets.all(14.0),
                    child: Column(
                      children: [
                        Row(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            // Sawirka Xayeysiiska iyo Star Icon haddii uu featured yahay
                            Stack(
                              children: [
                                ClipRRect(
                                  borderRadius: BorderRadius.circular(12),
                                  child: Image.network(
                                    '${AppConfig.postImgPath}/${ad['featured_img']}',
                                    width: 110,
                                    height: 110,
                                    fit: BoxFit.cover,
                                    errorBuilder:
                                        (context, error, stackTrace) =>
                                            Container(
                                              width: 110,
                                              height: 110,
                                              color: Colors.grey[200],
                                              child: const Icon(
                                                Icons.image_not_supported,
                                                color: Colors.grey,
                                              ),
                                            ),
                                  ),
                                ),
                                if (isFeatured)
                                  Positioned(
                                    top: 6,
                                    left: 6,
                                    child: Container(
                                      padding: const EdgeInsets.all(4),
                                      decoration: const BoxDecoration(
                                        color: Colors.amber,
                                        shape: BoxShape.circle,
                                      ),
                                      child: const Icon(
                                        Icons.star,
                                        size: 16,
                                        color: Colors.white,
                                      ),
                                    ),
                                  ),
                              ],
                            ),
                            const SizedBox(width: 12),
                            // Magaca, Qiimaha iyo Status-ka
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    ad['ads_title'] ?? 'No Title',
                                    style: const TextStyle(
                                      fontSize: 18,
                                      fontWeight: FontWeight.bold,
                                      color: Colors.black87,
                                    ),
                                  ),
                                  const SizedBox(height: 4),
                                  Text(
                                    '\$${ad['price'] ?? '0'}',
                                    style: const TextStyle(
                                      fontSize: 19,
                                      fontWeight: FontWeight.w900,
                                      color: Color(0xFF16748C),
                                    ),
                                  ),
                                  const SizedBox(height: 6),
                                  // Status Badge (Active / Sold)
                                  Container(
                                    padding: const EdgeInsets.symmetric(
                                      horizontal: 10,
                                      vertical: 3,
                                    ),
                                    decoration: BoxDecoration(
                                      color: isActive
                                          ? Colors.green.withOpacity(0.1)
                                          : Colors.red.withOpacity(0.1),
                                      borderRadius: BorderRadius.circular(6),
                                    ),
                                    child: Row(
                                      mainAxisSize: MainAxisSize.min,
                                      children: [
                                        Icon(
                                          isActive
                                              ? Icons.circle
                                              : Icons.cancel,
                                          size: 10,
                                          color: isActive
                                              ? Colors.green
                                              : Colors.red,
                                        ),
                                        const SizedBox(width: 5),
                                        Text(
                                          isActive ? 'Active' : 'Sold',
                                          style: TextStyle(
                                            color: isActive
                                                ? Colors.green[700]
                                                : Colors.red[700],
                                            fontWeight: FontWeight.bold,
                                            fontSize: 12,
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                  const SizedBox(height: 6),
                                  // Taariikhda
                                  Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Row(
                                        children: [
                                          const Icon(
                                            Icons.calendar_today,
                                            size: 13,
                                            color: Colors.grey,
                                          ),
                                          const SizedBox(width: 4),
                                          Text(
                                            'From: ${ad['ads_date'] ?? ''}',
                                            style: const TextStyle(
                                              fontSize: 12,
                                              color: Colors.black54,
                                              fontWeight: FontWeight.w500,
                                            ),
                                          ),
                                        ],
                                      ),
                                      if (isFeatured && toDate != null && toDate.isNotEmpty)
                                        Padding(
                                          padding: const EdgeInsets.only(top: 3),
                                          child: Row(
                                            children: [
                                              const Icon(
                                                Icons.star,
                                                size: 13,
                                                color: Colors.amber,
                                              ),
                                              const SizedBox(width: 4),
                                              Text(
                                                'Featured Until: $toDate',
                                                style: TextStyle(
                                                  fontSize: 12,
                                                  color: Colors.amber[800],
                                                  fontWeight: FontWeight.bold,
                                                ),
                                              ),
                                            ],
                                          ),
                                        ),
                                    ],
                                  ),
                                ],
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 12),

                        // Badhamada Hoose (Preview, Edit, EVC Plus)
                        Row(
                          children: [
                            Expanded(
                              child: OutlinedButton.icon(
                                style: OutlinedButton.styleFrom(
                                  backgroundColor: const Color(0xFFEBF3F5),
                                  side: BorderSide.none,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(8),
                                  ),
                                  padding: const EdgeInsets.symmetric(
                                    vertical: 10,
                                  ),
                                ),
                                onPressed: () {
                                  if (ad['aid'] != null) {
                                    Navigator.push(
                                      context,
                                      MaterialPageRoute(
                                        builder: (context) => ProductDetailScreen(
                                          adId: ad['aid'].toString(),
                                        ),
                                      ),
                                    );
                                  }
                                },
                                icon: const Icon(
                                  Icons.remove_red_eye,
                                  size: 16,
                                  color: Color(0xFF16748C),
                                ),
                                label: const Text(
                                  'Preview',
                                  style: TextStyle(
                                    color: Color(0xFF16748C),
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                              ),
                            ),
                            const SizedBox(width: 8),
                            Expanded(
                              child: OutlinedButton.icon(
                                style: OutlinedButton.styleFrom(
                                  backgroundColor: const Color(0xFFEBF3F5),
                                  side: BorderSide.none,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(8),
                                  ),
                                  padding: const EdgeInsets.symmetric(
                                    vertical: 10,
                                  ),
                                ),
                                onPressed: () {
                                  Navigator.push(
                                    context,
                                    MaterialPageRoute(
                                      builder: (context) => EditPostScreen(ad: ad),
                                    ),
                                  ).then((updated) {
                                    if (updated == true && currentUserId != null) {
                                      setState(() {
                                        isLoading = true;
                                      });
                                      fetchMyAds(currentUserId!);
                                    }
                                  });
                                },
                                icon: const Icon(
                                  Icons.edit,
                                  size: 16,
                                  color: Color(0xFF16748C),
                                ),
                                label: const Text(
                                  'Edit',
                                  style: TextStyle(
                                    color: Color(0xFF16748C),
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                              ),
                            ),
                            const SizedBox(width: 8),
                             Expanded(
                              child: ElevatedButton.icon(
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: isFeatured
                                      ? const Color(0xFFFFF4E5)
                                      : const Color(0xFFE4F9E5),
                                  elevation: 0,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(8),
                                  ),
                                  padding: const EdgeInsets.symmetric(
                                    vertical: 10,
                                  ),
                                ),
                                onPressed: () => _showEvcPaymentModal(ad),
                                icon: Icon(
                                  Icons.rocket_launch,
                                  size: 16,
                                  color: isFeatured ? Colors.orange[800] : Colors.green,
                                ),
                                label: Text(
                                  isFeatured ? 'Promoted' : 'EVC Plus',
                                  style: TextStyle(
                                    color: isFeatured ? Colors.orange[800] : Colors.green,
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 8),

                        // Mark as Sold / Activate Button (Wuxuu beddelaa midabka iyo shaqada iyadoo ku xiran isActive)
                        SizedBox(
                          width: double.infinity,
                          child: ElevatedButton.icon(
                            style: ElevatedButton.styleFrom(
                              backgroundColor: isActive
                                  ? const Color(
                                      0xFFFFECEC,
                                    ) // Guduud khafiif ah haddii uu active yahay (Sold laga dhigayo)
                                  : const Color(
                                      0xFFEBF5EC,
                                    ), // Cagaar khafiif ah haddii uu sold yahay (Activate laga dhigayo)
                              elevation: 0,
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(8),
                              ),
                              padding: const EdgeInsets.symmetric(vertical: 11),
                            ),
                            onPressed: () {
                              // Wuxuu u yeerayaa function-ka beddelaya status-ka
                              _toggleAdStatus(
                                ad['aid'].toString(),
                                ad['ads_status'].toString(),
                              );
                            },
                            icon: Icon(
                              isActive ? Icons.close : Icons.check,
                              size: 18,
                              color: isActive ? Colors.red : Colors.green,
                            ),
                            label: Text(
                              isActive ? 'Mark as Sold' : 'Activate',
                              style: TextStyle(
                                color: isActive ? Colors.red : Colors.green,
                              ),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                );
              },
            ),
    );
  }

  void _showEvcPaymentModal(Map<String, dynamic> ad) async {
    final int aid = int.tryParse(ad['aid']?.toString() ?? '0') ?? 0;
    if (aid <= 0) return;

    List<Map<String, dynamic>> packages =
        await SubscriptionService.getPromotionPackages();
    if (packages.isEmpty) {
      packages = [
        {'id': 2, 'title': 'Weekly', 'price': 10, 'duration': 7},
        {'id': 3, 'title': 'Monthly', 'price': 15, 'duration': 30},
      ];
    }

    int selectedPkgId =
        int.tryParse(packages.first['id']?.toString() ?? '2') ?? 2;
    double selectedPrice =
        double.tryParse(packages.first['price']?.toString() ?? '10') ?? 10.0;

    SharedPreferences prefs = await SharedPreferences.getInstance();
    String defaultPhone =
        prefs.getString('phone') ?? prefs.getString('user_phone') ?? '';
    TextEditingController phoneController =
        TextEditingController(text: defaultPhone);
    bool isSubmitting = false;

    if (!mounted) return;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.white,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setModalState) {
            return Padding(
              padding: EdgeInsets.only(
                top: 20,
                left: 20,
                right: 20,
                bottom: MediaQuery.of(context).viewInsets.bottom + 20,
              ),
              child: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Row(
                          children: const [
                            Icon(
                              Icons.rocket_launch,
                              color: Colors.green,
                              size: 24,
                            ),
                            SizedBox(width: 8),
                            Text(
                              'Promote Ad (EVC Plus)',
                              style: TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.bold,
                                color: Colors.black87,
                              ),
                            ),
                          ],
                        ),
                        IconButton(
                          onPressed: () => Navigator.pop(context),
                          icon: const Icon(Icons.close, color: Colors.grey),
                        ),
                      ],
                    ),
                    const Divider(),
                    const SizedBox(height: 8),
                    Text(
                      'Ad: ${ad['ads_title'] ?? ''}',
                      style: const TextStyle(
                        fontSize: 15,
                        fontWeight: FontWeight.w600,
                        color: Color(0xFF16748C),
                      ),
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                    ),
                    const SizedBox(height: 15),
                    const Text(
                      'Choose Package:',
                      style: TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.bold,
                        color: Colors.black54,
                      ),
                    ),
                    const SizedBox(height: 8),
                    Column(
                      children: packages.map((pkg) {
                        int pkgId =
                            int.tryParse(pkg['id']?.toString() ?? '0') ?? 0;
                        double pkgPrice =
                            double.tryParse(pkg['price']?.toString() ?? '0') ??
                                0.0;
                        int duration =
                            int.tryParse(pkg['duration']?.toString() ?? '0') ??
                                0;
                        String title = pkg['title'] ?? 'Package';

                        bool isSelected = selectedPkgId == pkgId;

                        return Container(
                          margin: const EdgeInsets.only(bottom: 8),
                          decoration: BoxDecoration(
                            color: isSelected
                                ? Colors.green.withOpacity(0.08)
                                : Colors.grey[50],
                            border: Border.all(
                              color: isSelected
                                  ? Colors.green
                                  : Colors.grey.shade300,
                              width: isSelected ? 2 : 1,
                            ),
                            borderRadius: BorderRadius.circular(10),
                          ),
                          child: RadioListTile<int>(
                            value: pkgId,
                            groupValue: selectedPkgId,
                            activeColor: Colors.green,
                            title: Text(
                              '$title ($duration Days)',
                              style:
                                  const TextStyle(fontWeight: FontWeight.bold),
                            ),
                            subtitle: Text('\$$pkgPrice'),
                            onChanged: (val) {
                              if (val != null) {
                                setModalState(() {
                                  selectedPkgId = val;
                                  selectedPrice = pkgPrice;
                                });
                              }
                            },
                          ),
                        );
                      }).toList(),
                    ),
                    const SizedBox(height: 15),
                    const Text(
                      'EVC Plus Phone Number:',
                      style: TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.bold,
                        color: Colors.black54,
                      ),
                    ),
                    const SizedBox(height: 8),
                    TextField(
                      controller: phoneController,
                      keyboardType: TextInputType.phone,
                      decoration: InputDecoration(
                        hintText: 'e.g. 615XXXXXX',
                        prefixIcon: const Icon(
                          Icons.phone_android,
                          color: Colors.green,
                        ),
                        border: OutlineInputBorder(
                          borderRadius: BorderRadius.circular(10),
                        ),
                        contentPadding: const EdgeInsets.symmetric(
                          horizontal: 12,
                          vertical: 14,
                        ),
                      ),
                    ),
                    const SizedBox(height: 20),
                    SizedBox(
                      width: double.infinity,
                      child: ElevatedButton(
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Colors.green,
                          padding: const EdgeInsets.symmetric(vertical: 14),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(10),
                          ),
                        ),
                        onPressed: isSubmitting
                            ? null
                            : () async {
                                String phoneStr = phoneController.text.trim();
                                if (phoneStr.isEmpty) {
                                  ScaffoldMessenger.of(context).showSnackBar(
                                    const SnackBar(
                                      content: Text(
                                        'Fadlan geli nambarka EVC Plus.',
                                      ),
                                    ),
                                  );
                                  return;
                                }

                                setModalState(() {
                                  isSubmitting = true;
                                });

                                final res =
                                    await SubscriptionService
                                        .processAdPromotionPayment(
                                          postId: aid,
                                          packageId: selectedPkgId,
                                          phone: phoneStr,
                                          price: selectedPrice,
                                        );

                                if (mounted) {
                                  Navigator.pop(context);
                                  ScaffoldMessenger.of(context).showSnackBar(
                                    SnackBar(
                                      content: Text(res['message'] ?? 'Done'),
                                      backgroundColor:
                                          res['success'] == true
                                              ? Colors.green
                                              : Colors.red,
                                    ),
                                  );

                                  if (res['success'] == true &&
                                      currentUserId != null) {
                                    fetchMyAds(currentUserId!);
                                  }
                                }
                              },
                        child: isSubmitting
                            ? const SizedBox(
                              height: 20,
                              width: 20,
                              child: CircularProgressIndicator(
                                color: Colors.white,
                                strokeWidth: 2,
                              ),
                            )
                            : Text(
                              'Pay \$$selectedPrice via EVC Plus',
                              style: const TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.bold,
                                color: Colors.white,
                              ),
                            ),
                      ),
                    ),
                  ],
                ),
              ),
            );
          },
        );
      },
    );
  }
}
