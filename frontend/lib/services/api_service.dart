import 'dart:convert';
import 'package:http/http.dart' as http;

class ApiService {
  static final ApiService _instance = ApiService._internal();
  factory ApiService() => _instance;
  ApiService._internal();

  // For Android Emulator, 10.0.2.2 points to host localhost.
  // For iOS or other, use 'localhost' or your machine IP.
  final String _baseUrl = "http://localhost:8000/api/v1";
  final String _apiKey = "ecosystem_secret_123";

  Map<String, String> _getHeaders({String? userId}) {
    final headers = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-API-KEY': _apiKey,
    };
    if (userId != null) {
      headers['X-USER-ID'] = userId;
    }
    return headers;
  }

  Future<Map<String, dynamic>> login(String email, String password) async {
    final response = await http.post(
      Uri.parse('$_baseUrl/auth/login'),
      headers: _getHeaders(),
      body: json.encode({'email': email, 'password': password}),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> register(String name, String email, String password) async {
    final response = await http.post(
      Uri.parse('$_baseUrl/auth/register'),
      headers: _getHeaders(),
      body: json.encode({'name': name, 'email': email, 'password': password}),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> ping(String userId) async {
    final response = await http.get(
      Uri.parse('$_baseUrl/ping'),
      headers: _getHeaders(userId: userId),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> getWorkspaces(String userId) async {
    final response = await http.get(
      Uri.parse('$_baseUrl/workspaces'),
      headers: _getHeaders(userId: userId),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> getWorkspaceDetails(String userId, int workspaceId) async {
    final response = await http.get(
      Uri.parse('$_baseUrl/workspaces/$workspaceId'),
      headers: _getHeaders(userId: userId),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> updateTaskStatus(String userId, int taskId, String status) async {
    final response = await http.patch(
      Uri.parse('$_baseUrl/tasks/$taskId/status'),
      headers: _getHeaders(userId: userId),
      body: json.encode({'status': status}),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> forgeBio(String userId) async {
    final response = await http.post(
      Uri.parse('$_baseUrl/profile/forge-bio'),
      headers: _getHeaders(userId: userId),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> assessRisk(String userId, int workspaceId) async {
    final response = await http.post(
      Uri.parse('$_baseUrl/workspaces/$workspaceId/risk'),
      headers: _getHeaders(userId: userId),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> optimizePriorities(String userId, int workspaceId) async {
    final response = await http.post(
      Uri.parse('$_baseUrl/workspaces/$workspaceId/optimize'),
      headers: _getHeaders(userId: userId),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> inviteMember(String userId, int workspaceId, String email, String role) async {
    final response = await http.post(
      Uri.parse('$_baseUrl/workspaces/$workspaceId/invite'),
      headers: _getHeaders(userId: userId),
      body: json.encode({'email': email, 'role': role}),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> createWorkspace(String userId, String name, String? description) async {
    final response = await http.post(
      Uri.parse('$_baseUrl/workspaces'),
      headers: _getHeaders(userId: userId),
      body: json.encode({'name': name, 'description': description}),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> getTaskDetails(String userId, int taskId) async {
    final response = await http.get(
      Uri.parse('$_baseUrl/tasks/$taskId'),
      headers: _getHeaders(userId: userId),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> createTask(String userId, int workspaceId, Map<String, dynamic> data) async {
    final response = await http.post(
      Uri.parse('$_baseUrl/workspaces/$workspaceId/tasks'),
      headers: _getHeaders(userId: userId),
      body: json.encode(data),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> addSubtask(String userId, int taskId, String title) async {
    final response = await http.post(
      Uri.parse('$_baseUrl/tasks/$taskId/subtasks'),
      headers: _getHeaders(userId: userId),
      body: json.encode({'title': title}),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> addComment(String userId, int taskId, String content) async {
    final response = await http.post(
      Uri.parse('$_baseUrl/tasks/$taskId/comments'),
      headers: _getHeaders(userId: userId),
      body: json.encode({'content': content}),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> getProfile(String userId) async {
    final response = await http.get(
      Uri.parse('$_baseUrl/profile'),
      headers: _getHeaders(userId: userId),
    );
    return json.decode(response.body);
  }

  Future<Map<String, dynamic>> updateProfile(String userId, Map<String, dynamic> data) async {
    final response = await http.patch(
      Uri.parse('$_baseUrl/profile'),
      headers: _getHeaders(userId: userId),
      body: json.encode(data),
    );
    return json.decode(response.body);
  }
}
