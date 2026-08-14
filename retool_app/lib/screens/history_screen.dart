import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config.dart';
import '../services/auth_service.dart';
import 'product_detail_screen.dart';

class HistoryScreen extends StatefulWidget {
  const HistoryScreen({Key? key}) : super(key: key);

  @override
  State<HistoryScreen> createState() => _HistoryScreenState();
}

class _HistoryScreenState extends State<HistoryScreen> {
  List<dynamic> allAds = [];
  List<dynamic> filteredAds = [];
  bool isLoading = true;
  String errorMessage = '';
  String? currentUserId;

  String selectedFilter = 'all'; // all, active, sold, pending
  String searchQuery = '';
  final TextEditingController _searchController = TextEditingController();

  int totalCount = 0;
  int activeCount = 0;
  int soldCount = 0;
  double totalValue = 0.0;

  @override
  void initState() {
    super.initState();
    _loadUserAndHistory();
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  Future<void> _loadUserAndHistory() async {
    setState(() {
      isLoading = true;
      errorMessage = '';
    });

    try {
      SharedPreferences prefs = await SharedPreferences.getInstance();
      dynamic rawUserId = prefs.get('user_id');

      if (rawUserId == null || rawUserId.toString().isEmpty) {
        final storedUidInt = await AuthService.getUserId();
        if (storedUidInt != null && storedUidInt > 0) {
          rawUserId = storedUidInt.toString();
        }
      }

      if (rawUserId != null && rawUserId.toString().isNotEmpty) {
        currentUserId = rawUserId.toString();
        await fetchHistory(currentUserId!);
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

  Future<void> fetchHistory(String userId) async {
    try {
      final url = Uri.parse('${AppConfig.apiUrl}/get_my_ads.php?user_id=$userId');
      final response = await http.get(url);

      if (response.statusCode == 200) {
        if (response.body.trim().startsWith('{') || response.body.trim().startsWith('[')) {
          final data = json.decode(response.body);
          if (data['status'] == true) {
            List<dynamic> fetched = data['data'] ?? [];
            _calculateMetrics(fetched);
            setState(() {
              allAds = fetched;
              _applyFilters();
              isLoading = false;
            });
          } else {
            setState(() {
              allAds = [];
              filteredAds = [];
              _calculateMetrics([]);
              isLoading = false;
            });
          }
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

  void _calculateMetrics(List<dynamic> items) {
    int active = 0;
    int sold = 0;
    double sumValue = 0.0;

    for (var item in items) {
      String status = (item['ads_status'] ?? '1').toString();
      String approve = (item['approve'] ?? '1').toString();
      String hide = (item['hide_by_admin'] ?? '0').toString();
      var deactiveDate = item['deactive_date'];

      double price = double.tryParse((item['price'] ?? '0').toString()) ?? 0.0;
      sumValue += price;

      if (status == '1' && approve == '1' && hide == '0') {
        active++;
      } else if (status == '0' || (deactiveDate != null && deactiveDate.toString().isNotEmpty)) {
        sold++;
      }
    }

    totalCount = items.length;
    activeCount = active;
    soldCount = sold;
    totalValue = sumValue;
  }

  void _applyFilters() {
    List<dynamic> result = List.from(allAds);

    // Apply status filter
    if (selectedFilter == 'active') {
      result = result.where((item) {
        String status = (item['ads_status'] ?? '1').toString();
        String approve = (item['approve'] ?? '1').toString();
        String hide = (item['hide_by_admin'] ?? '0').toString();
        return status == '1' && approve == '1' && hide == '0';
      }).toList();
    } else if (selectedFilter == 'sold') {
      result = result.where((item) {
        String status = (item['ads_status'] ?? '1').toString();
        var deactiveDate = item['deactive_date'];
        return status == '0' || (deactiveDate != null && deactiveDate.toString().isNotEmpty);
      }).toList();
    } else if (selectedFilter == 'pending') {
      result = result.where((item) {
        String approve = (item['approve'] ?? '1').toString();
        return approve != '1';
      }).toList();
    }

    // Apply search filter
    if (searchQuery.trim().isNotEmpty) {
      String query = searchQuery.trim().toLowerCase();
      result = result.where((item) {
        String title = (item['ads_title'] ?? '').toString().toLowerCase();
        String desc = (item['description'] ?? '').toString().toLowerCase();
        return title.contains(query) || desc.contains(query);
      }).toList();
    }

    setState(() {
      filteredAds = result;
    });
  }

  Future<void> _toggleAdStatus(String aid, String currentStatus) async {
    String newStatus = (currentStatus == '1' || currentStatus == '1') ? '0' : '1';
    try {
      final response = await http.post(
        Uri.parse('${AppConfig.apiUrl}/update_ad_status.php'),
        body: {
          'aid': aid,
          'status': newStatus,
        },
      );
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == true || data['status'] == 'success') {
          if (!mounted) return;
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(newStatus == '1' ? 'Post-ka waa la shiday (Active).' : 'Post-ka waxaa loo calaamadeeyay iib (Sold).'),
              backgroundColor: Colors.green,
            ),
          );
          if (currentUserId != null) {
            fetchHistory(currentUserId!);
          }
        }
      }
    } catch (e) {
      debugPrint('Error toggling ad status: $e');
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF5F5F5),
      appBar: AppBar(
        backgroundColor: const Color(0xFF131F3D),
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.white),
        title: const Text(
          'Activity & Post History',
          style: TextStyle(
            fontSize: 18,
            fontWeight: FontWeight.bold,
            color: Colors.white,
          ),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh, color: Colors.white),
            onPressed: () {
              if (currentUserId != null) fetchHistory(currentUserId!);
            },
            tooltip: 'Cusbooneysii',
          )
        ],
      ),
      body: isLoading
          ? const Center(child: CircularProgressIndicator(color: Color(0xFF131F3D)))
          : errorMessage.isNotEmpty
              ? Center(
                  child: Padding(
                    padding: const EdgeInsets.all(20.0),
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        const Icon(Icons.error_outline, size: 60, color: Colors.red),
                        const SizedBox(height: 12),
                        Text(
                          errorMessage,
                          textAlign: TextAlign.center,
                          style: const TextStyle(fontSize: 15, color: Colors.black87),
                        ),
                        const SizedBox(height: 16),
                        ElevatedButton.icon(
                          style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFF131F3D)),
                          onPressed: _loadUserAndHistory,
                          icon: const Icon(Icons.refresh, color: Colors.white),
                          label: const Text('Iskuday mar kale', style: TextStyle(color: Colors.white)),
                        )
                      ],
                    ),
                  ),
                )
              : RefreshIndicator(
                  onRefresh: () async {
                    if (currentUserId != null) await fetchHistory(currentUserId!);
                  },
                  color: const Color(0xFF131F3D),
                  child: SingleChildScrollView(
                    physics: const AlwaysScrollableScrollPhysics(),
                    padding: const EdgeInsets.all(16),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        // 1. Metric Cards Grid
                        _buildMetricCards(),
                        const SizedBox(height: 16),

                        // 2. Search & Filter Bar
                        _buildSearchAndFilterBar(),
                        const SizedBox(height: 16),

                        // 3. Section Title
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text(
                              'History Logs (${filteredAds.length})',
                              style: const TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.bold,
                                color: Color(0xFF131F3D),
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 12),

                        // 4. List View of History Cards
                        filteredAds.isEmpty
                            ? _buildEmptyState()
                            : ListView.builder(
                                shrinkWrap: true,
                                physics: const NeverScrollableScrollPhysics(),
                                itemCount: filteredAds.length,
                                itemBuilder: (context, index) {
                                  final item = filteredAds[index];
                                  return _buildHistoryCard(item);
                                },
                              ),
                      ],
                    ),
                  ),
                ),
    );
  }

  Widget _buildMetricCards() {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.04),
            blurRadius: 8,
            offset: const Offset(0, 2),
          )
        ],
      ),
      child: Row(
        children: [
          _buildSingleMetric('Total Posts', totalCount.toString(), Icons.history, const Color(0xFF2E76B9)),
          _buildVerticalDivider(),
          _buildSingleMetric('Active Ads', activeCount.toString(), Icons.check_circle_outline, Colors.green),
          _buildVerticalDivider(),
          _buildSingleMetric('Sold / Inactive', soldCount.toString(), Icons.label_outlined, Colors.orange),
          _buildVerticalDivider(),
          _buildSingleMetric('Total Value', '\$${totalValue.toStringAsFixed(0)}', Icons.monetization_on_outlined, Colors.teal),
        ],
      ),
    );
  }

  Widget _buildSingleMetric(String title, String value, IconData icon, Color color) {
    return Expanded(
      child: Column(
        children: [
          Icon(icon, color: color, size: 22),
          const SizedBox(height: 4),
          Text(
            value,
            style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 15, color: Color(0xFF131F3D)),
          ),
          const SizedBox(height: 2),
          Text(
            title,
            textAlign: TextAlign.center,
            style: const TextStyle(fontSize: 10, color: Colors.grey),
          ),
        ],
      ),
    );
  }

  Widget _buildVerticalDivider() {
    return Container(
      height: 35,
      width: 1,
      color: Colors.grey.shade300,
    );
  }

  Widget _buildSearchAndFilterBar() {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.04),
            blurRadius: 8,
            offset: const Offset(0, 2),
          )
        ],
      ),
      child: Column(
        children: [
          // Search Field
          TextField(
            controller: _searchController,
            onChanged: (val) {
              searchQuery = val;
              _applyFilters();
            },
            decoration: InputDecoration(
              hintText: 'Search history titles...',
              prefixIcon: const Icon(Icons.search, color: Colors.grey),
              suffixIcon: searchQuery.isNotEmpty
                  ? IconButton(
                      icon: const Icon(Icons.clear, size: 18),
                      onPressed: () {
                        _searchController.clear();
                        searchQuery = '';
                        _applyFilters();
                      },
                    )
                  : null,
              contentPadding: const EdgeInsets.symmetric(vertical: 10, horizontal: 12),
              filled: true,
              fillColor: const Color(0xFFF8F9FA),
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(8),
                borderSide: BorderSide(color: Colors.grey.shade300),
              ),
              enabledBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(8),
                borderSide: BorderSide(color: Colors.grey.shade300),
              ),
            ),
          ),
          const SizedBox(height: 10),
          // Filter Chips
          SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            child: Row(
              children: [
                _buildFilterChip('All', 'all'),
                const SizedBox(width: 8),
                _buildFilterChip('Active', 'active'),
                const SizedBox(width: 8),
                _buildFilterChip('Sold / Inactive', 'sold'),
                const SizedBox(width: 8),
                _buildFilterChip('Pending', 'pending'),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildFilterChip(String label, String value) {
    bool isSelected = selectedFilter == value;
    return ChoiceChip(
      label: Text(
        label,
        style: TextStyle(
          fontSize: 12,
          fontWeight: isSelected ? FontWeight.bold : FontWeight.normal,
          color: isSelected ? Colors.white : Colors.black87,
        ),
      ),
      selected: isSelected,
      selectedColor: const Color(0xFF131F3D),
      backgroundColor: const Color(0xFFEEEEEE),
      onSelected: (bool selected) {
        if (selected) {
          setState(() {
            selectedFilter = value;
          });
          _applyFilters();
        }
      },
    );
  }

  Widget _buildHistoryCard(Map<String, dynamic> item) {
    String aid = (item['aid'] ?? '').toString();
    String title = item['ads_title'] ?? 'No Title';
    String price = item['price']?.toString() ?? '0';
    String dateStr = item['ads_date'] ?? '';
    String status = (item['ads_status'] ?? '1').toString();
    String approve = (item['approve'] ?? '1').toString();
    String hide = (item['hide_by_admin'] ?? '0').toString();
    String? featuredImg = item['featured_img'];
    String? adsImg = item['ads_img'];

    String displayImg = '';
    if (featuredImg != null && featuredImg.isNotEmpty) {
      displayImg = featuredImg;
    } else if (adsImg != null && adsImg.isNotEmpty) {
      displayImg = adsImg.split(',')[0];
    }

    String imgUrl = displayImg.isNotEmpty ? "${AppConfig.postImgPath}/$displayImg" : '';

    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: const Color(0xFFEBEBEB)),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.03),
            blurRadius: 6,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(12),
            child: Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Thumbnail Image
                ClipRRect(
                  borderRadius: BorderRadius.circular(8),
                  child: Container(
                    width: 80,
                    height: 80,
                    color: Colors.grey.shade200,
                    child: imgUrl.isNotEmpty
                        ? Image.network(
                            imgUrl,
                            fit: BoxFit.cover,
                            errorBuilder: (context, error, stackTrace) => const Icon(Icons.broken_image, color: Colors.grey),
                          )
                        : const Icon(Icons.image, color: Colors.grey),
                  ),
                ),
                const SizedBox(width: 12),
                // Ad details
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          _buildStatusBadge(status, approve, hide),
                          if (dateStr.isNotEmpty)
                            Text(
                              dateStr,
                              style: const TextStyle(fontSize: 11, color: Colors.grey),
                            ),
                        ],
                      ),
                      const SizedBox(height: 6),
                      Text(
                        title,
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                        style: const TextStyle(
                          fontSize: 15,
                          fontWeight: FontWeight.bold,
                          color: Color(0xFF222222),
                        ),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        '\$$price',
                        style: const TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                          color: Colors.green,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          const Divider(height: 1, color: Color(0xFFF0F0F0)),
          // Action Buttons
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                TextButton.icon(
                  onPressed: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) => ProductDetailScreen(adId: aid),
                      ),
                    );
                  },
                  icon: const Icon(Icons.visibility_outlined, size: 18, color: Color(0xFF2E76B9)),
                  label: const Text('Preview', style: TextStyle(color: Color(0xFF2E76B9), fontSize: 13)),
                ),
                OutlinedButton.icon(
                  style: OutlinedButton.styleFrom(
                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                    side: BorderSide(color: status == '1' ? Colors.orange : Colors.green),
                  ),
                  onPressed: () => _toggleAdStatus(aid, status),
                  icon: Icon(
                    status == '1' ? Icons.check_circle : Icons.refresh,
                    size: 16,
                    color: status == '1' ? Colors.orange : Colors.green,
                  ),
                  label: Text(
                    status == '1' ? 'Mark Sold' : 'Reactivate',
                    style: TextStyle(
                      fontSize: 12,
                      color: status == '1' ? Colors.orange : Colors.green,
                    ),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildStatusBadge(String status, String approve, String hide) {
    Color badgeColor;
    String badgeText;

    if (hide == '1') {
      badgeColor = Colors.red;
      badgeText = 'Hidden';
    } else if (approve != '1') {
      badgeColor = Colors.orange;
      badgeText = 'Pending';
    } else if (status == '1') {
      badgeColor = Colors.green;
      badgeText = 'Active';
    } else {
      badgeColor = Colors.grey;
      badgeText = 'Sold';
    }

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
      decoration: BoxDecoration(
        color: badgeColor.withOpacity(0.15),
        borderRadius: BorderRadius.circular(4),
      ),
      child: Text(
        badgeText,
        style: TextStyle(
          color: badgeColor,
          fontSize: 11,
          fontWeight: FontWeight.bold,
        ),
      ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(30.0),
        child: Column(
          children: const [
            Icon(Icons.history_toggle_off, size: 60, color: Colors.grey),
            SizedBox(height: 12),
            Text(
              'Wax taariikh ama post ah oo la helay ma jiro.',
              textAlign: TextAlign.center,
              style: TextStyle(fontSize: 15, color: Colors.grey, fontWeight: FontWeight.w600),
            ),
          ],
        ),
      ),
    );
  }
}
