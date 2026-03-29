import 'package:enika/views/account.dart';
import 'package:enika/views/activity.dart';
import 'package:enika/views/alerte.dart';
import 'package:enika/views/community.dart';
import 'package:flutter/material.dart';

class MyNavigationPage extends StatefulWidget {
  const MyNavigationPage({Key? key}) : super(key: key);

  @override
  _MyNavigationPageState createState() => _MyNavigationPageState();
}

class _MyNavigationPageState extends State<MyNavigationPage> {
  int _selectedIndex = 0;

  void _onItemTapped(int index) {
    setState(() {
      _selectedIndex = index;
    });
  }

  @override
  Widget build(BuildContext context) {
    // Créez des variables pour vos autres pages, par exemple MyAccountPage et MyActivityPage
    final List<Widget> _pages = [
      const MyAlertePage(),
      const MyActivityPage(),
      const MyCommunityPage(),
      const MyAccountPage(
        number: '',
        value: '',
        phoneNumber: '',
      ),
    ];

    return Scaffold(
      backgroundColor: Colors.deepPurple,
      /*
      floatingActionButtonLocation: FloatingActionButtonLocation.miniCenterDocked,
      floatingActionButton: SizedBox(
        height: 49.5,
        width: 49.5,
        child: FloatingActionButton(
          backgroundColor: Colors.green,
          shape: RoundedRectangleBorder(
            side: const BorderSide(width: 3, color: Colors.white),
            borderRadius: BorderRadius.circular(100),
          ),
          onPressed: () => Navigator.of(context).pop(),
          child: const Icon(color: Colors.white,Icons.add),
        ),
      ),
      */ // la portion commentée fonctionne mais cause un bug etant sur pour la home page
      bottomNavigationBar: BottomNavigationBar(
        items: const <BottomNavigationBarItem>[
          BottomNavigationBarItem(
            backgroundColor: Colors.black38,
            icon: Icon(Icons.home),
            label: 'Accueil',
          ),
          BottomNavigationBarItem(
            backgroundColor: Colors.black38,
            icon: Icon(Icons.line_style),
            label: 'Actions',
          ),
          BottomNavigationBarItem(
            backgroundColor: Colors.black38,
            icon: Icon(Icons.groups),
            label: 'Communauté',
          ),
          BottomNavigationBarItem(
            backgroundColor: Colors.black38,
            icon: Icon(Icons.person),
            label: 'Profil',
          ),
        ],
        currentIndex: _selectedIndex,
        onTap: _onItemTapped,
      ),
      body: _pages[
          _selectedIndex], // Affichez la page en fonction de l'index sélectionné
    );
  }
}
