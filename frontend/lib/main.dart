import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'services/api_service.dart';
import 'models/api_models.dart';
import 'views/workspace_detail_view.dart';
import 'views/bio_forge_view.dart';
import 'views/profile_view.dart';
import 'views/login_view.dart';
import 'views/signup_view.dart';
import 'package:google_fonts/google_fonts.dart';
import 'design_tokens.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  final prefs = await SharedPreferences.getInstance();
  final userId = prefs.getString('user_id');

  runApp(TacticalApp(initialUserId: userId));
}

class TacticalApp extends StatelessWidget {
  final String? initialUserId;
  const TacticalApp({super.key, this.initialUserId});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Tactical Ecosystem',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(
          seedColor: AppColors.accentIndigo,
          brightness: Brightness.light,
          surface: AppColors.nmBg,
        ),
        useMaterial3: true,
        textTheme: GoogleFonts.poppinsTextTheme(),
      ),
      home: initialUserId == null ? const LoginView() : const MainNavigationView(),
    );
  }
}

class MainNavigationView extends StatefulWidget {
  const MainNavigationView({super.key});

  @override
  State<MainNavigationView> createState() => _MainNavigationViewState();
}

class _MainNavigationViewState extends State<MainNavigationView> {
  int _currentIndex = 0;
  String? _userId;

  @override
  void initState() {
    super.initState();
    _loadUser();
  }

  Future<void> _loadUser() async {
    final prefs = await SharedPreferences.getInstance();
    setState(() {
      _userId = prefs.getString('user_id');
    });
  }

  @override
  Widget build(BuildContext context) {
    if (_userId == null) return const Scaffold(body: Center(child: CircularProgressIndicator()));

    final List<Widget> pages = [
      const DashboardView(),
      const Center(child: Text('Risk Intel Engine (Placeholder)')),
      ProfileView(userId: _userId!),
    ];

    return Scaffold(
      body: pages[_currentIndex],
      bottomNavigationBar: BottomNavigationBar(
        currentIndex: _currentIndex,
        onTap: (index) => setState(() => _currentIndex = index),
        selectedItemColor: Colors.indigo,
        unselectedItemColor: Colors.grey,
        showUnselectedLabels: true,
        type: BottomNavigationBarType.fixed,
        items: const [
          BottomNavigationBarItem(icon: Icon(Icons.dashboard_customize), label: 'DASHBOARD'),
          BottomNavigationBarItem(icon: Icon(Icons.security), label: 'INTEL'),
          BottomNavigationBarItem(icon: Icon(Icons.person_pin), label: 'PROFILE'),
        ],
      ),
    );
  }
}

class DashboardView extends StatefulWidget {
  const DashboardView({super.key});

  @override
  State<DashboardView> createState() => _DashboardViewState();
}

class _DashboardViewState extends State<DashboardView> {
  final ApiService _api = ApiService();
  String? _userId;
  String? _userName;
  List<Workspace> _workspaces = [];
  bool _isLoading = true;

  @override
  void initState() {
    super.initState();
    _loadUserAndFetch();
  }

  Future<void> _loadUserAndFetch() async {
    final prefs = await SharedPreferences.getInstance();
    setState(() {
      _userId = prefs.getString('user_id');
      _userName = prefs.getString('user_name');
    });

    if (_userId != null) {
      _fetchData();
    }
  }

