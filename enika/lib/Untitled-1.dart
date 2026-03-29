import 'package:enika/views/home.dart';

import 'package:flutter/material.dart';
import 'package:enika/views/login.dart'; // Importez votre page de connexion (Login)
import 'package:enika/models/userSession.dart'; // Importez votre classe UserSession
import 'package:firebase_core/firebase_core.dart';

import 'dart:io';
import 'dart:typed_data';

import 'package:enika/views/sideBar/userSide.dart';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:image_picker/image_picker.dart';

// package de base de données firebase
import 'package:cloud_firestore/cloud_firestore.dart';
import 'package:firebase_storage/firebase_storage.dart';





Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();
  await Firebase.initializeApp();
  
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
      
      /*home: FutureBuilder(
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
      */
      
      home: const UserForm(),
    );
  }
}
class UserForm extends StatefulWidget {
  const UserForm({Key? key}) : super(key: key);

  @override
  State<UserForm> createState() => _UserFormState();
}

class _UserFormState extends State<UserForm> {
  final _formKey = GlobalKey<FormState>();

  final TextEditingController _nomController = TextEditingController();
  final TextEditingController _adresseController = TextEditingController();
  final TextEditingController _sexController = TextEditingController();
  final TextEditingController _jobController = TextEditingController();
  final TextEditingController _mailController = TextEditingController();

  XFile? _imageFile;
  XFile? imageTemp;
  late Uint8List imageBytes;

  final ImagePicker _pickImage = ImagePicker();

  Future<void> pickImage(ImageSource source) async {
    try {
      final pickedImage = await _pickImage.pickImage(source: source);

      setState(() {
        _imageFile = pickedImage;
      });
    } catch (e) {
      print('Failed to pick image: $e');
    }
  }

  final CollectionReference usersCollection =
      FirebaseFirestore.instance.collection('user_datas_form');

