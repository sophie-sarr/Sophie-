<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire produit</title>
</head>
<body>
    <h1>Formulaire produit</h1>
    <form action="traitement_produit.php" method="POST">
        <label for="id">ID</label>
        <input type="number" name="id" required><br><br>

        <label for="libelle">Libelle</label>
        <input type="text" name="libelle" required><br><br>

        <label for="prix">Prix</label>
        <input type="number" name="prix" required><br><br>

        <label for="quantite">Quantite</label>
        <input type="number" name="quantite" required><br><br>

        <label for="">Quategorie_id</label>
        <input type="number" name="categorie_id" required><br><br>

        <label for="">utilisateur_id</label>
        <input type="number" name="utilisateur_id" required><br><br>

        <button type="submit" name="ajout">Enregistrer</button>
    </form>
    <p><a href="stock_donne.php">Retour</a></p>
</body>
</html>