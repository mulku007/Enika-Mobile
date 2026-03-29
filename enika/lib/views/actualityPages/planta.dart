import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class MyPlantaArbre extends StatelessWidget {
  const MyPlantaArbre({super.key});

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: Scaffold(
        body: ListView(
          children: [
            ListTile(
              title: Text(
                "Mairie de koumassi",
                style: GoogleFonts.roboto(
                  textStyle: const TextStyle(
                    color: Colors.black,
                    fontSize: 15,
                    fontWeight: FontWeight.w700,
                  ),
                ),
              ),
              subtitle: Text(
                "il y a 2 semaines",
                style: GoogleFonts.roboto(
                  textStyle: const TextStyle(
                    color: Colors.black45,
                    fontSize: 13,
                  ),
                ),
              ),
              trailing: Icon(Icons.more_vert),
            ),
            Text(
              "Plantation d'arbres pour un avenir plus vert",
              style: GoogleFonts.roboto(
                textStyle: const TextStyle(
                  color: Colors.deepPurple,
                  fontSize: 20,
                  fontWeight: FontWeight.w700,
                ),
              ),
              textAlign: TextAlign.center,
            ),
            Container(
              width: 160.0,
              height: 160.0,
              margin: EdgeInsets.symmetric(horizontal: 8.0),
              decoration: const BoxDecoration(
                borderRadius: BorderRadius.all(Radius.circular(13.0)),
                image: DecorationImage(
                  fit: BoxFit.cover,
                  image: AssetImage(
                    "assets/images/ab.jpg",
                  ),
                ),
              ),
            ),
            Padding(
              padding: EdgeInsets.all(8.0),
              child: Text(
                "L'objectif principal de cette initiative de plantation d'arbres est de contribuer à la lutte contre le changement climatique en capturant le dioxyde de carbone de l'atmosphère et en créant un environnement plus sain pour la communauté. Les arbres jouent un rôle crucial dans la régulation du climat, la préservation de la biodiversité et la création d'espaces verts pour les générations futures.",
                style: GoogleFonts.roboto(
                  textStyle: const TextStyle(
                    color: Colors.black,
                    fontSize: 13,
                  ),
                ),
              ),
            )
          ],
        ),
        floatingActionButton: SizedBox(
          height: 35,
          width: 35,
          child: FloatingActionButton(
            elevation: 0,
            backgroundColor: const Color(0xFF17203A),
        
            onPressed: () => Navigator.of(context).pop(),
            child: const Icon(
              size: 30.0,
              color: Colors.white,
              Icons.arrow_back,
            ),
          ),
        ),
      ),
    );
  }
}
