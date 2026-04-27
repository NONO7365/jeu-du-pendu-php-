# 🎯 Jeu du Pendu en PHP

Un jeu du pendu classique développé en PHP avec :
- Mots aléatoires (10 mots choisi aléatoirement)
- Dessin de la potence en SVG
- Gestion des sessions

## Lancer le projet

Pour lancer le jeu: plusieurs possibilités:
1- avec XAMP, WAMP
    1.1 avec XAMP, mettre le fichier index.php dans le dossier "htdocs"
    1.2 avec WAMP, mettre le fichier index.php dans le dossier "www"
2- avec le terminal et vs code
    2.1 s'assurer que php est bien installé. terminal: taper php -v
    2.2 si pas installé, télécharger la dernière version sur le site https://windows.php.net/download
    2.3 décompresser ce fichier par exemple sous C:\php
    2.4 taper dans la barre de recherche de windows "variables d'environnement", puis "modifier les variables système".
    2.5 selectionner "path" --> modifier puis sur nouveau et saisir le nom du fichier c:\php
    2.6 pour terminer clique Ok sur toutes les fenêtres
redémarre le PC
    vérifie dans le terminal en atpant php -v, puis lance le serveur avec la commande php -S localhost:8000

Puis ouvrir http://localhost:8000/index.php