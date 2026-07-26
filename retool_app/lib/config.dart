class AppConfig {
  // Beddel IP-ga hoose haddii aad isticmaalayso Mobile dhab ah (Real Device)
  // oo ka dhig IP-gaaga WiFi-ga, ama 'localhost' haddii aad ku jirto Flutter Web.
  static const String serverIp = '10.0.2.2';

  static const String rootUrl = 'http://$serverIp/re_tool';
  static const String apiUrl = '$rootUrl/api';

  // API Endpoints
  static const String homeDataUrl = '$apiUrl/get_home_data.php';
  static const String categoriesUrl = '$apiUrl/get_categories.php';
  static const String itemsUrl = '$apiUrl/get_items.php';
  static const String itemDetailUrl = '$apiUrl/get_item_detail.php';
  static const String statesUrl = '$apiUrl/get_cities.php?get_states=1';
  static const String citiesUrl = '$apiUrl/get_cities.php';
  static const String submitReportUrl = '$apiUrl/submit_report.php';
  static const String chatUrl = '$rootUrl/admin/php_files/chat.php';

  // Image Paths
  static const String categoryImgPath = '$rootUrl/images/cat-images';
  static const String postImgPath = '$rootUrl/post-images';
  static const String profileImgPath = '$rootUrl/upload';
}
