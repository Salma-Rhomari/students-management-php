<?php

// démarrer la session
session_start();

// vérifier que l'utilisateur a le droit d'accéder à cette page
if (!isset($_SESSION['id'])) {

    // s'il n'a pas accès le rediriger vers la page de connexion
    header("Location: connexion.php");
    exit();
}

// Connexion à la base de données
require_once "db.php";

// Récupérer les données du formulaire
$nom = $_POST['nom'];
$email = $_POST['email'];
$niveau = $_POST['niveau'];
$note = $_POST['note'];

// Préparer la requête SQL
$sql = "INSERT INTO etudiants (nom, email, niveau, note)
        VALUES (:nom, :email, :niveau, :note)";

// Préparer et exécuter la requête
$stmt = $pdo->prepare($sql);

$stmt->execute([
    'nom' => $nom,
    'email' => $email,
    'niveau' => $niveau,
    'note' => ($note === '') ? null : $note
]);

// Rediriger vers la page d'accueil
header("Location: index.php");
exit();

?>