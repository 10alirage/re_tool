import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import '../config.dart';
import '../services/auth_service.dart';

class EditProfileScreen extends StatefulWidget {
  final String userId;

  const EditProfileScreen({Key? key, required this.userId}) : super(key: key);

  @override
  State<EditProfileScreen> createState() => _EditProfileScreenState();
}

class _EditProfileScreenState extends State<EditProfileScreen> {
  late TextEditingController _nameController;
  late TextEditingController _emailController;
  late TextEditingController _aboutController;
  late TextEditingController _phoneController;

  List statesList = [];
  List citiesList = [];

  String? selectedStateId;
  String? selectedCityId;
  String? profileImg;

  bool isLoading = true;
  bool isUpdating = false;

  @override
  void initState() {
    super.initState();

    _nameController = TextEditingController();
    _emailController = TextEditingController();
    _aboutController = TextEditingController();
    _phoneController = TextEditingController();

    fetchUserData();
  }

  Future<void> fetchUserData() async {
    setState(() {
      isLoading = true;
    });

    try {
      // Determine active user ID from widget parameter or AuthService
      String targetUserId = widget.userId;
      final storedId = await AuthService.getUserId();
      if (storedId != null && storedId > 0) {
        targetUserId = storedId.toString();
      }

      // 1. Fetch States list
      final stateResponse = await http.get(
        Uri.parse('${AppConfig.apiUrl}/get_cities.php?get_states=1'),
      );
      if (stateResponse.statusCode == 200) {
        var stateData = json.decode(stateResponse.body);
        statesList = stateData is List ? stateData : [];
      }

      // 2. Fetch User Profile Data from API
      final userResponse = await http.get(
        Uri.parse('${AppConfig.apiUrl}/get_user.php?id=$targetUserId'),
      );
      if (userResponse.statusCode == 200) {
        var userData = json.decode(userResponse.body);
        if (userData != null && userData['success'] != false) {
          _nameController.text = userData['uname']?.toString() ?? '';
          _emailController.text = userData['email']?.toString() ?? '';
          _aboutController.text = userData['aboutme']?.toString() ?? '';
          _phoneController.text = userData['phone']?.toString() ?? '';
          selectedStateId = userData['state_id']?.toString();
          selectedCityId = userData['city_id']?.toString();
          profileImg = userData['profile_img']?.toString() ?? '';

          if (selectedStateId != null && selectedStateId!.isNotEmpty) {
            await fetchCities(selectedStateId!, preserveCity: true);
          }
        }
      }
    } catch (e) {
      debugPrint("Error loading profile: $e");
    } finally {
      if (mounted) {
        setState(() {
          isLoading = false;
        });
      }
    }
  }

  Future<void> fetchCities(String stateId, {bool preserveCity = false}) async {
    try {
      final response = await http.get(
        Uri.parse('${AppConfig.apiUrl}/get_cities.php?state_id=$stateId'),
      );
      if (response.statusCode == 200) {
        var data = json.decode(response.body);
        if (mounted) {
          setState(() {
            citiesList = data is List ? data : [];

            if (!preserveCity) {
              selectedCityId = null;
              if (citiesList.isNotEmpty) {
                selectedCityId = citiesList[0]['id'].toString();
              }
            } else {
              bool cityExists = citiesList.any((c) => c['id'].toString() == selectedCityId);
              if (!cityExists && citiesList.isNotEmpty) {
                selectedCityId = citiesList[0]['id'].toString();
              }
            }
          });
        }
      }
    } catch (e) {
      debugPrint("Error loading cities: $e");
    }
  }

