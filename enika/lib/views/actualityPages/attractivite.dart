import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class MyAttractivite extends StatelessWidget {
  const MyAttractivite({super.key});

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: Scaffold(
        body: ListView(
          children: [
            ListTile(
              title: Text(
                "Mairie de cocody",
                style: GoogleFonts.roboto(
                  textStyle: const TextStyle(
                    color: Colors.black,
                    fontSize: 15,
                    fontWeight: FontWeight.w700,
                  ),
                ),
              ),
              subtitle: Text(
                "il y a 1 mois",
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
              "Attractivité",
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
                    "assets/images/cap-nord.jpg",
                  ),
                ),
              ),
            ),
            Padding(
              padding: EdgeInsets.all(8.0),
              child: Text(
                "Bien que la commune de Cocody est la plus huppée de toutes les Communes du District d’Abidjan,Elle dispose d’espace territorial favorable à l’installation de zones industrielles ou de parcs d’expositions. Les Banques nationales et internationales Banques nationales et internationales : SGBCI, SIB, NSIA BANQUE, BANQUE ATLANTIQUE, UBA, BNI, COOPEC, ECOBANK, STANDARD CHARTERED BANK, etc. Commerce et artisanat présence de plusieures commerciales dans des marchés communs ou des marchés modernes (super et hypermarchés). Existence d’un marché artisanal pour les touristes et les visiteurs. Le marché N'Goan Aka Mathias Cocody St jean hypermarchés Casino Cap Nord Le Mall d'Abidjan hypermarchés Carrefour Playce Faya Les hôtels La commune dispose d’un vaste champ d’exploitation hôtelière de grande classe. Hôtel Ivoire Ivoire Golf Club Palm club hypermarchés Carrefour Playce Faya.",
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
