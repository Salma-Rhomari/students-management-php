
// démarrer la session

//vérifier que l'utilisateur a le droit d'accéder à cette page

// s'il n'y a pas accès le rediriger vers la page de connexion

//si c'est le cas afficher le formulaire de Mise à jour

 //récupérer l'id de l'étudiant
 //rechercher dans la BDD l'étudiant 
 //Afficher ses données dans le formulaire pour Modification

// Le formulaire envoie sur update.php
Compléter le formulaire de mise à jour


<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") { header("Location: connexion.php"); exit; }
require "db.php";
$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id = ?");
$stmt->execute([$_POST["id"]]);
$e = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier un étudiant</title></head>
<body>
<?php include "menu.php"; ?>
<h2>Modification de l'étudiant <?= $e["nom"] ?></h2>
<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $e["id"] ?>">

    <label for="nom">Nom :</label><br>
    <input type="text" id="nom" name="nom" required value="<?= $e["nom"] ?>"><br><br>

    <label for="email">Email :</label><br>
    <input type="email" id="email" name="email" required value="<?= $e["email"] ?>"><br><br>

    <label for="niveau">Niveau :</label><br>
    <select name="niveau" id="niveau">
        <?php foreach (["1AP","2AP","3IIR","4IIR","5IIR"] as $n): ?>
            <option value="<?= $n ?>" <?= $e["niveau"] === $n ? "selected" : "" ?>><?= $n ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="note">Note :</label><br>
    <input type="number" step="0.01" id="note" name="note" value="<?= $e["note"] ?>"><br><br>

    <button type="submit">Enregistrer</button>
</form>
</body>
</html>