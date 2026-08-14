import 'dart:convert';
import 'dart:io';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:image_picker/image_picker.dart';
import '../config.dart';
import '../services/auth_service.dart';
import '../services/subscription_service.dart';
import 'subscription_screen.dart';

class AddPostScreen extends StatefulWidget {
  const AddPostScreen({Key? key}) : super(key: key);

  @override
  _AddPostScreenState createState() => _AddPostScreenState();
}

class _AddPostScreenState extends State<AddPostScreen> {
  int currentStep = 0;

  List categories = [];
  List subcategories = [];
  List statesList = [];
  List citiesList = [];

  String? selectedCategory;
  String? selectedSubcategory;
  String? selectedState;
  String? selectedCity;
  String? currentUserId;

  File? _selectedImage;
  final ImagePicker _picker = ImagePicker();

  final TextEditingController titleController = TextEditingController();
  final TextEditingController descController = TextEditingController();
  final TextEditingController priceController = TextEditingController();

  bool isLoading = true;
  bool isSubmitting = false;
  bool isUserVerified = false;
  bool hasActiveSubscription = true;

  @override
  void initState() {
    super.initState();
    _initializeData();
  }

  Future<void> _initializeData() async {
    await _loadUserId();
    await fetchCategories();
    await fetchStates();
  }

  Future<void> _loadUserId() async {
    try {
      final userId = await AuthService.getUserId();
      final verifiedVal = await AuthService.getIsVerified();
      if (userId != null && userId > 0) {
        currentUserId = userId.toString();
        
        final subStatus = await SubscriptionService.checkSubscriptionStatus(userId);
        isUserVerified = subStatus['is_verified'] == true || (subStatus['is_verified'] == 1) || (verifiedVal == 1);
        hasActiveSubscription = subStatus['has_active_subscription'] == true;
      } else {
        currentUserId = '1';
        isUserVerified = false;
        hasActiveSubscription = false;
      }
    } catch (e) {
      currentUserId = '1';
      isUserVerified = false;
      hasActiveSubscription = false;
    }
    if (mounted) {
      setState(() {});
      if (!hasActiveSubscription) {
        WidgetsBinding.instance.addPostFrameCallback((_) async {
          if (!mounted) return;
          final uid = int.tryParse(currentUserId ?? '0');
          final res = await Navigator.push(
            context,
            MaterialPageRoute(
              builder: (context) => SubscriptionScreen(userId: uid),
            ),
          );
          if (res == true && mounted) {
            await _loadUserId();
          }
        });
      }
    }
  }

