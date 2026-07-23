import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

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

  final String apiUrl = "http://10.170.147.15/RE_TOOL/api/settings_api.php";

  @override
  void initState() {
    super.initState();
    loadUserAndSettings();
  }

  Future<void> loadUserAndSettings() async {
    try {
      String storedUid = '';

      if (widget.userIdParam != null && widget.userIdParam!.isNotEmpty) {
        storedUid = widget.userIdParam!;
      }

      final prefs = await SharedPreferences.getInstance();
      if (storedUid.isEmpty) storedUid = prefs.getString('user_id') ?? '';
      if (storedUid.isEmpty) storedUid = prefs.getString('id') ?? '';
      if (storedUid.isEmpty) storedUid = prefs.getString('uid') ?? '';
      if (storedUid.isEmpty) storedUid = prefs.getString('userID') ?? '';

      if (storedUid.isEmpty) {
        final keys = prefs.getKeys();
        for (String key in keys) {
          final val = prefs.getString(key);
          if (val != null && val.contains('{')) {
            try {
              final parsed = json.decode(val);
              if (parsed is Map) {
                var foundId =
                    parsed['id'] ?? parsed['user_id'] ?? parsed['uid'];
                if (foundId != null) {
                  storedUid = foundId.toString();
                  break;
                }
              }
            } catch (e) {}
          }
        }
      }

      if (storedUid.isNotEmpty) {
        String cleanUid = storedUid.trim();
        setState(() {
          userId = cleanUid;
        });
        await fetchSettings(cleanUid);
      } else {
        setState(() {
          userId = '1';
        });
      }
    } catch (e) {
      debugPrint('Error loading user data: $e');
    }
  }

  Future<void> fetchSettings(String uid) async {
    try {
      if (double.tryParse(uid) == null) return;

      final response = await http.get(
        Uri.parse('$apiUrl?action=get_settings&user_id=$uid'),
      );
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['status'] == 'success') {
          setState(() {
            showPhone = data['show_phone'] == '1';
          });
        }
      }
    } catch (error) {
      debugPrint('Error fetching settings: $error');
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

    try {
      var request = http.MultipartRequest('POST', Uri.parse(apiUrl));
      request.fields['action'] = 'change_password';
      request.fields['user_id'] = userId;
      request.fields['currpass'] = currPass;
      request.fields['newpass'] = newPass;

      var streamedResponse = await request.send();
      var response = await http.Response.fromStream(streamedResponse);
      var data = json.decode(response.body);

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
        showAlert('Cilad Real Ah', data['message'] ?? 'Waa qalad');
      }
    } catch (error) {
      debugPrint('Error password reset: $error');
      showAlert('Cilad', 'Waxaa dhacay error dhanka network-ka ah.');
    }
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
        backgroundColor: Colors.white,
        elevation: 0,
        iconTheme: const IconThemeData(color: Color(0xFF222222)),
        title: const Text(
          'Settings',
          style: TextStyle(
            fontSize: 22,
            fontWeight: FontWeight.w700,
            color: Color(0xFF222222),
          ),
        ),
      ),
      body: SafeArea(
        child: GestureDetector(
          onTap: () => FocusScope.of(context).unfocus(),
          child: SingleChildScrollView(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 20),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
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
                        activeTrackColor: const Color(0xFF126885),
                        inactiveTrackColor: const Color(0xFFCCCCCC),
                        value: showPhone,
                        onChanged: togglePhoneSwitch,
                      ),
                    ],
                  ),
                ),
                Container(
                  padding: const EdgeInsets.all(20),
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
                            backgroundColor: const Color(0xFF337AB7),
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(10),
                            ),
                          ),
                          onPressed: handleChangePassword,
                          child: const Text(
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