  Future<void> _fetchData() async {
    try {
      final response = await _api.getWorkspaces(_userId!);
      if (response['status'] == 'success') {
        final List data = response['data'] as List? ?? [];
        setState(() {
          _workspaces = data.map((json) => Workspace.fromJson(json as Map<String, dynamic>)).toList();
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Tactical Hub Connectivity Error: $e')),
        );
      }
    }
  }

  Future<void> _logout() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.clear();
    if (mounted) {
      Navigator.pushAndRemoveUntil(
        context,
        MaterialPageRoute(builder: (context) => const LoginView()),
        (route) => false,
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.nmBg,
      body: Stack(
        children: [
          const MeshBackground(),
          SafeArea(
            child: _isLoading
                ? const Center(child: CircularProgressIndicator())
                : RefreshIndicator(
                    onRefresh: _fetchData,
                    child: CustomScrollView(
                      slivers: [
                        _buildHeader(),
                        _buildMetricHub(),
                        if (_workspaces.any((ws) => ws.ownerId.toString() == _userId))
                          _buildSectionHeader('PERSONAL ECOSYSTEMS'),
                        if (_workspaces.any((ws) => ws.ownerId.toString() == _userId))
                          _buildWorkspaceGrid(_workspaces.where((ws) => ws.ownerId.toString() == _userId).toList()),
                        
                        if (_workspaces.any((ws) => ws.ownerId.toString() != _userId))
                          _buildSectionHeader('STRATEGIC ASSIGNMENTS'),
                        if (_workspaces.any((ws) => ws.ownerId.toString() != _userId))
                          _buildWorkspaceGrid(_workspaces.where((ws) => ws.ownerId.toString() != _userId).toList()),
                        
                        const SliverToBoxExtent(extent: 100),
                      ],
                    ),
                  ),
          ),
        ],
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: _showAddWorkspaceDialog,
        backgroundColor: Colors.transparent,
        elevation: 0,
        child: GlassBox(
          borderRadius: 20,
          opacity: 0.2,
          padding: const EdgeInsets.all(12),
          child: const Icon(Icons.add, color: AppColors.accentIndigo, size: 32),
        ),
      ),
    );
  }

  Widget _buildHeader() {
    return SliverToBoxAdapter(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'TACTICAL HUB',
                  style: TextStyle(fontWeight: FontWeight.w900, fontSize: 10, letterSpacing: 2, color: Colors.grey),
                ),
                Text(
                  _userName?.toUpperCase() ?? 'ASSET',
                  style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 24, letterSpacing: -1),
                ),
              ],
            ),
            GestureDetector(
              onTap: _logout,
              child: const NeumorphicBox(
                padding: EdgeInsets.all(12),
                borderRadius: 16,
                child: Icon(Icons.logout, color: AppColors.tacticalRose, size: 20),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildMetricHub() {
    int totalTasks = _workspaces.fold(0, (sum, ws) => sum + ws.tasksCount);
    
    return SliverToBoxAdapter(
      child: SizedBox(
        height: 120,
        child: ListView(
          scrollDirection: Axis.horizontal,
          padding: const EdgeInsets.symmetric(horizontal: 24),
          children: [
            _MetricCard(label: 'SECTORS', value: _workspaces.length.toString(), icon: Icons.hub_outlined, color: AppColors.accentIndigo),
            const SizedBox(width: 16),
            _MetricCard(label: 'OBJECTIVES', value: totalTasks.toString(), icon: Icons.task_alt, color: AppColors.tacticalEmerald),
            const SizedBox(width: 16),
            _MetricCard(label: 'ALERT LEVEL', value: totalTasks > 10 ? 'HIGH' : 'LOW', icon: Icons.warning_amber_rounded, color: AppColors.tacticalAmber),
          ],
        ),
      ),
    );
  }

  Widget _buildSectionHeader(String title) {
    return SliverToBoxAdapter(
      child: Padding(
        padding: const EdgeInsets.only(left: 24, top: 40, bottom: 20),
        child: Text(
          title,
          style: const TextStyle(
            fontSize: 10,
            fontWeight: FontWeight.w900,
            letterSpacing: 2.5,
            color: Colors.grey,
          ),
        ),
      ),
    );
  }

  Widget _buildWorkspaceGrid(List<Workspace> workspaces) {
    return SliverPadding(
      padding: const EdgeInsets.symmetric(horizontal: 24),
      sliver: SliverList(
        delegate: SliverChildBuilderDelegate(
          (context, index) {
            final ws = workspaces[index];
            return _SectorCard(workspace: ws, userId: _userId!);
          },
          childCount: workspaces.length,
        ),
      ),
    );
  }

  void _showAddWorkspaceDialog() {
    final nameController = TextEditingController();
    final descController = TextEditingController();

    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        backgroundColor: AppColors.nmBg,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(32)),
        title: const Text('INITIALIZE ECOSYSTEM', style: TextStyle(fontWeight: FontWeight.w900, fontSize: 16)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            NeumorphicInput(controller: nameController, label: 'ECOSYSTEM NAME', icon: Icons.drive_file_rename_outline),
            const SizedBox(height: 16),
            NeumorphicInput(controller: descController, label: 'TACTICAL BRIEFING', icon: Icons.note_alt_outlined),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context), child: const Text('ABORT', style: TextStyle(fontWeight: FontWeight.w900, color: Colors.grey))),
          ElevatedButton(
            onPressed: () async {
              final response = await _api.createWorkspace(_userId!, nameController.text, descController.text);
              if (mounted) {
                Navigator.pop(context);
                _fetchData();
              }
            },
            style: ElevatedButton.styleFrom(backgroundColor: AppColors.accentIndigo, foregroundColor: Colors.white, shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16))),
            child: const Text('INITIALIZE'),
          ),
        ],
      ),
    );
  }
}

