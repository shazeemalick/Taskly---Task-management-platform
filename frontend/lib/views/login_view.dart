import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../services/api_service.dart';
import 'signup_view.dart';
import '../main.dart';
import '../design_tokens.dart';

class LoginView extends StatefulWidget {
  const LoginView({super.key});

  @override
  State<LoginView> createState() => _LoginViewState();
}

class _LoginViewState extends State<LoginView> {
  final ApiService _api = ApiService();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();
  bool _isLoading = false;

  Future<void> _login() async {
    if (_emailController.text.isEmpty || _passwordController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Tactical Error: Credentials Missing.')),
      );
      return;
    }

    setState(() => _isLoading = true);

    try {
      final response = await _api.login(
        _emailController.text,
        _passwordController.text,
      );

      if (response['status'] == 'success' && response['data'] != null) {
        final data = response['data'] as Map<String, dynamic>;
        final prefs = await SharedPreferences.getInstance();
        await prefs.setString('user_id', (data['user_id'] ?? '').toString());
        await prefs.setString('user_name', (data['name'] ?? 'Asset').toString());

        if (mounted) {
          Navigator.pushReplacement(
            context,
            MaterialPageRoute(builder: (context) => const MainNavigationView()),
          );
        }
      } else {
        throw response['message'] ?? 'Tactical failure: Denied.';
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString())),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.nmBg,
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.symmetric(horizontal: 40, vertical: 60),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              // Premium Logo Header
              Center(
                child: NeumorphicBox(
                  padding: const EdgeInsets.all(24),
                  borderRadius: 32,
                  child: Text(
                    'T',
                    style: TextStyle(
                      fontSize: 48,
                      fontWeight: FontWeight.w900,
                      color: AppColors.accentIndigo,
                      fontStyle: FontStyle.italic,
                    ),
                  ),
                ),
              ),
              const SizedBox(height: 32),
              
              const Text(
                'WELCOME BACK',
                textAlign: TextAlign.center,
                style: TextStyle(
                  fontSize: 24,
                  fontWeight: FontWeight.w900,
                  letterSpacing: 2,
                  color: Color(0xFF2D3748),
                ),
              ),
              const SizedBox(height: 8),
              const Text(
                'OPERATIONAL READINESS CHECK',
                textAlign: TextAlign.center,
                style: TextStyle(
                  fontSize: 10,
                  fontWeight: FontWeight.w900,
                  color: Colors.grey,
                  letterSpacing: 1.5,
                ),
              ),
              
              const SizedBox(height: 60),
              
              NeumorphicInput(
                label: 'EMAIL ADDRESS',
                controller: _emailController,
                icon: Icons.alternate_email,
              ),
              const SizedBox(height: 32),
              
              NeumorphicInput(
                label: 'ACCESS KEY',
                controller: _passwordController,
                icon: Icons.shield_outlined,
                isObscure: true,
              ),
              
              const SizedBox(height: 16),
              Align(
                alignment: Alignment.centerRight,
                child: Padding(
                  padding: const EdgeInsets.only(right: 8),
                  child: Text(
                    'KEY RECOVERY?',
                    style: TextStyle(
                      fontSize: 10,
                      fontWeight: FontWeight.w900,
                      color: AppColors.accentIndigo.withOpacity(0.8),
                      letterSpacing: 1,
                    ),
                  ),
                ),
              ),
              
              const SizedBox(height: 48),
              
              // Action Button
              GestureDetector(
                onTap: _isLoading ? null : _login,
                child: NeumorphicBox(
                  padding: const EdgeInsets.symmetric(vertical: 22),
                  borderRadius: 20,
                  color: _isLoading ? AppColors.nmBg.withOpacity(0.8) : null,
                  child: Center(
                    child: _isLoading 
                      ? const SizedBox(
                          width: 20,
                          height: 20,
                          child: CircularProgressIndicator(strokeWidth: 3),
                        )
                      : const Text(
                          'AUTHORIZE →',
                          style: TextStyle(
                            fontSize: 14,
                            fontWeight: FontWeight.w900,
                            letterSpacing: 2,
                            color: AppColors.accentIndigo,
                          ),
                        ),
                  ),
                ),
              ),
              
              const SizedBox(height: 32),
              
              TextButton(
                onPressed: () {
                  Navigator.push(context, MaterialPageRoute(builder: (context) => const SignupView()));
                },
                child: Text(
                  'NEW ASSET? DEPLOY RECORD',
                  style: TextStyle(
                    fontSize: 11,
                    fontWeight: FontWeight.w900,
                    color: Colors.grey[600],
                    letterSpacing: 1,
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
