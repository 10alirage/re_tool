import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import '../config.dart';

class RegisterScreen extends StatefulWidget {
  @override
  _RegisterScreenState createState() => _RegisterScreenState();
}

class _RegisterScreenState extends State<RegisterScreen> {
  final TextEditingController _nameController = TextEditingController();
  final TextEditingController _studentIdController = TextEditingController();
  final TextEditingController _passController = TextEditingController();
  final TextEditingController _phoneController = TextEditingController();
  final TextEditingController _emailController = TextEditingController();

  String? _selectedState;
  String? _selectedCity;
  List _states = [];
  List _cities = [];

  @override
  void initState() {
    super.initState();
    _fetchStates();
  }

  @override
  void dispose() {
    _nameController.dispose();
    _studentIdController.dispose();
    _passController.dispose();
    _phoneController.dispose();
    _emailController.dispose();
    super.dispose();
  }

  // Soo xaraynta States
  Future<void> _fetchStates() async {
    try {
      final response = await http.get(
        Uri.parse(AppConfig.statesUrl),
      );
      if (response.statusCode == 200) {
        // Waxaan ku darnay hubin ah haddii ay xogtu tahay liis
        var data = json.decode(response.body);
        if (data is List) {
          setState(() => _states = data);
        }
      }
    } catch (e) {
      debugPrint("Khaladka States: $e");
    }
  }

  // Soo xaraynta Cities
  Future<void> _fetchCities(String stateId) async {
    try {
      final response = await http.get(
        Uri.parse(
          '${AppConfig.citiesUrl}?state_id=$stateId',
        ),
      );
      if (response.statusCode == 200) {
        var data = json.decode(response.body);
        if (data is List) {
          setState(() => _cities = data);
        }
      }
    } catch (e) {
      debugPrint("Khaladka Cities: $e");
    }
  }

  // Shaqada Diiwaangelinta
  Future<void> _register() async {
    if (_nameController.text.trim().isEmpty ||
        _studentIdController.text.trim().isEmpty ||
        _emailController.text.trim().isEmpty ||
        _passController.text.isEmpty ||
        _selectedState == null ||
        _selectedCity == null) {
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(const SnackBar(content: Text("Fadlan buuxi dhammaan xogta oo uu ku jiro Student ID-ga!")));
      return;
    }

    try {
      final response = await http.post(
        Uri.parse(AppConfig.registerUrl),
        body: {
          'uname': _nameController.text.trim(),
          'student_id': _studentIdController.text.trim(),
          'password': _passController.text,
          'phone': _phoneController.text.trim(),
          'email': _emailController.text.trim(),
          'state_id': _selectedState,
          'city_id': _selectedCity,
        },
      );

      var result = json.decode(response.body);
      if (result['status'] == 'success') {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(result['message'] ?? "Account-kaaga waa la sameeyay! Wuxuu ku jiraa ansixin (Pending Verification)."),
            backgroundColor: Colors.green,
            duration: const Duration(seconds: 4),
          ),
        );
        Navigator.pop(context);
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(result['message'] ?? "Khalad ayaa dhacay"),
            backgroundColor: Colors.redAccent,
          ),
        );
      }
    } catch (e) {
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(SnackBar(content: Text("Cilad dhacday: $e")));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text("Sign Up")),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20),
        child: Column(
          children: [
            TextField(
              controller: _nameController,
              decoration: const InputDecoration(labelText: "Full name"),
            ),
            const SizedBox(height: 10),
            TextField(
              controller: _studentIdController,
              decoration: const InputDecoration(
                labelText: "Student ID (e.g. C120101)",
                hintText: "Enter your university Student ID",
              ),
            ),
            const SizedBox(height: 10),
            TextField(
              controller: _passController,
              decoration: const InputDecoration(labelText: "Password"),
              obscureText: true,
            ),
            const SizedBox(height: 10),
            TextField(
              controller: _phoneController,
              decoration: const InputDecoration(labelText: "Mobile No."),
              keyboardType: TextInputType.phone,
            ),
            const SizedBox(height: 10),
            TextField(
              controller: _emailController,
              decoration: const InputDecoration(labelText: "Email address"),
              keyboardType: TextInputType.emailAddress,
            ),
            const SizedBox(height: 10),

            // State Dropdown
            DropdownButtonFormField<String>(
              decoration: const InputDecoration(labelText: "State"),
              hint: const Text("Select State..."),
              value: _selectedState,
              items: _states
                  .map(
                    (s) => DropdownMenuItem<String>(
                      value: s['state_id'].toString(),
                      child: Text(s['state_name']),
                    ),
                  )
                  .toList(),
              onChanged: (val) {
                setState(() {
                  _selectedState = val;
                  _selectedCity = null; // Dib u dajin city
                  _cities = []; // Nadiifi liiska magaalooyinka
                  _fetchCities(val!);
                });
              },
            ),
            const SizedBox(height: 10),

            // City Dropdown
            DropdownButtonFormField<String>(
              decoration: const InputDecoration(labelText: "City"),
              hint: const Text("Select City..."),
              value: _selectedCity,
              items: _cities
                  .map(
                    (c) => DropdownMenuItem<String>(
                      value: c['id'].toString(),
                      child: Text(c['name']),
                    ),
                  )
                  .toList(),
              onChanged: (val) => setState(() => _selectedCity = val),
            ),

            const SizedBox(height: 25),
            ElevatedButton(
              onPressed: _register,
              style: ElevatedButton.styleFrom(
                minimumSize: const Size(double.infinity, 50),
              ),
              child: const Text("Create Account"),
            ),
          ],
        ),
      ),
    );
  }
}
