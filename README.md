# Stocky - Application de Gestion de Stock (MVC PHP)

Ce projet est une application web de gestion de stock, de commandes et de caisse (POS). Il a été développé en PHP natif (sans framework) en respectant l'architecture **MVC (Modèle-Vue-Contrôleur)**.

## 🛡️ Fonctionnalités de Sécurité (Secure by Design)
En tant qu'étudiant en Cybersécurité, une attention particulière a été portée sur la sécurisation de l'application :

- **Prévention des Injections SQL** : Utilisation systématique de requêtes préparées (`PDO`).
- **Sécurisation des mots de passe** : Hachage fort utilisant l'algorithme BCRYPT (avec sel intégré).
- **Protection des Sessions (Session Fixation)** : Régénération stricte des identifiants de session lors des élévations de privilèges (connexion/inscription).
- **Contrôle d'accès et Anti-Privilege Escalation** : Système de rôles (Admin, Vendor, Supplier, Client) sécurisé par des listes blanches (Whitelisting).
- **Prévention des fuites d'informations (Information Disclosure)** : Masquage des erreurs techniques (ex: `PDOException`) côté utilisateur.
- **Concurrence (Race Conditions)** : Utilisation de verrous optimistes lors de la mise à jour des stocks pour prévenir les ventes à découvert.

## ⚙️ Installation

1. Cloner le dépôt sur votre machine locale.
2. Importer les scripts SQL situés dans le dossier `database/` dans votre base de données MySQL.
3. Dupliquer le fichier de configuration (ex: `config.example.php` en `config.php`) et y insérer vos identifiants de base de données locaux.
4. Lancer un serveur web local (Apache, Nginx, ou serveur interne PHP) pointant sur le dossier du projet.

## 🚀 Technologies utilisées
* **Backend** : PHP 8+
* **Base de données** : MySQL / MariaDB
* **Frontend** : HTML5, CSS3, JavaScript (Vanilla)
* **Architecture** : MVC