  Future<void> uploadImage() async {
    if (_imageFile != null) {
      final String fileName = DateTime.now().toString();
      Reference reference =
          FirebaseStorage.instance.ref().child('profile_images/$fileName');
      await reference.putFile(File(_imageFile!.path));
      String imageUrl = await reference.getDownloadURL();
      print('Image URL: $imageUrl');
    }
  }

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: Scaffold(
        body: SingleChildScrollView(
          child: Column(
            children: [
              Center(
                child: Stack(
                  children: [
                    CircleAvatar(
                      radius: 80,
                      backgroundImage: _imageFile == null
                          ? const AssetImage("assets/images/sans-d.jpg")
                          : Image.file(File(_imageFile!.path)).image,
                    ),
                    Positioned(
                      bottom: 13.0,
                      right: 8.0,
                      child: InkWell(
                        onTap: () {
                          showModalBottomSheet(
                            context: context,
                            builder: (BuildContext context) {
                              return SizedBox(
                                height: 250,
                                width: double.infinity,
                                child: Column(
                                  children: <Widget>[
                                    const SizedBox(
                                      height: 20.0,
                                    ),
                                    Text(
                                      "Your Profile Photo",
                                      style: GoogleFonts.roboto(
                                        textStyle: const TextStyle(
                                          color: Colors.black,
                                          fontSize: 17,
                                          fontWeight: FontWeight.w700,
                                        ),
                                      ),
                                    ),
                                    const SizedBox(
                                      height: 50.0,
                                    ),
                                    Row(
                                      mainAxisAlignment:
                                          MainAxisAlignment.center,
                                      children: [
                                        TextButton.icon(
                                          onPressed: () {
                                            pickImage(ImageSource.camera);
                                          },
                                          icon: const Icon(Icons.camera),
                                          label: const Text(
                                            "Caméra",
                                            style: TextStyle(
                                              color: Colors.black,
                                              fontSize: 17,
                                              fontWeight: FontWeight.w700,
                                            ),
                                          ),
                                        ),
                                        TextButton.icon(
                                          onPressed: () {
                                            pickImage(ImageSource.gallery);
                                          },
                                          icon: const Icon(Icons.image),
                                          label: const Text(
                                            "Galerie",
                                            style: TextStyle(
                                              color: Colors.black,
                                              fontSize: 17,
                                              fontWeight: FontWeight.w700,
                                            ),
                                          ),
                                        ),
                                      ],
                                    ),
                                  ],
                                ),
                              );
                            },
                          );
                        },
                        child: const Icon(
                          Icons.add_a_photo,
                          color: Colors.teal,
                          size: 35,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
              Container(
                margin: const EdgeInsets.all(20.0),
                child: Form(
                  key: _formKey,
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.center,
                    children: <Widget>[
                      TextFormField(
                        controller: _nomController,
                        keyboardType: TextInputType.text,
                        decoration: const InputDecoration(
                          labelText: 'Nom',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.book),
                        ),
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black,
                            fontSize: 17,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                        validator: (value) {
                          if (value == null || value.isEmpty) {
                            return 'Veuillez entrer votre nom';
                          }
                          return null;
                        },
                      ),
                      const SizedBox(height: 8.0),
                      TextFormField(
                        controller: _jobController,
                        keyboardType: TextInputType.text,
                        decoration: const InputDecoration(
                          labelText: 'Profession',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.work_rounded),
                        ),
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black,
                            fontSize: 17,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                        validator: (value) {
                          if (value == null || value.isEmpty) {
                            return 'Veuillez entrer votre profession';
                          }
                          return null;
                        },
                      ),
                      const SizedBox(height: 8.0),
                      TextFormField(
                        controller: _adresseController,
                        keyboardType: TextInputType.text,
                        decoration: const InputDecoration(
                          labelText: 'Adresse',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.home_filled),
                        ),
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black,
                            fontSize: 17,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                        validator: (value) {
                          if (value == null || value.isEmpty) {
                            return 'Veuillez entrer votre adresse';
                          }
                          return null;
                        },
                      ),
                      const SizedBox(height: 8.0),
                      TextFormField(
                        controller: _sexController,
                        keyboardType: TextInputType.text,
                        decoration: const InputDecoration(
                          labelText: 'Genre (M/F)',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.personal_injury_outlined),
                        ),
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black,
                            fontSize: 17,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                        validator: (value) {
                          if (value == null || value.isEmpty) {
                            return 'Veuillez entrer votre genre';
                          }
                          return null;
                        },
                      ),
                      const SizedBox(height: 8.0),
                      TextFormField(
                        controller: _mailController,
                        keyboardType: TextInputType.text,
                        decoration: const InputDecoration(
                          labelText: 'Email',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.email),
                        ),
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black,
                            fontSize: 17,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                        validator: (value) {
                          if (value == null || value.isEmpty) {
                            return 'Veuillez entrer votre email';
                          }
                          return null;
                        },
                      ),
                      Container(
                        height: 50.0,
                        width: double.infinity,
                        margin: const EdgeInsets.only(top: 15.0),
                        child: ElevatedButton(
                          style: ButtonStyle(
                            backgroundColor: MaterialStateProperty.all(
                                const Color.fromRGBO(206, 40, 11, 1)),
                          ),
                          onPressed: () {
                            final String userName = _nomController.text;
                            final String userJob = _jobController.text;
                            final String userAdresse = _adresseController.text;
                            final String userGender = _sexController.text;
                            final String userEmail = _mailController.text;

                            ScaffoldMessenger.of(context).showSnackBar(
                              const SnackBar(
                                backgroundColor: Colors.green,
                                content: Text("Enregistrement réussi."),
                              ),
                            );

                            if (_formKey.currentState!.validate()) {
                              // Validation réussie
                              _nomController.clear();
                              _jobController.clear();
                              _adresseController.clear();
                              _sexController.clear();
                              _mailController.clear();

                              // Cette ligne de code permet de fermer le clavier
                              // lorsque le bouton est pressé
                              FocusScope.of(context).requestFocus(FocusNode());

                              //Navigator.push(
                              //  context,
                              //  MaterialPageRoute(
                              //      builder: (context) => const SideBar()),
                              //);

                              // Afficher dans la console les informations
                              print(
                                  "$userName, $userJob, $userAdresse, $userGender et $userEmail");

                              
                              usersCollection.add({
                                'name': userName,
                                'job': userJob,
                                'address': userAdresse,
                                'gender': userGender,
                                'email': userEmail,
                              });
                            }
                          },
                          child: Text(
                            "Enregistrer",
                            style: GoogleFonts.roboto(
                              textStyle: const TextStyle(
                                color: Colors.white,
                                fontSize: 17,
                                fontWeight: FontWeight.w700,
                              ),
                            ),
                          ),
                        ),
                      ),
                    ],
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
