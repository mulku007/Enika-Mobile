// ignore_for_file: file_names
import 'package:enika/views/navigation.dart';
import 'package:flutter/cupertino.dart';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
// Cet import permet de connecter firebase à notre appli
import 'package:cloud_firestore/cloud_firestore.dart';

class SideBar extends StatefulWidget {
  const SideBar({super.key});

  @override
  State<SideBar> createState() => _SideBarState();
}

class _SideBarState extends State<SideBar> {

  Future<Map<String, dynamic>> _getUserData() async {
    DocumentSnapshot<Map<String, dynamic>> snapshot =
      await FirebaseFirestore.instance.collection("userCollection").doc("Ctf3BNRGmniplH1pcdBa").get();

    if (snapshot.exists) {
      return snapshot.data()!;
    } else {
      return {};
    }
  }

  late Map<String, dynamic> userData = {};

  @override
  void initState() {
    super.initState();
    _getUserData().then((data) {
      setState(() {
        userData = data;
      });
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Container(
        padding: EdgeInsets.only(top: 50.0),
        width: 280,
        color: const Color(0xFF17203A),
        child: SafeArea(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Reserver au Nom et Profession de l'individu
              ListTile(
                leading: const CircleAvatar(
                  backgroundColor: Colors.blueAccent,
                  child: Icon(
                    color: Colors.white,
                    CupertinoIcons.person,
                  ),
                ),
                title: Text(
                  userData['nom'] ?? "", // la clé doit correspondre au modèle de données Firestore
                  style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 17,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
                subtitle: Text(
                  userData['profession'] ?? "",
                  style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 13,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
              ),

              const SizedBox(
                child: Divider(
                  color: Colors.white,
                  height: 25.0,
                ),
              ),

              // Reserver lieu de vie de l'individu
              ListTile(
                leading: const SizedBox(
                  child: Icon(
                    size: 30,
                    color: Colors.white,
                    Icons.home_outlined,
                  ),
                ),
                title: Text(
                  "Adresse",
                  style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 15,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
                subtitle: Text(
                   userData['adresse'] ?? "",
                  style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 13,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
              ),
              const SizedBox(
                child: Divider(
                  color: Colors.white,
                  height: 13.0,
                ),
              ),

              // Reserver au sexe de l'individu M/F
              ListTile(
                leading: const SizedBox(
                  // Genre Masculin ou Féminin
                  child: Icon(
                    size: 30,
                    color: Colors.white,
                    Icons.person,
                  ),
                ),
                title: Text(
                  "Genre",
                  style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 15,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
                subtitle: Text(
                  userData['genre(M/F)'] ?? "",
                  style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 13,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
              ),

              const SizedBox(
                child: Divider(
                  color: Colors.white,
                  height: 13.0,
                ),
              ),

              // Reserver à l'adresse email
              ListTile(
                leading: const SizedBox(
                  height: 50,
                  child: Icon(
                    size: 30,
                    color: Colors.white,
                    Icons.mail_outline_rounded,
                  ),
                ),
                title: Text(
                  "Email",
                  style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 15,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
                subtitle: Text(
                  userData['email'] ?? "",
                  style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 13,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
              ),
              const SizedBox(
                child: Divider(
                  color: Colors.white,
                  height: 13.0,
                ),
              ),
            ],
          ),
        ),
      ),
      // Bouton-retour sur la page précédente (bas de page)
      floatingActionButton: Container(
        height: 54.5,
        width: 54.5,
        child: FloatingActionButton(
          backgroundColor: const Color(0xFF17203A),
          onPressed: () {
            // rediriger sur la page precedente
            Navigator.pop(
                context,
                MaterialPageRoute(
                  builder: (context) => const MyNavigationPage(),
                ));
          },
          child: const Icon(
            size: 30.0,
            color: Colors.white,
            Icons.arrow_back,
          ),
        ),
      ),
    );
  }
}
