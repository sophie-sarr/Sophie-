<?php
require_once("traitement_produit.php");
$produit=null;
if(isset($_GET['idm'])) {
    $id = $_GET['idm'];
    $conn = open();
    if($conn){
            $sql = "SELECT* FROM produit WHERE id=?";
            $stm = $conn->prepare($sql);
            $stm->execute([$id]);
            $produit = $stm->fetch();
    }
}
?>
<form action="traitement_produit.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $produit['id'];?>" required> <br><br>
       <label for="">LIBELLE</label>
        <input type="text" name="libelle" value="<?php echo $produit['libelle'];?>" required><br><br>
        <label for="">PRIX</label>
        <input type="number" name="prix" value="<?php echo $produit['prix'];?>" required><br><br>
        <label for="">QUANTITE</label>
        <input type="number" name="quantite" value="<?php echo $produit['quantite'];?>" required><br><br>
        <button name="modifier" type="submit">Modifier</button>

</form>