import 'dart:convert';
import 'dart:io';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:image_picker/image_picker.dart';
import '../config.dart';
import '../services/auth_service.dart';

class EditPostScreen extends StatefulWidget {
  final Map<String, dynamic> ad;

  const EditPostScreen({Key? key, required this.ad}) : super(key: key);

  @override
  _EditPostScreenState createState() => _EditPostScreenState();
}

class _EditPostScreenState extends State<EditPostScreen> {
  final _formKey = GlobalKey<FormState>();

  late TextEditingController titleController;
  late TextEditingController priceController;
  late TextEditingController descController;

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

  bool isLoading = true;
  bool isSubmitting = false;

  @override
  void initState() {
    super.initState();

    // Pre-fill initial controllers from ad data
    titleController = TextEditingController(text: widget.ad['ads_title']?.toString() ?? '');
    priceController = TextEditingController(text: widget.ad['price']?.toString() ?? '');
    descController = TextEditingController(text: widget.ad['description']?.toString() ?? '');

    selectedCategory = widget.ad['cat_id']?.toString();
    selectedSubcategory = widget.ad['subcat_id']?.toString();
    selectedState = widget.ad['ad_state']?.toString();
    selectedCity = widget.ad['ad_city']?.toString();

    _initializeData();
  }

  @override
  void dispose() {
    titleController.dispose();
    priceController.dispose();
    descController.dispose();
    super.dispose();
  }

  Future<void> _initializeData() async {
    final userId = await AuthService.getUserId();
    if (userId != null && userId > 0) {
      currentUserId = userId.toString();
    } else {
      currentUserId = widget.ad['users']?.toString() ?? '1';
    }

    await fetchCategories();
    await fetchStates();

    if (selectedCategory != null && selectedCategory!.isNotEmpty) {
      await fetchSubcategories(selectedCategory!, initialLoad: true);
    }
    if (selectedState != null && selectedState!.isNotEmpty) {
      await fetchCities(selectedState!, initialLoad: true);
    }

    if (mounted) {
      setState(() {
        isLoading = false;
      });
    }
  }

