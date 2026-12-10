# Projet Web — Gestion de Bibliothèque en Ligne

**Auteur :** Sara Gnambakpo  
**Programme :** D-CLIC (OIF) — Développement Web Niveau Intermédiaire

Ce dépôt contient le projet complet de création d'une plateforme web de gestion de bibliothèque, incluant la documentation de conception et l'application développée en **PHP 8**, **MySQL**, **HTML5/CSS3** et **JavaScript** sous **Ubuntu / XAMPP**.

## Structure du projet

* **`doc/`** : Dossier de conception et documentation
  * `cahier_de_charge.pdf` : Spécifications fonctionnelles et besoins du projet.
  * `wireframing du projet.pdf` : Maquettes filaires des interfaces.
  * `Documentation.pdf` : Guide technique et présentation détaillée.
* **`bibliotheque/`** : Code source de l'application web
  * **Espace Lecteur** : Accueil (`index.php`), catalogue et recherche (`results.php`), fiche détaillée (`details.php`), liste de lecture (`wishlist.php`) et espace personnel (`welcome.php`).
  * **Authentification** : Inscription (`register.php`), connexion (`login.php`) et déconnexion (`logout.php`).
  * **`admin/`** : Tableau de bord d'administration pour ajouter, modifier et supprimer des ouvrages (`livres.php`, `ajouter.php`, `modifier.php`, `supprimer.php`).
  * **`actions/`** : Scripts de traitement serveur (recherche, CRUD livres, gestion de la wishlist).
  * **`config/` & `database/`** : Connexion à la base de données (`database.php`) et script SQL (`bibliotheque.sql`).
  * **`assets/`** : Feuilles de style (`css/style.css`), scripts interactifs (`js/script.js`) et ressources visuelles (`images/`).

## Installation et exécution en local (Ubuntu / XAMPP)

1. **Démarrer Apache et MySQL** :
   ```bash
   sudo /opt/lampp/lampp start
   ```

2. **Importer la base de données** :
   * Ouvrir `http://localhost/phpmyadmin/`.
   * Créer la base de données et importer le fichier `bibliotheque/database/bibliotheque.sql`.

3. **Déployer et tester l'application** :
   * Copier le dossier `bibliotheque/` dans `/opt/lampp/htdocs/`.
   * Accéder à l'application via `http://localhost/bibliotheque/`.
