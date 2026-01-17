<?php
    function open(){
        $pdo=null;
        try {
        $user = "root";
        $pass = "";
        $serveur = "localhost";
        $bd = "gestion_produits";
        $pdo = new PDO("mysql:host=$serveur;dbname=$bd;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); 
           
        return $pdo;
        } catch (\Throwable $th) {
            //throw $th;
        }
        return false;
    }
  

if(isset($_POST["ajout"])){
    $libelle = htmlspecialchars($_POST["libelle"]);
    $id = $_POST["id"];



    $conn = open();
    if($conn){
        $sql = "INSERT INTO categorie (id,libelle) VALUES (?,?)";
        $stm = $conn->prepare($sql);
        $stm->execute([$libelle,$id]);
        header("location:accueil_admin.php");
    }else{
        echo "erreur de connexion";
    }
}
if(isset($_GET["ids"])){
    $id=$_GET["ids"];
    $connect=open();
    if($connect){
$sql="DELETE FROM categorie WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$id]);
header("location: accueil_admin.php");
    }else{
        echo "Erreur avec la base";
    }
}
if(isset($_POST["modify"])){
 $id=$_POST["id"];
  $libelle= htmlspecialchars($_POST["libelle"]);
    
    
 
    $connect=open();
    if($connect){
$sql="UPDATE categorie set libelle=? WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$libelle,$id]);
header("location: accueil_admin.php");

    }else{
        echo "Erreur avec la base";
    }
}

?>