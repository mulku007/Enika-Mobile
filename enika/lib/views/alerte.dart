// import 'dart:convert';
// ignore_for_file: avoid_print, use_build_context_synchronously

import 'dart:convert';
import 'dart:io';
import 'package:enika/models/alertesCreate.dart';
import 'package:enika/views/activity.dart';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:geolocator/geolocator.dart';
import 'package:image_picker/image_picker.dart';
import 'package:multi_image_picker/multi_image_picker.dart';

class MyAlertePage extends StatefulWidget {
  const MyAlertePage({super.key});

  @override
  // ignore: library_private_types_in_public_api
  _MyLoginPageState createState() => _MyLoginPageState();
}

class _MyLoginPageState extends State<MyAlertePage> {
  // File? image; // Votre variable pour stocker l'image sélectionnée

  List<File> images = []; // Liste pour stocker les images sélectionnées
  Position? currentPosition; // variable pour les coordonnées geographiques

  Future<Position> _getCurrentPosition() async {
    // cette fontion determine la position de l'appareil
    bool serviceEnable;
    LocationPermission permission;

    // verifie si la localisation et activée
    serviceEnable = await Geolocator.isLocationServiceEnabled();
    if (!serviceEnable) {
      // non renvoi un message
      return Future.error('Localisation desactivée.');
    }

    permission = await Geolocator.checkPermission();
    if (permission == LocationPermission.denied) {
      permission = await Geolocator.requestPermission();
      if (permission == LocationPermission.denied) {
        return Future.error('Permission localisation refusée.');
      }
    }

    if (permission == LocationPermission.deniedForever) {
      return Future.error('Permission toujours refusée.');
    }

    return await Geolocator.getCurrentPosition(
      desiredAccuracy: LocationAccuracy.high,
    );
  }

  String? base64image;
  late Uint8List imageBytes;
  final ImagePicker _pickImage = ImagePicker();
  Future<void> pickImage() async {
    try {
      final pickedImage =
          await _pickImage.pickImage(source: ImageSource.camera);
      if (pickedImage == null) return;

      // convertir le chemin en fichier image
      final imageTemp = File(pickedImage.path);
      print("Le chemin du fichier image est : ${imageTemp.path}");

      imageBytes = await imageTemp.readAsBytes();
      //print(imageBytes);

      base64image = base64Encode(imageBytes);
      //print(base64image);

      setState(() {
        images.add(imageTemp); // Ajoutez l'image à la liste d'images
        imageBytesList
            .add(imageBytes); // Ajoutez les données binaires à la liste
      });
    } on PlatformException catch (e) {
      print('Failed to pick image: $e');
    }
  }

/*  // Cette fonction sert à sélectionner des images dans la gallerie
  Future <List<Asset>> loadAsset() async {
    List<Asset> resultList = <Asset>[];
    try {
      resultList = await MultiImagePicker.pickImages(
        maxImages: 3,
        enableCamera: true,
      );
    } on Exception catch (e) {
      // Handle any errors that occur during image picking
    print(e.toString());
    }
    return resultList;
  }
*/
  void removeImage(int index) {
    setState(() {
      images.removeAt(index); // Retire l'image de la liste à l'index donné
    });
  }

  List<String> items = [
    'Caniveau bouché',
    'Eau de regard',
    'Ordure',
    // Ajoutez plus d'éléments au besoin
  ];

