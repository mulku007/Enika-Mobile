// ignore_for_file: file_names

import 'package:enika/views/navigation.dart';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class MyContactBar extends StatefulWidget {
  const MyContactBar({super.key});

  @override
  State<MyContactBar> createState() => _MyContactBarState();
}

class _MyContactBarState extends State<MyContactBar> {
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Container(
        width: 275,
        height: double.infinity,
        color: const Color(0xFF17203A),
        child: SafeArea(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Nom de l'entreprise
                  ListTile(
                    leading: const CircleAvatar(
                      backgroundColor: Colors.blueAccent,
                      child: Icon(
                        color: Colors.white,
                        Icons.home_work,
                      ),
                    ),
                    title: Text(
                      "Entreprise",
                      style: GoogleFonts.roboto(
                        textStyle: const TextStyle(
                          color: Colors.white,
                          fontSize: 17,
                          fontWeight: FontWeight.w700,
                        ),
                      ),
                    ),
                    subtitle: Text(
                      "AfriklabTech",
                      style: GoogleFonts.roboto(
                        textStyle: const TextStyle(
                          color: Colors.white,
                          fontSize: 13,
                          fontWeight: FontWeight.w700,
                        ),
                      ),
                    ),
                  ),
                const SizedBox(
                child: Divider(
                  color: Colors.white,
                  height: 25.0,
                ),
               ),

               // Adresse de l'entreprise
              ListTile(
                leading: const SizedBox(
                  child: Icon(
                
                  size: 30,
                  color: Colors.white,
                  Icons.home_outlined,
                  ),
                ),
                title: Text("Adresse",style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 15,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
                subtitle: Text("Cocody Riviera Palmeraie SIPIM 4, Abidjan, Côte d'Ivoire",style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 13,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
              ),
              const SizedBox(
                child: Divider(
                  color: Colors.white,
                  height: 13.0,
                ),
               ),
              
              // Email de l'entreprise
              ListTile(
                leading: const SizedBox(
                  height: 50,
                  child: Icon(
                  size: 30,
                  color: Colors.white,
                  Icons.mail_outline_rounded,
                  ),
                ),
                title: Text("Email",style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 15,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
                subtitle: Text("info@afriklabtech.com",style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 13,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
              ), 
              const SizedBox(
                child: Divider(
                  color: Colors.white,
                  height: 13.0,
                ),
               ),
              // Contact de l'entreprise
              ListTile(
                leading: const SizedBox(
                  child: Icon(
                  size: 30,
                  color: Colors.white,
                  Icons.phone,
                  ),
                ),
                title: Text("Tel",style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 15,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
                subtitle: Text("+225 2722204290 \n+225 0789836577",style: GoogleFonts.roboto(
                    textStyle: const TextStyle(
                      color: Colors.white,
                      fontSize: 13,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
              ),
               const SizedBox(
                child: Divider(
                  color: Colors.white,
                  height: 13.0,
                ),
               ),
            ],
          ),
         
        ),
      ),
      floatingActionButton: FloatingActionButton(
        backgroundColor: const Color(0xFF17203A),
        onPressed: () {
          Navigator.pop(context, MaterialPageRoute(builder: (context) => const MyNavigationPage(),));
        },
        child: const Icon(
          size: 30.0,
          color: Colors.white,
          Icons.arrow_back,
        ),
      ),
    );
  }
}
