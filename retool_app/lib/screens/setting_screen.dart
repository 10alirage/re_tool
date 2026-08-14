import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import '../config.dart';
import '../services/auth_service.dart';
import 'login_screen.dart';
import 'history_screen.dart';

class SettingsScreen extends StatefulWidget {
  final String? userIdParam;

  const SettingsScreen({Key? key, this.userIdParam}) : super(key: key);

  @override
  _SettingsScreenState createState() => _SettingsScreenState();
}

class _SettingsScreenState extends State<SettingsScreen> {
  bool showPhone = false;
  String currPass = '';
  String newPass = '';
  String conPass = '';
  String userId = '';
  bool isLoading = true;
  bool isSaving = false;

  final String apiUrl = "${AppConfig.apiUrl}/settings_api.php";

  @override
  void initState() {
    super.initState();
    loadUserAndSettings();
  }

  Future<void> loadUserAndSettings() async {
    try {
      String activeUid = '';

      if (widget.userIdParam != null && widget.userIdParam!.isNotEmpty) {
        activeUid = widget.userIdParam!;
      }

      if (activeUid.isEmpty) {
        final storedUidInt = await AuthService.getUserId();
        if (storedUidInt != null && storedUidInt > 0) {
          activeUid = storedUidInt.toString();
        }
      }

      if (activeUid.isEmpty) {
        activeUid = '1';
      }

      setState(() {
        userId = activeUid;
      });

      await fetchSettings(activeUid);
    } catch (e) {
      debugPrint('Error loading user settings: $e');
      setState(() {
        isLoading = false;
      });
    }
  }

