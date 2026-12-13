<?php
session_start();

require_once "db.php";

// Vérifier si le formulaire a été envoyé
if (isset($_POST['login']) && isset($_POST['pwd'])) {

    // Récupérer les données
    $login = $_POST['login'];
    $pwd = $_POST['pwd'];

    // Vérifier les informations dans la base de données
    $sql = "SELECT * FROM users WHERE email = ? AND pwd = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$login, $pwd]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        // Créer la session
        $_SESSION['id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['role'] = $user['role'];

        // Redirection vers l'accueil
        header("Location: index.php");
        exit();

    } else {
        $message = "Login ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Connexion</title>
</head>

<body>

    <form action="" method="POST">

        <label for="login">Login:</label><br>
        <input type="text" id="login" name="login" required>

        <br><br>

        <label for="pwd">Password:</label><br>
        <input type="password" id="pwd" name="pwd" required>

        <br><br>

        <button type="submit">Connexion</button>

    </form>

    <?php
    if (isset($message)) {
        echo $message;
    }
    ?>

</body>
</html>