import 'package:flutter/material.dart';
import '../services/home_service.dart';
import '../models/home_models.dart';

class HomeScreen extends StatefulWidget {
  @override
  _HomeScreenState createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  final HomeService _homeService = HomeService();
  late Future<Map<String, dynamic>> _homeDataFuture;

  @override
  void initState() {
    super.initState();
    _homeDataFuture = _homeService.fetchHomeData();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text("ReTool Home")),
      body: FutureBuilder<Map<String, dynamic>>(
        future: _homeDataFuture,
        builder: (context, snapshot) {
          // 1. Intuu soo wado xogta (Loading)
          if (snapshot.connectionState == ConnectionState.waiting) {
            return Center(child: CircularProgressIndicator());
          }
          // 2. Haddii cillad dhacdo
          else if (snapshot.hasError) {
            return Center(
              child: Text(
                "Cillad ayaa dhacday:\n${snapshot.error}",
                textAlign: TextAlign.center,
              ),
            );
          }
          // 3. Haddii xog la waayo
          else if (!snapshot.hasData || snapshot.data!['products'].isEmpty) {
            return Center(child: Text("Xog lama helin."));
          }

          // Soo saarista xogta la helay
          final data = snapshot.data!;
          final List<CategoryModel> categories = data['categories'];
          final List<ProductModel> products = data['products'];

          return ListView(
            padding: EdgeInsets.all(10),
            children: [
              // Qeybta Categories-ka (Tusaale Horizonatal List)
              Text(
                "Categories",
                style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              ),
              SizedBox(
                height: 80,
                child: ListView.builder(
                  scrollDirection: Axis.horizontal,
                  itemCount: categories.length,
                  itemBuilder: (context, index) {
                    final cat = categories[index];
                    return Container(
                      margin: EdgeInsets.symmetric(horizontal: 5),
                      child: Chip(
                        label: Text(
                          cat.name,
                        ), // Hubi in magaca salka ku hayo Model-kaaga
                      ),
                    );
                  },
                ),
              ),
              SizedBox(height: 20),

              // Qeybta Products-ka (Tusaale Vertical List)
              Text(
                "Just Added Products",
                style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              ),
              ListView.builder(
                shrinkWrap: true,
                physics: NeverScrollableScrollPhysics(),
                itemCount: products.length,
                itemBuilder: (context, index) {
                  final prod = products[index];
                  return Card(
                    child: ListTile(
                      title: Text(prod.title),
                      subtitle: Text("${prod.price} - ${prod.location}"),
                      // leading: Image.network(prod.img), // Haddii sawirku yahay URL buuxa
                    ),
                  );
                },
              ),
            ],
          );
        },
      ),
    );
  }
}
