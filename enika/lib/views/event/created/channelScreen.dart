import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class CreatedGroup extends StatefulWidget {
  const CreatedGroup({super.key});

  @override
  State<CreatedGroup> createState() => _CreatedGroupState();
}

class _CreatedGroupState extends State<CreatedGroup> {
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
            "Groupes",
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
        body: Scaffold(
          body: ListView.builder(
            itemCount: 1,
            itemBuilder: (context, index) {
              return Container(
                margin: const EdgeInsets.all(8.0),
                height: 190.0,
                width: double.infinity,
                decoration: BoxDecoration(
                  color: Colors.teal[50],
                  //border: Border.all(
                  //  width: 1.5,
                  //),
                  borderRadius: BorderRadius.circular(8.0),
                ),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceAround,
                  children: [
                    const SizedBox(
                      child: Text("Ceci est un groupe"),
                    ),
                    Container(
                      decoration: BoxDecoration(
                        color: Colors.black38,
                        border: Border.all(
                          width: 1.5,
                        ),
                        borderRadius: BorderRadius.circular(8.0),
                      ),
                      child: ElevatedButton(onPressed: () =>print("groupe lambda") ,child: Text("groupe lambda"),),
                    ),
                    //Container(
                    //  child: ElevatedButton(onPressed: onPressed, child: child),
                    //),
                  ],
                ),
              );
            },
          ),
        ),
      ),
    );
  }
}
