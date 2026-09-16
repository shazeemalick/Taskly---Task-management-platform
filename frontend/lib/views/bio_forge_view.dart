import 'package:flutter/material.dart';
import '../services/api_service.dart';

class BioForgeView extends StatefulWidget {
  final String userId;
  const BioForgeView({super.key, required this.userId});

  @override
  State<BioForgeView> createState() => _BioForgeViewState();
}

class _BioForgeViewState extends State<BioForgeView> {
  final ApiService _api = ApiService();
  String _generatedBio = "";
  bool _isGenerating = false;

  Future<void> _forgeBio() async {
    setState(() {
      _isGenerating = true;
      _generatedBio = "";
    });

    try {
      final response = await _api.forgeBio(widget.userId);
      if (response['status'] == 'success' && response['data'] != null) {
        setState(() {
          _generatedBio = (response['data']['bio'] ?? '').toString();
          _isGenerating = false;
        });
      } else {
        throw response['message'];
      }
    } catch (e) {
      setState(() => _isGenerating = false);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Forge Failure: $e')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('GEMINI BIO FORGE')),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            const Text(
              'PROFESSIONAL IDENTITY FORGE',
              style: TextStyle(fontWeight: FontWeight.w900, letterSpacing: 1.2),
            ),
            const SizedBox(height: 8),
            const Text(
              'Generate a premium, strategic professional biography powered by Gemini AI.',
              style: TextStyle(color: Colors.grey, fontSize: 12),
            ),
            const SizedBox(height: 32),
            if (_isGenerating)
              const Center(child: CircularProgressIndicator())
            else
              Expanded(
                child: Container(
                  padding: const EdgeInsets.all(20),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(24),
                    border: Border.all(color: Colors.indigo.withOpacity(0.1)),
                  ),
                  child: SingleChildScrollView(
                    child: Text(
                      _generatedBio.isEmpty
                          ? "Transmission pending. Initiating forge sequence..."
                          : _generatedBio,
                      style: const TextStyle(height: 1.6, fontSize: 14, fontStyle: FontStyle.italic),
                    ),
                  ),
                ),
              ),
            const SizedBox(height: 24),
            ElevatedButton(
              onPressed: _isGenerating ? null : _forgeBio,
              style: ElevatedButton.styleFrom(
                backgroundColor: Colors.indigo,
                foregroundColor: Colors.white,
                padding: const EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
              ),
              child: Text(_isGenerating ? 'FORGING...' : 'DEPLOY FORGE VECTOR'),
            ),
          ],
        ),
      ),
    );
  }
}
