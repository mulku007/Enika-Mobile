//import 'package:enika/models/authOrCreate.dart';
import 'package:enika/models/userSession.dart';
import 'package:enika/views/sideBar/contactSide.dart';
import 'package:enika/views/login.dart';
import 'package:enika/views/profile.dart';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class MyAccountPage extends StatefulWidget {
  final String number;
  final String value;
  final String phoneNumber;

  const MyAccountPage({
    Key? key,
    required this.number,
    required this.value,
    required this.phoneNumber,
  }) : super(key: key);

  @override
  // ignore: library_private_types_in_public_api
  _MyLoginPageState createState() => _MyLoginPageState();
}

class _MyLoginPageState extends State<MyAccountPage> {
  String? userToken = UserSession.instance.userToken;
  String? phoneNumber;
  // variable qui vérifie la connexion de l'utilisateur
  bool userConnected = UserSession.instance.isLoggedIn;
  final initUserSession = UserSession.instance.initializeSession;
  bool isLoggingOut = false; // Ajout de l'état de déconnexion

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        toolbarHeight: 60.0,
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
          "Mon compte",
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
                      color: Colors.grey.withOpacity(0.5), // Couleur de l'ombre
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
      body: Padding(
        padding: const EdgeInsets.symmetric(vertical: 50.0),
        child: SingleChildScrollView(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: <Widget>[
              
              const SizedBox(height: 30.0),

              // Utilisation de la clé du formulaire
              Column(
                children: [
                  Container(
                    width: double.infinity,
                    margin: const EdgeInsets.only(top: 2.0),
                    padding: const EdgeInsets.symmetric(horizontal: 25.0),
                    child: TextButton(
                      style: const ButtonStyle(
                        backgroundColor: MaterialStatePropertyAll(
                            Color.fromRGBO(206, 40, 11, 1)),
                      ),
                      onPressed: () {
                        Navigator.push(
                          context,
                          MaterialPageRoute(
                            //builder: (context) => const SideBar(),
                            builder: (context) => const MyProfil(),
                          ),
                        );
                      },
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceAround,
                        children: [
                          const CircleAvatar(
                            backgroundColor: Colors.white,
                            child: Icon(Icons.settings_rounded),
                          ),
                          Text(
                            "Paramètre",
                            style: GoogleFonts.roboto(
                              textStyle: const TextStyle(
                                color: Colors.white,
                                fontSize: 17,
                                fontWeight: FontWeight.w700,
                              ),
                            ),
                          ),
                          const Icon(
                            color: Colors.white,
                            Icons.arrow_forward_ios_rounded,
                          ),
                        ],
                      ),
                    ),
                  ),

                  const SizedBox(height: 8.0),

                  Container(
                    width: double.infinity,
                    margin: const EdgeInsets.only(top: 2.0),
                    padding: const EdgeInsets.symmetric(horizontal: 25.0),
                    child: TextButton(
                      style: const ButtonStyle(
                        backgroundColor: MaterialStatePropertyAll(
                            Color.fromRGBO(206, 40, 11, 1)),
                      ),
                      onPressed: () {
                        Navigator.push(
                          context,
                          MaterialPageRoute(
                            builder: ((context) => const MyContactBar()),
                          ),
                        );
                      },
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceAround,
                        children: [
                          const CircleAvatar(
                            backgroundColor: Colors.white,
                            child: Icon(Icons.phone),
                          ),
                          Text(
                            "Nous contacter",
                            style: GoogleFonts.roboto(
                              textStyle: const TextStyle(
                                color: Colors.white,
                                fontSize: 17,
                                fontWeight: FontWeight.w700,
                              ),
                            ),
                          ),
                          const Icon(
                            color: Colors.white,
                            Icons.arrow_forward_ios_rounded,
                          ),
                        ],
                      ),
                    ),
                  ),
                  const SizedBox(
                    height: 8.0,
                  ),
                  // Button de deconnexion du compte

                  Container(
                    width: double.infinity,
                    margin: const EdgeInsets.only(top: 2.0),
                    padding: const EdgeInsets.symmetric(horizontal: 25.0),
                    child: ElevatedButton(
                      style: ElevatedButton.styleFrom(
                          elevation: 0,
                          backgroundColor:
                              const Color.fromRGBO(206, 40, 11, 1)),
                      onPressed: isLoggingOut
                          ? null
                          : () async {

                              // Mettez à jour l'état pour afficher le loader
                              setState(() {
                                isLoggingOut = true;
                              });

                              // Appel à la méthode de déconnexion
                              UserSession.instance.logout();

                              // Utilisez Navigator pour rediriger l'utilisateur vers la page de connexion
                              Navigator.of(context).push(
                                MaterialPageRoute(
                                  builder: (context) => const MyLoginPage(),
                                ),
                              );
                            },
                      child: isLoggingOut
                          ? const CircularProgressIndicator(
                              // Affichez le loader pendant la déconnexion
                              valueColor:
                                  AlwaysStoppedAnimation<Color>(Colors.white),
                            )
                          : Text(
                              'Déconnexion',
                              style: GoogleFonts.roboto(
                                textStyle: const TextStyle(
                                  color: Colors.white,
                                  fontSize: 17,
                                  fontWeight: FontWeight.w700,
                                ),
                              ),
                            ),
                      //Icon(
                      //          color: Colors.white,
                      //          Icons.arrow_forward_ios_rounded,
                      //        ),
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
