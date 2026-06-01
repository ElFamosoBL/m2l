<div class="contrat">
        <br></br>
    <h3 class="titreListe">Modification du Bulletin</h3>
    
    <ul>


<?php
session_start();



// Vérifier que l'id existe
if (!isset($_GET['id'])) {
    die("ID manquant");
}

$id = $_GET['id'];

// Connexion BDD
$conn = new PDO("mysql:host=localhost:3306;dbname=afarrugia_apm2l31;charset=utf8", "root", "");

// Requête pour récupérer le bulletin
$stmt = $conn->prepare("SELECT * FROM bulletin where idbulletin = :id");
$stmt->bindParam(":id", $id);
$stmt->execute();

$leBulletin = $stmt->fetch();


 

// Vérification
if (!$leBulletin) {
    die("Bulletin introuvable");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mois = $_POST["mois"];
    $annee = $_POST["annee"];
    $pdf = $_POST["pdf"];
    $idContrat = $_POST['idContrat'];
    $stmt = $conn->prepare("UPDATE bulletin SET mois = :mois, annee = :annee, bulletinPDF = :pdf, idContrat = :idContrat WHERE idbulletin = :id");
    $stmt->bindParam(":mois", $mois);
    $stmt->bindParam(":annee", $annee);
    $stmt->bindParam(":pdf", $pdf);
    $stmt->bindParam(":idContrat", $idContrat);
    $stmt->bindParam(":id", $id);
    $stmt->execute();

    // ✅ Redirection vers la page précédente
    header("Location: ../../index.php?m2lMP=gererbulletins");
    exit();
}

?>
  
        <h3>ID Bulletin :<?= htmlspecialchars($leBulletin['idbulletin']) ?></h3>
        <p>Mois : <?= htmlspecialchars($leBulletin['mois']) ?> </p>
		<p>Annee : <?= htmlspecialchars($leBulletin['annee']) ?> </p>
		<p>PDF Contrat : <?= htmlspecialchars($leBulletin['bulletinPDF']) ?> </p>
		<p>idContrat : <?= htmlspecialchars($leBulletin['idContrat']) ?> </p>




        

<form method="POST">
    <input type="hidden" name="id" value="<?= htmlspecialchars($leBulletin['idbulletin']) ?>">
    <input type="number" name="mois" value="<?= htmlspecialchars($leBulletin['mois']) ?>">
    <input type="number" name="annee" value="<?= htmlspecialchars($leBulletin['annee']) ?>">
    <input type="text" name="pdf" value="<?= htmlspecialchars($leBulletin['bulletinPDF']) ?>">
    <input type="number" name="idContrat" value="<?= htmlspecialchars($leBulletin['idContrat']) ?>">
    
    

    <button type="submit">Enregistrer</button>
</form>



	