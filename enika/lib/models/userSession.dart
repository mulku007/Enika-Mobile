// ignore_for_file: file_names

import 'package:shared_preferences/shared_preferences.dart';

class UserSession {
  String? userToken;

  UserSession._privateConstructor();

  static final UserSession instance = UserSession._privateConstructor();

  // Méthode pour initialiser la session de l'utilisateur
  void initializeSession(String token) {
    userToken = token;
    // Sauvegarde le token dans le stockage local
    _saveSessionToStorage(token);
  }

  // Méthode pour vérifier si l'utilisateur est connecté
  bool get isLoggedIn {
    return userToken != null;
  }

  // Méthode pour déconnecter l'utilisateur
  void logout() {
    userToken = null;
    // Supprime le token du stockage local
    _clearSessionFromStorage();
  }

  // Méthode pour charger la session de l'utilisateur depuis le stockage
  Future<void> loadSessionFromStorage() async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    userToken = prefs.getString('userToken');
  }

  // Méthode pour sauvegarder la session dans le stockage local
  void _saveSessionToStorage(String token) async {
    SharedPreferences prefs = await SharedPreferences.getInstance();

    prefs.setString('userToken', token);
  }

  // Méthode pour supprimer la session du stockage local
  void _clearSessionFromStorage() async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    prefs.remove('userToken');
  }
}
