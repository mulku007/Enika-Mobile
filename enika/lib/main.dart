import 'package:enika/views/home.dart';
//import 'package:enika/views/usersForm/userForm.dart';

import 'package:flutter/material.dart';
import 'package:enika/views/login.dart'; // Importez votre page de connexion (Login)
import 'package:enika/models/userSession.dart'; // Importez votre classe UserSession
import 'package:firebase_core/firebase_core.dart';

import 'package:firebase_core/firebase_core.dart';
import 'service/firebase_options.dart';

Future<void> main() async {

  WidgetsFlutterBinding.ensureInitialized();
  await Firebase.initializeApp(
    options: DefaultFirebaseOptions.currentPlatform,
  );

  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      title: 'Flutter Demo',
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: Colors.deepPurple),
        useMaterial3: true,
      ),

      home: FutureBuilder(
        future: UserSession.instance
            .loadSessionFromStorage(), // Chargez l'état de la session
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.done) {
            // La connexion est terminée
            final isLogged = UserSession.instance.isLoggedIn;
            return isLogged ? const MyHomePage() : const MyLoginPage();
          } else {
            // Affichez un indicateur de chargement ou autre chose en attendant
            return const CircularProgressIndicator();
          }
        },
      ),

      //home: const UserForm(),
    );
  }
}
