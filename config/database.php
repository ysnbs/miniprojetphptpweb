<?php
// Configuration de la base de données
$host = "localhost";      // serveur MySQL
$db   = "gestion_etudiants";    // nom de la base
$user = "root";                 // ton identifiant MySQL
$pass = "Yassinebs1352005#";               // ton mot de passe MySQL
$charset = "utf8mb4";                    // charset recommandé

// Connexion PDO
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // activer les erreurs
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // fetch sous forme de tableau associatif
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // echo "Connexion réussie !"; // à décommenter pour tester
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>