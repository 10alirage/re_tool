import 'package:flutter/material.dart';

class AppTheme {
  // Brand Colors from Screenshots
  static const Color primaryBlue = Color(
    0xFF2E6DA4,
  ); // Midabka badamada Login/Sell iyo Navigation-ka
  static const Color darkBlue = Color(
    0xFF1B365D,
  ); // Midabka qoraalka Jamhuuriya University
  static const Color lightGrayBg = Color(
    0xFFF9F9F9,
  ); // Gadaasha dambe ee sanduuqyada Categories
  static const Color borderColor = Color(
    0xFFDCDCDC,
  ); // Xuduudaha sanduuqyada alaabta
  static const Color textMuted = Color(
    0xFF777777,
  ); // Qoraalka yar yar ee sharraxaadda
  static const Color featuredBlue = Color(
    0xFF337AB7,
  ); // Badanka 'Featured' iyo 'Load More....'

  // Typography Styles
  static const TextStyle sectionHeading = TextStyle(
    fontFamily: 'Noto Sans',
    fontSize: 24,
    fontWeight: FontWeight.bold,
    color: Colors.black87,
    letterSpacing: 0.5,
  );

  static const TextStyle productPrice = TextStyle(
    fontFamily: 'Noto Sans',
    fontSize: 18,
    fontWeight: FontWeight.bold,
    color: Colors.black,
  );

  // Decorative Elements (.iconbox & .product-grid)
  static BoxDecoration categoryBox = BoxDecoration(
    color: lightGrayBg,
    border: Border.all(color: borderColor),
    borderRadius: BorderRadius.circular(4),
    boxShadow: [
      BoxShadow(
        color: Colors.black.withOpacity(0.05),
        blurRadius: 4,
        offset: const Offset(0, 2),
      ),
    ],
  );

  static BoxDecoration productBox = BoxDecoration(
    color: Colors.white,
    border: Border.all(color: borderColor),
  );
}
