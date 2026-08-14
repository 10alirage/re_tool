import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart'; // <--- Hubi in xirmadan ay ku jirto pubspec.yaml
import '../services/auth_service.dart';
import 'register_screen.dart';

class LoginScreen extends StatefulWidget {
  @override
  _LoginScreenState createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final TextEditingController _emailController = TextEditingController();
  final TextEditingController _passwordController = TextEditingController();
  bool _isLoading = false;

  void _login() async {
    if (_emailController.text.isEmpty || _passwordController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text("Fadlan geli Email iyo Password")),
      );
      return;
    }

    setState(() => _isLoading = true);

    try {
      var result = await AuthService.login(
        _emailController.text.trim(),
        _passwordController.text.trim(),
      );

      bool isSuccess =
          (result['status'] == 'success' || result['success'] == true);

      if (isSuccess) {
        // Halkan waxaa laga helayaa xogta user-ka ee PHP soo celiyay
        var userData = result['user'];

        if (userData != null && userData['id'] != null) {
          SharedPreferences prefs = await SharedPreferences.getInstance();
          // Waxaan keydineynaa ID-ga dhabta ah ee user-ka ka yimid tbl_ui_login
          await prefs.setInt('user_id', int.parse(userData['id'].toString()));
          debugPrint(
            "Successfully saved user_id: ${userData['id']} to SharedPreferences",
          );
        }

        if (mounted) {
          Navigator.pop(context, true);
        }
      } else {
        String msg =
            result['message'] ??
            "Account-kaaga weli ma xaqiijin maamulaha (Verification Pending). Fadlan sug ilaa Admin-ku ka ansixiyo.";
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(msg),
              backgroundColor: Colors.redAccent,
              duration: const Duration(seconds: 4),
            ),
          );
        }
      }
    } catch (e) {
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(SnackBar(content: Text("Cilad: $e")));
    } finally {
      if (mounted) {
        setState(() => _isLoading = false);
      }
    }
  }

  @override
  void dispose() {
    _emailController.dispose();
    _passwordController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text("Login"),
        backgroundColor: const Color(0xFF131F3D),
        foregroundColor: Colors.white,
      ),
      backgroundColor: const Color(0xFFFCDAD7),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Text(
              'Welcome to Retool JUST',
              style: TextStyle(
                fontSize: 24,
                fontWeight: FontWeight.bold,
                color: Color(0xFF131F3D),
              ),
            ),
            const SizedBox(height: 20),
            TextField(
              controller: _emailController,
              decoration: InputDecoration(
                labelText: "Email",
                filled: true,
                fillColor: Colors.white,
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(4),
                ),
              ),
              keyboardType: TextInputType.emailAddress,
            ),
            const SizedBox(height: 12),
            TextField(
              controller: _passwordController,
              decoration: InputDecoration(
                labelText: "Password",
                filled: true,
                fillColor: Colors.white,
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(4),
                ),
              ),
              obscureText: true,
            ),
            const SizedBox(height: 20),

            // Batoonka Sign In
            SizedBox(
              width: double.infinity,
              height: 48,
              child: _isLoading
                  ? const Center(child: CircularProgressIndicator())
                  : ElevatedButton(
                      onPressed: _login,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: const Color(0xFF2E76B9),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(4),
                        ),
                      ),
                      child: const Text(
                        "Sign In",
                        style: TextStyle(
                          color: Colors.white,
                          fontWeight: FontWeight.bold,
                          fontSize: 16,
                        ),
                      ),
                    ),
            ),

            const SizedBox(height: 15),
            const Text("or", style: TextStyle(color: Colors.grey)),
            TextButton(
              onPressed: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (context) => RegisterScreen()),
                );
              },
              child: const Text(
                "Create New Account",
                style: TextStyle(color: Color(0xFF2E76B9)),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
