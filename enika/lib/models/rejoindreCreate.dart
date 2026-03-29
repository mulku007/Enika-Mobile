import 'dart:convert';
import 'package:http/http.dart' as http;

class NewAdhesion {
  final String noms;
  final String phone_number;
  final String message;

  NewAdhesion({
    required this.noms,
    required this.phone_number,
    required this.message,
  });

  factory NewAdhesion.fromJson(Map<String, dynamic> json) {
    return NewAdhesion(
      noms: json['noms'],
      phone_number: json['phone_number'],
      message: json['message'],
    );
  }
}

Future<Map<String, dynamic>> newAdhesion(
    String? noms, String? phone_number, String? messages) async {

  try {
    // format des données en mode json suivant l'api
    final Map<String, dynamic> data = {
      'noms': noms,
      'phone_number': phone_number,
      'message': messages,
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
