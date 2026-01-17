<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire catégorie</title>
</head>
<body>
    <h1>Formulaire Catégorie</h1>
    <form action="traitement_cat.php" method="POST">
        <label for="id">ID</label>
        <input type="number" name="id" required><br><br>

        <label for="libelle">Libelle</label>
        <input type="text" name="libelle" required><br><br>

        <button type="submit" name="ajout">Ajouter</button>
    </form>
    <p><a href="">Retour à la liste</a></p>
</body>
</html>