  //Set<String> selectedItems = Set<String>();
  String? selectedItem; // Stocke l'élément sélectionné
  List<Uint8List> imageBytesList = [];
  List<Asset> img = <Asset>[];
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
          "Signalement",
          style: GoogleFonts.roboto(
            textStyle:
                const TextStyle(fontSize: 20, fontWeight: FontWeight.w700),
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
      floatingActionButton: FloatingActionButton(
  backgroundColor: const Color.fromRGBO(33, 150, 243, 1),
  onPressed: () async {
    try {
      currentPosition = await _getCurrentPosition();
      print(currentPosition);

      if (selectedItem != null && currentPosition != null) {
        String geoPointer = '(${currentPosition!.latitude}, ${currentPosition!.longitude})';
        final List<String> imagePaths = images.map((file) => file.path).toList();

        Navigator.push(
          context,
          MaterialPageRoute(
            builder: ((context) => const MyActivityPage()),
          ),
        );

        fetchAlerteApi(selectedItem!, imagePaths, geoPointer)
            .then((response) {
          print('Réponse de l\'API : $response');
        }).catchError((error) {
          print('Erreur lors de l\'appel à l\'API : $error');
        });
      } else {
        print('Aucun élément sélectionné ou position non définie');
      }
    } catch (e) {
      print('Une erreur est survenue : $e');
    }
  },
  child: const Icon(
    Icons.arrow_right_alt,
    size: 32,
    color: Colors.white,
  ),
),
      body: Container(
        //color: const Color(0xFFF4EDFD),
        height: MediaQuery.of(context).size.height,
        padding: const EdgeInsets.fromLTRB(15, 20, 15, 15),
        child: SingleChildScrollView(
          child: Column(
            children: <Widget>[
              Container(
                margin: const EdgeInsets.fromLTRB(0, 0, 0, 20),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: <Widget>[
                    // ListView
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          'Bienvenue',
                          textAlign: TextAlign.start,
                          style: GoogleFonts.roboto(
                            textStyle: const TextStyle(
                                fontWeight: FontWeight.w900,
                                fontSize: 24,
                                color: Colors.black),
                          ),
                        ),
                        Text(
                          'Procéder à un signaler maintenant',
                          textAlign: TextAlign.start,
                          style: GoogleFonts.roboto(
                            textStyle: const TextStyle(
                                fontSize: 16, color: Colors.black45),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(
                      height: 20,
                    ),
                    //const Text('Ajuster la zone de l\'alerte '),
                    //const SizedBox(
                    //  height: 20,
                    //),
                    Container(
                      height: 110,
                      width: MediaQuery.of(context).size.width,
                      decoration: const BoxDecoration(
                          color: Color.fromARGB(188, 184, 183, 183),
                          borderRadius: BorderRadius.all(Radius.circular(15))),
                      child: const Text(""),
                    ),
                    const SizedBox(
                      height: 20,
                    ),
                    const Text('Selectionner le type d\'alerte '),

                    const SizedBox(
                      height: 15.0,
                    ),
                    SizedBox(
                      height: 40,
                      child: Container(
                        width: MediaQuery.of(context).size.width,
                        child: ListView(
                          scrollDirection: Axis.horizontal,
                          children: [
                            for (var item in items)
                              SizedBox(
                                child: ElevatedButton(
                                  style: ElevatedButton.styleFrom(
                                    elevation: 0,
                                    backgroundColor: selectedItem == item
                                        ? Colors
                                            .blue // Couleur pour l'élément sélectionné
                                        : const Color.fromARGB(255, 231, 230,
                                            230), // Couleur pour les éléments non sélectionnés
                                  ),
                                  onPressed: () {
                                    setState(() {
                                      selectedItem = item;
                                      // Met à jour l'élément sélectionné
                                    });
                                  },
                                  child: Text(
                                    item,
                                    style: GoogleFonts.roboto(
                                      textStyle: TextStyle(
                                        fontSize: 15,
                                        color: selectedItem == item
                                            ? Colors
                                                .white // Couleur du texte pour l'élément sélectionné
                                            : Colors
                                                .black45, // Couleur du texte pour les éléments non sélectionnés
                                      ),
                                    ),
                                  ),
                                ),
                              ),
                          ],
                        ),
                      ),
                    ),

                    const SizedBox(
                      height: 25.0,
                    ),
                    // la zone de pour detailler l'alerte
                    const Text('Plus de détail sur l\'alerte'),

                    const SizedBox(height: 15.0),
                    TextField(
                      style: TextStyle(fontSize: 15.0),
                      decoration: InputDecoration(
                        hintText: "Plus d'informations",
                        hintStyle: TextStyle(fontSize: 16, color: Colors.black45),
                        border: OutlineInputBorder(
                          borderRadius: BorderRadius.circular(8.0),
                        ),
                        contentPadding: EdgeInsets.symmetric(
                            vertical: 35.0, horizontal: 15.0),
                      ),
                    ),

                    const SizedBox(
                      height: 25.0,
                    ),
                    // Ajoutez d'autres widgets ici après le ListView si nécessaire
                    const Text('Ajouter des images '),

                    const SizedBox(
                      height: 30,
                    ),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        SizedBox(
                          child: ElevatedButton(
                            style: ElevatedButton.styleFrom(
                                elevation: 0, backgroundColor: Colors.blue),
                            onPressed: () => pickImage(),
                            child: Row(
                              children: [
                                Container(
                                  child: const Icon(
                                    Icons.camera,
                                    color: Colors.white,
                                  ),
                                ),
                                const SizedBox(
                                  width: 10,
                                ),
                                Text(
                                  ' Images',
                                  style: GoogleFonts.roboto(
                                    textStyle: const TextStyle(
                                        fontSize: 15, color: Colors.white),
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(
                      height: 20,
                    ),

                    // Dans votre interface utilisateur (dans le widget build par exemple)
                    Wrap(
                      spacing:
                          8.0, // Espacement horizontal entre les éléments (images)
                      runSpacing:
                          8.0, // Espacement vertical entre les lignes d'images
                      children: [
                        for (var i = 0; i < images.length; i++)
                          Stack(
                            children: [
                              Container(
                                width: MediaQuery.of(context).size.width *
                                    0.4, // Largeur fixe pour chaque image
                                height: 130.0, // Hauteur fixe pour chaque image
                                margin: const EdgeInsets.all(
                                    8.0), // Marge autour de chaque image
                                decoration: BoxDecoration(
                                  border: Border.all(
                                    color: Colors.blue, // Couleur du contour
                                    width: 2.0, // Largeur du contour
                                  ),
                                  borderRadius: BorderRadius.circular(
                                      8.0), // Coins arrondis
                                ),
                                child: Image.file(
                                  images[i],
                                  width: 110.0,
                                  height: 110.0,
                                  fit: BoxFit
                                      .cover, // Redimensionnement de l'image pour s'adapter au conteneur
                                ),
                              ),
                              Positioned(
                                top: 0,
                                right: 0,
                                child: Container(
                                  height: 30,
                                  width: 30,
                                  decoration: const BoxDecoration(
                                    color: Color.fromARGB(171, 206, 205, 204),
                                    borderRadius: BorderRadius.all(
                                      Radius.circular(30),
                                    ),
                                  ),
                                  child: IconButton(
                                    icon: const Icon(
                                      Icons.takeout_dining,
                                      size: 16,
                                    ), // Icône de suppression
                                    onPressed: () => removeImage(
                                        i), // Appelle la fonction pour retirer l'image
                                  ),
                                ),
                              ),
                            ],
                          ),
                        // Ajoutez d'autres éléments de votre Wrap si nécessaire
                      ],
                    ),

                    // Bouton en bas de l'application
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
