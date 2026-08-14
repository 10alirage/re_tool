class AppConfig {
  // Cinwaanka IP-ga shabakadda maxalliga ah ee kombuyuutarka (Real Device IP)
  static const String serverIp = '10.124.247.15:8000';

  static const String rootUrl = 'http://$serverIp/re_tool';
  static const String apiUrl = '$rootUrl/api';

  // API Endpoints
  static const String loginUrl = '$apiUrl/api_login.php';
  static const String registerUrl = '$apiUrl/api_register.php';
  static const String homeDataUrl = '$apiUrl/get_home_data.php';
  static const String categoriesUrl = '$apiUrl/get_categories.php';
  static const String itemsUrl = '$apiUrl/get_items.php';
  static const String itemDetailUrl = '$apiUrl/get_item_detail.php';
  static const String statesUrl = '$apiUrl/get_cities.php?get_states=1';
  static const String citiesUrl = '$apiUrl/get_cities.php';
  static const String submitReportUrl = '$apiUrl/submit_report.php';
  static const String checkSubscriptionUrl = '$apiUrl/check_subscription.php';
  static const String processSubscriptionUrl = '$apiUrl/api_subscribe.php';
  static const String getPackagesUrl = '$apiUrl/get_packages.php';
  static const String processPaymentUrl = '$apiUrl/api_process_payment.php';
  static const String toggleFavoriteUrl = '$apiUrl/toggle_favorite.php';
  static const String getFavouritesUrl = '$apiUrl/get_favourites.php';
  static const String searchUrl = '$apiUrl/search_ads.php';
  static const String chatUrl = '$rootUrl/admin/php_files/chat.php';

  // Image Paths
  static const String categoryImgPath = '$rootUrl/images/cat-images';
  static const String postImgPath = '$rootUrl/post-images';
  static const String profileImgPath = '$rootUrl/upload/user-images';
}
