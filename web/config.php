<?php
// Values come from docker-compose (.env); defaults match the local dev stack.
define('DB_HOST', getenv('DB_HOST') ?: 'db');
define('DB_NAME', getenv('DB_NAME') ?: 'school');
define('DB_DSN', 'mysql:host=' . DB_HOST . ';port=3306;dbname=' . DB_NAME . ';charset=utf8mb4');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: 'root_password');

// Flask Configuration
define('FLASK_API_URL', getenv('FLASK_API_URL') ?: 'http://ai:5000/classify');
define('FLASK_TIMEOUT', 10);
define('FLASK_CONNECT_TIMEOUT', 2);

//  Error message configuration
define('ERROR_MESSAGES', [
    'flask_error' => 'Erreur de communication avec le service de classification.',
    'python_error' => 'Erreur lors de l\'exécution du script Python.',
    'db_error' => 'Erreur lors de la sauvegarde des données.',
    'auth_error' => 'Vous devez être connecté pour accéder à cette page.'
]);
