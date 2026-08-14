import 'package:flutter/material.dart';
import 'dart:convert';
import 'package:http/http.dart' as http;
import '../services/auth_service.dart';
import '../config.dart';
import 'product_detail_screen.dart';
import 'edit_profile_screen.dart';
import 'login_screen.dart';
import 'setting_screen.dart';
import 'my_ads_screen.dart';
import 'add_post_screen.dart';
import 'category_products_screen.dart';
import 'conversations_list_screen.dart';
import 'search_results_screen.dart';
import '../services/favorite_service.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({Key? key}) : super(key: key);

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  final TextEditingController _homeSearchController = TextEditingController();
  List<dynamic> categories = [];
  List<dynamic> products = [];
  bool isLoading = true;
  bool isLoggedIn = false;

  String userName = '';
  String userEmail = '';
  String userAvatar = '';

  @override
  void initState() {
    super.initState();
    checkLoginStatus();
    fetchHomeData();
  }

  @override
  void dispose() {
    _homeSearchController.dispose();
    super.dispose();
  }

  void _performSearch() {
    final query = _homeSearchController.text.trim();
    if (query.isNotEmpty) {
      Navigator.push(
        context,
        MaterialPageRoute(
          builder: (context) => SearchResultsScreen(initialQuery: query),
        ),
      );
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Fadlan qor erayga aad rabto inaad raadiso.'),
          duration: Duration(seconds: 2),
        ),
      );
    }
  }

  Future<void> checkLoginStatus() async {
    try {
      final token = await AuthService.getToken();
      final name = await AuthService.getUserName();
      final email = await AuthService.getUserEmail();
      final avatar = await AuthService.getUserAvatar();

      setState(() {
        isLoggedIn = token != null && token.isNotEmpty;
        userName = name ?? 'User';
        userEmail = email ?? '';
        userAvatar = avatar ?? '';
      });
    } catch (e) {
      setState(() {
        isLoggedIn = false;
        userName = '';
        userEmail = '';
        userAvatar = '';
      });
    }
  }

  Future<void> fetchHomeData() async {
    try {
      final catResponse = await http.get(Uri.parse(AppConfig.categoriesUrl));
      final prodResponse = await http.get(Uri.parse(AppConfig.homeDataUrl));

      if (catResponse.statusCode == 200 && prodResponse.statusCode == 200) {
        final catData = json.decode(catResponse.body);
        final prodData = json.decode(prodResponse.body);

        setState(() {
          categories = catData['categories'] ?? [];
          products = prodData['products'] ?? prodData['recent_ads'] ?? [];
          isLoading = false;
        });
      }
    } catch (e) {
      setState(() {
        isLoading = false;
      });
      debugPrint("CILADDA JIRTA WAA: $e");
    }
  }

  @override
  Widget build(BuildContext context) {
    if (isLoading) {
      return const Scaffold(
        body: Center(
          child: CircularProgressIndicator(color: Color(0xFF131F3D)),
        ),
      );
    }

    return Scaffold(
      backgroundColor: const Color(0xFFFCDAD7),
      appBar: AppBar(
        backgroundColor: const Color(0xFF131F3D),
        title: const Text(
          'Retool JUST',
          style: TextStyle(color: Colors.white, fontSize: 18),
        ),
        iconTheme: const IconThemeData(color: Colors.white),
        actions: [
          if (isLoggedIn)
            IconButton(
              icon: const Icon(
                Icons.chat_bubble_outline_rounded,
                color: Colors.white,
              ),
              onPressed: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(
                    builder: (context) => const ConversationsListScreen(),
                  ),
                );
              },
              tooltip: 'Fariimaha',
            ),
        ],
      ),
      body: SafeArea(
        child: RefreshIndicator(
          color: const Color(0xFF131F3D),
          onRefresh: () async {
            await checkLoginStatus();
            await fetchHomeData();
            await FavoriteService.fetchUserFavorites();
          },
          child: SingleChildScrollView(
            physics: const AlwaysScrollableScrollPhysics(),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // 1. LOGO & HEADER
                Padding(
                  padding: const EdgeInsets.only(
                    top: 16.0,
                    left: 16.0,
                    right: 16.0,
                  ),
                  child: Center(
                    child: Column(
                      children: const [
                        Text(
                          'JUST Marketplace',
                          style: TextStyle(
                            fontSize: 32,
                            fontWeight: FontWeight.bold,
                            color: Color(0xFF131F3D),
                          ),
                        ),
                      ],
                    ),
                  ),
                ),

                // 2. INPUTS SECTION (LOCATION & SEARCH & AUTH/SELL)
                Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    children: [
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 12),
                        decoration: BoxDecoration(
                          color: Colors.white,
                          borderRadius: BorderRadius.circular(4),
                          border: Border.all(color: Colors.grey.shade300),
                        ),
                        child: const TextField(
                          decoration: InputDecoration(
                            icon: Icon(
                              Icons.location_on_outlined,
                              color: Colors.grey,
                            ),
                            hintText: 'Location',
                            border: InputBorder.none,
                            hintStyle: TextStyle(color: Colors.grey),
                          ),
                        ),
                      ),
                      const SizedBox(height: 10),
                      Row(
                        children: [
                          Expanded(
                            child: Container(
                              padding: const EdgeInsets.symmetric(
                                horizontal: 12,
                              ),
                              decoration: BoxDecoration(
                                color: Colors.white,
                                borderRadius: BorderRadius.circular(4),
                                border: Border.all(color: Colors.grey.shade300),
                              ),
                              child: TextField(
                                controller: _homeSearchController,
                                textInputAction: TextInputAction.search,
                                onSubmitted: (value) {
                                  _performSearch();
                                },
                                decoration: const InputDecoration(
                                  hintText:
                                      'Find Car, Mobile Phones and more...',
                                  border: InputBorder.none,
                                  hintStyle: TextStyle(color: Colors.grey),
                                ),
                              ),
                            ),
                          ),
                          InkWell(
                            onTap: () {
                              _performSearch();
                            },
                            child: Container(
                              height: 48,
                              width: 48,
                              margin: const EdgeInsets.only(left: 5),
                              decoration: BoxDecoration(
                                color: const Color(0xFF2E76B9),
                                borderRadius: BorderRadius.circular(4),
                              ),
                              child: const Icon(
                                Icons.search,
                                color: Colors.white,
                              ),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 12),

                      // LOGIN / PROFILE DROPDOWN & SELL BUTTON
                      Row(
                        children: [
                          isLoggedIn
                              ? Container(
                                  padding: const EdgeInsets.symmetric(
                                    horizontal: 8,
                                    vertical: 4,
                                  ),
                                  decoration: BoxDecoration(
                                    color: Colors.white,
                                    borderRadius: BorderRadius.circular(4),
                                    border: Border.all(
                                      color: Colors.grey.shade300,
                                    ),
                                  ),
                                  child: PopupMenuButton<String>(
                                    offset: const Offset(0, 50),
                                    child: Row(
                                      children: [
                                        CircleAvatar(
                                          radius: 16,
                                          backgroundColor: Colors.grey.shade300,
                                          backgroundImage: userAvatar.isNotEmpty
                                              ? NetworkImage(
                                                  userAvatar.startsWith('http')
                                                      ? userAvatar
                                                      : '${AppConfig.profileImgPath}/$userAvatar',
                                                )
                                              : null,
                                          child: userAvatar.isEmpty
                                              ? const Icon(
                                                  Icons.person,
                                                  size: 20,
                                                  color: Color(0xFF131F3D),
                                                )
                                              : null,
                                        ),
                                        const SizedBox(width: 8),
                                        Text(
                                          userName,
                                          style: const TextStyle(
                                            fontWeight: FontWeight.bold,
                                            color: Color(0xFF131F3D),
                                            fontSize: 14,
                                          ),
                                        ),
                                        const SizedBox(width: 4),
                                        const Icon(
                                          Icons.arrow_drop_down,
                                          color: Colors.grey,
                                        ),
                                      ],
                                    ),

                                    onSelected: (value) async {
                                      if (value == 'my_ads') {
                                        Navigator.push(
                                          context,
                                          MaterialPageRoute(
                                            builder: (context) => MyAdsScreen(),
                                          ),
                                        );
                                      } else if (value == 'profile') {
                                        final uid =
                                            await AuthService.getUserId();
                                        if (mounted) {
                                          Navigator.push(
                                            context,
                                            MaterialPageRoute(
                                              builder: (context) =>
                                                  EditProfileScreen(
                                                    userId:
                                                        uid?.toString() ?? '1',
                                                  ),
                                            ),
                                          );
                                        }
                                      } else if (value == 'settings') {
                                        final uid =
                                            await AuthService.getUserId();
                                        if (mounted) {
                                          Navigator.push(
                                            context,
                                            MaterialPageRoute(
                                              builder: (context) =>
                                                  SettingsScreen(
                                                    userIdParam:
                                                        uid?.toString() ?? '1',
                                                  ),
                                            ),
                                          );
                                        }
                                      } else if (value == 'messages') {
                                        Navigator.push(
                                          context,
                                          MaterialPageRoute(
                                            builder: (context) =>
                                                const ConversationsListScreen(),
                                          ),
                                        );
                                      } else if (value == 'logout') {
                                        await AuthService.logout();
                                        setState(() {
                                          isLoggedIn = false;
                                          userName = '';
                                          userEmail = '';
                                          userAvatar = '';
                                        });
                                      }
                                    },
                                    itemBuilder: (BuildContext context) => [
                                      PopupMenuItem(
                                        value: 'profile',
                                        child: Row(
                                          children: [
                                            const Icon(
                                              Icons.person,
                                              size: 20,
                                              color: Color(0xFF131F3D),
                                            ),
                                            const SizedBox(width: 10),
                                            Column(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              children: [
                                                Text(
                                                  userName,
                                                  style: const TextStyle(
                                                    fontWeight: FontWeight.bold,
                                                  ),
                                                ),
                                                if (userEmail.isNotEmpty)
                                                  Text(
                                                    userEmail,
                                                    style: const TextStyle(
                                                      fontSize: 11,
                                                      color: Colors.grey,
                                                    ),
                                                  ),
                                              ],
                                            ),
                                          ],
                                        ),
                                      ),

                                      PopupMenuItem(
                                        value: 'my_ads',
                                        child: Row(
                                          children: const [
                                            Icon(
                                              Icons.list_alt,
                                              size: 20,
                                              color: Color(0xFF131F3D),
                                            ),
                                            SizedBox(width: 10),
                                            Text('My Ads'),
                                          ],
                                        ),
                                      ),
                                      const PopupMenuItem(
                                        value: 'messages',
                                        child: Row(
                                          children: [
                                            Icon(
                                              Icons.message,
                                              size: 20,
                                              color: Color(0xFF131F3D),
                                            ),
                                            SizedBox(width: 10),
                                            Text('Messages'),
                                          ],
                                        ),
                                      ),
                                      const PopupMenuItem(
                                        value: 'favourites',
                                        child: Row(
                                          children: [
                                            Icon(
                                              Icons.favorite,
                                              size: 20,
                                              color: Color(0xFF131F3D),
                                            ),
                                            SizedBox(width: 10),
                                            Text('Favourites'),
                                          ],
                                        ),
                                      ),
                                      const PopupMenuItem(
                                        value: 'settings',
                                        child: Row(
                                          children: [
                                            Icon(
                                              Icons.settings,
                                              size: 20,
                                              color: Color(0xFF131F3D),
                                            ),
                                            SizedBox(width: 10),
                                            Text('Settings'),
                                          ],
                                        ),
                                      ),
                                      const PopupMenuItem(
                                        value: 'logout',
                                        child: Row(
                                          children: [
                                            Icon(
                                              Icons.logout,
                                              size: 20,
                                              color: Colors.red,
                                            ),
                                            SizedBox(width: 10),
                                            Text(
                                              'Logout',
                                              style: TextStyle(
                                                color: Colors.red,
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ],
                                  ),
                                )
                              : ElevatedButton(
                                  onPressed: () async {
                                    final result = await Navigator.push(
                                      context,
                                      MaterialPageRoute(
                                        builder: (context) => LoginScreen(),
                                      ),
                                    );

                                    if (result == true) {
                                      checkLoginStatus();
                                    }
                                  },
                                  style: ElevatedButton.styleFrom(
                                    backgroundColor: const Color(0xFF2E76B9),
                                    shape: RoundedRectangleBorder(
                                      borderRadius: BorderRadius.circular(4),
                                    ),
                                  ),
                                  child: const Text(
                                    'Login',
                                    style: TextStyle(
                                      color: Colors.white,
                                      fontWeight: FontWeight.bold,
                                    ),
                                  ),
                                ),

                          const SizedBox(width: 10),

                          // SELL BUTTON
                          Expanded(
                            child: ElevatedButton.icon(
                              onPressed: () async {
                                if (isLoggedIn) {
                                  Navigator.push(
                                    context,
                                    MaterialPageRoute(
                                      builder: (context) =>
                                          const AddPostScreen(),
                                    ),
                                  );
                                } else {
                                  final result = await Navigator.push(
                                    context,
                                    MaterialPageRoute(
                                      builder: (context) => LoginScreen(),
                                    ),
                                  );
                                  if (result == true) {
                                    await checkLoginStatus();
                                    if (mounted) {
                                      Navigator.push(
                                        context,
                                        MaterialPageRoute(
                                          builder: (context) =>
                                              const AddPostScreen(),
                                        ),
                                      );
                                    }
                                  }
                                }
                              },
                              icon: const Icon(
                                Icons.camera_alt,
                                color: Colors.white,
                                size: 18,
                              ),
                              label: const Text(
                                'SELL',
                                style: TextStyle(
                                  color: Colors.white,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              style: ElevatedButton.styleFrom(
                                backgroundColor: const Color(0xFF2E76B9),
                                shape: RoundedRectangleBorder(
                                  borderRadius: BorderRadius.circular(4),
                                ),
                              ),
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),

                // 3. ALL CATEGORIES SECTION TITLE
                const SizedBox(height: 10),
                const Center(
                  child: Text(
                    'ALL CATEGORIES',
                    style: TextStyle(
                      fontSize: 22,
                      fontWeight: FontWeight.bold,
                      color: Color(0xFF131F3D),
                    ),
                  ),
                ),
                const Center(
                  child: Text(
                    '-------------------------',
                    style: TextStyle(color: Colors.grey),
                  ),
                ),
                const SizedBox(height: 10),

                // CATEGORIES LIST
                // CATEGORIES LIST
                SizedBox(
                  height: 125, // Waan yareeyay dhererka si uu u qurux badnaado
                  child: ListView.builder(
                    // Kani wuxuu siinayaa awood uu si jilicsan ugu jiidmo (sida iPhone-ka)
                    physics: const BouncingScrollPhysics(
                      parent: AlwaysScrollableScrollPhysics(),
                    ),
                    scrollDirection: Axis.horizontal,
                    padding: const EdgeInsets.symmetric(horizontal: 12),
                    itemCount: categories.length,
                    itemBuilder: (context, index) {
                      final cat = categories[index];
                      String catImg = cat['img'] ?? '';

                      return InkWell(
                        onTap: () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder: (context) => CategoryProductsScreen(
                                categoryId: cat['id'].toString(),
                                categoryName: cat['name'].toString(),
                              ),
                            ),
                          );
                        },
                        child: Container(
                          width:
                              110, // Balaca ayaan ka dhigay 110 (markii hore 160 ayuu ahaa)
                          margin: const EdgeInsets.symmetric(horizontal: 6),
                          decoration: BoxDecoration(
                            color: Colors.white,
                            border: Border.all(color: Colors.grey.shade300),
                            borderRadius: BorderRadius.circular(4),
                          ),
                          child: Column(
                            children: [
                              Expanded(
                                child: Padding(
                                  padding: const EdgeInsets.all(8.0),
                                  child: catImg.isNotEmpty
                                      ? Image.network(
                                          "${AppConfig.categoryImgPath}/$catImg",
                                          fit: BoxFit.contain,
                                          errorBuilder: (c, e, s) => const Icon(
                                            Icons.category,
                                            size: 40,
                                            color: Color(0xFF131F3D),
                                          ),
                                        )
                                      : const Icon(
                                          Icons.category,
                                          size: 40,
                                          color: Color(0xFF131F3D),
                                        ),
                                ),
                              ),
                              Container(
                                width: double.infinity,
                                color: const Color(0xFF2E76B9),
                                padding: const EdgeInsets.symmetric(
                                  vertical: 8,
                                ),
                                child: Text(
                                  cat['name'] ?? 'Category',
                                  style: const TextStyle(
                                    color: Colors.white,
                                    fontWeight: FontWeight.bold,
                                    fontSize: 12,
                                  ),
                                  textAlign: TextAlign.center,
                                  maxLines: 1,
                                  overflow: TextOverflow.ellipsis,
                                ),
                              ),
                            ],
                          ),
                        ),
                      );
                    },
                  ),
                ),

                const SizedBox(height: 25),
                const Center(
                  child: Text(
                    'JUST ADDED',
                    style: TextStyle(
                      fontSize: 22,
                      fontWeight: FontWeight.bold,
                      color: Color(0xFF131F3D),
                    ),
                  ),
                ),
                const Center(
                  child: Text(
                    '-------------------------',
                    style: TextStyle(color: Colors.grey),
                  ),
                ),
                const SizedBox(height: 15),

                // 4. PRODUCTS GRID
                Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 12),
                  child: GridView.builder(
                    shrinkWrap: true,
                    physics: const NeverScrollableScrollPhysics(),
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
                      final bool isFeatured = product['is_featured'] == true ||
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
                                adId:
                                    product['id']?.toString() ??
                                    product['aid']?.toString() ??
                                    '',
                              ),
                            ),
                          );
                        },
                        child: Container(
                          decoration: BoxDecoration(
                            color: Colors.white,
                            borderRadius: BorderRadius.circular(4),
                            border: Border.all(color: Colors.grey.shade300),
                          ),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Expanded(
                                child: Stack(
                                  children: [
                                    Container(
                                      width: double.infinity,
                                      height: double.infinity,
                                      decoration: const BoxDecoration(
                                        borderRadius: BorderRadius.only(
                                          topLeft: Radius.circular(4),
                                          topRight: Radius.circular(4),
                                        ),
                                      ),
                                      child: mainImg.isNotEmpty
                                          ? Image.network(
                                              mainImg.toString().startsWith(
                                                    'http',
                                                  )
                                                  ? mainImg
                                                  : "${AppConfig.postImgPath}/$mainImg",

                                              fit: BoxFit.cover,
                                              errorBuilder:
                                                  (context, error, stackTrace) {
                                                    print(mainImg);

                                                    return const Center(
                                                      child: Icon(
                                                        Icons.broken_image,
                                                        size: 45,
                                                        color: Colors.grey,
                                                      ),
                                                    );
                                                  },
                                            )
                                          : const Center(
                                              child: Icon(
                                                Icons.image,
                                                size: 45,
                                                color: Colors.grey,
                                              ),
                                            ),
                                    ),
                                    if (isFeatured)
                                      Positioned(
                                        top: 6,
                                        left: 6,
                                        child: Container(
                                          padding: const EdgeInsets.symmetric(
                                            horizontal: 6,
                                            vertical: 3,
                                          ),
                                          decoration: BoxDecoration(
                                            color: Colors.orange[800],
                                            borderRadius:
                                                BorderRadius.circular(3),
                                          ),
                                          child: const Row(
                                            mainAxisSize: MainAxisSize.min,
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
                                                  fontWeight: FontWeight.bold,
                                                ),
                                              ),
                                            ],
                                          ),
                                        ),
                                      ),
                                    const Positioned(
                                      top: 6,
                                      right: 6,
                                      child: CircleAvatar(
                                        radius: 14,
                                        backgroundColor: Colors.white,
                                        child: Icon(
                                          Icons.favorite_border,
                                          color: Colors.grey,
                                          size: 16,
                                        ),
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                              Padding(
                                padding: const EdgeInsets.all(8.0),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      "\$${product['price'] ?? '0'}",
                                      style: const TextStyle(
                                        fontSize: 16,
                                        fontWeight: FontWeight.bold,
                                        color: Colors.black,
                                      ),
                                    ),
                                    const SizedBox(height: 2),
                                    Text(
                                      product['title'] ?? '',
                                      maxLines: 1,
                                      overflow: TextOverflow.ellipsis,
                                      style: const TextStyle(
                                        fontSize: 13,
                                        color: Colors.black87,
                                      ),
                                    ),
                                    const SizedBox(height: 12),
                                    Row(
                                      mainAxisAlignment:
                                          MainAxisAlignment.spaceBetween,
                                      children: [
                                        Expanded(
                                          child: Text(
                                            product['location'] ?? '',
                                            maxLines: 1,
                                            overflow: TextOverflow.ellipsis,
                                            style: const TextStyle(
                                              fontSize: 11,
                                              color: Colors.grey,
                                            ),
                                          ),
                                        ),
                                        const Text(
                                          '',
                                          style: TextStyle(
                                            fontSize: 11,
                                            color: Colors.grey,
                                          ),
                                        ),
                                      ],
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
                const SizedBox(height: 20),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
