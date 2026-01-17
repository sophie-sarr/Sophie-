<?php
require_once("traitement_cat.php");
$categorie=null;
if(isset($_GET['idcm'])) {
    $id = $_GET['idcm'];
    $conn = open();
    if($conn){
            $sql = "SELECT* FROM categorie WHERE id=?";
            $stm = $conn->prepare($sql);
            $stm->execute([$id]);
            $categorie = $stm->fetch();
    }
}
?>
<form action="traitement_cat.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $categorie['id'];?>" require> <br><br>
       <label for="">LABELLE:</label>
        <input type="text" name="libelle" value="<?php echo $categorie['libelle'];?>" required><br><br>
        <button name="modify" type="submit">Modifier</button>
</form>