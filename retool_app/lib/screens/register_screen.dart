import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';

class RegisterScreen extends StatefulWidget {
  @override
  _RegisterScreenState createState() => _RegisterScreenState();
}

class _RegisterScreenState extends State<RegisterScreen> {
  final TextEditingController _nameController = TextEditingController();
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

  // Soo xaraynta States
  Future<void> _fetchStates() async {
    try {
      final response = await http.get(
        Uri.parse('http://10.0.2.2/re_tool/api/get_cities.php?get_states=1'),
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
          'http://10.0.2.2/re_tool/api/get_cities.php?state_id=$stateId',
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
    if (_nameController.text.isEmpty ||
        _selectedState == null ||
        _selectedCity == null) {
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(SnackBar(content: Text("Fadlan buuxi dhammaan xogta!")));
      return;
    }

    try {
      final response = await http.post(
        Uri.parse('http://10.0.2.2/re_tool/api/api_register.php'),
        body: {
          'uname': _nameController.text,
          'password': _passController.text,
          'phone': _phoneController.text,
          'email': _emailController.text,
          'state_id': _selectedState,
          'city_id': _selectedCity,
        },
      );

      var result = json.decode(response.body);
      if (result['status'] == 'success') {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text("Account-kaaga waa la sameeyay!")),
        );
        Navigator.pop(context);
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(result['message'] ?? "Khalad ayaa dhacay")),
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
      appBar: AppBar(title: Text("Sign Up")),
      body: SingleChildScrollView(
        padding: EdgeInsets.all(20),
        child: Column(
          children: [
            TextField(
              controller: _nameController,
              decoration: InputDecoration(labelText: "Full name"),
            ),
            TextField(
              controller: _passController,
              decoration: InputDecoration(labelText: "Password"),
              obscureText: true,
            ),
            TextField(
              controller: _phoneController,
              decoration: InputDecoration(labelText: "Mobile No."),
              keyboardType: TextInputType.phone,
            ),
            TextField(
              controller: _emailController,
              decoration: InputDecoration(labelText: "Email address"),
            ),

            // State Dropdown
            DropdownButtonFormField<String>(
              decoration: InputDecoration(labelText: "State"),
              hint: Text("Select State..."),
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

            // City Dropdown
            DropdownButtonFormField<String>(
              decoration: InputDecoration(labelText: "City"),
              hint: Text("Select City..."),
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

            SizedBox(height: 20),
            ElevatedButton(
              onPressed: _register,
              child: Text("Create Account"),
              style: ElevatedButton.styleFrom(
                minimumSize: Size(double.infinity, 50),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
