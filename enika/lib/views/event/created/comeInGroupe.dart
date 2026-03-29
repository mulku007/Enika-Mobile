import 'package:enika/views/event/rejoindreGroupe.dart';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class ComeInGoupe extends StatefulWidget {
  ComeInGoupe({super.key});

  @override
  State<ComeInGoupe> createState() => _ComeInGoupeState();
}

class _ComeInGoupeState extends State<ComeInGoupe> {
  final int number = 5;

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
            "Nos groupes",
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
        body: ListView.builder(
          itemCount: 2,
          itemBuilder: (BuildContext context, int index) {
          return Column(
            children: [
              Container(
                alignment: Alignment.center,
                margin: const EdgeInsets.only(top: 10.0, left: 3.0, right: 5.5),
                padding: const EdgeInsets.only(top: 10.0),
                height: 110.0,
                decoration: const BoxDecoration(
                  //color: Colors.green,
                  borderRadius: BorderRadius.all(Radius.circular(10.0)),
                ),
                child: ListTile(
                  leading: SizedBox(
                    height: 130.0,
                    child: Image(
                      alignment: Alignment.center,
                      height: 150.0,
                      image: AssetImage("assets/images/logogouv.png"),
                    ),
                  ),
                  title: Text(
                    "data",
                    style: GoogleFonts.roboto(
                      textStyle: const TextStyle(
                        color: Colors.black,
                        fontSize: 17,
                        fontWeight: FontWeight.w700,
                      ),
                    ),
                  ),
                  trailing: TextButton(
                    style: ButtonStyle(
                      backgroundColor: MaterialStatePropertyAll(
                        Colors.deepPurple,
                      ),
                    ),
                    onPressed: () {
                      Navigator.push(context, MaterialPageRoute(builder: (context) => IntegrerGroup(),));
                    },
                    child: Text(
                      "rejoindre",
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
              ),
              Divider(height: 8.0, thickness: 3.0,),
            ],
          );
        }),
      ),
    );
  }
}