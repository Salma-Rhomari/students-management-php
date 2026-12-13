
// démarrer la session

//vérifier que l'utilisateur a le droit d'accéder à cette page

// s'il n'y a pas accès le rediriger vers la page de connexion

// s'il y a accès, afficher un formulaire avec 
/******************************
Récupérer la liste des étudiants 
Afficher sous une liste déroulante
envoyer les données sur delete_form.php
*******************************/
Compléter le formulaire d'insertion des étudiants 


<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") { header("Location: connexion.php"); exit; }
require "db.php";
$etudiants = $pdo->query("SELECT id, nom FROM etudiants")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier un étudiant</title></head>
<body>
<?php include "menu.php"; ?>
<h2>Sélection de l'étudiant</h2>
<form action="delete_html.php" method="POST">
    <label for="etudiant">Sélectionner un étudiant :</label><br>
    <select name="id" id="etudiant">
        <?php foreach ($etudiants as $e): ?>
            <option value="<?= $e["id"] ?>"><?= $e["nom"] ?></option>
        <?php endforeach; ?>
    </select><br><br>
    <button type="submit">Modifier</button>
</form>
</body>
</html>