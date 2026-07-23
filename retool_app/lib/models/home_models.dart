class CategoryModel {
  final String id;
  final String name;
  final String img;

  CategoryModel({required this.id, required this.name, required this.img});

  factory CategoryModel.fromJson(Map<String, dynamic> json) {
    return CategoryModel(
      id: (json['id'] ?? json['cid'] ?? '').toString(),
      name: (json['name'] ?? json['catname'] ?? json['cat_name'] ?? '')
          .toString(),
      img: (json['img'] ?? json['catimg'] ?? json['cat_img'] ?? '').toString(),
    );
  }
}

class ProductModel {
  final String id;
  final String title;
  final String price;
  final String img;
  final String location;
  final String date;
  final bool isFeatured;

  ProductModel({
    required this.id,
    required this.title,
    required this.price,
    required this.img,
    required this.location,
    required this.date,
    required this.isFeatured,
  });

  factory ProductModel.fromJson(Map<String, dynamic> json) {
    final featuredValue =
        json['isFeatured'] ?? json['is_featured'] ?? json['isfeatured'];

    bool featured = false;

    if (featuredValue is bool) {
      featured = featuredValue;
    } else if (featuredValue != null) {
      final value = featuredValue.toString().toLowerCase().trim();
      featured = value == '1' || value == 'true';
    }

    return ProductModel(
      id: (json['id'] ?? json['aid'] ?? '').toString(),
      title: (json['title'] ?? json['ads_title'] ?? json['adstitle'] ?? '')
          .toString(),
      price: (json['price'] ?? '0').toString(),
      img:
          (json['img'] ??
                  json['image'] ??
                  json['featured_img'] ??
                  json['full_image_url'] ??
                  '')
              .toString(),
      location: (json['location'] ?? json['ad_city'] ?? json['city_name'] ?? '')
          .toString(),
      date: (json['date'] ?? json['ads_date'] ?? json['adsdate'] ?? '')
          .toString(),
      isFeatured: featured,
    );
  }
}
