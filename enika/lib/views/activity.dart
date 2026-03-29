import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class MyActivityPage extends StatefulWidget {
  const MyActivityPage({super.key});

  @override
  // ignore: library_private_types_in_public_api
  _MyLoginPageState createState() => _MyLoginPageState();
}

class _MyLoginPageState extends State<MyActivityPage> {
  @override
  Widget build(BuildContext context) {
    return Scaffold(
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
          "Mes Signalements",
          style: GoogleFonts.roboto(
              textStyle:
                  const TextStyle(fontSize: 20, fontWeight: FontWeight.w700)),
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
                      color: Colors.grey.withOpacity(0.5), // Couleur de l'ombre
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
      body: Container(
        padding: const EdgeInsets.fromLTRB(15, 20, 15, 15),
        child: SingleChildScrollView(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: <Widget>[
              Container(
                margin: const EdgeInsets.fromLTRB(0, 0, 0, 20),
                child: Column(
                  children: <Widget>[
                    Row(
                      children: [
                        Container(
                          height: 100,
                          width: 100,
                          decoration: const BoxDecoration(
                            borderRadius: BorderRadius.all(Radius.circular(30)),
                            color: Colors.blue,
                            image: DecorationImage(
                              fit: BoxFit.cover,
                              image: AssetImage(
                                "assets/images/gif.jpg",
                              ),
                            ),
                          ),
                        ),
                        Container(
                          padding: const EdgeInsets.fromLTRB(15, 0, 0, 10),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                'Ordures',
                                style: GoogleFonts.roboto(
                                  textStyle: const TextStyle(
                                    fontSize: 18,
                                    fontWeight: FontWeight.w700,
                                  ),
                                ),
                              ),
                              Text(
                                'En attente',
                                style: GoogleFonts.roboto(
                                  textStyle: const TextStyle(
                                    color: Color.fromARGB(255, 118, 6, 223),
                                    fontSize: 15,
                                    fontWeight: FontWeight.w700,
                                  ),
                                ),
                              ),
                              const Text('Le 12/05/2023'),
                              const SizedBox(
                                height: 10,
                              ),
                              Row(
                                children: [
                                  SizedBox(
                                    height: 30,
                                    width: 130,
                                    child: ElevatedButton(
                                      style: ElevatedButton.styleFrom(
                                        elevation: 0,
                                        backgroundColor: Color.fromARGB(80, 245, 6, 6),
                                      ),
                                      onPressed: () async {},
                                      child: Text(
                                        'supprimer ',
                                        style: GoogleFonts.roboto(
                                          textStyle: const TextStyle(
                                              color: Colors.white,
                                              fontSize: 17,
                                              fontWeight: FontWeight.w700),
                                        ),
                                      ),
                                    ),
                                  ),
                                  const SizedBox(
                                    width: 5,
                                  ),
                                ],
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
