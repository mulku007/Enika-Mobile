import 'package:enika/views/actualityPages/attractivite.dart';
import 'package:enika/views/actualityPages/daySansDechet.dart';
import 'package:enika/views/actualityPages/education.dart';
import 'package:enika/views/actualityPages/hubOuest.dart';
import 'package:enika/views/actualityPages/planta.dart';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class MyActualities extends StatefulWidget {
  const MyActualities({Key? key}) : super(key: key);

  @override
  State<MyActualities> createState() => _MyActualitiesState();
}

class _MyActualitiesState extends State<MyActualities> {
  bool isReadMore = false;

  // les pages sont créées indépendamment dans lib/actualityPages
  final List<Widget> pages = [
    MyDaySansDechet(),
    MyAttractivite(),
    MyEducation(),
    MyPlantaArbre(),
    MyHubAfricain(),
    // Ajoutez d'autres pages ici en fonction de vos besoins.
  ];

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
            "Actualités",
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
        body: SafeArea(
          child: ListView(
            padding: EdgeInsets.only(top: 4.5),
            children: [
                Column(
                  children: [
                    Row(
                      // Cette row concerne le < Voir plus 1 > à l'affichage
                      children: [
                        Container(
                          width: 160.0,
                          height: 100.0,
                          margin: EdgeInsets.only(left: 8.0),
                          decoration: const BoxDecoration(
                            borderRadius: BorderRadius.all(Radius.circular(13.0)),
                            image: DecorationImage(
                              fit: BoxFit.cover,
                              image: AssetImage(
                                "assets/images/sans-d.jpg",
                              ),
                            ),
                          ),
                        ),
                        Column(
                          children: [
                            Container(
                              width: 160.0,
                              height: 70.0,
                              margin: EdgeInsets.only(left: 15.0),
                              child: buildText(
                                  "La Journée Sans Déchet : Un Pas Vers un Avenir ..."),
                            ),
                            Container(
                              alignment: Alignment.centerRight,
                              child: buildButton(0), // ajouter les entiers selon les dans la liste de pages
                            ),
                          ],
                        ),
                      ],
                    ),
                    ListTile(
                      title: Text(
                        "Journée sans déchet",
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black,
                            fontSize: 17,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                      ),
                      subtitle: Text(
                        "Par : @ Mairie de koumassi",
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black45,
                            fontSize: 13,
                          ),
                        ),
                      ),
                      trailing: const Icon(Icons.more_horiz),
                    ),
                    const Divider(
                      thickness: 1.75,
                      height: 5,
                    ),

                    // Attractivité
                    Row(
                      // le < Voir plus 2 > à l'affichage
                      children: [
                        Container(
                          width: 160.0,
                          height: 100.0,
                          margin: EdgeInsets.only(left: 8.0),
                          decoration: const BoxDecoration(
                            borderRadius: BorderRadius.all(Radius.circular(13.0)),
                            image: DecorationImage(
                              fit: BoxFit.cover,
                              image: AssetImage(
                                "assets/images/cap-nord.jpg",
                              ),
                            ),
                          ),
                        ),
                        Column(
                          children: [
                            Container(
                              width: 160.0,
                              height: 70.0,
                              margin: EdgeInsets.only(left: 15.0),
                              child: buildText(
                                  "Bien que la commune de Cocody est la plus huppée ..."),
                            ),
                            Container(
                              alignment: Alignment.centerRight,
                              child: buildButton(1),
                            ),
                          ],
                        ),
                      ],
                    ),
                    ListTile(
                      title: Text(
                        "Attractivité",
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black,
                            fontSize: 17,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                      ),
                      subtitle: Text(
                        "Par : @ Mairie de cocody",
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black45,
                            fontSize: 13,
                          ),
                        ),
                      ),
                      trailing: const Icon(Icons.more_horiz),
                    ),
                    const Divider(
                      thickness: 1.75,
                      height: 5,
                    ),

                    // Education
                    Row(
                      // le < Voir plus 3 > à l'affichage
                      children: [
                        Container(
                          width: 160.0,
                          height: 100.0,
                          margin: EdgeInsets.only(left: 8.0),
                          decoration: const BoxDecoration(
                            borderRadius: BorderRadius.all(Radius.circular(13.0)),
                            image: DecorationImage(
                              fit: BoxFit.cover,
                              image: AssetImage(
                                "assets/images/educ.jpg",
                              ),
                            ),
                          ),
                          // No need for alignment in this case
                        ),
                        Column(
                          children: [
                            Container(
                              width: 160.0,
                              height: 70.0,
                              margin: EdgeInsets.only(left: 15.0),
                              child: buildText(
                                  "L’éducation constitue depuis l’indépendance,..."),
                            ),
                            Container(
                              alignment: Alignment.centerRight,
                              child: buildButton(2),
                            ),
                          ],
                        ),
                      ],
                    ),
                    ListTile(
                      title: Text(
                        "Education",
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black,
                            fontSize: 17,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                      ),
                      subtitle: Text(
                        "Par : @ Mairie de cocody",
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black45,
                            fontSize: 13,
                          ),
                        ),
                      ),
                      trailing: const Icon(Icons.more_horiz),
                    ),
                    const Divider(
                      thickness: 1.75,
                      height: 5,
                    ),
                    
                    // Plantation d'arbres pour un avenir plus vert
                    Row(
                      // le < Voir plus 4 > à l'affichage
                      children: [
                        Container(
                          width: 160.0,
                          height: 100.0,
                          margin: EdgeInsets.only(left: 8.0),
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
                        Column(
                          children: [
                            Container(
                              width: 160.0,
                              height: 70.0,
                              margin: EdgeInsets.only(left: 15.0),
                              child: buildText(
                                  "L'objectif principal de cette initiative de plantation..."),
                            ),
                            Container(
                              alignment: Alignment.centerRight,
                              child: buildButton(3),
                            ),
                          ],
                        ),
                      ],
                    ),
                    ListTile(
                      title: Text(
                        "Evènement",
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black,
                            fontSize: 17,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                      ),
                      subtitle: Text(
                        "Par : @ Mairie de koumassi",
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black45,
                            fontSize: 13,
                          ),
                        ),
                      ),
                      trailing: const Icon(Icons.more_horiz),
                    ),
                    const Divider(
                      thickness: 1.75,
                      height: 5,
                    ),
                    
                    // HUB OUEST-AFRICAIN DU MARCHE CARBONE
                    Row(
                      // le < Voir plus 1 > à l'affichage
                      children: [
                        Container(
                          width: 160.0,
                          height: 100.0,
                          margin: EdgeInsets.only(left: 8.0),
                          decoration: const BoxDecoration(
                            borderRadius: BorderRadius.all(Radius.circular(13.0)),
                            image: DecorationImage(
                              fit: BoxFit.cover,
                              image: AssetImage(
                                "assets/images/market.jpg",
                              ),
                            ),
                          ),
                        ),
                        Column(
                          children: [
                            Container(
                              width: 160.0,
                              height: 70.0,
                              margin: EdgeInsets.only(left: 15.0),
                              child: buildText(
                                  "Le \"Hub Ouest-Africain du Marché Carbone\" est une..."),
                            ),
                            Container(
                              alignment: Alignment.centerRight,
                              child: buildButton(4),
                            ),
                          ],
                        ),
                      ],
                    ),
                    ListTile(
                      title: Text(
                        "Actualité",
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black,
                            fontSize: 17,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                      ),
                      subtitle: Text(
                        "Par : @ Mairie de koumassi",
                        style: GoogleFonts.roboto(
                          textStyle: const TextStyle(
                            color: Colors.black45,
                            fontSize: 13,
                          ),
                        ),
                      ),
                      trailing: const Icon(Icons.more_horiz),
                    ),
                    const Divider(
                      thickness: 1.75,
                      height: 5,
                    ),
                  ],
                ),
            ],
          ),
        ),
      ),
    );
  }

  // fonction pour les textes à afficher au dessus du bouton < voir plus >
  Widget buildText(String text) {
    final int maxLines = 3;
    final overflow = TextOverflow.ellipsis;

    return Text(
      text,
      maxLines: maxLines,
      overflow: overflow,
      style: GoogleFonts.roboto(
        textStyle: const TextStyle(
          color: Colors.black,
          fontSize: 13,
          fontWeight: FontWeight.w700,
        ),
      ),
    );
  }

  Widget buildButton(int _pageIndex) {
    return ElevatedButton.icon(
      style: ElevatedButton.styleFrom(
        backgroundColor: Colors.blue,
        foregroundColor: Colors.white,
      ),
      onPressed: () {
        setState(() => isReadMore = true);
        if (isReadMore) {
           Navigator.push(
             context,
             MaterialPageRoute(
               builder: (context) => pages[_pageIndex],
             ),
           );
          print("object");
          setState(() => isReadMore = false);
        }
      },
      label: const Text("Voir plus"),
      icon: const Icon(Icons.add),
    );
  }
}