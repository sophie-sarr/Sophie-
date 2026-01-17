<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste catégories</title>
</head>
<body>
    <h1>Liste des catégories</h1>
    <table border="3">
        <thead>
            <tr>
                <th>ID</th>
                <th>LIBELLE</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Fonction de connexion
            require_once("traitement_cat.php");

             $conn = open();
             if($conn){
                $sql = "SELECT * FROM categorie";
                $stm = $conn->query($sql);
                $categories = $stm->fetchAll();
                foreach($categories as $e){
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($e['id']) ?></td>
                    <td><?php echo htmlspecialchars($e['libelle']) ?></td>
                
                    <td> 
                        <a href="modifier_cat.php?idcm=<?php echo $e['id']; ?>">Modifier</a>
                        <a href="traitement_cat.php?ids=<?php echo $e['id']; ?>">Supprimer</a>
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