  // Fetch Categories
  Future<void> fetchCategories() async {
    try {
      final response = await http.get(Uri.parse(AppConfig.categoriesUrl));
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (mounted) {
          setState(() {
            categories = data['categories'] ?? (data is List ? data : []);
          });
        }
      }
    } catch (e) {
      debugPrint("Error fetching categories: $e");
    }
  }

  // Fetch Subcategories
  Future<void> fetchSubcategories(String catId, {bool initialLoad = false}) async {
    if (!initialLoad) {
      setState(() {
        selectedSubcategory = null;
        subcategories = [];
      });
    }
    try {
      final response = await http.get(
        Uri.parse('${AppConfig.apiUrl}/get_subcategories.php?cat_id=$catId'),
      );
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (mounted) {
          setState(() {
            subcategories = data['subcategories'] ?? (data is List ? data : []);
          });
        }
      }
    } catch (e) {
      debugPrint("Error fetching subcategories: $e");
    }
  }

  // Fetch States
  Future<void> fetchStates() async {
    try {
      final response = await http.get(Uri.parse(AppConfig.statesUrl));
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (mounted) {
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
      }
    } catch (e) {
      debugPrint("Error fetching states: $e");
    }
  }

  // Fetch Cities
  Future<void> fetchCities(String stateId, {bool initialLoad = false}) async {
    if (!initialLoad) {
      setState(() {
        selectedCity = null;
        citiesList = [];
      });
    }
    try {
      final response = await http.get(
        Uri.parse('${AppConfig.citiesUrl}?state_id=$stateId'),
      );
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (mounted) {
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
      }
    } catch (e) {
      debugPrint("Error fetching cities: $e");
    }
  }

  Future<void> _pickImage() async {
    final XFile? image = await _picker.pickImage(
      source: ImageSource.gallery,
      imageQuality: 70,
    );
    if (image != null) {
      setState(() {
        _selectedImage = File(image.path);
      });
    }
  }

  Future<void> _updateAd() async {
    if (!_formKey.currentState!.validate()) {
      return;
    }

    setState(() {
      isSubmitting = true;
    });

    try {
      final uri = Uri.parse('${AppConfig.apiUrl}/api_update_post.php');
      var request = http.MultipartRequest('POST', uri);

      request.fields['aid'] = widget.ad['aid'].toString();
      request.fields['user_id'] = currentUserId ?? '1';
      request.fields['title'] = titleController.text.trim();
      request.fields['price'] = priceController.text.trim();
      request.fields['description'] = descController.text.trim();

      if (selectedCategory != null) {
        request.fields['cat'] = selectedCategory!;
      }
      if (selectedSubcategory != null) {
        request.fields['subcat'] = selectedSubcategory!;
      }
      if (selectedState != null) {
        request.fields['state'] = selectedState!;
      }
      if (selectedCity != null) {
        request.fields['city'] = selectedCity!;
      }

      if (_selectedImage != null) {
        request.files.add(
          await http.MultipartFile.fromPath('image', _selectedImage!.path),
        );
      }

      final streamedResponse = await request.send();
      final response = await http.Response.fromStream(streamedResponse);

      setState(() {
        isSubmitting = false;
      });

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'success' || data['status'] == true) {
          if (mounted) {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(
                content: Text(data['message'] ?? 'Xayeysiiska waa la cusboonaysiiyay!'),
                backgroundColor: Colors.green,
              ),
            );
            Navigator.pop(context, true);
          }
        } else {
          if (mounted) {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(
                content: Text(data['message'] ?? 'Cilad ayaa dhacday!'),
                backgroundColor: Colors.red,
              ),
            );
          }
        }
      } else {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('Server Error: ${response.statusCode}'),
              backgroundColor: Colors.red,
            ),
          );
        }
      }
    } catch (e) {
      setState(() {
        isSubmitting = false;
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Cilad ayaa dhacday: $e'),
            backgroundColor: Colors.red,
          ),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    String? currentImgUrl = widget.ad['featured_img'];

    return Scaffold(
      backgroundColor: const Color(0xFFF4F6F8),
      appBar: AppBar(
        title: const Text(
          'Edit Ad',
          style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold),
        ),
        backgroundColor: const Color(0xFF16748C),
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: isLoading
          ? const Center(
              child: CircularProgressIndicator(color: Color(0xFF16748C)),
            )
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16.0),
              child: Form(
                key: _formKey,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    // Sawirka Xayeysiiska Card
                    Card(
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Padding(
                        padding: const EdgeInsets.all(16.0),
                        child: Column(
                          children: [
                            Center(
                              child: ClipRRect(
                                borderRadius: BorderRadius.circular(12),
                                child: _selectedImage != null
                                    ? Image.file(
                                        _selectedImage!,
                                        width: 150,
                                        height: 150,
                                        fit: BoxFit.cover,
                                      )
                                    : (currentImgUrl != null && currentImgUrl.isNotEmpty)
                                        ? Image.network(
                                            '${AppConfig.postImgPath}/$currentImgUrl',
                                            width: 150,
                                            height: 150,
                                            fit: BoxFit.cover,
                                            errorBuilder: (context, error, stackTrace) =>
                                                Container(
                                              width: 150,
                                              height: 150,
                                              color: Colors.grey[200],
                                              child: const Icon(
                                                Icons.image_not_supported,
                                                color: Colors.grey,
                                                size: 50,
                                              ),
                                            ),
                                          )
                                        : Container(
                                            width: 150,
                                            height: 150,
                                            color: Colors.grey[200],
                                            child: const Icon(
                                              Icons.add_a_photo,
                                              color: Colors.grey,
                                              size: 50,
                                            ),
                                          ),
                              ),
                            ),
                            const SizedBox(height: 12),
                            OutlinedButton.icon(
                              onPressed: _pickImage,
                              icon: const Icon(Icons.photo_camera, color: Color(0xFF16748C)),
                              label: const Text(
                                'Beddel Sawirka',
                                style: TextStyle(color: Color(0xFF16748C), fontWeight: FontWeight.bold),
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                    const SizedBox(height: 16),

                    // Xogta Guud Card
                    Card(
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Padding(
                        padding: const EdgeInsets.all(16.0),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              'Faahfaahinta Xayeysiiska',
                              style: TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.bold,
                                color: Color(0xFF16748C),
                              ),
                            ),
                            const SizedBox(height: 16),

                            // Magaca / Title
                            TextFormField(
                              controller: titleController,
                              decoration: InputDecoration(
                                labelText: 'Magaca Xayeysiiska (Title)*',
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                prefixIcon: const Icon(Icons.title, color: Color(0xFF16748C)),
                              ),
                              validator: (value) {
                                if (value == null || value.trim().isEmpty) {
                                  return 'Fadlan geli magaca xayeysiiska';
                                }
                                return null;
                              },
                            ),
                            const SizedBox(height: 16),

                            // Qiimaha / Price
                            TextFormField(
                              controller: priceController,
                              keyboardType: TextInputType.number,
                              decoration: InputDecoration(
                                labelText: 'Qiimaha (\$)*',
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                prefixIcon: const Icon(Icons.attach_money, color: Color(0xFF16748C)),
                              ),
                              validator: (value) {
                                if (value == null || value.trim().isEmpty) {
                                  return 'Fadlan geli qiimaha';
                                }
                                return null;
                              },
                            ),
                            const SizedBox(height: 16),

                            // Category Dropdown
                            DropdownButtonFormField<String>(
                              value: categories.any((c) => c['id'].toString() == selectedCategory)
                                  ? selectedCategory
                                  : null,
                              decoration: InputDecoration(
                                labelText: 'Qeybta (Category)',
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                prefixIcon: const Icon(Icons.category, color: Color(0xFF16748C)),
                              ),
                              items: categories.map<DropdownMenuItem<String>>((cat) {
                                return DropdownMenuItem<String>(
                                  value: cat['id'].toString(),
                                  child: Text(cat['name']?.toString() ?? ''),
                                );
                              }).toList(),
                              onChanged: (val) {
                                if (val != null) {
                                  setState(() {
                                    selectedCategory = val;
                                  });
                                  fetchSubcategories(val);
                                }
                              },
                            ),
                            const SizedBox(height: 16),

                            // Subcategory Dropdown
                            DropdownButtonFormField<String>(
                              value: subcategories.any((sc) => sc['sid']?.toString() == selectedSubcategory || sc['id']?.toString() == selectedSubcategory)
                                  ? selectedSubcategory
                                  : null,
                              decoration: InputDecoration(
                                labelText: 'Qeybta Hoose (Subcategory)',
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                prefixIcon: const Icon(Icons.subdirectory_arrow_right, color: Color(0xFF16748C)),
                              ),
                              items: subcategories.map<DropdownMenuItem<String>>((scat) {
                                String id = scat['sid']?.toString() ?? scat['id']?.toString() ?? '';
                                String name = scat['subcat_name']?.toString() ?? scat['name']?.toString() ?? '';
                                return DropdownMenuItem<String>(
                                  value: id,
                                  child: Text(name),
                                );
                              }).toList(),
                              onChanged: (val) {
                                setState(() {
                                  selectedSubcategory = val;
                                });
                              },
                            ),
                            const SizedBox(height: 16),

                            // State Dropdown
                            DropdownButtonFormField<String>(
                              value: statesList.any((s) => s['state_id']?.toString() == selectedState || s['id']?.toString() == selectedState)
                                  ? selectedState
                                  : null,
                              decoration: InputDecoration(
                                labelText: 'Gobolka (State)',
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                prefixIcon: const Icon(Icons.map, color: Color(0xFF16748C)),
                              ),
                              items: statesList.map<DropdownMenuItem<String>>((st) {
                                String id = st['state_id']?.toString() ?? st['id']?.toString() ?? '';
                                String name = st['state_name']?.toString() ?? st['name']?.toString() ?? '';
                                return DropdownMenuItem<String>(
                                  value: id,
                                  child: Text(name),
                                );
                              }).toList(),
                              onChanged: (val) {
                                if (val != null) {
                                  setState(() {
                                    selectedState = val;
                                  });
                                  fetchCities(val);
                                }
                              },
                            ),
                            const SizedBox(height: 16),

                            // City Dropdown
                            DropdownButtonFormField<String>(
                              value: citiesList.any((c) => c['city_id']?.toString() == selectedCity || c['id']?.toString() == selectedCity)
                                  ? selectedCity
                                  : null,
                              decoration: InputDecoration(
                                labelText: 'Magaalada / Xaafada (City)',
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                prefixIcon: const Icon(Icons.location_city, color: Color(0xFF16748C)),
                              ),
                              items: citiesList.map<DropdownMenuItem<String>>((ct) {
                                String id = ct['city_id']?.toString() ?? ct['id']?.toString() ?? '';
                                String name = ct['city_name']?.toString() ?? ct['name']?.toString() ?? '';
                                return DropdownMenuItem<String>(
                                  value: id,
                                  child: Text(name),
                                );
                              }).toList(),
                              onChanged: (val) {
                                setState(() {
                                  selectedCity = val;
                                });
                              },
                            ),
                            const SizedBox(height: 16),

                            // Description
                            TextFormField(
                              controller: descController,
                              maxLines: 4,
                              decoration: InputDecoration(
                                labelText: 'Faahfaahinta (Description)',
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                alignLabelWithHint: true,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                    const SizedBox(height: 24),

                    // Update Button
                    SizedBox(
                      width: double.infinity,
                      height: 50,
                      child: ElevatedButton.icon(
                        style: ElevatedButton.styleFrom(
                          backgroundColor: const Color(0xFF16748C),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(10),
                          ),
                          elevation: 2,
                        ),
                        onPressed: isSubmitting ? null : _updateAd,
                        icon: isSubmitting
                            ? const SizedBox(
                                width: 20,
                                height: 20,
                                child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2),
                              )
                            : const Icon(Icons.save, color: Colors.white),
                        label: Text(
                          isSubmitting ? 'Waa la cusboonaysiinayaa...' : 'Cusboonaysii Xayeysiiska',
                          style: const TextStyle(
                            color: Colors.white,
                            fontSize: 16,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ),
    );
  }
}
