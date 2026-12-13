<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") { header("Location: connexion.php"); exit; }
require "db.php";
$note = $_POST["note"] === "" ? null : $_POST["note"];
$stmt = $pdo->prepare("UPDATE etudiants SET nom=?, email=?, niveau=?, note=? WHERE id=?");
$stmt->execute([$_POST["nom"], $_POST["email"], $_POST["niveau"], $note, $_POST["id"]]);
header("Location: index.php"); exit;