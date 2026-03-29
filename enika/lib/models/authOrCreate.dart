// ignore_for_file: file_names, avoid_print

import 'package:enika/models/userSession.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';

Future<Map<String, dynamic>> authenticateUser(String phoneNumber) async {
  try {
    final Map<String, dynamic> formData = {
      'phone_number':
          phoneNumber, // Utilisez le numéro de téléphone passé en paramètre
    };

    final Map<String, String> headers = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    };

    final response = await http.post(
      Uri.parse('http://enika.afriklabtech.com/api/alertLauncher/create'),
      headers: headers,
      body: jsonEncode(formData),
    );

    if (response.statusCode == 301 || response.statusCode == 302) {
      // Si c'est une redirection permanente, suivez-la
      final redirectUrl = response.headers['location'];
      if (redirectUrl != null) {
        final redirectResponse = await http.post(
          Uri.parse(redirectUrl),
          headers: headers,
          body: jsonEncode(formData),
        );
        // Gérez la réponse de la redirection ici
        print(jsonDecode(redirectResponse.body)['token']);

        // Initialisez la session de l'utilisateur avec le token et sa date d'expiration

        final String userToken = jsonDecode(redirectResponse.body)['token'];
        // ignore: unused_local_variable
        final DateTime tokenExpiration =
            DateTime.now().add(const Duration(days: 7));

        // Initialisez la session de l'utilisateur avec le token et sa date d'expiration
        // await UserSession.instance.initializeSession(userToken, tokenExpiration);
        UserSession.instance.initializeSession(userToken);
        print('USER :  ${jsonDecode(redirectResponse.body)['user']}');

        return jsonDecode(redirectResponse.body);
      } else {
        throw Exception(
            'La redirection ne contient pas d\'URL de destination.');
      }
    } else if (response.statusCode == 201) {
      final Map<String, dynamic> responseData = jsonDecode(response.body);
      return responseData;
    } else {
      final Map<String, dynamic> responseData = jsonDecode(response.body);
      final Map<String, dynamic> errorResponse = {
        'success': false,
        'message': responseData['message']
      };
      return errorResponse;
    }
  } catch (error) {
    final Map<String, dynamic> errorResponse = {
      'success': false,
      'message': "Erreur d'authentification: $error"
    };
    return errorResponse;
  }
}