  Widget _buildSubscriptionLockWidget() {
    return Card(
      elevation: 4,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      child: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.red.shade50,
                shape: BoxShape.circle,
              ),
              child: const Icon(
                Icons.lock_person_rounded,
                color: Colors.red,
                size: 50,
              ),
            ),
            const SizedBox(height: 20),
            const Text(
              "Rukumashada Sanadlaha ah Waa Lagama Maarmaan",
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
                color: Color(0xFF131F3D),
              ),
              textAlign: TextAlign.center,
            ),
            const SizedBox(height: 12),
            const Text(
              "Foomka xayeysiiska cusub waa uu xiran yahay ilaa aad ka bixiso lacagta rukumashada sanadlaha ah (\$2.00).\n\nBixi lacagta hadda si aad ugu gudubto foomka.",
              style: TextStyle(
                fontSize: 13,
                color: Colors.black87,
                height: 1.4,
              ),
              textAlign: TextAlign.center,
            ),
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              height: 48,
              child: ElevatedButton.icon(
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF2E76B9),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(10),
                  ),
                  elevation: 2,
                ),
                onPressed: () async {
                  final uid = int.tryParse(currentUserId ?? '0');
                  final res = await Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) => SubscriptionScreen(userId: uid),
                    ),
                  );
                  if (res == true && mounted) {
                    await _loadUserId();
                  }
                },
                icon: const Icon(Icons.star, color: Colors.amber, size: 22),
                label: const Text(
                  "Bixi Lacagta (\$2.00 / EVC Plus)",
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 15,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  // 1. Fetch Categories
  Future<void> fetchCategories() async {
    try {
      final response = await http.get(Uri.parse(AppConfig.categoriesUrl));
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        setState(() {
          categories = data['categories'] ?? (data is List ? data : []);
          isLoading = false;
        });
      }
    } catch (e) {
      setState(() => isLoading = false);
      debugPrint("Error fetching categories: $e");
    }
  }

  // 2. Fetch Subcategories
  Future<void> fetchSubcategories(String catId) async {
    setState(() {
      selectedSubcategory = null;
      subcategories = [];
    });
    try {
      final response = await http.get(
        Uri.parse('${AppConfig.apiUrl}/get_subcategories.php?cat_id=$catId'),
      );
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        setState(() {
          subcategories = data['subcategories'] ?? (data is List ? data : []);
        });
      }
    } catch (e) {
      debugPrint("Error fetching subcategories: $e");
    }
  }

  // 3. Fetch States
  Future<void> fetchStates() async {
    try {
      final response = await http.get(
        Uri.parse(AppConfig.statesUrl),
      );
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        setState(() {
          if (data is List) {
            statesList = data;
          } else if (data is Map && data.containsKey('states')) {
            statesList = data['states'];
          } else if (data is Map && data.containsKey('data')) {
            statesList = data['data'];
          }
        });
      }
    } catch (e) {
      debugPrint("Error fetching states: $e");
    }
  }

  // 4. Fetch Cities
  Future<void> fetchCities(String stateId) async {
    setState(() {
      selectedCity = null;
      citiesList = [];
    });
    try {
      final response = await http.get(
        Uri.parse('${AppConfig.citiesUrl}?state_id=$stateId'),
      );
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        setState(() {
          if (data is List) {
            citiesList = data;
          } else if (data is Map && data.containsKey('cities')) {
            citiesList = data['cities'];
          } else if (data is Map && data.containsKey('data')) {
            citiesList = data['data'];
          }
        });
      }
    } catch (e) {
      debugPrint("Error fetching cities: $e");
    }
  }

  // 5. Image Picker
  Future<void> _pickImage() async {
    final pickedFile = await _picker.pickImage(source: ImageSource.gallery);
    if (pickedFile != null) {
      setState(() {
        _selectedImage = File(pickedFile.path);
      });
    }
  }

  // 6. Submit Post
  Future<void> _submitPost() async {
    if (!isUserVerified) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text("Account-kaaga weli ma xaqiijin maamulaha (Verification Pending). Ma soo dhigi kartid post cusub ilaa laga ansixiyo."),
          backgroundColor: Colors.red,
          duration: Duration(seconds: 4),
        ),
      );
      return;
    }

    if (!hasActiveSubscription) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text("Waxaad u baahan tahay Rukumashada Sanadlaha ah (\$2.00) si aad post cusub u soo dhigto."),
          backgroundColor: Colors.red,
          duration: Duration(seconds: 4),
        ),
      );
      final uid = int.tryParse(currentUserId ?? '0');
      final res = await Navigator.push(
        context,
        MaterialPageRoute(
          builder: (context) => SubscriptionScreen(userId: uid),
        ),
      );
      if (res == true) {
        await _loadUserId();
      } else {
        return;
      }
    }

    if (selectedCategory == null ||
        selectedSubcategory == null ||
        titleController.text.trim().isEmpty ||
        priceController.text.trim().isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text("Fadlan buuxi dhammaan xogta muhiimka ah!"),
          backgroundColor: Colors.red,
        ),
      );
      return;
    }

    setState(() {
      isSubmitting = true;
    });

    try {
      var request = http.MultipartRequest(
        'POST',
        Uri.parse('${AppConfig.apiUrl}/api_add_post.php'),
      );

      request.fields['user_id'] = currentUserId ?? '1';
      request.fields['title'] = titleController.text.trim();
      request.fields['desc'] = descController.text.trim();
      request.fields['price'] = priceController.text.trim();
      request.fields['cat'] = selectedCategory!;
      request.fields['subcat'] = selectedSubcategory!;
      request.fields['state'] = selectedState ?? '';
      request.fields['city'] = selectedCity ?? '';

      if (_selectedImage != null) {
        request.files.add(
          await http.MultipartFile.fromPath('image', _selectedImage!.path),
        );
      }

      var streamedResponse = await request.send();
      var response = await http.Response.fromStream(streamedResponse);

      setState(() {
        isSubmitting = false;
      });

      if (response.statusCode == 200) {
        var result = json.decode(response.body);
        if (result['status'] == 'success') {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text("Ad-kaaga si guul leh ayaa loo daabacay!"),
              backgroundColor: Colors.green,
            ),
          );
          Navigator.pop(context, true);
        } else {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(result['message'] ?? "Cilad ayaa dhacay"),
              backgroundColor: Colors.red,
            ),
          );
        }
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text("Cilad Server (${response.statusCode})"),
            backgroundColor: Colors.red,
          ),
        );
      }
    } catch (e) {
      setState(() {
        isSubmitting = false;
      });
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text("Cilad ka dhacday dirista: $e"),
          backgroundColor: Colors.red,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Post New Ad', style: TextStyle(color: Colors.white)),
        backgroundColor: const Color(0xFF131F3D),
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      backgroundColor: const Color(0xFFFCDAD7),
      body: isLoading
          ? const Center(
              child: CircularProgressIndicator(color: Color(0xFF131F3D)),
            )
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16.0),
              child: !hasActiveSubscription
                  ? _buildSubscriptionLockWidget()
                  : Card(
                      elevation: 4,
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Padding(
                        padding: const EdgeInsets.all(16.0),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                      if (!isUserVerified) ...[
                        Container(
                          padding: const EdgeInsets.all(14),
                          margin: const EdgeInsets.only(bottom: 16),
                          decoration: BoxDecoration(
                            color: Colors.amber.shade50,
                            borderRadius: BorderRadius.circular(8),
                            border: Border.all(color: Colors.amber.shade600),
                          ),
                          child: Row(
                            children: const [
                              Icon(Icons.warning_amber_rounded, color: Colors.amber, size: 28),
                              SizedBox(width: 12),
                              Expanded(
                                child: Text(
                                  "Account-kaaga weli ma xaqiijin maamulaha (Verification Pending). Fadlan sug ilaa Admin-ku ka ansixiyo ka hor inta aadan soo dhigin post cusub.",
                                  style: TextStyle(
                                    color: Color(0xFF7A4D00),
                                    fontSize: 13,
                                    fontWeight: FontWeight.w600,
                                  ),
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],

                      // STEP 0: Category & Subcategory
                      if (currentStep == 0) ...[
                        const Text(
                          'Post New Ad',
                          style: TextStyle(
                            fontSize: 20,
                            fontWeight: FontWeight.bold,
                            color: Color(0xFF131F3D),
                          ),
                        ),
                        const SizedBox(height: 20),
                        const Text(
                          'Category *',
                          style: TextStyle(fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(height: 5),
                        DropdownButtonFormField<String>(
                          isExpanded: true,
                          value: selectedCategory,
                          hint: const Text('Select Category'),
                          items: categories.map((cat) {
                            final catId = (cat['id'] ?? cat['cid']).toString();
                            final catName = (cat['name'] ?? cat['cat_name']).toString();
                            return DropdownMenuItem<String>(
                              value: catId,
                              child: Text(catName),
                            );
                          }).toList(),
                          onChanged: (value) {
                            setState(() {
                              selectedCategory = value;
                            });
                            if (value != null) {
                              fetchSubcategories(value);
                            }
                          },
                          decoration: InputDecoration(
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(8),
                            ),
                            contentPadding: const EdgeInsets.symmetric(
                              horizontal: 12,
                              vertical: 12,
                            ),
                          ),
                        ),
                        const SizedBox(height: 20),
                        const Text(
                          'Subcategory *',
                          style: TextStyle(fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(height: 5),
                        DropdownButtonFormField<String>(
                          isExpanded: true,
                          value: selectedSubcategory,
                          hint: Text(
                            selectedCategory == null
                                ? 'Select Category First'
                                : 'Select Subcategory',
                          ),
                          items: subcategories.map((sub) {
                            final subId = (sub['sid'] ?? sub['id']).toString();
                            final subName = (sub['subcat_name'] ?? sub['name']).toString();
                            return DropdownMenuItem<String>(
                              value: subId,
                              child: Text(subName),
                            );
                          }).toList(),
                          onChanged: selectedCategory == null
                              ? null
                              : (value) {
                                  setState(() {
                                    selectedSubcategory = value;
                                  });
                                },
                          decoration: InputDecoration(
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(8),
                            ),
                            contentPadding: const EdgeInsets.symmetric(
                              horizontal: 12,
                              vertical: 12,
                            ),
                          ),
                        ),
                      ],

                      // STEP 1: Details
                      if (currentStep == 1) ...[
                        const Text(
                          'Include Some Details',
                          style: TextStyle(
                            fontSize: 20,
                            fontWeight: FontWeight.bold,
                            color: Color(0xFF131F3D),
                          ),
                        ),
                        const SizedBox(height: 20),
                        const Text(
                          'Title *',
                          style: TextStyle(fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(height: 5),
                        TextField(
                          controller: titleController,
                          decoration: InputDecoration(
                            hintText: 'Enter title',
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(8),
                            ),
                          ),
                        ),
                        const SizedBox(height: 15),
                        const Text(
                          'Description *',
                          style: TextStyle(fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(height: 5),
                        TextField(
                          controller: descController,
                          maxLines: 4,
                          decoration: InputDecoration(
                            hintText: 'Enter description',
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(8),
                            ),
                          ),
                        ),
                        const SizedBox(height: 15),
                        const Text(
                          'Price *',
                          style: TextStyle(fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(height: 5),
                        TextField(
                          controller: priceController,
                          keyboardType: TextInputType.number,
                          decoration: InputDecoration(
                            prefixText: '\$ ',
                            hintText: '0.00',
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(8),
                            ),
                          ),
                        ),
                      ],

                      // STEP 2: State & City
                      if (currentStep == 2) ...[
                        const Text(
                          'Location Details',
                          style: TextStyle(
                            fontSize: 20,
                            fontWeight: FontWeight.bold,
                            color: Color(0xFF131F3D),
                          ),
                        ),
                        const SizedBox(height: 20),
                        const Text(
                          'State',
                          style: TextStyle(fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(height: 5),
                        DropdownButtonFormField<String>(
                          isExpanded: true,
                          value: selectedState,
                          hint: const Text('Select State'),
                          items: statesList.map((st) {
                            final stId = (st['state_id'] ?? st['id']).toString();
                            final stName = (st['state_name'] ?? st['name']).toString();
                            return DropdownMenuItem<String>(
                              value: stId,
                              child: Text(stName),
                            );
                          }).toList(),
                          onChanged: (value) {
                            setState(() {
                              selectedState = value;
                              selectedCity = null;
                            });
                            if (value != null) {
                              fetchCities(value);
                            }
                          },
                          decoration: InputDecoration(
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(8),
                            ),
                            contentPadding: const EdgeInsets.symmetric(
                              horizontal: 12,
                              vertical: 12,
                            ),
                          ),
                        ),
                        const SizedBox(height: 20),
                        const Text(
                          'City',
                          style: TextStyle(fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(height: 5),
                        DropdownButtonFormField<String>(
                          isExpanded: true,
                          value: selectedCity,
                          hint: Text(
                            selectedState == null
                                ? 'Select State First'
                                : 'Select City',
                          ),
                          items: citiesList.map((ct) {
                            final ctId = (ct['id'] ?? ct['city_id']).toString();
                            final ctName = (ct['name'] ?? ct['city_name']).toString();
                            return DropdownMenuItem<String>(
                              value: ctId,
                              child: Text(ctName),
                            );
                          }).toList(),
                          onChanged: selectedState == null
                              ? null
                              : (value) {
                                  setState(() {
                                    selectedCity = value;
                                  });
                                },
                          decoration: InputDecoration(
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(8),
                            ),
                            contentPadding: const EdgeInsets.symmetric(
                              horizontal: 12,
                              vertical: 12,
                            ),
                          ),
                        ),
                      ],

                      // STEP 3: Upload Images
                      if (currentStep == 3) ...[
                        const Text(
                          'Upload Images',
                          style: TextStyle(
                            fontSize: 20,
                            fontWeight: FontWeight.bold,
                            color: Color(0xFF131F3D),
                          ),
                        ),
                        const SizedBox(height: 20),
                        GestureDetector(
                          onTap: _pickImage,
                          child: Container(
                            height: 200,
                            width: double.infinity,
                            decoration: BoxDecoration(
                              border: Border.all(
                                color: const Color(0xFF2E76B9),
                                width: 2,
                              ),
                              borderRadius: BorderRadius.circular(10),
                              color: Colors.grey.shade50,
                            ),
                            child: _selectedImage == null
                                ? const Center(
                                    child: Column(
                                      mainAxisAlignment:
                                          MainAxisAlignment.center,
                                      children: [
                                        Icon(
                                          Icons.cloud_upload,
                                          size: 50,
                                          color: Color(0xFF2E76B9),
                                        ),
                                        SizedBox(height: 10),
                                        Text(
                                          'Click or upload images here',
                                          style: TextStyle(
                                            color: Color(0xFF2E76B9),
                                            fontWeight: FontWeight.bold,
                                          ),
                                        ),
                                      ],
                                    ),
                                  )
                                : ClipRRect(
                                    borderRadius: BorderRadius.circular(10),
                                    child: Image.file(
                                      _selectedImage!,
                                      fit: BoxFit.cover,
                                      width: double.infinity,
                                    ),
                                  ),
                          ),
                        ),
                      ],

                      const SizedBox(height: 30),

                      // Stepper Navigation Buttons
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          if (currentStep > 0)
                            ElevatedButton(
                              style: ElevatedButton.styleFrom(
                                backgroundColor: Colors.grey.shade600,
                                padding: const EdgeInsets.symmetric(
                                  horizontal: 24,
                                  vertical: 12,
                                ),
                              ),
                              onPressed: isSubmitting
                                  ? null
                                  : () {
                                      setState(() {
                                        currentStep--;
                                      });
                                    },
                              child: const Text(
                                'Previous',
                                style: TextStyle(color: Colors.white),
                              ),
                            )
                          else
                            const SizedBox(),
                          ElevatedButton(
                            style: ElevatedButton.styleFrom(
                              backgroundColor: const Color(0xFF2E76B9),
                              padding: const EdgeInsets.symmetric(
                                horizontal: 28,
                                vertical: 12,
                              ),
                            ),
                            onPressed: isSubmitting
                                ? null
                                : () {
                                    if (!isUserVerified) {
                                      ScaffoldMessenger.of(context).showSnackBar(
                                        const SnackBar(
                                          content: Text("Account-kaaga weli ma xaqiijin maamulaha (Verification Pending). Ma soo dhigi kartid post cusub ilaa laga ansixiyo."),
                                          backgroundColor: Colors.red,
                                          duration: Duration(seconds: 4),
                                        ),
                                      );
                                      return;
                                    }
                                    if (currentStep < 3) {
                                      if (currentStep == 0 &&
                                          (selectedCategory == null ||
                                              selectedSubcategory == null)) {
                                        ScaffoldMessenger.of(context)
                                            .showSnackBar(
                                          const SnackBar(
                                            content: Text(
                                              "Fadlan dooro Category iyo Subcategory!",
                                            ),
                                          ),
                                        );
                                        return;
                                      }
                                      if (currentStep == 1 &&
                                          (titleController.text.trim().isEmpty ||
                                              priceController.text.trim().isEmpty)) {
                                        ScaffoldMessenger.of(context)
                                            .showSnackBar(
                                          const SnackBar(
                                            content: Text(
                                              "Fadlan geli Title-ka iyo Price-ka!",
                                            ),
                                          ),
                                        );
                                        return;
                                      }
                                      setState(() {
                                        currentStep++;
                                      });
                                    } else {
                                      _submitPost();
                                    }
                                  },
                            child: isSubmitting
                                ? const SizedBox(
                                    width: 20,
                                    height: 20,
                                    child: CircularProgressIndicator(
                                      color: Colors.white,
                                      strokeWidth: 2,
                                    ),
                                  )
                                : Text(
                                    currentStep == 3 ? 'Submit' : 'Next',
                                    style: const TextStyle(
                                      color: Colors.white,
                                      fontWeight: FontWeight.bold,
                                    ),
                                  ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ),
            ),
    );
  }
}
