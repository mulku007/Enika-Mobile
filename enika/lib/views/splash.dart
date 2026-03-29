import 'package:flutter/material.dart';
// ignore: unused_import
import 'package:another_flutter_splash_screen/another_flutter_splash_screen.dart';

class MySplashScreen {
  final Widget nextPagecurrent; // Page à afficher après l'écran de splash

  MySplashScreen({required this.nextPagecurrent});

  @override
  // ignore: override_on_non_overriding_member
  Duration get splashDuration => const Duration(seconds: 3);

  @override
  // ignore: override_on_non_overriding_member
  Route? generateRoute(RouteSettings settings) {
    return MaterialPageRoute(
      builder: (context) => nextPagecurrent, // Utilisez la page spécifiée
    );
  }
}
