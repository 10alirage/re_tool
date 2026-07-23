import 'dart:convert';
import 'dart:io';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:image_picker/image_picker.dart';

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

  File? _selectedImage;
  final ImagePicker _picker = ImagePicker();

  final TextEditingController titleController = TextEditingController();
  final TextEditingController descController = TextEditingController();
  final TextEditingController priceController = TextEditingController();

  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    fetchCategories();
    fetchStates();
  }

  // 1. Soo jiid Category-yada
  Future<void> fetchCategories() async {
    try {
      final response = await http.get(
        Uri.parse('http://10.0.2.2/re_tool/api/get_categories.php'),
      );
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        setState(() {
          categories = data['categories'] ?? [];
          isLoading = false;
        });
      }
    } catch (e) {
      setState(() => isLoading = false);
    }
  }

  // 2. Soo jiid Subcategory-yada
  Future<void> fetchSubcategories(String catId) async {
    setState(() {
      selectedSubcategory = null;
      subcategories = [];
    });
    try {
      final response = await http.get(
        Uri.parse(
          'http://10.0.2.2/re_tool/api/get_subcategories.php?cat_id=$catId',
        ),
      );
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        setState(() {
          subcategories = data['subcategories'] ?? [];
        });
      }
    } catch (e) {
      print("Error fetching subcategories: $e");
    }
  }

  // 3. Soo jiid States (Adigoo adeegsanaya get_states.php)
  Future<void> fetchStates() async {
    try {
      final response = await http.get(
        Uri.parse('http://10.0.2.2/re_tool/api/get_states.php'),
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
      print("Error fetching states: $e");
    }
  }

  // 4. Soo jiid Cities (Adigoo adeegsanaya get_cities.php)
  Future<void> fetchCities(String stateId) async {
    setState(() {
      selectedCity = null;
      citiesList = [];
    });
    try {
      final response = await http.get(
        Uri.parse(
          'http://10.0.2.2/re_tool/api/get_cities.php?state_id=$stateId',
        ),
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
      print("Error fetching cities: $e");
    }
  }

  // 5. Doorashada Sawirka
  Future<void> _pickImage() async {
    final pickedFile = await _picker.pickImage(source: ImageSource.gallery);
    if (pickedFile != null) {
      setState(() {
        _selectedImage = File(pickedFile.path);
      });
    }
  }

  // 6. Dirista Xogta Post-ka
  Future<void> _submitPost() async {
    if (selectedCategory == null ||
        selectedSubcategory == null ||
        titleController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text("Fadlan buuxi xogta muhiimka ah!")),
      );
      return;
    }

    try {
      var request = http.MultipartRequest(
        'POST',
        Uri.parse('http://10.0.2.2/re_tool/api/add_post.php'),
      );

      request.fields['title'] = titleController.text;
      request.fields['description'] = descController.text;
      request.fields['price'] = priceController.text;
      request.fields['category_id'] = selectedCategory!;
      request.fields['subcategory_id'] = selectedSubcategory!;
      request.fields['state_id'] = selectedState ?? '';
      request.fields['city_id'] = selectedCity ?? '';

      if (_selectedImage != null) {
        request.files.add(
          await http.MultipartFile.fromPath('image', _selectedImage!.path),
        );
      }

      var streamedResponse = await request.send();
      var response = await http.Response.fromStream(streamedResponse);

      if (response.statusCode == 200) {
        var result = json.decode(response.body);
        if (result['status'] == 'success') {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text("Ad-kaaga waa la diiwaangeliyay!")),
          );
          Navigator.pop(context);
        } else {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text(result['message'] ?? "Khalad ayaa dhacay")),
          );
        }
      }
    } catch (e) {
      debugPrint("Cilad ka dhacday dirista: $e");
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Post New Ad', style: TextStyle(color: Colors.white)),
        backgroundColor: const Color(0xFF16748C),
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : Padding(
              padding: const EdgeInsets.all(16.0),
              child: Card(
                elevation: 4,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(10),
                ),
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    children: [
                      Expanded(
                        child: ListView(
                          children: [
                            // STEP 0: Category & Subcategory
                            if (currentStep == 0) ...[
                              const Text(
                                'Post New Ad',
                                style: TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              const SizedBox(height: 20),
                              const Text(
                                'Category',
                                style: TextStyle(fontWeight: FontWeight.bold),
                              ),
                              const SizedBox(height: 5),
                              DropdownButtonFormField<String>(
                                isExpanded: true,
                                value: selectedCategory,
                                hint: const Text('Select Category'),
                                items: categories.map((cat) {
                                  return DropdownMenuItem<String>(
                                    value: cat['id'].toString(),
                                    child: Text(cat['name']),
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
                                    vertical: 8,
                                  ),
                                ),
                              ),
                              const SizedBox(height: 20),
                              const Text(
                                'Subcategory',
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
                                  return DropdownMenuItem<String>(
                                    value: sub['sid'].toString(),
                                    child: Text(sub['subcat_name']),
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
                                    vertical: 8,
                                  ),
                                ),
                              ),
                            ],

                            // STEP 1: Details
                            if (currentStep == 1) ...[
                              const Text(
                                'Include Some Details',
                                style: TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.bold,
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
                                maxLines: 3,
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
                                  fontSize: 18,
                                  fontWeight: FontWeight.bold,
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
                                  return DropdownMenuItem<String>(
                                    value: st['state_id'].toString(),
                                    child: Text(st['state_name'].toString()),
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
                                    vertical: 8,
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
                                  return DropdownMenuItem<String>(
                                    value: ct['id'].toString(),
                                    child: Text(ct['name'].toString()),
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
                                    vertical: 8,
                                  ),
                                ),
                              ),
                            ],

                            // STEP 3: Upload Images
                            if (currentStep == 3) ...[
                              const Text(
                                'Upload Images',
                                style: TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              const SizedBox(height: 20),
                              GestureDetector(
                                onTap: _pickImage,
                                child: Container(
                                  height: 180,
                                  decoration: BoxDecoration(
                                    border: Border.all(
                                      color: Colors.grey,
                                      style: BorderStyle.solid,
                                    ),
                                    borderRadius: BorderRadius.circular(10),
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
                                                color: Color(0xFF16748C),
                                              ),
                                              SizedBox(height: 10),
                                              Text(
                                                'Click or upload images here',
                                              ),
                                            ],
                                          ),
                                        )
                                      : ClipRRect(
                                          borderRadius: BorderRadius.circular(
                                            10,
                                          ),
                                          child: Image.file(
                                            _selectedImage!,
                                            fit: BoxFit.cover,
                                            width: double.infinity,
                                          ),
                                        ),
                                ),
                              ),
                            ],
                          ],
                        ),
                      ),

                      // Navigation Buttons
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          if (currentStep > 0)
                            ElevatedButton(
                              style: ElevatedButton.styleFrom(
                                backgroundColor: Colors.grey,
                              ),
                              onPressed: () {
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
                              backgroundColor: const Color(0xFF16748C),
                            ),
                            onPressed: () {
                              if (currentStep < 3) {
                                setState(() {
                                  currentStep++;
                                });
                              } else {
                                _submitPost();
                              }
                            },
                            child: Text(
                              currentStep == 3 ? 'Submit' : 'Next',
                              style: const TextStyle(color: Colors.white),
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
