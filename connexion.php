<?php
// ============================================================
//  Fichier : connexion.php
//  À placer dans le MÊME dossier que les autres fichiers PHP
//  Chemin complet : C:\wamp64\www\tp_medical\connexion.php
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');   // Par défaut sur WAMP
define('DB_PASS', '');       // Par défaut sur WAMP = vide
define('DB_NAME', 'medical');
define('DB_PORT', 3306);

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Affiche l'erreur exacte pour faciliter le diagnostic
    die('<div style="font-family:sans-serif;color:red;padding:20px">
            <strong>Erreur de connexion PDO :</strong><br>
            ' . htmlspecialchars($e->getMessage()) . '
         </div>');
}