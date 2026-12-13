//vérifier le droit d'accès à la page

//Récupérer les données du formulaire

//Générer la requête pour faire la recherche




// Afficher les données




<?php
session_start();
if (!isset($_SESSION["role"])) { header("Location: connexion.php"); exit; }
require "db.php";

$sql = "SELECT * FROM etudiants WHERE 1=1";
$p = [];
if (!empty($_POST["nom"]))    { $sql .= " AND nom LIKE ?";   $p[] = "%".$_POST["nom"]."%"; }
if (!empty($_POST["email"]))  { $sql .= " AND email LIKE ?"; $p[] = "%".$_POST["email"]."%"; }
if (!empty($_POST["niveau"])) { $sql .= " AND niveau = ?";   $p[] = $_POST["niveau"]; }
if ($_POST["note"] !== "")    { $sql .= " AND note = ?";     $p[] = $_POST["note"]; }

$stmt = $pdo->prepare($sql);
$stmt->execute($p);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Recherche</title></head>
<body>
<?php include "menu.php"; ?>
<h2>Recherche des étudiants : <?= count($rows) ?> résultat(s)</h2>
<?php foreach ($rows as $e): ?>
    <p><?= $e["nom"] ?> | <?= $e["email"] ?> | <?= $e["niveau"] ?> | <?= $e["note"] ?></p>
<?php endforeach; ?>
</body>
</html>