  Future<void> updateProfile() async {
    setState(() {
      isUpdating = true;
    });

    try {
      final response = await http.post(
        Uri.parse('${AppConfig.apiUrl}/update_profile.php'),
        body: {
          'id': widget.userId,
          'email': _emailController.text,
          'uname': _nameController.text,
          'aboutme': _aboutController.text,
          'phone': _phoneController.text,
          'state_id': selectedStateId ?? '',
          'city_id': selectedCityId ?? '',
        },
      );

      if (response.statusCode == 200) {
        var result = json.decode(response.body);

        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(result['message'] ?? 'Profile updated successfully!'),
          ),
        );

        Navigator.pop(context, true);
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Failed to update profile. Server error.'),
          ),
        );
      }
    } catch (e) {
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(SnackBar(content: Text('Error: $e')));
    } finally {
      setState(() {
        isUpdating = false;
      });
    }
  }

  @override
  void dispose() {
    _nameController.dispose();
    _emailController.dispose();
    _aboutController.dispose();
    _phoneController.dispose();
    super.dispose();
  }

  InputDecoration _buildInputDecoration(
    String hintText, {
    bool isEnabled = true,
  }) {
    return InputDecoration(
      hintText: hintText,
      hintStyle: TextStyle(color: Colors.grey.shade400, fontSize: 15),
      filled: !isEnabled,
      fillColor: isEnabled ? Colors.white : Colors.grey.shade100,
      contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 16),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(8),
        borderSide: BorderSide(color: Colors.grey.shade300, width: 1),
      ),
      focusedBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(8),
        borderSide: const BorderSide(color: Color(0xFF2E76B9), width: 1.5),
      ),
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(8),
        borderSide: BorderSide(color: Colors.grey.shade300),
      ),
    );
  }

  Widget _buildFieldContainer({required String label, required Widget child}) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(
            fontWeight: FontWeight.w600,
            color: Colors.black87,
            fontSize: 15,
          ),
        ),
        const SizedBox(height: 8),
        child,
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: const Color(0xFF2E76B9),
        title: const Text(
          'Edit Profile',
          style: TextStyle(
            color: Colors.white,
            fontSize: 18,
            fontWeight: FontWeight.w600,
          ),
        ),
        iconTheme: const IconThemeData(color: Colors.white),
        elevation: 0,
      ),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.all(20.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Center(
                    child: Stack(
                      children: [
                        CircleAvatar(
                          radius: 50,
                          backgroundColor: Colors.grey.shade200,
                          backgroundImage:
                              (profileImg != null && profileImg!.isNotEmpty)
                              ? NetworkImage(
                                  '${AppConfig.rootUrl}/upload/user-images/$profileImg',
                                )
                              : null,
                          child: (profileImg == null || profileImg!.isEmpty)
                              ? const Icon(
                                  Icons.person,
                                  size: 50,
                                  color: Colors.grey,
                                )
                              : null,
                        ),
                        Positioned(
                          bottom: 0,
                          right: 0,
                          child: Container(
                            padding: const EdgeInsets.all(6),
                            decoration: const BoxDecoration(
                              color: Color(0xFF2E76B9),
                              shape: BoxShape.circle,
                            ),
                            child: const Icon(
                              Icons.camera_alt,
                              color: Colors.white,
                              size: 18,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(height: 30),

                  _buildFieldContainer(
                    label: 'Your Name',
                    child: TextField(
                      controller: _nameController,
                      style: const TextStyle(
                        fontSize: 15,
                        color: Colors.black87,
                        fontWeight: FontWeight.w500,
                      ),
                      decoration: _buildInputDecoration('Enter your name'),
                    ),
                  ),
                  const SizedBox(height: 18),

                  _buildFieldContainer(
                    label: 'Your Username / Email Address',
                    child: TextField(
                      controller: _emailController,
                      enabled: false,
                      style: const TextStyle(
                        fontSize: 15,
                        color: Colors.black54,
                        fontWeight: FontWeight.w500,
                      ),
                      decoration: _buildInputDecoration(
                        'Email address',
                        isEnabled: false,
                      ),
                    ),
                  ),
                  const SizedBox(height: 18),

                  _buildFieldContainer(
                    label: 'About Me (Optional)',
                    child: TextField(
                      controller: _aboutController,
                      maxLines: 3,
                      style: const TextStyle(
                        fontSize: 15,
                        color: Colors.black87,
                        fontWeight: FontWeight.w500,
                      ),
                      decoration: _buildInputDecoration('About Me'),
                    ),
                  ),
                  const SizedBox(height: 18),

                  _buildFieldContainer(
                    label: 'Phone Number',
                    child: TextField(
                      controller: _phoneController,
                      keyboardType: TextInputType.phone,
                      style: const TextStyle(
                        fontSize: 15,
                        color: Colors.black87,
                        fontWeight: FontWeight.w500,
                      ),
                      decoration: _buildInputDecoration('Phone number'),
                    ),
                  ),
                  const SizedBox(height: 18),

                  _buildFieldContainer(
                    label: 'Select State',
                    child: DropdownButtonFormField<String>(
                      value:
                          (statesList.any(
                            (s) => s['state_id'].toString() == selectedStateId,
                          ))
                          ? selectedStateId
                          : null,
                      isExpanded: true,
                      hint: const Text(
                        'Select State',
                        style: TextStyle(color: Colors.grey, fontSize: 15),
                      ),
                      icon: const Icon(
                        Icons.arrow_drop_down,
                        color: Colors.grey,
                      ),
                      style: const TextStyle(
                        fontSize: 15,
                        color: Colors.black87,
                        fontWeight: FontWeight.w500,
                      ),
                      decoration: _buildInputDecoration('Select State'),
                      items: statesList.map((state) {
                        return DropdownMenuItem<String>(
                          value: state['state_id'].toString(),
                          child: Text(state['state_name'].toString()),
                        );
                      }).toList(),
                      onChanged: (String? newValue) {
                        setState(() {
                          selectedStateId = newValue;
                        });
                        if (newValue != null) {
                          fetchCities(newValue, preserveCity: false);
                        }
                      },
                    ),
                  ),
                  const SizedBox(height: 18),

                  _buildFieldContainer(
                    label: 'Select City',
                    child: DropdownButtonFormField<String>(
                      value:
                          (citiesList.any(
                            (c) => c['id'].toString() == selectedCityId,
                          ))
                          ? selectedCityId
                          : null,
                      isExpanded: true,
                      hint: const Text(
                        'Select City',
                        style: TextStyle(color: Colors.grey, fontSize: 15),
                      ),
                      icon: const Icon(
                        Icons.arrow_drop_down,
                        color: Colors.grey,
                      ),
                      style: const TextStyle(
                        fontSize: 15,
                        color: Colors.black87,
                        fontWeight: FontWeight.w500,
                      ),
                      decoration: _buildInputDecoration('Select City'),
                      items: citiesList.map((city) {
                        return DropdownMenuItem<String>(
                          value: city['id'].toString(),
                          child: Text(city['name'].toString()),
                        );
                      }).toList(),
                      onChanged: (String? newValue) {
                        setState(() {
                          selectedCityId = newValue;
                        });
                      },
                    ),
                  ),
                  const SizedBox(height: 30),

                  SizedBox(
                    width: double.infinity,
                    height: 50,
                    child: ElevatedButton(
                      onPressed: isUpdating ? null : updateProfile,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: const Color(0xFF2E76B9),
                        elevation: 0,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(8),
                        ),
                      ),
                      child: isUpdating
                          ? const SizedBox(
                              width: 20,
                              height: 20,
                              child: CircularProgressIndicator(
                                color: Colors.white,
                                strokeWidth: 2,
                              ),
                            )
                          : const Text(
                              'UPDATE',
                              style: TextStyle(
                                color: Colors.white,
                                fontWeight: FontWeight.bold,
                                fontSize: 16,
                              ),
                            ),
                    ),
                  ),
                  const SizedBox(height: 20),
                ],
              ),
            ),
    );
  }
}
