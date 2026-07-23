class AppConfig {
  static const String serverIp =
      '10.0.2.2'; // Emulator-ka u beddel kan si uu u arko localhost

  static const String rootUrl = 'http://$serverIp/re_tool';
  static const String apiUrl = '$rootUrl/api';

  static const String homeDataUrl = '$apiUrl/get_home_data.php';
  static const String categoriesUrl = '$apiUrl/get_categories.php';
  static const String itemsUrl = '$apiUrl/get_items.php';
  static const String itemDetailUrl = '$apiUrl/get_item_detail.php';

  static const String categoryImgPath = '$rootUrl/images/cat-images';
  static const String postImgPath = '$rootUrl/post-images';

  // Ku dar sadarradan cusub faylkaaga AppConfig
  static const String statesUrl = '$apiUrl/get_cities.php?get_states=1';
  static const String citiesUrl = '$apiUrl/get_cities.php';
}
