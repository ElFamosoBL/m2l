<div class="contrat">
        <br></br>
    <h3 class="titreListe">Creation du contrat</h3>
    
    <ul>


<?php
session_start();







// Connexion BDD
$conn = new PDO("mysql:host=localhost:3306;dbname=afarrugia_apm2l31;charset=utf8", "root", "");


// Requête pour récupérer le dernier idUser
$stmt = $conn->prepare("SELECT count(*) AS id FROM contrat");
$stmt->execute();
$res = $stmt->fetch();
$last_id = $res['id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$id = $last_id + 1;
$dateD = $_POST["dateD"];
$dateF = $_POST["dateF"];
$typeC = $_POST["typeC"];
$heures = $_POST["heures"];
$idUser = $_POST["idUser"];

if (empty($dateD) || empty($typeC) || empty($heures) || empty($idUser)) {
    die("Impossible de créer, il y a au moins 1 champ de vide");
}

 $stmt = $conn->prepare("INSERT INTO contrat (idContrat,dateDebut, dateFin, typeContrat, nbHeures, iduser) VALUES (:id ,:dateD, :dateF, :typeC, :heures, :idUser)");
 $stmt->bindParam("id", $id);   
 $stmt->bindParam("dateD", $dateD);
    $stmt->bindParam("dateF", $dateF);
    $stmt->bindParam("typeC", $typeC);
    $stmt->bindParam("heures", $heures);
    $stmt->bindParam("idUser", $idUser);
    $stmt->execute();

     header("Location: ../../index.php?m2lMP=gerercontrats");
    exit();

}
?>

<form method="POST">
    
    <input type="date" name="dateD" required>
    <input type="date" name="dateF">
    <input type="text" name="typeC" required>
    <input type="number" name="heures" required>
    <input type="number" name="idUser" required>
    

    <button type="submit">Enregistrer</button>
</form>



	