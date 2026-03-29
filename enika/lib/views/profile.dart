import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:enika/views/sideBar/userSide.dart';
import 'package:enika/views/usersForm/userForm.dart';

class MyProfil extends StatelessWidget {
  const MyProfil({super.key});

  @override
  Widget build(BuildContext context) {
    return SafeArea(
        child: Scaffold(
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
              "Profil utilisateur",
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
                          color: Colors.grey
                              .withOpacity(0.5), // Couleur de l'ombre
                          spreadRadius: 5, // Rayon de dispersion
                          blurRadius: 7, // Rayon de flou
                          offset: const Offset(0,
                              3), // Décalage de l'ombre (horizontal, vertical)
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
                                builder: (context) => const UserForm(),
                              ),
                            );
                            print("Vers la root du formulaire");
                          },
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.spaceAround,
                            children: [
                              const CircleAvatar(
                                backgroundColor: Colors.white,
                                child: Icon(Icons.format_align_justify),
                              ),
                              Text(
                                "formulaire",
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
                                builder: ((context) => const SideBar()),
                              ),
                            );
                          },
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.spaceAround,
                            children: [
                              const CircleAvatar(
                                backgroundColor: Colors.white,
                                child: Icon(Icons.person),
                              ),
                              Text(
                                "Profile",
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
                    ],
                  ),
                ],
              ),
            ),
          ),
        ),
      
    );
  }
}
