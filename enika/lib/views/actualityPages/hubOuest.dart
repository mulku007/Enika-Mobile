import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class MyHubAfricain extends StatelessWidget {
  const MyHubAfricain({super.key});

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
              "Hub Ouest-Africain du Marché Carbone",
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
                    "assets/images/market.jpg",
                  ),
                ),
              ),
            ),
            Padding(
              padding: EdgeInsets.all(8.0),
              child: Text(
                "Le \"Hub Ouest-Africain du Marché Carbone\" est une initiative qui vise à encourager et faciliter la mise en place d'un marché du carbone en Afrique de l'Ouest. Il s'agit d'une région qui englobe plusieurs pays d'Afrique de l'Ouest et qui est confrontée à des défis liés aux émissions de gaz à effet de serre et aux changements climatiques. Ce hub ou centre d'échange a pour objectif de promouvoir des mécanismes de tarification du carbone et d'inciter les entreprises et les acteurs économiques de la région à réduire leurs émissions de carbone. Il favorise la collaboration entre les pays de la région pour développer des projets liés à la réduction des émissions, à la séquestration du carbone et à d'autres initiatives visant à lutter contre le changement climatique. Le marché du carbone permet aux entreprises et aux organisations de compenser leurs émissions de carbone en investissant dans des projets de réduction des émissions, tout en favorisant la transition vers une économie plus verte et durable. En fin de compte, le Hub Ouest-Africain du Marché Carbone contribue à la protection de l'environnement et à la réalisation des objectifs de l'Accord de Paris sur le climat dans la région de l'Afrique de l'Ouest.",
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
