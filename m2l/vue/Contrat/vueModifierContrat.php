<div class="contrat">
        <br></br>
    <h3 class="titreListe">Modification du contrat</h3>
    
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

// Requête pour récupérer le contrat
$stmt = $conn->prepare("SELECT * FROM contrat where idContrat = :id");
$stmt->bindParam(":id", $id);
$stmt->execute();

$leContrat = $stmt->fetch();


 

// Vérification
if (!$leContrat) {
    die("Contrat introuvable");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nbHeures = $_POST["heures"];
    echo $nbHeures;
    $stmt = $conn->prepare("UPDATE contrat SET nbHeures = :nbHeures WHERE idContrat = :id");
    $stmt->bindParam(":nbHeures", $nbHeures);
    $stmt->bindParam(":id", $id);
    $stmt->execute();

    // ✅ Redirection vers la page précédente
    header("Location: ../../index.php?m2lMP=gerercontrats");
    exit();
}

?>
  
        <h3>ID Contrat :<?= htmlspecialchars($leContrat['idContrat']) ?></h3>
        <p>Debut : <?= htmlspecialchars($leContrat['dateDebut']) ?> </p>
		<p>Fin : <?= htmlspecialchars($leContrat['dateFin']) ?> </p>
		<p>Type Contrat : <?= htmlspecialchars($leContrat['typeContrat']) ?> </p>
		<p>Nb Heures : <?= htmlspecialchars($leContrat['nbHeures']) ?> </p>




        

<form method="POST">
    <input type="hidden" name="id" value="<?= htmlspecialchars($leContrat['idContrat']) ?>">
    <input type="date" name="dateD" value="<?= htmlspecialchars($leContrat['dateDebut']) ?>">
    <input type="date" name="dateF" value="<?= htmlspecialchars($leContrat['dateFin']) ?>">
    <input type="text" name="type" value="<?= htmlspecialchars($leContrat['typeContrat']) ?>">
    <input type="number" name="heures" value="<?= htmlspecialchars($leContrat['nbHeures']) ?>">
    
    

    <button type="submit">Enregistrer</button>
</form>



	