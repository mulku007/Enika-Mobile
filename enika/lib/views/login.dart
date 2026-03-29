// ignore_for_file: use_build_context_synchronously
import 'package:enika/views/home.dart';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:enika/models/authOrCreate.dart'; // Assurez-vous d'importer le package approprié pour "authenticateUser".

class MyLoginPage extends StatefulWidget {
  const MyLoginPage({super.key});

  @override
  // ignore: library_private_types_in_public_api
  _MyLoginPageState createState() => _MyLoginPageState();
}

class _MyLoginPageState extends State<MyLoginPage> {
  //final GlobalKey<FormState> _formKey = GlobalKey<FormState>();
  String? number;

  // Accédez à la clé token et affichez-la

  bool isLoading = false; // Utilisez "bool" au lieu de "Bool"

  final TextEditingController _phoneNumberController = TextEditingController();

  @override
  void dispose() {
    _phoneNumberController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      bottomNavigationBar: const BottomAppBar(
        color: Color.fromARGB(213, 24, 61, 228),
        child: Center(
          child: Column(
            children: [
              Text(
                "By Afriklabtech SARL.",
                style: TextStyle(
                  color: Colors.white,
                ),
              ),
              Text(
                "Votre Application de Signalement.",
                style: TextStyle(
                  color: Colors.white,
                ),
              ),
            ],
          ),
        ),
      ),
      appBar: AppBar(
        toolbarHeight: 160.0,
        elevation: 0.0,
        backgroundColor: Colors.white,
        centerTitle: true,
        title: Column(
          children: [
            Container(
              height: 70,
              width: 70,
              margin: const EdgeInsets.fromLTRB(15, 30, 0, 15),
              padding: const EdgeInsets.all(10),
              decoration: BoxDecoration(
                boxShadow: [
                  BoxShadow(
                    color: Colors.grey.withOpacity(0.5),
                    spreadRadius: 5,
                    blurRadius: 7,
                    offset: const Offset(0, 3),
                  ),
                ],
                border: Border.all(
                  color: const Color.fromARGB(255, 5, 131, 10),
                  width: 5,
                ),
                borderRadius: BorderRadius.circular(100),
              ),
              child: const ClipRRect(
                child: Image(
                  image: AssetImage("assets/images/logogouv.png"),
                ),
              ),
            ),
            Container(
              margin: const EdgeInsets.fromLTRB(10, 0, 0, 0),
              child: Center(
                child: Text(
                  "Ministère de l'environnement \net du developpement durable",
                  style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.w600,
                      color: Color.fromARGB(255, 5, 131, 10),
                    ),
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
      body: Center(
        child: SingleChildScrollView(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: <Widget>[
              Container(
                margin: const EdgeInsets.fromLTRB(0, 0, 0, 20),
                child: Text(
                  'Connectez-vous à Enika',
                  style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                        fontSize: 24, fontWeight: FontWeight.w700),
                  ),
                ),
              ),
              SizedBox(
                child: Container(
                  margin: const EdgeInsets.fromLTRB(0, 0, 0, 0),
                  child: Text(
                    'Ensemble luttons contre la pollution',
                    style: GoogleFonts.roboto(
                      textStyle: const TextStyle(fontSize: 16),
                    ),
                  ),
                ),
              ),
              // TextField(),
              Column(
                children: [
                  // le champs d'entrée pour le numéro de téléphone
                  SizedBox(
                    child: Container(
                      height: 50,
                      margin: const EdgeInsets.fromLTRB(20, 15, 20, 15),
                      width: MediaQuery.of(context).size.width,
                      decoration: BoxDecoration(
                        border: Border.all(
                          color: Colors.grey,
                          width: .5, // Largeur de la bordure
                        ),
                        borderRadius:
                            const BorderRadius.all(Radius.circular(15)),
                      ),
                      child: TextField(
                        controller: _phoneNumberController,
                        onChanged: (value) => setState(() => number = value),
                        keyboardType: TextInputType.number,
                        decoration: InputDecoration(
                          border: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(15.0),
                          ),
                          labelText: 'Entrez votre numéro de téléphone',
                          labelStyle: GoogleFonts.roboto(
                            textStyle: const TextStyle(
                              fontSize: 16,
                            ),
                          ),
                        ),
                      ),
                    ),
                  ),
                  // Bouton de soumission du formulaire
                  SizedBox(
                    width: 200,
                    height: 50,
                    child: ElevatedButton(
                      style: ElevatedButton.styleFrom(
                        elevation: 0,
                        backgroundColor: isLoading
                            ? Colors.grey
                            : Colors
                                .orange, // Couleur différente quand isLoading est true
                        // Utilisation de primary pour définir la couleur du bouton
                      ),
                      onPressed: () async {
                        String phoneNumber = _phoneNumberController.text;
                        // Vérification de la longueur du numéro de téléphone
                        // Vérification de la longueur du numéro de téléphone

                        // if (isLoggedIn) {
                        //   print("Token de l'utilisateur ");
                        // } else {
                        //   print("L'utilisateur n'est pas connecté.");
                        // }
                        if (phoneNumber.length != 10) {
                          ScaffoldMessenger.of(context).showSnackBar(
                            const SnackBar(
                              backgroundColor: Colors.red,
                              content: Text(
                                  "Le numéro de téléphone doit comporter 10 chiffres."),
                            ),
                          );
                          return;
                        }

                        // Vérification que le numéro de téléphone est composé de caractères numériques
                        if (!RegExp(r'^[0-9]+$').hasMatch(phoneNumber)) {
                          ScaffoldMessenger.of(context).showSnackBar(
                            const SnackBar(
                              backgroundColor: Colors.red,
                              content: Text(
                                  "Le numéro de téléphone doit contenir uniquement des chiffres."),
                            ),
                          );
                          return;
                        }

                        // Activer l'indicateur de chargement
                        setState(() {
                          isLoading = true;
                        });

                        Map<String, dynamic> authenticationResult =
                            await authenticateUser(phoneNumber);

                        final String message = authenticationResult['message'];
                        // Désactiver l'indicateur de chargement après réception de la réponse
                        setState(() {
                          isLoading = false;
                        });

                        if (authenticationResult['success']) {
                          Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder: (context) => const MyHomePage(),
                            ), // Utilisez le nom de votre nouvelle page
                          );
                          ScaffoldMessenger.of(context).showSnackBar(
                            SnackBar(
                              backgroundColor: Colors.green,
                              content: Text(message),
                            ),
                          );
                        } else {
                          ScaffoldMessenger.of(context).showSnackBar(
                            SnackBar(
                              content: Text(message),
                            ),
                          );
                        }
                      },
                      child:
                          isLoading // Utilisez une condition pour afficher le texte ou l'indicateur de chargement
                              ? const CircularProgressIndicator(
                                  valueColor: AlwaysStoppedAnimation<Color>(Colors
                                      .white), // Changer la couleur de l'indicateur de chargement
                                ) // Indicateur de chargement
                              : Text(
                                  'Se connecter',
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
            ],
          ),
        ),
      ),
    );
  }
}
