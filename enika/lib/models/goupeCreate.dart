import 'dart:convert';
import 'package:http/http.dart' as http;

class NewDemande {
  final String noms;
  final String phone_number;
  final String localisation;
  final String message;

  NewDemande({
    required this.noms,
    required this.phone_number,
    required this.localisation,
    required this.message,
  });

  factory NewDemande.fromJson(Map<String, dynamic> json) {
    return NewDemande(
      noms: json['noms'],
      phone_number: json['phone_number'],
      localisation: json['localisation'],
      message: json['message'],
    );
  }
}

Future<Map<String, dynamic>> newDemande(
    String? noms, String? phone_number, String? commune, String? messages) async {

  try {
    // format des données en mode json suivant l'api
    final Map<String, dynamic> data = {
      'noms': noms,
      'phone_number': phone_number,
      'localisation': commune,
      'message': messages,
    };

    final Map<String, String> headers = {
      'Content-Type': 'application/json; charset=UTF-8',
      'Accept': 'application/json',
    };

    // passer l'url pour envoyer les données sur internet
    final response = await http.post(
      Uri.parse('https://enika.afriklabtech.com/api/groupes/create'),
      headers: headers,
      body: jsonEncode(data),
    );

    print(data);
    print(response.statusCode);

    // traitement des operations ici
    // créer avec succès, response.statusCode: 201
    if (response.statusCode == 201) {
      final Map<String, dynamic> responseData = jsonDecode(response.body);
      return responseData;
    } else {

      // si le serveur ne retourne pas une reponse 201 créé,
      //ensuite retour : throw Exception
      
      final Map<String, dynamic> responseData = jsonDecode(response.body);
      final Map<String, dynamic> errorResponse = {
        'success': false,
        'message': responseData['message']
      };
      return errorResponse;
      
      //throw Exception('demande rejetée.');
    }
  } catch (e) {
    // TODO
    print("échec d'envoi ....");
    throw e;
  }
}
