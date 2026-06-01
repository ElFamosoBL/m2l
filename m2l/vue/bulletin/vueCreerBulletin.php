<div class="contrat">
        <br></br>
    <h3 class="titreListe">Creation d'un bulletin</h3>
    
    <ul>


<?php
session_start();







// Connexion BDD
$conn = new PDO("mysql:host=localhost:3306;dbname=afarrugia_apm2l31;charset=utf8", "root", "");


// Requête pour récupérer le dernier idContrat
$stmt = $conn->prepare("SELECT count(*) AS id FROM bulletin");
$stmt->execute();
$res = $stmt->fetch();
$last_id = $res['id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$id = $last_id + 1;
$mois = $_POST["mois"];
$annee = $_POST["annee"];
$pdf = $_POST["pdf"];
$idContrat = $_POST["idContrat"];


if (empty($mois) || empty($annee) || empty($pdf) || empty($idContrat)) {
    die("Impossible de créer, il y a au moins 1 champ de vide");
}

 $stmt = $conn->prepare("INSERT INTO bulletin (idBulletin, mois, annee, bulletinPDF, idContrat) VALUES (:id ,:mois, :annee, :pdf, :idContrat)");
 $stmt->bindParam("id", $id);   
 $stmt->bindParam("mois", $mois);
    $stmt->bindParam("annee", $annee);
    $stmt->bindParam("pdf", $pdf);
    $stmt->bindParam("idContrat", $idContrat);
    $stmt->execute();

     header("Location: ../../index.php?m2lMP=gererbulletins");
    exit();

}
?>

<form method="POST">
    
    <input type="number" name="mois" required>
    <input type="number" name="annee">
    <input type="text" name="pdf" required>
    <input type="number" name="idContrat" required>
    

    <button type="submit">Enregistrer</button>
</form>



	