class Workspace {
  final int id;
  final String name;
  final String? description;
  final int tasksCount;
  final int ownerId;

  Workspace({
    required this.id,
    required this.name,
    this.description,
    this.tasksCount = 0,
    required this.ownerId,
  });

  factory Workspace.fromJson(Map<String, dynamic> json) {
    return Workspace(
      id: json['id'] is int ? json['id'] : int.tryParse(json['id']?.toString() ?? '') ?? 0,
      name: json['name']?.toString() ?? 'Unnamed Ecosystem',
      description: json['description']?.toString(),
      tasksCount: json['tasks_count'] is int ? json['tasks_count'] : int.tryParse(json['tasks_count']?.toString() ?? '') ?? 0,
      ownerId: json['owner_id'] is int ? json['owner_id'] : int.tryParse(json['owner_id']?.toString() ?? '') ?? 0,
    );
  }
}

class TacticalTask {
  final int id;
  final String title;
  final String status;
  final String priority;
  final String description;
  final String? dueDate;
  final List<SubTask> subTasks;
  final List<TacticalComment> comments;

  TacticalTask({
    required this.id,
    required this.title,
    required this.status,
    required this.priority,
    this.description = '',
    this.dueDate,
    this.subTasks = const [],
    this.comments = const [],
  });

  factory TacticalTask.fromJson(Map<String, dynamic> json) {
    return TacticalTask(
      id: json['id'] is int ? json['id'] : int.tryParse(json['id']?.toString() ?? '') ?? 0,
      title: json['title']?.toString() ?? 'Undefined Project',
      status: json['status']?.toString() ?? 'Pending',
      priority: json['priority']?.toString() ?? 'Medium',
      description: json['description']?.toString() ?? '',
      dueDate: json['due_date']?.toString(),
      subTasks: (json['sub_tasks'] as List? ?? [])
          .map((st) => SubTask.fromJson(st as Map<String, dynamic>))
          .toList(),
      comments: (json['comments'] as List? ?? [])
          .map((c) => TacticalComment.fromJson(c as Map<String, dynamic>))
          .toList(),
    );
  }
}

class SubTask {
  final int id;
  final String title;
  final String status;

  SubTask({required this.id, required this.title, required this.status});

  factory SubTask.fromJson(Map<String, dynamic> json) {
    return SubTask(
      id: json['id'] is int ? json['id'] : int.tryParse(json['id']?.toString() ?? '') ?? 0,
      title: json['title']?.toString() ?? 'Checkpoint',
      status: json['status']?.toString() ?? 'Pending',
    );
  }
}

class TacticalComment {
  final int id;
  final String content;
  final String userName;

  TacticalComment({required this.id, required this.content, required this.userName});

  factory TacticalComment.fromJson(Map<String, dynamic> json) {
    final user = json['user'] as Map<String, dynamic>?;
    return TacticalComment(
      id: json['id'] is int ? json['id'] : int.tryParse(json['id']?.toString() ?? '') ?? 0,
      content: json['content']?.toString() ?? '',
      userName: user?['name']?.toString() ?? 'Asset',
    );
  }
}
