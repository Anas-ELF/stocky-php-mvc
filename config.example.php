<?php
// =========================================================================
// FICHIER DE CONFIGURATION D'EXEMPLE
// 1. Dupliquez ce fichier et renommez-le en "config.php"
// 2. Renseignez vos identifiants de base de données locaux ci-dessous
// =========================================================================

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'nom_de_la_base_de_donnees');
define('DB_USER', 'utilisateur_mysql');
define('DB_PASS', 'mot_de_passe_mysql');

// Paramètres de l'application
define('BASE_URL', 'http://localhost/stocky-php-mvc');
define('APP_PATH', __DIR__ . '/app');
define('TAX_RATE', 0.20); // Exemple: TVA à 20%s