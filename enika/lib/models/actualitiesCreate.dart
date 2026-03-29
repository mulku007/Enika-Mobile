import 'dart:convert';
import 'package:http/http.dart' as http;

class NewActualites {
  final String titre;
  final String date;
  final String image;
  final String description;

  NewActualites({
    required this.titre,
    required this.date,
    required this.image,
    required this.description,
  });

  factory NewActualites.fromJson(Map<String, dynamic> json) {
    return NewActualites(
      titre: json['titre'],
      date: json['date'],
      image: json['image'],
      description: json['description'],
    );
  }
}

Future<Map<String, dynamic>> newActualites(
    String? titre, String? date, String? image, String? description) async {

  try {
    // format des données en mode json suivant l'api
    final Map<String, dynamic> data = {
      'noms': titre,
      'phone_number': date,
      'image': image,
      'description': description,
    };

    final Map<String, String> headers = {
      'Content-Type': 'application/json; charset=UTF-8',
      'Accept': 'application/json',
    };

    // passer l'url pour envoyer les données sur internet
    final response = await http.post(
      Uri.parse('https://enika.afriklabtech.com/api/adhesions/create'),
      headers: headers,
      body: jsonEncode(data),
    );

    print(data);
    print(response.statusCode);
    print(response.body);

    // traitement des operations ici 
    // créer avec succès, response.statusCode: 201
    if (response.statusCode == 201) {
      final Map<String, dynamic> responseData = jsonDecode(response.body);
      return responseData;
    } else {

      // si le serveur ne retourne pas une reponse 201 créé,
      // alors retour : 400 le statusCode
      
      final Map<String, dynamic> responseData = jsonDecode(response.body);
      final Map<String, dynamic> errorResponse = {
        'success': false,
        'message': responseData['message']
      };
      return errorResponse;
      
      //throw Exception("echec total");
    }
  } catch (e) {
    // TODO
    print("Désolé demande non envoyé");
    throw e;
  }
}
