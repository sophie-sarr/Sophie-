<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste produits</title>
</head>
<body>
    <h1>Liste des produits</h1>
    <table border="3">
        <thead>
            <tr>
                <th>ID</th>
                <th>LIBELLE</th>
                <th>Prix</th>
                <th>Quantite</th>
                
            </tr>
        </thead>
        <tbody>
            <?php 
            // Fonction de connexion
            require_once("traitement_produit.php");

             $conn = open();
             if($conn){
                $sql = "SELECT * FROM produit";
                $stm = $conn->query($sql);
                $produits = $stm->fetchAll();
                foreach($produits as $e){
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($e['id']) ?></td>
                    <td><?php echo htmlspecialchars($e['libelle']) ?></td>
                    <td><?php echo htmlspecialchars($e['prix']) ?></td>
                    <td><?php echo htmlspecialchars($e['quantite']) ?></td>
                    
                    <td> 
                        <a href="modifier_produit.php?idm=<?php echo $e['id']; ?>">Modifier</a>
                        <a href="traitement_produit.php?ids=<?php echo $e['id']; ?>">Supprimer</a>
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