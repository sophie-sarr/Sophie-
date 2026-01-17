<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire utilisateur</title>
    <link rel="stylesheet" href="form_utilisateur.css">
</head>
<body>
    <form class="form-user" action="connection.php" method="POST">
        <label for="">ID</label>
        <input type="number" name="id"><br><br>
        <label for="">NomComplet</label>
        <input type="text" name="nom"><br><br>
        <label for="">Login</label>
        <input type="email" name="login"><br><br>
        <label for="">Password</label>
        <input type="password" name="pass"><br><br>
        <label for="">Role</label>
        <input type="text" name="role"><br><br>
        <button type="submit" name="enregistrer">Enregistrer</button>
    </form>
</body>
</html>