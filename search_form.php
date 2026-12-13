// démarrer la session

//vérifier que l'utilisateur a le droit d'accéder à cette page

// s'il n'y a pas accès le rediriger vers la page de connexion

Compléter le formulaire d'insertion des étudiants


<form action="search.php" method="POST">
    Nom : <input type="text" name="nom"><br><br>
    Email : <input type="text" name="email"><br><br>
    Niveau :
    <select name="niveau">
        <option value="">-- tous --</option>
        <?php foreach (["1AP","2AP","3IIR","4IIR","5IIR"] as $n): ?>
            <option value="<?= $n ?>"><?= $n ?></option>
        <?php endforeach; ?>
    </select><br><br>
    Note : <input type="number" step="0.01" name="note"><br><br>
    <button type="submit">Rechercher</button>
</form>