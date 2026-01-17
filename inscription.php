<?php
session_start();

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
        
    }
     return false;

}
if (isset($_POST['role']) && !empty($_POST['role'])) {  
    $role = $_POST['role'];
    if ($role == 'admin' || $role == 'ADMIN') {
       header("Location: accueil_admin.php");

} else {header("Location: accueil_util.php");

}
        
}
if(isset($_POST['enregistrer'])) {
         $id =  $_POST['id'];
        $nom = htmlspecialchars ($_POST['nom']);
        $login = htmlspecialchars ($_POST['login']);
        $password = htmlspecialchars($_POST['pass']);
        $role = htmlspecialchars($_POST['role']);
 $pass = password_hash($password, PASSWORD_DEFAULT); //pour que le mdp s'affiche pqs
        
        $conn = openConnexion();

        if($conn) {
            //echo " connection ";
            $sql = "INSERT INTO utilisateur(id,nom,login,password,role) values(?,?,?,?,?)";
            $stm = $conn->prepare($sql);
            $stm->execute([$id, $nom, $login, $pass, $role]);
            header("location: stock_donne.php");
        } else {
            echo "erreur de connexion a la base de donnee";
        }
}

