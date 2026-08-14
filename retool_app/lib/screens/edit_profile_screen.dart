import 'dart:convert';
import 'dart:io';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:http/http.dart' as http;
import '../config.dart';
import '../services/auth_service.dart';
import '../services/subscription_service.dart';
import 'subscription_screen.dart';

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
  String? studentId;
  bool isVerified = false;
  bool hasActiveSub = false;
  String? subExpiryDate;
  int daysRemaining = 0;

  bool isLoading = true;
  bool isUpdating = false;

  File? _selectedImage;
  final ImagePicker _picker = ImagePicker();

  Future<void> _pickImage(ImageSource source) async {
    try {
      final XFile? pickedFile = await _picker.pickImage(
        source: source,
        maxWidth: 1024,
        maxHeight: 1024,
        imageQuality: 85,
      );
      if (pickedFile != null) {
        setState(() {
          _selectedImage = File(pickedFile.path);
        });
      }
    } catch (e) {
      debugPrint("Error picking image: $e");
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Cillad sawir doorashada: $e')),
        );
      }
    }
  }

  void _showImageSourceBottomSheet() {
    showModalBottomSheet(
      context: context,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(16)),
      ),
      builder: (BuildContext context) {
        return SafeArea(
          child: Wrap(
            children: [
              ListTile(
                leading: const Icon(Icons.photo_library, color: Color(0xFF2E76B9)),
                title: const Text('Kaga soo dooro Gallery-ga'),
                onTap: () {
                  Navigator.pop(context);
                  _pickImage(ImageSource.gallery);
                },
              ),
              ListTile(
                leading: const Icon(Icons.camera_alt, color: Color(0xFF2E76B9)),
                title: const Text('Sawir kaga qaad Camara-da'),
                onTap: () {
                  Navigator.pop(context);
                  _pickImage(ImageSource.camera);
                },
              ),
            ],
          ),
        );
      },
    );
  }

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
          studentId = userData['student_id']?.toString() ?? '';
          isVerified = (userData['is_verified']?.toString() == '1');

          if (selectedStateId != null && selectedStateId!.isNotEmpty) {
            await fetchCities(selectedStateId!, preserveCity: true);
          }
        }
      }

      final uidInt = int.tryParse(targetUserId) ?? 0;
      if (uidInt > 0) {
        final subRes = await SubscriptionService.checkSubscriptionStatus(uidInt);
        hasActiveSub = subRes['has_active_subscription'] == true;
        if (subRes['subscription'] != null) {
          subExpiryDate = subRes['subscription']['expiry_date']?.toString();
          daysRemaining = subRes['subscription']['days_remaining'] ?? 0;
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
      final uri = Uri.parse('${AppConfig.apiUrl}/update_profile.php');
      final request = http.MultipartRequest('POST', uri);

      request.fields['id'] = widget.userId;
      request.fields['email'] = _emailController.text;
      request.fields['uname'] = _nameController.text;
      request.fields['aboutme'] = _aboutController.text;
      request.fields['phone'] = _phoneController.text;
      request.fields['state_id'] = selectedStateId ?? '';
      request.fields['city_id'] = selectedCityId ?? '';

      if (_selectedImage != null) {
        request.files.add(
          await http.MultipartFile.fromPath(
            'profile_img',
            _selectedImage!.path,
          ),
        );
      }

      final streamedResponse = await request.send();
      final response = await http.Response.fromStream(streamedResponse);

      if (response.statusCode == 200) {
        var result = json.decode(response.body);

        if (result['success'] == true) {
          String updatedAvatar = profileImg ?? '';
          if (result['user'] != null && result['user']['profile_img'] != null) {
            updatedAvatar = result['user']['profile_img'].toString();
          }

          await AuthService.updateStoredUser(
            name: _nameController.text,
            avatar: updatedAvatar,
          );

          if (mounted) {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(
                content: Text(result['message'] ?? 'Profile updated successfully!'),
              ),
            );
            Navigator.pop(context, true);
          }
        } else {
          if (mounted) {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(
                content: Text(result['message'] ?? 'Failed to update profile.'),
              ),
            );
          }
        }
      } else {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('Failed to update profile. Server error.'),
            ),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(
          context,
        ).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    } finally {
      if (mounted) {
        setState(() {
          isUpdating = false;
        });
      }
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
                    child: GestureDetector(
                      onTap: _showImageSourceBottomSheet,
                      child: Stack(
                        children: [
                          CircleAvatar(
                            radius: 50,
                            backgroundColor: Colors.grey.shade200,
                            backgroundImage: _selectedImage != null
                                ? FileImage(_selectedImage!) as ImageProvider
                                : (profileImg != null && profileImg!.isNotEmpty)
                                    ? NetworkImage(
                                        profileImg!.startsWith('http')
                                            ? profileImg!
                                            : '${AppConfig.profileImgPath}/$profileImg',
                                      )
                                    : null,
                            child: (_selectedImage == null && (profileImg == null || profileImg!.isEmpty))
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
                  ),
                  const SizedBox(height: 12),
                  Center(
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 6),
                      decoration: BoxDecoration(
                        color: isVerified ? Colors.green.shade50 : Colors.amber.shade50,
                        borderRadius: BorderRadius.circular(20),
                        border: Border.all(
                          color: isVerified ? Colors.green.shade600 : Colors.amber.shade700,
                        ),
                      ),
                      child: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          Icon(
                            isVerified ? Icons.verified : Icons.hourglass_top_rounded,
                            color: isVerified ? Colors.green.shade700 : Colors.amber.shade900,
                            size: 18,
                          ),
                          const SizedBox(width: 6),
                          Text(
                            isVerified ? "Verified Student" : "Verification Pending",
                            style: TextStyle(
                              color: isVerified ? Colors.green.shade800 : const Color(0xFF7A4D00),
                              fontWeight: FontWeight.bold,
                              fontSize: 13,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                  const SizedBox(height: 16),

                  // Subscription Status Card Tracker
                  Container(
                    width: double.infinity,
                    padding: const EdgeInsets.all(16),
                    decoration: BoxDecoration(
                      color: hasActiveSub ? const Color(0xFFF0FDF4) : const Color(0xFFFEF2F2),
                      borderRadius: BorderRadius.circular(12),
                      border: Border.all(
                        color: hasActiveSub ? Colors.green.shade400 : Colors.red.shade300,
                      ),
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Row(
                              children: [
                                Icon(
                                  hasActiveSub ? Icons.check_circle : Icons.error_outline,
                                  color: hasActiveSub ? Colors.green : Colors.red,
                                  size: 24,
                                ),
                                const SizedBox(width: 8),
                                Text(
                                  hasActiveSub ? "Rukumashadu Waa Active" : "Rukumashadu Waa Inactive / Expired",
                                  style: TextStyle(
                                    fontWeight: FontWeight.bold,
                                    fontSize: 14,
                                    color: hasActiveSub ? Colors.green.shade900 : Colors.red.shade900,
                                  ),
                                ),
                              ],
                            ),
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                              decoration: BoxDecoration(
                                color: hasActiveSub ? Colors.green : Colors.red,
                                borderRadius: BorderRadius.circular(12),
                              ),
                              child: Text(
                                hasActiveSub ? "ACTIVE" : "EXPIRED",
                                style: const TextStyle(
                                  color: Colors.white,
                                  fontSize: 11,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ),
                          ],
                        ),
                        if (hasActiveSub && subExpiryDate != null) ...[
                          const SizedBox(height: 8),
                          Text(
                            "Wuxuu dhacayaa: $subExpiryDate ($daysRemaining maalmood ayaa u dhiman)",
                            style: const TextStyle(fontSize: 12, color: Colors.black87),
                          ),
                        ],
                        const SizedBox(height: 12),
                        SizedBox(
                          width: double.infinity,
                          child: ElevatedButton.icon(
                            style: ElevatedButton.styleFrom(
                              backgroundColor: hasActiveSub ? const Color(0xFF131F3D) : const Color(0xFF2E76B9),
                              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                            ),
                            onPressed: () async {
                              final uid = int.tryParse(widget.userId) ?? await AuthService.getUserId();
                              final res = await Navigator.push(
                                context,
                                MaterialPageRoute(
                                  builder: (context) => SubscriptionScreen(userId: uid),
                                ),
                              );
                              if (res == true) {
                                await fetchUserData();
                              }
                            },
                            icon: const Icon(Icons.star, color: Colors.amber, size: 18),
                            label: Text(
                              hasActiveSub ? "Cusbooneysii Rukumashada (\$2.00)" : "Bixi Lacagta Rukumashada (\$2.00 / EVC Plus)",
                              style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(height: 24),

                  _buildFieldContainer(
                    label: 'Student ID',
                    child: TextField(
                      controller: TextEditingController(
                        text: (studentId != null && studentId!.isNotEmpty) ? studentId : 'N/A',
                      ),
                      enabled: false,
                      style: const TextStyle(
                        fontSize: 15,
                        color: Colors.black87,
                        fontWeight: FontWeight.bold,
                      ),
                      decoration: _buildInputDecoration('Student ID', isEnabled: false),
                    ),
                  ),
                  const SizedBox(height: 18),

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
