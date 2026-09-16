import 'package:flutter/material.dart';
import 'dart:ui';
import 'dart:math' as math;

class AppColors {
  static const Color nmBg = Color(0xFFE0E5EC);
  static const Color nmLight = Colors.white;
  static const Color nmShadow = Color(0xFFA3B1C6);
  static const Color accentIndigo = Colors.indigo;
  
  // Tactical Mission Colors
  static const Color tacticalRose = Color(0xFFF43F5E);
  static const Color tacticalAmber = Color(0xFFF59E0B);
  static const Color tacticalEmerald = Color(0xFF10B981);
  static const Color tacticalSlate = Color(0xFF1E293B);
}

class AppShadows {
  static List<BoxShadow> nmOut = [
    BoxShadow(
      color: AppColors.nmShadow.withOpacity(0.6),
      offset: const Offset(9, 9),
      blurRadius: 16,
    ),
    BoxShadow(
      color: AppColors.nmLight.withOpacity(0.5),
      offset: const Offset(-9, -9),
      blurRadius: 16,
    ),
  ];

  static List<BoxShadow> nmOutSm = [
    BoxShadow(
      color: AppColors.nmShadow.withOpacity(0.6),
      offset: const Offset(4, 4),
      blurRadius: 8,
    ),
    BoxShadow(
      color: AppColors.nmLight.withOpacity(0.5),
      offset: const Offset(-4, -4),
      blurRadius: 8,
    ),
  ];
}

class NeumorphicBox extends StatelessWidget {
  final Widget child;
  final double borderRadius;
  final List<BoxShadow>? shadows;
  final EdgeInsetsGeometry? padding;
  final Color? color;

  const NeumorphicBox({
    super.key,
    required this.child,
    this.borderRadius = 24,
    this.shadows,
    this.padding,
    this.color,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: padding,
      decoration: BoxDecoration(
        color: color ?? AppColors.nmBg,
        borderRadius: BorderRadius.circular(borderRadius),
        boxShadow: shadows ?? AppShadows.nmOut,
      ),
      child: child,
    );
  }
}

class GlassBox extends StatelessWidget {
  final Widget child;
  final double borderRadius;
  final double blur;
  final double opacity;
  final EdgeInsetsGeometry? padding;

  const GlassBox({
    super.key,
    required this.child,
    this.borderRadius = 24,
    this.blur = 20,
    this.opacity = 0.1,
    this.padding,
  });

  @override
  Widget build(BuildContext context) {
    return ClipRRect(
      borderRadius: BorderRadius.circular(borderRadius),
      child: BackdropFilter(
        filter: ImageFilter.blur(sigmaX: blur, sigmaY: blur),
        child: Container(
          padding: padding,
          decoration: BoxDecoration(
            color: Colors.white.withOpacity(opacity),
            borderRadius: BorderRadius.circular(borderRadius),
            border: Border.all(color: Colors.white.withOpacity(0.2)),
          ),
          child: child,
        ),
      ),
    );
  }
}

class MeshBackground extends StatefulWidget {
  const MeshBackground({super.key});

  @override
  State<MeshBackground> createState() => _MeshBackgroundState();
}

class _MeshBackgroundState extends State<MeshBackground> with TickerProviderStateMixin {
  late AnimationController _controller;

  @override
  void initState() {
    super.initState();
    _controller = AnimationController(
      duration: const Duration(seconds: 10),
      vsync: this,
    )..repeat();
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Stack(
      children: [
        Container(color: AppColors.nmBg),
        _AnimatedOrb(
          controller: _controller,
          color: Colors.indigo.withOpacity(0.1),
          size: 400,
          offset: const Offset(-0.2, -0.1),
          delay: 0,
        ),
        _AnimatedOrb(
          controller: _controller,
          color: AppColors.tacticalRose.withOpacity(0.05),
          size: 300,
          offset: const Offset(0.8, 0.2),
          delay: 2,
        ),
        _AnimatedOrb(
          controller: _controller,
          color: Colors.deepPurple.withOpacity(0.08),
          size: 350,
          offset: const Offset(0.3, 0.8),
          delay: 4,
        ),
      ],
    );
  }
}

class _AnimatedOrb extends StatelessWidget {
  final AnimationController controller;
  final Color color;
  final double size;
  final Offset offset;
  final double delay;

  const _AnimatedOrb({
    required this.controller,
    required this.color,
    required this.size,
    required this.offset,
    required this.delay,
  });

  @override
  Widget build(BuildContext context) {
    return AnimatedBuilder(
      animation: controller,
      builder: (context, child) {
        final double t = (controller.value + delay / 10) % 1.0;
        
        return Positioned(
          left: MediaQuery.of(context).size.width * offset.dx + (20 * math.sin(t * 6.28)),
          top: MediaQuery.of(context).size.height * offset.dy + (20 * math.cos(t * 6.28)),
          child: Container(
            width: size,
            height: size,
            decoration: BoxDecoration(
              color: color,
              shape: BoxShape.circle,
            ),
            child: BackdropFilter(
              filter: ImageFilter.blur(sigmaX: 80, sigmaY: 80),
              child: Container(color: Colors.transparent),
            ),
          ),
        );
      },
    );
  }
}

class NeumorphicInput extends StatelessWidget {
  final TextEditingController controller;
  final String label;
  final IconData icon;
  final bool isObscure;

  const NeumorphicInput({
    super.key,
    required this.controller,
    required this.label,
    required this.icon,
    this.isObscure = false,
  });

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Padding(
          padding: const EdgeInsets.only(left: 20, bottom: 8),
          child: Text(
            label,
            style: const TextStyle(
              fontSize: 10,
              fontWeight: FontWeight.w900,
              color: Colors.grey,
              letterSpacing: 2,
            ),
          ),
        ),
        Container(
          decoration: BoxDecoration(
            color: AppColors.nmBg,
            borderRadius: BorderRadius.circular(20),
            gradient: LinearGradient(
              begin: Alignment.topLeft,
              end: Alignment.bottomRight,
              colors: [
                AppColors.nmShadow.withOpacity(0.1),
                AppColors.nmLight.withOpacity(0.05),
              ],
            ),
            boxShadow: [
              BoxShadow(
                color: AppColors.nmLight.withOpacity(0.5),
                offset: const Offset(2, 2),
                blurRadius: 4,
                spreadRadius: -2,
              ),
              BoxShadow(
                color: AppColors.nmShadow.withOpacity(0.3),
                offset: const Offset(-2, -2),
                blurRadius: 4,
                spreadRadius: -2,
              ),
            ],
          ),
          child: ClipRRect(
            borderRadius: BorderRadius.circular(20),
            child: Container(
              decoration: BoxDecoration(
                border: Border.all(color: Colors.white.withOpacity(0.1)),
              ),
              child: TextField(
                controller: controller,
                obscureText: isObscure,
                style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14),
                decoration: InputDecoration(
                  prefixIcon: Icon(icon, color: AppColors.accentIndigo, size: 20),
                  border: InputBorder.none,
                  contentPadding: const EdgeInsets.symmetric(horizontal: 24, vertical: 20),
                ),
              ),
            ),
          ),
        ),
      ],
    );
  }
}
