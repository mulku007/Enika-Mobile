import 'package:enika/models/rejoindreCreate.dart';
import 'package:enika/views/event/created/comeInGroupe.dart';
import 'package:enika/views/event/created/channelScreen.dart';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class IntegrerGroup extends StatefulWidget {
  const IntegrerGroup({super.key});

  @override
  State<IntegrerGroup> createState() => _IntegrerGroupState();
}

class _IntegrerGroupState extends State<IntegrerGroup> {
  String? noms;
  String? phoneNumber;
  String? message;

  bool isLoading = false;

  final TextEditingController _nameController = TextEditingController();
  final TextEditingController _phoneNumberController = TextEditingController();
  final TextEditingController _messageController = TextEditingController();


  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: Scaffold(
        appBar: AppBar(
          toolbarHeight: 80.0,
          elevation: 0.0,
          backgroundColor: Colors.blueGrey,
          centerTitle: true,
          leading: const IconButton(
            onPressed: null,
            icon: Icon(
              Icons.arrow_back_ios,
              size: 18,
            ),
          ),
          title: Text(
            "Votre demande",
            style: GoogleFonts.roboto(
              textStyle: const TextStyle(
                fontSize: 20,
                fontWeight: FontWeight.w700,
              ),
            ),
          ),
          actions: [
            Column(
              children: [
                Container(
                  height: 30,
                  width: 30,
                  margin: const EdgeInsets.fromLTRB(15, 20, 20, 0),
                  padding: const EdgeInsets.all(3),
                  decoration: BoxDecoration(
                    boxShadow: [
                      BoxShadow(
                        color:
                            Colors.grey.withOpacity(0.5), // Couleur de l'ombre
                        spreadRadius: 5, // Rayon de dispersion
                        blurRadius: 7, // Rayon de flou
                        offset: const Offset(
                            0, 3), // Décalage de l'ombre (horizontal, vertical)
                      ),
                    ],
                    border: Border.all(
                      color: const Color.fromARGB(255, 5, 131, 10),
                      width: 2,
                    ),
                    borderRadius: BorderRadius.circular(100),
                  ),
                  child: const ClipRRect(
                    child: Image(
                      image: AssetImage(
                        "assets/images/logogouv.png",
                      ),
                    ),
                  ),
                ),
              ],
            ),
          ],
        ),
        body: SingleChildScrollView(
          child: Padding(
            padding: const EdgeInsets.all(15.0),
            child: Container(
              child: Form(
                child: Column(
                  children: [
                    const SizedBox(height: 13.0),

                    TextFormField(
                      // Correction ici
                      controller: _nameController,
                      onChanged: (value) => setState(() => noms = value),
                      keyboardType: TextInputType.text,
                      decoration: const InputDecoration(
                        labelText: 'Nom et prenom',
                        hintText: "Noms complet",
                        border: OutlineInputBorder(),
                      ),
                      style: GoogleFonts.roboto(
                        textStyle: const TextStyle(
                          color: Colors.black, // Correction ici
                          fontSize: 17,
                          fontWeight: FontWeight.w700,
                        ),
                      ),
                    ),
                    const SizedBox(height: 15.0),

                    TextFormField(
                      // Correction ici
                      controller: _phoneNumberController,
                      onChanged: (value) => setState(() => phoneNumber = value),
                      keyboardType: TextInputType.text,
                      decoration: const InputDecoration(
                        labelText: 'Numéro de téléphone',
                        hintText: "Votre numéro de téléphone",
                        border: OutlineInputBorder(),
                      ),
                      style: GoogleFonts.roboto(
                        textStyle: const TextStyle(
                          color: Colors.black, // Correction ici
                          fontSize: 17,
                          fontWeight: FontWeight.w700,
                        ),
                      ),
                    ),
                    const SizedBox(height: 15.0),

                    TextFormField(
                      // Correction ici
                      controller: _messageController,
                      onChanged: (value) => setState(() => message = value),
                      keyboardType: TextInputType.text,
                      maxLines: 3,
                      decoration: const InputDecoration(
                        labelText: "Pourquoi adhérez-vous à ce groupe ?",
                        hintText: "Votre message",
                        border: OutlineInputBorder(),
                      ),
                      style: GoogleFonts.roboto(
                        textStyle: const TextStyle(
                          color: Colors.black, // Correction ici
                          fontSize: 17,
                          fontWeight: FontWeight.w700,
                        ),
                      ),
                    ),

                    const SizedBox(height: 15.0),
                    Container(
                      height: 50.0,
                      width: double.infinity,
                      margin: const EdgeInsets.only(top: 15.0),
                      child: ElevatedButton(
                        style: ElevatedButton.styleFrom(
                            backgroundColor: isLoading
                                ? Colors.grey
                                : Colors.deepPurple),
                        onPressed: () async {
                          String _noms = _nameController.text;
                          String _phone_number = _phoneNumberController.text;
                          String _message = _messageController.text;
                          
                          // Vérification si un des champs est vide
                          if (_noms.isEmpty ||
                               _phone_number.isEmpty || _message.isEmpty) {
                            ScaffoldMessenger.of(context).showSnackBar(
                                const SnackBar(
                                    backgroundColor: Colors.red,
                                    content: Text(
                                        "Veuillez remplir tous les champs")));
                          }
                          // Vérification pour le numero de telephone
                          else if (_phone_number.length != 10) {
                            ScaffoldMessenger.of(context).showSnackBar(
                              const SnackBar(
                                backgroundColor: Colors.red,
                                content: Text(
                                    "Le numéro de téléphone doit comporter 10 chiffres."),
                              ),
                            );
                          }
                          // Vérification que le numéro de téléphone est composé de caractères numériques
                        if (!RegExp(r'^[0-9]+$').hasMatch(_phone_number)) {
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

                          Map<String, dynamic> adhesionResult = await newAdhesion(
                              _noms, _phone_number, _message);

                          final String message = adhesionResult['message'];

                          // Désactiver l'indicateur de chargement après réception de la réponse
                          setState(() {
                            isLoading = false;
                          });


                          if (adhesionResult['success']) {
                          Navigator.pop(
                            context,
                            MaterialPageRoute(
                              builder: (context) => ComeInGoupe(),
                            ), // Utilisez le nom de votre nouvelle page
                          );
                          ScaffoldMessenger.of(context).showSnackBar(
                            SnackBar(
                              backgroundColor: Colors.green,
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
                          "Adhérer",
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
          ),
        ),
      ),
    );
  }
}