<?php

// démarrer la session
session_start();

// vérifier que l'utilisateur a le droit d'accéder à cette page
if (!isset($_SESSION['id'])) {

    // rediriger vers la page de connexion
    header("Location: connexion.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un étudiant</title>
</head>

<body>

    <?php include "menu.php"; ?>

    <h2>Inscription d'un étudiant</h2>

    <form action="insert.php" method="POST">

        <label for="nom">Nom :</label><br>
        <input type="text" id="nom" name="nom" required>

        <br><br>

        <label for="email">Email :</label><br>
        <input type="email" id="email" name="email" required>

        <br><br>

        <label for="niveau">Niveau :</label><br>

        <select id="niveau" name="niveau" required>
            <option value="1AP">1AP</option>
            <option value="2AP">2AP</option>
            <option value="3IIR">3IIR</option>
            <option value="4IIR">4IIR</option>
            <option value="5IIR">5IIR</option>
        </select>

        <br><br>

        <label for="note">Note :</label><br>
        <input type="number" id="note" name="note" min="0" max="20" step="0.01">

        <br><br>

        <button type="submit">Enregistrer</button>

    </form>

</body>
</html>