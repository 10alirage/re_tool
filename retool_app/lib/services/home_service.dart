import 'dart:convert';
import 'package:http/http.dart' as http;
import '../config.dart';
import '../models/home_models.dart';

class HomeService {
  Future<Map<String, dynamic>> fetchHomeData() async {
    try {
      final response = await http.get(Uri.parse(AppConfig.homeDataUrl));

      if (response.statusCode != 200) {
        throw Exception(
          'Server-ku wuxuu soo celiyay cilad: ${response.statusCode}',
        );
      }

      final Map<String, dynamic> data =
          jsonDecode(response.body) as Map<String, dynamic>;

      final List<dynamic> categoriesJson =
          (data['categories'] as List<dynamic>?) ?? [];

      final List<dynamic> productsJson =
          (data['products'] as List<dynamic>?) ?? [];

      final List<CategoryModel> categories = categoriesJson
          .map((item) => CategoryModel.fromJson(item as Map<String, dynamic>))
          .toList();

      final List<ProductModel> products = productsJson
          .map((item) => ProductModel.fromJson(item as Map<String, dynamic>))
          .toList();

      return {'categories': categories, 'products': products};
    } catch (e) {
      throw Exception('Maareynta internetka ama xogta ayaa fashilantay: $e');
    }
  }
}
