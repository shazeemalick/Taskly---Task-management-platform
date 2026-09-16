import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../services/api_service.dart';
import '../main.dart';
import '../design_tokens.dart';

class SignupView extends StatefulWidget {
  const SignupView({super.key});

  @override
  State<SignupView> createState() => _SignupViewState();
}

class _SignupViewState extends State<SignupView> {
  final ApiService _api = ApiService();
  final _nameController = TextEditingController();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();
  final _confirmController = TextEditingController();
  bool _isLoading = false;

  Future<void> _signup() async {
    if (_nameController.text.isEmpty || _emailController.text.isEmpty || _passwordController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Tactical Error: Intel Incomplete.')),
      );
      return;
    }

    if (_passwordController.text != _confirmController.text) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Tactical Error: Access Keys Mismatch.')),
      );
      return;
    }

    setState(() => _isLoading = true);

    try {
      final response = await _api.register(
        _nameController.text,
        _emailController.text,
        _passwordController.text,
      );

      if (response['status'] == 'success') {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Identity Forged. Synchronizing...')),
          );
          Navigator.pop(context);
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
                'FORGE IDENTITY',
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
                'OPERATIONAL ENLISTMENT PROCEEDING',
                textAlign: TextAlign.center,
                style: TextStyle(
                  fontSize: 10,
                  fontWeight: FontWeight.w900,
                  color: Colors.grey,
                  letterSpacing: 1.5,
                ),
              ),
              
              const SizedBox(height: 48),
              
              NeumorphicInput(
                label: 'CODENAME',
                controller: _nameController,
                icon: Icons.person_outline,
              ),
              const SizedBox(height: 24),
              NeumorphicInput(
                label: 'INTEL LINK',
                controller: _emailController,
                icon: Icons.alternate_email,
              ),
              const SizedBox(height: 24),
              NeumorphicInput(
                label: 'ACCESS KEY',
                controller: _passwordController,
                icon: Icons.shield_outlined,
                isObscure: true,
              ),
              const SizedBox(height: 24),
              NeumorphicInput(
                label: 'VERIFY KEY',
                controller: _confirmController,
                icon: Icons.verified_user_outlined,
                isObscure: true,
              ),
              
              const SizedBox(height: 48),
              
              // Action Button
              GestureDetector(
                onTap: _isLoading ? null : _signup,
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
                          'AUTHORIZE HUB',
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
                onPressed: () => Navigator.pop(context),
                child: Text(
                  'EXISTING OPERATOR? SYNC IDENTITY',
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
