import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import '../config.dart';
import '../services/favorite_service.dart';
import 'product_detail_screen.dart';

class SearchResultsScreen extends StatefulWidget {
  final String initialQuery;

  const SearchResultsScreen({
    Key? key,
    required this.initialQuery,
  }) : super(key: key);

  @override
  State<SearchResultsScreen> createState() => _SearchResultsScreenState();
}

class _SearchResultsScreenState extends State<SearchResultsScreen> {
  late TextEditingController _searchController;
  List<dynamic> products = [];
  bool isLoading = true;
  String errorMessage = "";
  String currentQuery = "";

  @override
  void initState() {
    super.initState();
    currentQuery = widget.initialQuery;
    _searchController = TextEditingController(text: currentQuery);
    fetchSearchResults(currentQuery);
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  Future<void> fetchSearchResults(String query) async {
    if (query.trim().isEmpty) {
      setState(() {
        products = [];
        isLoading = false;
        errorMessage = "Fadlan qor erayga aad rabto inaad raadiso.";
      });
      return;
    }

    setState(() {
      isLoading = true;
      errorMessage = "";
      currentQuery = query;
    });

    try {
      final encodedQuery = Uri.encodeComponent(query.trim());
      final url = "${AppConfig.searchUrl}?query=$encodedQuery";
      final response = await http.get(Uri.parse(url));

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['success'] == true) {
          setState(() {
            products = data['products'] ?? [];
            isLoading = false;
          });
        } else {
          setState(() {
            errorMessage = data['message'] ?? "Cillad ayaa dhacday";
            isLoading = false;
          });
        }
      } else {
        setState(() {
          isLoading = false;
          errorMessage =
              "Cillad internet/API (Status: ${response.statusCode}).";
        });
      }
    } catch (e) {
      setState(() {
        isLoading = false;
        errorMessage = "Cillad ayaa dhacday: $e";
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFFCDAD7),
      appBar: AppBar(
        backgroundColor: const Color(0xFF131F3D),
        elevation: 1,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: Colors.white),
          onPressed: () => Navigator.pop(context),
        ),
        title: Container(
          height: 42,
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.circular(4),
          ),
          child: TextField(
            controller: _searchController,
            textInputAction: TextInputAction.search,
            onChanged: (val) {
              setState(() {});
            },
            onSubmitted: (val) {
              fetchSearchResults(val);
            },
            decoration: InputDecoration(
              hintText: 'Raadi buugaag, laptops...',
              hintStyle: const TextStyle(color: Colors.grey, fontSize: 14),
              prefixIcon: const Icon(Icons.search, color: Color(0xFF2E76B9)),
              suffixIcon: _searchController.text.isNotEmpty
                  ? IconButton(
                      icon: const Icon(Icons.clear, color: Colors.grey, size: 18),
                      onPressed: () {
                        _searchController.clear();
                        setState(() {});
                      },
                    )
                  : null,
              border: InputBorder.none,
              contentPadding: const EdgeInsets.symmetric(vertical: 10),
            ),
          ),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.search, color: Colors.white),
            onPressed: () {
              fetchSearchResults(_searchController.text);
            },
          ),
        ],
      ),
      body: isLoading
          ? const Center(
              child: CircularProgressIndicator(color: Color(0xFF131F3D)),
            )
          : errorMessage.isNotEmpty
              ? Center(
                  child: Padding(
                    padding: const EdgeInsets.all(20.0),
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        const Icon(Icons.error_outline,
                            size: 60, color: Colors.red),
                        const SizedBox(height: 12),
                        Text(
                          errorMessage,
                          textAlign: TextAlign.center,
                          style: const TextStyle(fontSize: 16, color: Colors.red),
                        ),
                      ],
                    ),
                  ),
                )
              : products.isEmpty
                  ? Center(
                      child: Padding(
                        padding: const EdgeInsets.all(20.0),
                        child: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            const Icon(Icons.search_off,
                                size: 60, color: Color(0xFF131F3D)),
                            const SizedBox(height: 12),
                            Text(
                              "Lama helin wax alaab ah oo u dhigma \"$currentQuery\"",
                              textAlign: TextAlign.center,
                              style: const TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.bold,
                                color: Color(0xFF131F3D),
                              ),
                            ),
                            const SizedBox(height: 6),
                            const Text(
                              "Fadlan isku day eray kale.",
                              style: TextStyle(fontSize: 14, color: Colors.grey),
                            ),
                          ],
                        ),
                      ),
                    )
                  : Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Padding(
                          padding: const EdgeInsets.only(
                              left: 16.0, top: 12.0, right: 16.0, bottom: 4.0),
                          child: Text(
                            "Waxaa la helay ${products.length} alaab ah (\"$currentQuery\")",
                            style: const TextStyle(
                              fontSize: 14,
                              fontWeight: FontWeight.bold,
                              color: Color(0xFF131F3D),
                            ),
                          ),
                        ),
                        Expanded(
                          child: GridView.builder(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 12, vertical: 10),
                            gridDelegate:
                                const SliverGridDelegateWithFixedCrossAxisCount(
                              crossAxisCount: 2,
                              childAspectRatio: 0.76,
                              crossAxisSpacing: 12,
                              mainAxisSpacing: 12,
                            ),
                            itemCount: products.length,
                            itemBuilder: (context, index) {
                              final product = products[index];
                              final bool isFeatured =
                                  product['is_featured'] == true ||
                                      product['isfeatured'] == true ||
                                      product['is_featured'] == 1 ||
                                      product['isfeatured'] == 1 ||
                                      product['is_featured'] == '1' ||
                                      product['isfeatured'] == '1';

                              String mainImg = '';
                              if (product['image'] != null &&
                                  product['image'].toString().isNotEmpty) {
                                mainImg = product['image']
                                    .toString()
                                    .split(',')[0]
                                    .trim();
                              } else if (product['img'] != null &&
                                  product['img'].toString().isNotEmpty) {
                                mainImg = product['img']
                                    .toString()
                                    .split(',')[0]
                                    .trim();
                              }

                              return InkWell(
                                onTap: () {
                                  Navigator.push(
                                    context,
                                    MaterialPageRoute(
                                      builder: (context) => ProductDetailScreen(
                                        adId: (product['id'] ??
                                                product['aid'] ??
                                                '')
                                            .toString(),
                                      ),
                                    ),
                                  );
                                },
                                child: Container(
                                  decoration: BoxDecoration(
                                    color: Colors.white,
                                    borderRadius: BorderRadius.circular(4),
                                    border: Border.all(
                                        color: Colors.grey.shade300),
                                  ),
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Expanded(
                                        child: Stack(
                                          children: [
                                            Container(
                                              width: double.infinity,
                                              height: double.infinity,
                                              child: mainImg.isNotEmpty
                                                  ? Image.network(
                                                      mainImg.startsWith('http')
                                                          ? mainImg
                                                          : "${AppConfig.postImgPath}/$mainImg",
                                                      fit: BoxFit.cover,
                                                      errorBuilder: (c, e, s) =>
                                                          const Icon(
                                                        Icons.broken_image,
                                                        size: 45,
                                                        color: Colors.grey,
                                                      ),
                                                    )
                                                  : const Icon(
                                                      Icons.image,
                                                      size: 45,
                                                      color: Colors.grey,
                                                    ),
                                            ),
                                            if (isFeatured)
                                              Positioned(
                                                top: 6,
                                                left: 6,
                                                child: Container(
                                                  padding:
                                                      const EdgeInsets.symmetric(
                                                    horizontal: 6,
                                                    vertical: 3,
                                                  ),
                                                  decoration: BoxDecoration(
                                                    color: Colors.orange[800],
                                                    borderRadius:
                                                        BorderRadius.circular(3),
                                                  ),
                                                  child: const Row(
                                                    mainAxisSize:
                                                        MainAxisSize.min,
                                                    children: [
                                                      Icon(
                                                        Icons.star,
                                                        size: 11,
                                                        color: Colors.white,
                                                      ),
                                                      SizedBox(width: 3),
                                                      Text(
                                                        'FEATURED',
                                                        style: TextStyle(
                                                          color: Colors.white,
                                                          fontSize: 9,
                                                          fontWeight:
                                                              FontWeight.bold,
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                ),
                                              ),
                                            Positioned(
                                              top: 6,
                                              right: 6,
                                              child:
                                                  ValueListenableBuilder<Set<int>>(
                                                valueListenable: FavoriteService
                                                    .favoriteIdsNotifier,
                                                builder:
                                                    (context, favIds, child) {
                                                  final int adId = int.tryParse(
                                                          (product['id'] ??
                                                                  product[
                                                                      'aid'] ??
                                                                  '')
                                                              .toString()) ??
                                                      0;
                                                  final bool isFav =
                                                      favIds.contains(adId);
                                                  return GestureDetector(
                                                    onTap: () {
                                                      FavoriteService
                                                          .toggleFavorite(
                                                              context, adId);
                                                    },
                                                    child: CircleAvatar(
                                                      radius: 14,
                                                      backgroundColor:
                                                          Colors.white,
                                                      child: Icon(
                                                        isFav
                                                            ? Icons.favorite
                                                            : Icons.favorite_border,
                                                        color: isFav
                                                            ? Colors.red
                                                            : Colors.grey,
                                                        size: 16,
                                                      ),
                                                    ),
                                                  );
                                                },
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                      Padding(
                                        padding: const EdgeInsets.all(8.0),
                                        child: Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Text(
                                              "\$${product['price'] ?? '0'}",
                                              style: const TextStyle(
                                                fontWeight: FontWeight.bold,
                                                fontSize: 16,
                                              ),
                                            ),
                                            const SizedBox(height: 2),
                                            Text(
                                              (product['title'] ??
                                                      product['ads_title'] ??
                                                      '')
                                                  .toString(),
                                              maxLines: 1,
                                              overflow: TextOverflow.ellipsis,
                                              style:
                                                  const TextStyle(fontSize: 13),
                                            ),
                                            const SizedBox(height: 12),
                                            Text(
                                              (product['location'] ?? '')
                                                  .toString(),
                                              style: const TextStyle(
                                                fontSize: 11,
                                                color: Colors.grey,
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              );
                            },
                          ),
                        ),
                      ],
                    ),
    );
  }
}
