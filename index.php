<?php

// Démarrer la session
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id'])) {

    // Rediriger vers la page de connexion
    header("Location: connexion.php");
    exit();
}

// Connexion à la base de données
require_once "db.php";

// Récupérer la liste des étudiants
$sql = "SELECT * FROM etudiants";

$stmt = $pdo->query($sql);

$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
</head>

<body>

    <?php include "menu.php"; ?>

    <h2>Liste des étudiants</h2>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Niveau</th>
            <th>Note</th>
        </tr>

        <?php foreach ($etudiants as $etudiant) { ?>

            <tr>
                <td><?php echo $etudiant['id']; ?></td>
                <td><?php echo htmlspecialchars($etudiant['nom']); ?></td>
                <td><?php echo htmlspecialchars($etudiant['email']); ?></td>
                <td><?php echo htmlspecialchars($etudiant['niveau']); ?></td>
                <td><?php echo $etudiant['note']; ?></td>
            </tr>

        <?php } ?>

    </table>

</body>
</html>