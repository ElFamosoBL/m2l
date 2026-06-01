<div class="intervenant">
        <br></br>
    <h3 class="titreListe">Creation d'un intevenant</h3>
    
    <ul>


<?php
session_start();







// Connexion BDD
$conn = new PDO("mysql:host=localhost:3306;dbname=afarrugia_apm2l31;charset=utf8", "root", "");


// Requête pour récupérer le dernier idUser
$stmt = $conn->prepare("SELECT count(*) AS id FROM utilisateur");
$stmt->execute();
$res = $stmt->fetch();
$last_id = $res['id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$id = $last_id + 1;
$nom = $_POST["nom"];
$prenom = $_POST["prenom"];
$loginUser = $_POST["loginUser"];
$mdp = $_POST["mdp"];
$statut = $_POST["statut"];
$idFonct = $_POST["idFonct"];



if (empty($nom) || empty($prenom) || empty($loginUser) || empty($mdp) || empty($statut) || empty($idFonct)) {
    die("Impossible de créer, il y a au moins 1 champ de vide");
}

 $stmt = $conn->prepare("INSERT INTO utilisateur (idUser, nom, prenom, loginUser, mdp, statut, idFonct) VALUES (:idUser ,:nom, :prenom, :loginUser, :mdp, :statut, :idFonct)");
 $stmt->bindParam("idUser", $id);   
 $stmt->bindParam("nom", $nom);
    $stmt->bindParam("prenom", $prenom);
    $stmt->bindParam("loginUser", $loginUser);
    $stmt->bindParam("mdp", $mdp);
    $stmt->bindParam("statut", $statut);
    $stmt->bindParam("idFonct", $idFonct);
    $stmt->execute();

     header("Location: ../../index.php?m2lMP=gererintervenant");
    exit();

}
?>

<form method="POST">
    
    <input type="text" name="nom" required>
    <input type="text" name="prenom" required>
    <input type="text" name="loginUser" required>
    <input type="text" name="mdp" required>
    <input type="text" name="statut" required>
    <input type="text" name="idFonct" required>
    

    <button type="submit">Enregistrer</button>
</form>



	