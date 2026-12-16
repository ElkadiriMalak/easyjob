EASYJOB - Installation locale

1. Installer et lancer Apache et MySQL dans XAMPP.
2. Copier le dossier easyjob dans C:\xampp\htdocs\
3. Ouvrir phpMyAdmin : http://localhost/phpmyadmin
4. Importer le fichier database.sql.
5. Vérifier les paramètres MySQL dans connexion.php.
   Par défaut : utilisateur root, mot de passe vide.
6. Dans le navigateur, ouvrir :
   http://localhost/easyjob/

Créer le compte administrateur :
1. Ouvrir une seule fois :
   http://localhost/easyjob/admin/creer_admin.php
2. Identifiant : admin
   Mot de passe : admin123
3. Supprimer le fichier admin/creer_admin.php après la création.
4. Ouvrir Administration depuis la page d'accueil.

Pages principales :
- index.php : accueil et recherche
- offre.php : détails d'une offre
- admin/login.php : connexion administrateur
- admin/dashboard.php : gestion des annonces

Remarque :
Ce projet est une base pédagogique pour un prototype local.
Avant une mise en ligne réelle, il faudra notamment renforcer la sécurité,
protéger les actions de suppression avec un formulaire POST et ajouter
une protection CSRF.
