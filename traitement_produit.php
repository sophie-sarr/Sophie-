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
    $prix= $_POST["prix"];
    $quantite =$_POST["quantite"];



    $conn = open();
    if($conn){
        $sql = "INSERT INTO produit (libelle,prix,quantite) VALUES (?,?,?)";
        $stm = $conn->prepare($sql);
        $stm->execute([$libelle,$prix,$quantite]);
        header("location: accueil_admin.php");
    }else{
        echo "erreur de connexion";
    }
}
if(isset($_GET["ids"])){
    $id=$_GET["ids"];
    $connect=open();
    if($connect){
$sql="DELETE FROM produit WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$id]);
header("location: accueil_admin.php");
    }else{
        echo "Erreur avec la base";
    }
}
if(isset($_POST["modifier"])){
 $id=$_POST["id"];
  $libelle= htmlspecialchars($_POST["libelle"]);
    $prix= $_POST["prix"];
    $quantite =$_POST["quantite"];
    $categorie_id = $_POST["categorie_id"];
    $utilisateur_id = $_POST["utilisateur_id"];
    
 
    $connect=open();
    if($connect){
$sql="UPDATE produit set libelle=?,prix=?,quantite=?,categorie_id=?,utilisateur_id=? WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$libelle,$prix,$quantite,$categorie_id,$utilisateur_id,$id]);
header("location: accueil_admin.php");

    }else{
        echo "Erreur avec la base";
    }
}

?>