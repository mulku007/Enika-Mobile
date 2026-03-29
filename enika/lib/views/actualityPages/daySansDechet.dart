import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class MyDaySansDechet extends StatelessWidget {
  const MyDaySansDechet({super.key});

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
              "Journée sans dechet",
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
                    "assets/images/sans-d.jpg",
                  ),
                ),
              ),
            ),
            Padding(
              padding: EdgeInsets.all(8.0),
              child: Text(
                "La Journée Sans Déchet : Un Pas Vers un Avenir Plus Propre et Durable\" La Journée Sans Déchet est une initiative mondiale qui encourage les individus, les communautés et les entreprises à réfléchir à leur consommation et à prendre des mesures pour réduire la quantité de déchets produits. Cette journée vise à sensibiliser les gens aux problèmes environnementaux liés à la production excessive de déchets et à promouvoir des comportements plus durables. Lors de la Journée Sans Déchet, les participants sont encouragés à adopter des pratiques telles que le recyclage, la réutilisation, la réduction des emballages, le compostage et l'achat de produits durables. C'est l'occasion de repenser nos habitudes de consommation et de prendre conscience de l'impact que nos choix ont sur l'environnement. En participant à la Journée Sans Déchet, nous contribuons à la préservation de la planète en réduisant la pollution, en préservant les ressources naturelles et en soutenant une économie circulaire. Cette journée nous rappelle que chaque geste compte et que nous pouvons tous faire notre part pour un avenir plus propre et plus durable.",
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
