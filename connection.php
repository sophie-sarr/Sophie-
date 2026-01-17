<?php
    function openConnexion(){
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
if(isset($_POST["enregistrer"])){
    $nom = htmlspecialchars($_POST["nom"]);
    $login = htmlspecialchars($_POST["login"]);
    $pass = htmlspecialchars($_POST["pass"]);
    $role = htmlspecialchars($_POST["role"]);

    $conn = openConnexion();
    if($conn){
        $sql = "INSERT INTO utilisateur (nom,login,password,role) VALUES (?,?,?,?)";
        $stm = $conn->prepare($sql);
        $stm->execute([$nom,$login,$pass,$role]);
        header("location: accueil_admin.php");
    }else{
        echo "erreur de connexion";
    }
}
if(isset($_GET["ids"])){
    $id = $_GET["ids"];
    $conn = openConnexion();
    if($conn){
        $sql = "DELETE FROM utilisateur WHERE id=?";
        $stm = $conn->prepare($sql);
        $stm->execute([$id]);
        header("location: accueil_admin.php");
    }else{
        echo "erreur de connexion";
    }
}
if(isset($_POST["modify"])){
    $id = $_POST["id"];
    $nom = htmlspecialchars($_POST["nom"]);
    $login = htmlspecialchars($_POST["login"]);
    $pass = htmlspecialchars($_POST["pass"]);
    $role = htmlspecialchars($_POST["role"]);

    $conn = openConnexion();
    if($conn){
        $sql = "UPDATE utilisateur SET nom=?, login=?, password=?, role=? WHERE id=?";
        $stm = $conn->prepare($sql);
        $stm->execute([$nom,$login,$pass,$role,$id]);
        header("location: accueil_admin.php");
    }else{
        echo "erreur de connexion";
    }
}
?>
?>