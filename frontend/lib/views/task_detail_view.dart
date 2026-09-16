import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../models/api_models.dart';

class TaskDetailView extends StatefulWidget {
  final int taskId;
  final String userId;

  const TaskDetailView({super.key, required this.taskId, required this.userId});

  @override
  State<TaskDetailView> createState() => _TaskDetailViewState();
}

class _TaskDetailViewState extends State<TaskDetailView> {
  final ApiService _api = ApiService();
  bool _isLoading = true;
  TacticalTask? _task;
  final TextEditingController _commentController = TextEditingController();
  final TextEditingController _subtaskController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchTaskDetails();
  }

  Future<void> _fetchTaskDetails() async {
    try {
      final response = await _api.getTaskDetails(widget.userId, widget.taskId);
      if (response['status'] == 'success' && response['data'] != null) {
        setState(() {
          _task = TacticalTask.fromJson(response['data'] as Map<String, dynamic>);
          _isLoading = false;
        });
      } else {
        setState(() => _isLoading = false);
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Failed to fetch objective intel: $e')));
      }
    }
  }

  Future<void> _addComment() async {
    if (_commentController.text.isEmpty) return;
    try {
      final response = await _api.addComment(widget.userId, widget.taskId, _commentController.text);
      if (response['status'] == 'success') {
        _commentController.clear();
        _fetchTaskDetails();
      }
    } catch (e) {
       ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Comms Dispatch Failed: $e')));
    }
  }

  Future<void> _addSubtask() async {
    if (_subtaskController.text.isEmpty) return;
    try {
      final response = await _api.addSubtask(widget.userId, widget.taskId, _subtaskController.text);
      if (response['status'] == 'success') {
        _subtaskController.clear();
        _fetchTaskDetails();
      }
    } catch (e) {
       ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Sub-objective Deployment Failed: $e')));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Scaffold(body: Center(child: CircularProgressIndicator()));
    if (_task == null) return const Scaffold(body: Center(child: Text('Objective data corrupted.')));

    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        title: const Text('OBJECTIVE INTEL', style: TextStyle(fontWeight: FontWeight.w900, fontSize: 14, letterSpacing: 2)),
        centerTitle: true,
        elevation: 0,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(24),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _buildHeroSection(),
            const SizedBox(height: 32),
            _buildBriefingSection(),
            const SizedBox(height: 32),
            _buildCheckpointsSection(),
            const SizedBox(height: 32),
            _buildDiscussionLedger(),
          ],
        ),
      ),
    );
  }

  Widget _buildHeroSection() {
    return Container(
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(32),
        boxShadow: [
          BoxShadow(color: Colors.black.withOpacity(0.05), blurRadius: 20, offset: const Offset(0, 10)),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              _buildBadge(_task!.priority.toUpperCase(), _task!.priority == 'High' ? Colors.red : Colors.orange),
              const SizedBox(width: 8),
              _buildBadge(_task!.status.toUpperCase(), Colors.indigo),
            ],
          ),
          const SizedBox(height: 16),
          Text(_task!.title, style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 24, letterSpacing: -0.5)),
          const SizedBox(height: 16),
          Row(
            children: [
              const Icon(Icons.calendar_today, size: 12, color: Colors.grey),
              const SizedBox(width: 4),
              Text('DUE: ${_task!.dueDate?.toUpperCase() ?? "OPEN"}', 
                style: const TextStyle(fontSize: 10, fontWeight: FontWeight.w900, color: Colors.grey, letterSpacing: 1)),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildBadge(String text, Color color) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(color: color.withOpacity(0.1), borderRadius: BorderRadius.circular(20)),
      child: Text(text, style: TextStyle(color: color, fontWeight: FontWeight.w900, fontSize: 8, letterSpacing: 1)),
    );
  }

  Widget _buildBriefingSection() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text('STRATEGIC BRIEFING', style: TextStyle(fontWeight: FontWeight.w900, fontSize: 10, color: Colors.grey, letterSpacing: 2)),
        const SizedBox(height: 12),
        Text(_task!.description, style: const TextStyle(fontSize: 14, height: 1.6, color: Colors.black87, fontStyle: FontStyle.italic)),
      ],
    );
  }

  Widget _buildCheckpointsSection() {
    return Container(
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        color: const Color(0xFFF8FAFC),
        borderRadius: BorderRadius.circular(32),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('CHECKPOINTS', style: TextStyle(fontWeight: FontWeight.w900, fontSize: 10, color: Colors.grey, letterSpacing: 2)),
          const SizedBox(height: 16),
          ..._task!.subTasks.map((st) => Padding(
            padding: const EdgeInsets.only(bottom: 12),
            child: Row(
              children: [
                Icon(st.status == 'Done' ? Icons.check_circle : Icons.radio_button_unchecked, 
                  color: st.status == 'Done' ? Colors.green : Colors.grey, size: 18),
                const SizedBox(width: 12),
                Expanded(
                  child: Text(st.title, 
                    style: TextStyle(fontSize: 14, fontWeight: FontWeight.bold, 
                      decoration: st.status == 'Done' ? TextDecoration.lineThrough : null,
                      color: st.status == 'Done' ? Colors.grey : Colors.black87)),
                ),
              ],
            ),
          )),
          const SizedBox(height: 16),
          TextField(
            controller: _subtaskController,
            onSubmitted: (_) => _addSubtask(),
            decoration: InputDecoration(
              hintText: 'Add tactical checkpoint...',
              hintStyle: const TextStyle(fontSize: 12),
              suffixIcon: IconButton(icon: const Icon(Icons.add_circle, color: Colors.indigo), onPressed: _addSubtask),
              border: InputBorder.none,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildDiscussionLedger() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text('DISCUSSION LEDGER', style: TextStyle(fontWeight: FontWeight.w900, fontSize: 10, color: Colors.grey, letterSpacing: 2)),
        const SizedBox(height: 24),
        TextField(
          controller: _commentController,
          maxLines: null,
          decoration: InputDecoration(
            hintText: 'Log tactical thoughts...',
            hintStyle: const TextStyle(fontSize: 14),
            suffixIcon: IconButton(icon: const Icon(Icons.send, color: Colors.indigo), onPressed: _addComment),
            enabledBorder: const UnderlineInputBorder(borderSide: BorderSide(color: Color(0xFFE2E8F0))),
            focusedBorder: const UnderlineInputBorder(borderSide: BorderSide(color: Colors.indigo)),
          ),
        ),
        const SizedBox(height: 32),
        ..._task!.comments.map((c) => Padding(
          padding: const EdgeInsets.only(bottom: 24),
          child: Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              CircleAvatar(
                radius: 16,
                backgroundColor: Colors.indigo.withOpacity(0.1),
                child: Text(c.userName.substring(0, 1).toUpperCase(), 
                  style: const TextStyle(color: Colors.indigo, fontWeight: FontWeight.w900, fontSize: 12)),
              ),
              const SizedBox(width: 16),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(c.userName, style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 12)),
                    const SizedBox(height: 4),
                    Text(c.content, style: const TextStyle(fontSize: 14, color: Colors.black87, height: 1.4)),
                  ],
                ),
              ),
            ],
          ),
        )),
      ],
    );
  }
}