  Future<void> fetchSettings(String uid) async {
    try {
      final response = await http.get(
        Uri.parse('$apiUrl?action=get_settings&user_id=$uid'),
      );
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'success') {
          setState(() {
            showPhone = (data['show_phone'] == '1' || data['show_phone'] == 1);
            isLoading = false;
          });
        } else {
          setState(() {
            isLoading = false;
          });
        }
      } else {
        setState(() {
          isLoading = false;
        });
      }
    } catch (error) {
      debugPrint('Error fetching settings: $error');
      setState(() {
        isLoading = false;
      });
    }
  }

  Future<void> togglePhoneSwitch(bool value) async {
    setState(() {
      showPhone = value;
    });

    try {
      var request = http.MultipartRequest('POST', Uri.parse(apiUrl));
      request.fields['action'] = 'toggle_phone';
      request.fields['user_id'] = userId;
      request.fields['show_phone'] = value ? '1' : '0';

      await request.send();
    } catch (error) {
      debugPrint('Error updating phone switch: $error');
    }
  }

  Future<void> handleChangePassword() async {
    if (currPass.isEmpty || newPass.isEmpty || conPass.isEmpty) {
      showAlert('Cilad', 'Fadlan buuxi dhammaan meelaha banaan.');
      return;
    }
    if (newPass != conPass) {
      showAlert('Cilad', 'Password-ka cusub iyo kan xaqiijinta isma laha.');
      return;
    }

    setState(() {
      isSaving = true;
    });

    try {
      var request = http.MultipartRequest('POST', Uri.parse(apiUrl));
      request.fields['action'] = 'change_password';
      request.fields['user_id'] = userId;
      request.fields['currpass'] = currPass;
      request.fields['newpass'] = newPass;

      var streamedResponse = await request.send();
      var response = await http.Response.fromStream(streamedResponse);
      var data = json.decode(response.body);

      setState(() {
        isSaving = false;
      });

      if (data['status'] == 'success') {
        showAlert(
          'Guul',
          'Password-ka si guul leh ayaa looga wada baddalay Moobilka iyo Website-ka sxb!',
        );
        setState(() {
          currPass = '';
          newPass = '';
          conPass = '';
        });
      } else {
        showAlert('Cilad', data['message'] ?? 'Qalad ayaa dhacay.');
      }
    } catch (error) {
      setState(() {
        isSaving = false;
      });
      debugPrint('Error password reset: $error');
      showAlert('Cilad', 'Waxaa dhacay error dhanka network-ka ah.');
    }
  }

  Future<void> handleDeactivateAccount() async {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Deactivate account and forget me'),
        content: const Text(
          'Ma ziirbaa in aad rabto in aad de-activate gareeyso account-kaaga? Waxaan meel kale dib looma soo celin karo.',
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('CANCEL'),
          ),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: Colors.red),
            onPressed: () async {
              Navigator.pop(context);
              try {
                var request = http.MultipartRequest('POST', Uri.parse(apiUrl));
                request.fields['action'] = 'deactivate';
                request.fields['user_id'] = userId;
                await request.send();

                await AuthService.logout();
                if (mounted) {
                  Navigator.of(context).pushAndRemoveUntil(
                    MaterialPageRoute(builder: (context) => LoginScreen()),
                    (route) => false,
                  );
                }
              } catch (e) {
                showAlert('Cilad', 'Deactivation failed: $e');
              }
            },
            child: const Text('DEACTIVATE', style: TextStyle(color: Colors.white)),
          ),
        ],
      ),
    );
  }

  void showAlert(String title, String message) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: Text(title),
        content: Text(message),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('OK'),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF5F5F5),
      appBar: AppBar(
        backgroundColor: const Color(0xFF131F3D),
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.white),
        title: const Text(
          'Settings',
          style: TextStyle(
            fontSize: 20,
            fontWeight: FontWeight.w700,
            color: Colors.white,
          ),
        ),
      ),
      body: isLoading
          ? const Center(child: CircularProgressIndicator(color: Color(0xFF131F3D)))
          : SafeArea(
              child: GestureDetector(
                onTap: () => FocusScope.of(context).unfocus(),
                child: SingleChildScrollView(
                  padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 20),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // 0. User Activity & History Card
                      Container(
                        margin: const EdgeInsets.only(bottom: 20),
                        decoration: BoxDecoration(
                          color: Colors.white,
                          borderRadius: BorderRadius.circular(12),
                          border: Border.all(color: const Color(0xFFE7E7E7)),
                        ),
                        child: ListTile(
                          contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                          leading: const CircleAvatar(
                            backgroundColor: Color(0xFFEBF5FF),
                            child: Icon(Icons.history, color: Color(0xFF131F3D)),
                          ),
                          title: const Text(
                            'User Activity & History',
                            style: TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.bold,
                              color: Color(0xFF333333),
                            ),
                          ),
                          subtitle: const Text(
                            'Eeg dhammaan taariikhda post-yadaada',
                            style: TextStyle(fontSize: 12, color: Colors.grey),
                          ),
                          trailing: const Icon(Icons.chevron_right, color: Colors.grey),
                          onTap: () {
                            Navigator.push(
                              context,
                              MaterialPageRoute(
                                builder: (context) => const HistoryScreen(),
                              ),
                            );
                          },
                        ),
                      ),

                      // 1. Phone Visibility Toggle Box
                      Container(
                        padding: const EdgeInsets.all(20),
                        margin: const EdgeInsets.only(bottom: 20),
                        decoration: BoxDecoration(
                          color: Colors.white,
                          borderRadius: BorderRadius.circular(12),
                          border: Border.all(color: const Color(0xFFE7E7E7)),
                        ),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            const Expanded(
                              child: Text(
                                'Show my phone number on my ads',
                                style: TextStyle(
                                  fontSize: 15,
                                  fontWeight: FontWeight.w600,
                                  color: Color(0xFF333333),
                                ),
                              ),
                            ),
                            Switch(
                              activeTrackColor: const Color(0xFF2E76B9),
                              inactiveTrackColor: const Color(0xFFCCCCCC),
                              value: showPhone,
                              onChanged: togglePhoneSwitch,
                            ),
                          ],
                        ),
                      ),

                      // 2. Change Password Box
                      Container(
                        padding: const EdgeInsets.all(20),
                        margin: const EdgeInsets.only(bottom: 20),
                        decoration: BoxDecoration(
                          color: Colors.white,
                          borderRadius: BorderRadius.circular(12),
                          border: Border.all(color: const Color(0xFFEEEEEE)),
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              'Change Password',
                              style: TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w600,
                                color: Color(0xFF444444),
                              ),
                            ),
                            const SizedBox(height: 20),
                            _buildTextField(
                              'Current Password',
                              true,
                              (val) => currPass = val,
                            ),
                            _buildTextField(
                              'New Password',
                              true,
                              (val) => newPass = val,
                            ),
                            _buildTextField(
                              'Confirm New Password',
                              true,
                              (val) => conPass = val,
                            ),
                            const SizedBox(height: 10),
                            SizedBox(
                              width: double.infinity,
                              height: 52,
                              child: ElevatedButton(
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: const Color(0xFF2E76B9),
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(10),
                                  ),
                                ),
                                onPressed: isSaving ? null : handleChangePassword,
                                child: isSaving
                                    ? const SizedBox(
                                        width: 20,
                                        height: 20,
                                        child: CircularProgressIndicator(
                                          color: Colors.white,
                                          strokeWidth: 2,
                                        ),
                                      )
                                    : const Text(
                                        'CHANGE PASSWORD',
                                        style: TextStyle(
                                          color: Colors.white,
                                          fontWeight: FontWeight.w700,
                                          fontSize: 15,
                                        ),
                                      ),
                              ),
                            ),
                          ],
                        ),
                      ),

                      // 3. Deactivate Account Button (Matching Website)
                      SizedBox(
                        width: double.infinity,
                        height: 48,
                        child: OutlinedButton(
                          style: OutlinedButton.styleFrom(
                            side: const BorderSide(color: Colors.red),
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(10),
                            ),
                          ),
                          onPressed: handleDeactivateAccount,
                          child: const Text(
                            'Deactivate account and forget me',
                            style: TextStyle(
                              color: Colors.red,
                              fontWeight: FontWeight.bold,
                              fontSize: 14,
                            ),
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ),
    );
  }

  Widget _buildTextField(
    String hint,
    bool obscure,
    Function(String) onChanged,
  ) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 16),
      child: TextField(
        obscureText: obscure,
        onChanged: onChanged,
        style: const TextStyle(color: Color(0xFF333333)),
        decoration: InputDecoration(
          hintText: hint,
          contentPadding: const EdgeInsets.symmetric(
            horizontal: 15,
            vertical: 15,
          ),
          filled: true,
          fillColor: Colors.white,
          border: OutlineInputBorder(
            borderRadius: BorderRadius.circular(10),
            borderSide: const BorderSide(color: Color(0xFFCCCCCC)),
          ),
          enabledBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(10),
            borderSide: const BorderSide(color: Color(0xFFCCCCCC)),
          ),
        ),
      ),
    );
  }
}