class _MetricCard extends StatelessWidget {
  final String label;
  final String value;
  final IconData icon;
  final Color color;

  const _MetricCard({required this.label, required this.value, required this.icon, required this.color});

  @override
  Widget build(BuildContext context) {
    return NeumorphicBox(
      padding: const EdgeInsets.all(20),
      borderRadius: 24,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Row(
            children: [
              Icon(icon, color: color, size: 16),
              const SizedBox(width: 8),
              Text(label, style: const TextStyle(fontSize: 8, fontWeight: FontWeight.w900, color: Colors.grey, letterSpacing: 1)),
            ],
          ),
          const SizedBox(height: 8),
          Text(value, style: const TextStyle(fontSize: 20, fontWeight: FontWeight.w900, letterSpacing: -1)),
        ],
      ),
    );
  }
}

class _SectorCard extends StatelessWidget {
  final Workspace workspace;
  final String userId;

  const _SectorCard({required this.workspace, required this.userId});

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(bottom: 24),
      child: GestureDetector(
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(
              builder: (context) => WorkspaceDetailView(workspace: workspace, userId: userId),
            ),
          );
        },
        child: NeumorphicBox(
          borderRadius: 32,
          padding: EdgeInsets.zero,
          child: Stack(
            children: [
              Positioned(
                right: -20,
                bottom: -20,
                child: Icon(Icons.hub_outlined, size: 100, color: AppColors.accentIndigo.withOpacity(0.05)),
              ),
              Padding(
                padding: const EdgeInsets.all(24),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const GlassBox(
                          borderRadius: 12,
                          padding: EdgeInsets.all(8),
                          child: Icon(Icons.sensors, color: AppColors.accentIndigo, size: 18),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                          decoration: BoxDecoration(
                            color: AppColors.tacticalEmerald.withOpacity(0.1),
                            borderRadius: BorderRadius.circular(20),
                          ),
                          child: Text(
                            'ACTIVE',
                            style: TextStyle(color: AppColors.tacticalEmerald, fontWeight: FontWeight.w900, fontSize: 8, letterSpacing: 1),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 20),
                    Text(
                      workspace.name.toUpperCase(),
                      style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 18, letterSpacing: -0.5),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      '${workspace.tasksCount} STRATEGIC OBJECTIVES',
                      style: const TextStyle(color: Colors.grey, fontSize: 10, fontWeight: FontWeight.w900, letterSpacing: 0.5),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class SliverToBoxExtent extends StatelessWidget {
  final double extent;
  const SliverToBoxExtent({super.key, required this.extent});

  @override
  Widget build(BuildContext context) {
    return SliverToBoxAdapter(child: SizedBox(height: extent));
  }
}
