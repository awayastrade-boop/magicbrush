<?php
// config/config.php

// Constantes de base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'magic_brush');
define('DB_USER', 'root'); // À changer en prod
define('DB_PASS', '');     // À changer en prod

// Paramètres du site
define('SITE_URL', 'http://localhost/magic_brush'); // À changer selon l'environnement
define('SITE_NAME', 'Magic Brush');

// Configuration Stripe (Test keys)
define('STRIPE_PUBLIC_KEY', 'pk_test_VOTRE_CLE_PUBLIQUE');
define('STRIPE_SECRET_KEY', 'sk_test_VOTRE_CLE_SECRETE');

// Activer l'affichage des erreurs en mode développement
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
