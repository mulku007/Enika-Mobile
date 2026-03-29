// ignore_for_file: file_names, avoid_print, depend_on_referenced_packages
import 'dart:convert';
import 'dart:io';
import 'dart:typed_data';
import 'package:http/http.dart' as http;

//import 'package:path/path.dart' as path;
//import 'package:http_parser/http_parser.dart';
/*
Future fetchAlerteApi(
    String typeAlertes,
    List<String> imagePaths, // Liste des chemins d'images
    String geoPointer) async {
  List<http.MultipartFile> files = [];

  try {
    for (int i = 0; i < imagePaths.length; i++) {
      File file = File( path.join(Directory.current.path, imagePaths[i]));
      String basename = path.basename(file.path);
      var stream = http.ByteStream(file.openRead());
      var length = await file.length();

      var multipartFile = http.MultipartFile('images', stream, length,
          filename: basename, contentType: MediaType('image', 'jpg'));
      files.add(multipartFile);
    }

    final url = Uri.parse('http://enika.afriklabtech.com/api/alertes/create');
    final request = http.MultipartRequest('POST', url);

    request.fields
        .addAll({"type_alerte": typeAlertes, "geo_pointer": geoPointer});

    for (int i = 0; i < files.length; i++) {
      request.files.add(files[i]);
    }

    final response = await request.send();
    print(response.statusCode);


    switch (response.statusCode) {
      case 301:
      case 302:
        print("c'est une redirection ");
        break;
      case 201:
        print("la requête a réussi pb côté api");
        break;
      case 200:
        print('envois réussi');
        break;
      default:
        print('bientôt');
    }
    //if (response.statusCode == 200) {
    //  //return 'envois réussi';
    //  print('envois réussi');
    //} else {
    //  //return "échec d'envoi";
    //  print("échec d'envoi");
    //}
  } catch (e) {
    // TODO
    print('tentative de connexion échec :$e ');
    rethrow;
  }
}
*/



Future<Map<String, dynamic>> fetchAlerteApi(
  String typeAlertes,
  List<String> imagePaths, // Liste des chemins d'images
  String geoPointer,
) async {
  try {
    List<String> imageBytesList = [];

    // Parcourir chaque chemin d'image et le convertir en base64
    for (String imagePath in imagePaths) {
      Uint8List imageBytes = await File(imagePath).readAsBytes();
      String baseimage = base64Encode(imageBytes);
      imageBytesList.add(baseimage);
    }

    final Map<String, dynamic> data = {
      'type_alerte': typeAlertes,
      'images': imageBytesList,
      'geo_pointer': geoPointer,
    };

     final Map<String, String> headers = {
      'Content-Type': 'application/json; charset=UTF-8',
      'Accept': 'application/json',
    };

    // Fonction pour effectuer la requête POST
    Future<http.Response> doPostRequest(Uri uri) async {
      return await http.post(
        uri,
        headers: headers,
        body: jsonEncode(data),
      );
    }

    final response = await doPostRequest(Uri.parse('https://enika.afriklabtech.com/api/alertes/create'));

  // Gestion de la réponse ici...
    if (response.statusCode == 301 || response.statusCode == 302) {
      final redirectUrl = response.headers['location'];
      if (redirectUrl != null) {
        // Gestion des redirections avec une nouvelle requête POST
        final redirectResponse = await doPostRequest(Uri.parse(redirectUrl));
        return jsonDecode(redirectResponse.body);
      } else {
        throw Exception('La redirection ne contient pas d\'URL de destination.');
      }
    } else if (response.statusCode == 201) {
      return jsonDecode(response.body);
    } else {
      // Ajout de la gestion d'autres codes d'erreur
      throw Exception('Échec d\'envoi avec le code de statut ${response.statusCode}');
    }
  } catch (e) {
    // Imprimez l'erreur et renvoyez-la pour une gestion supérieure si nécessaire
    print('Erreur lors de l\'envoi de la requête: $e');
    rethrow;
  }
}