import 'package:enika/views/event/actualite.dart';
import 'package:enika/views/event/created/comeInGroupe.dart';
import 'package:enika/views/event/demandeGroupes.dart';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class MyCommunityPage extends StatefulWidget {
  const MyCommunityPage({super.key});

  @override
  State<MyCommunityPage> createState() => _MyCommunityPageState();
}

class _MyCommunityPageState extends State<MyCommunityPage> {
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
            "Ma communauté",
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
        body: Padding(
          padding: const EdgeInsets.symmetric(vertical: 70.0),
          child: Column(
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
                          builder: (context) => const MyActualities(),
                        ));
                  },
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.spaceAround,
                    children: [
                      const CircleAvatar(
                        backgroundColor: Colors.white,
                        child: Icon(
                          Icons.newspaper,
                        ),
                      ),
                      Text(
                        "Actualités",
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
              Container(
                width: double.infinity,
                margin: const EdgeInsets.only(top: 2.0),
                padding: const EdgeInsets.symmetric(horizontal: 25.0),
                child: TextButton(
                  style: const ButtonStyle(
                    backgroundColor: MaterialStatePropertyAll(
                        Color.fromRGBO(206, 40, 11, 1)),
                  ),
                  onPressed: null,
                  //() {
                  //  Navigator.push(
                  //      context,
                  //      MaterialPageRoute(
                  //        builder: (context) => const MyGroups(),
                  //      ));
                  //},
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.spaceAround,
                    children: [
                      const CircleAvatar(
                        backgroundColor: Colors.white,
                        child: Icon(
                          Icons.group,
                        ),
                      ),
                      TextButton(
                        child: Text(
                          "Groupes",
                          style: GoogleFonts.roboto(
                            textStyle: const TextStyle(
                              color: Colors.white,
                              fontSize: 17,
                              fontWeight: FontWeight.w700,
                            ),
                          ),
                        ),
                        onPressed: () {
                          showBottomSheet(
                            backgroundColor: const Color(0xFF17203A),
                            context: context,
                            builder: (BuildContext context) {
                              return SizedBox(
                                height: 250.0,
                                child: Center(
                                  child: Column(
                                    children: [
                                      Container(padding: EdgeInsets.all(20.0),
                                        margin: EdgeInsets.all(15.0),
                                        child: Text(
                                          "Choisir une option",
                                          style: GoogleFonts.roboto(
                                            textStyle: const TextStyle(
                                              color: Colors.white,
                                              fontSize: 17,
                                              fontWeight: FontWeight.w700,
                                            ),
                                          ),
                                        ),
                                      ),
                                      Container(
                                        width: 300.0,
                                        child: ElevatedButton(child: Text("Nouvelle demande",style: GoogleFonts.roboto(
                                            textStyle: const TextStyle(
                                              color: Colors.black,
                                              fontSize: 17,
                                              fontWeight: FontWeight.w700,
                                            ),
                                          ),),
                                          onPressed: ()=> Navigator.push(context,
                                          MaterialPageRoute(builder: (context) => MyGroups(), )),
                                        ),
                                      ),
                                      SizedBox(height: 20.0,),
                                      Container(
                                        width: 300.0,
                                        child: ElevatedButton(child: Text("Intégrer",style: GoogleFonts.roboto(
                                            textStyle: const TextStyle(
                                              color: Colors.black,
                                              fontSize: 17,
                                              fontWeight: FontWeight.w700,
                                            ),
                                          ),),
                                          onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (context) =>  ComeInGoupe())),
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              );
                            },
                          );
                        },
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
            ],
          ),
        ),
      ),
    );
  }
}
