<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste catégories</title>
</head>
<body>
    <h1>Liste des Admin</h1>
    <a href="form_utilisateur.php">Ajouter un admin</a> 
    <table border="3">
        <thead>
            <tr>
                <th>ID</th>
                <th>NomComplet</th>
                <th>Login</th>
                <th>Password</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Fonction de connexion
            function openConnexion(){
                $pdo=null;
                try{
                   $user = "root";
                   $pass = "";
                   $server = "localhost";
                   $bd = "gestion_produits";
                   $pdo = new PDO("mysql:host=$server;dbname=$bd;charset=utf8",$user, $pass);
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,
                    PDO::FETCH_ASSOC);
                     return $pdo;
                   
                   }catch  (\Throwable $th) {
                       echo "Erreur: " . htmlspecialchars($th->getMessage());
                       return false;
                   }
            }

             $conn = openConnexion();
             if($conn){
                $sql = "SELECT * FROM utilisateur";
                $stm = $conn->query($sql);
                $utilisateur = $stm->fetchAll();
                foreach($utilisateur as $e){
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($e['id']) ?></td>
                    <td><?php echo htmlspecialchars($e['nom']) ?></td>
                    <td><?php echo htmlspecialchars($e['login']) ?></td>
                    <td><?php echo htmlspecialchars($e['password']) ?></td>
                    <td><?php echo htmlspecialchars($e['role']) ?></td>
                    <td> 
                        <a href="modifierutilisateur.php?idm=<?php echo $e['id']; ?>">Modifier</a> | 
                        <a href="form_utilisateur.php">Supprimer</a>
                    </td>
                </tr>

            <?php
                }
            }else{
                echo "Erreur de connexion à la base de données";
            }
            ?>
        </tbody>
    </table>
</body>
</html>