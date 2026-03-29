import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class MyEducation extends StatelessWidget {
  const MyEducation({super.key});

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
              "Education",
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
                    "assets/images/educ.jpg",
                  ),
                ),
              ),
            ),
            Padding(
              padding: EdgeInsets.all(8.0),
              child: Text(
                "L’éducation constitue depuis l’indépendance, la priorité majeure de la politique de développement de notre pays. Le Maire et son équipe se sont inscrits dans cette vision nationale. Sans vouloir se substituer à l’Etat, le Conseil municipal de Cocody n’a cessé de développer une politique cohérente dans ce secteur. Cette politique se résume en cinq (05) axes : L’octroi d’aides et de prises en charges aux élèves Le rapprochement des établissements par rapport aux élèves La redynamisation de la conférence des chefs d’établissements La redynamisation des structures des parents d’élèves La construction et la réhabilitation d’établissements scolaires. Pour réaliser cette politique, la mairie de Cocody s’est dotée d’une sous-direction de l’éducation et de la formation. A Cocody, les établissements scolaires sont repartis comme suit : 1. L’enseignement primaire Il regroupe et le préscolaire et le primaire du public et du privé. Tous, sous la direction de l’inspection de l’enseignement primaire 1 et 2 de Cocody. 2. L’enseignement secondaire - Le secteur public Le collège moderne de Cocody Le lycée Sainte Marie Le lycée classique d’Abidjan Le lycée Technique d’Abidjan Le lycée Hôtelier d’Abidjan Le lycée d’Angré Ambassade - Le secteur privé Le collège LEMANIA Le groupe scolaire Thanon NAMANKO Le groupe scolaire Adama SANOGO Le collège et lycée le Mahou Le Groupe scolaire les dauphins Le collège Commandant Cousteau L’institut Lavoisier Le groupe scolaire la farandole Le collège la Joconde Le lycée André Malraux Le collège Victor Schœlcher Le Collège l’ardoise L’ISCA (lycée international américain) Le lycée blaise PASCAL (lycée français) Le Lycée jean MERMOZ (lycée français) Le lycée Saint Viateur Lycée Maurice Delafosse - Les établissements supérieurs L’université Félix Houphouët BOIGNY d’Abidjan L’institut National Supérieur des Arts et de l’Action Culturelle (INSAAC) L’université de l’Atlantique (UA) L’Université Ivoiro-Canadien L’institut des Technologies Spécialisées (ITES) AGITEL formation Le Bon samaritain Le Mahou Adama SANOGO L’institut des Stratégies et Techniques de la Communication (ISTC) La Haute Etude de Commerce (HEC) La farandole L’Université Catholique de l’Afrique de l’Ouest (UCAO).",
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
