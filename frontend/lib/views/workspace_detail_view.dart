import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../models/api_models.dart';
import 'task_detail_view.dart';

class WorkspaceDetailView extends StatefulWidget {
  final Workspace workspace;
  final String userId;
  const WorkspaceDetailView({super.key, required this.workspace, required this.userId});

  @override
  State<WorkspaceDetailView> createState() => _WorkspaceDetailViewState();
}

class _WorkspaceDetailViewState extends State<WorkspaceDetailView> {
  final ApiService _api = ApiService();
  List<TacticalTask> _tasks = [];
  bool _isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchTasks();
  }

  Future<void> _fetchTasks() async {
    try {
      final response = await _api.getWorkspaceDetails(widget.userId, widget.workspace.id);
      if (response['status'] == 'success' && response['data'] != null) {
        final List taskData = (response['data'] as Map<String, dynamic>)['tasks'] as List? ?? [];
        setState(() {
          _tasks = taskData.map((json) => TacticalTask.fromJson(json as Map<String, dynamic>)).toList();
          _isLoading = false;
        });
      } else {
        setState(() => _isLoading = false);
      }
    } catch (e) {
      setState(() => _isLoading = false);
    }
  }

  Future<void> _toggleTaskStatus(TacticalTask task) async {
    final newStatus = task.status == 'Done' ? 'To Do' : 'Done';
    try {
      final response = await _api.updateTaskStatus(widget.userId, task.id, newStatus);
      if (response['status'] == 'success') {
        _fetchTasks();
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Status Toggle Failed: $e')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        title: Text(widget.workspace.name, style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 16)),
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.security, color: Colors.indigo, size: 20),
            onPressed: () => _showRiskAssessment(),
            tooltip: 'ASSESS RISK',
          ),
          IconButton(
            icon: const Icon(Icons.person_add, color: Colors.indigo, size: 20),
            onPressed: () => _showInviteDialog(),
            tooltip: 'INVITE ASSET',
          ),
          IconButton(
            icon: const Icon(Icons.auto_awesome, color: Colors.indigo, size: 20),
            onPressed: () => _optimizePriorities(),
            tooltip: 'OPTIMIZE WORKFLOW',
          ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : ListView.builder(
              padding: const EdgeInsets.all(20),
              itemCount: _tasks.length,
              itemBuilder: (context, index) {
                final task = _tasks[index];
                final isDone = task.status == 'Done';

                return Container(
                  margin: const EdgeInsets.only(bottom: 12),
                  decoration: BoxDecoration(
                    color: isDone ? Colors.grey[50] : Colors.white,
                    borderRadius: BorderRadius.circular(16),
                    border: Border.all(color: Colors.grey[200]!),
                  ),
                  child: ListTile(
                    leading: Checkbox(
                      value: isDone,
                      onChanged: (val) => _toggleTaskStatus(task),
                      activeColor: Colors.green,
                    ),
                    onTap: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(
                          builder: (context) => TaskDetailView(taskId: task.id, userId: widget.userId),
                        ),
                      ).then((_) => _fetchTasks());
                    },
                    title: Text(
                      task.title,
                      style: TextStyle(
                        fontWeight: FontWeight.bold,
                        decoration: isDone ? TextDecoration.lineThrough : null,
                        color: isDone ? Colors.grey : Colors.blueGrey[800],
                      ),
                    ),
                    subtitle: Text(
                      task.priority.toUpperCase(),
                      style: TextStyle(
                        fontSize: 10,
                        color: task.priority == 'High' ? Colors.red : Colors.grey,
                        fontWeight: FontWeight.w900,
                      ),
                    ),
                    trailing: const Icon(Icons.chevron_right, size: 16, color: Colors.indigo),
                  ),
                );
              },
            ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: _showAddTaskDialog,
        label: const Text('DEPLOY OBJECTIVE'),
        icon: const Icon(Icons.add),
        backgroundColor: Colors.indigo,
        foregroundColor: Colors.white,
      ),
    );
  }

  void _optimizePriorities() async {
    setState(() => _isLoading = true);
    try {
      final response = await _api.optimizePriorities(widget.userId, widget.workspace.id);
      if (mounted) {
        if (response['status'] == 'success') {
          ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Workflow optimized by Gemini AI.')));
          _fetchTasks(); // Refresh to show new priorities
        }
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Optimization Failed: $e')));
      }
    }
  }

  void _showRiskAssessment() async {
    setState(() => _isLoading = true);
    try {
      final response = await _api.assessRisk(widget.userId, widget.workspace.id);
      if (mounted) {
        setState(() => _isLoading = false);
        if (response['status'] == 'success') {
          _displayRiskDialog(response['data']);
        }
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Risk Assessment Failed: $e')));
      }
    }
  }

  void _displayRiskDialog(Map<String, dynamic> assessment) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (context) => Container(
        height: MediaQuery.of(context).size.height * 0.7,
        decoration: const BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.vertical(top: Radius.circular(32)),
        ),
        padding: const EdgeInsets.all(32),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('AI RISK ANALYSIS', style: TextStyle(fontWeight: FontWeight.w900, fontSize: 18, letterSpacing: 2)),
            const SizedBox(height: 24),
            Expanded(
              child: SingleChildScrollView(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    _buildRiskItem('STRATEGIC ALARM', assessment['alarm_level'] ?? 'Normal', Colors.orange),
                    const SizedBox(height: 20),
                    _buildRiskItem('PRIMARY BOTTLENECK', assessment['primary_bottleneck'] ?? 'None detected', Colors.indigo),
                    const SizedBox(height: 20),
                    const Text('MITIGATION STRATEGY', style: TextStyle(fontWeight: FontWeight.w900, fontSize: 10, color: Colors.grey)),
                    const SizedBox(height: 8),
                    Text(assessment['mitigation_strategy'] ?? 'Continue operations as planned.', style: const TextStyle(fontSize: 14, height: 1.6)),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildRiskItem(String label, String value, Color color) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(label, style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 10, color: Colors.grey)),
        const SizedBox(height: 8),
        Container(
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
          decoration: BoxDecoration(color: color.withOpacity(0.1), borderRadius: BorderRadius.circular(12)),
          child: Text(value, style: TextStyle(color: color, fontWeight: FontWeight.bold, fontSize: 14)),
        ),
      ],
    );
  }

  void _showInviteDialog() {
    final emailController = TextEditingController();
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('DEPLOY NEW ASSET', style: TextStyle(fontWeight: FontWeight.w900, fontSize: 16)),
        content: TextField(
          controller: emailController,
          decoration: const InputDecoration(labelText: 'Asset Email', hintText: 'target@example.com'),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context), child: const Text('ABORT')),
          ElevatedButton(
            onPressed: () async {
              final response = await _api.inviteMember(widget.userId, widget.workspace.id, emailController.text, 'Member');
              if (context.mounted) {
                Navigator.pop(context);
                ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(response['message'])));
              }
            },
            child: const Text('DEPLOY'),
          ),
        ],
      ),
    );
  }

  void _showAddTaskDialog() {
    final titleController = TextEditingController();
    final descController = TextEditingController();
    String priority = 'Medium';

    showDialog(
      context: context,
      builder: (context) => StatefulBuilder(
        builder: (context, setDialogState) => AlertDialog(
          title: const Text('DEPLOY NEW OBJECTIVE', style: TextStyle(fontWeight: FontWeight.w900, fontSize: 16)),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                TextField(controller: titleController, decoration: const InputDecoration(labelText: 'Objective Title')),
                TextField(controller: descController, decoration: const InputDecoration(labelText: 'Strategic Briefing')),
                const SizedBox(height: 16),
                DropdownButtonFormField<String>(
                  value: priority,
                  items: ['Low', 'Medium', 'High'].map((p) => DropdownMenuItem(value: p, child: Text(p))).toList(),
                  onChanged: (val) => setDialogState(() => priority = val!),
                  decoration: const InputDecoration(labelText: 'Priority Vector'),
                ),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(context), child: const Text('ABORT')),
            ElevatedButton(
              onPressed: () async {
                final response = await _api.createTask(widget.userId, widget.workspace.id, {
                  'title': titleController.text,
                  'description': descController.text,
                  'priority': priority,
                });
                if (context.mounted) {
                  Navigator.pop(context);
                  _fetchTasks();
                }
              },
              child: const Text('DEPLOY'),
            ),
          ],
        ),
      ),
    );
  }
}
