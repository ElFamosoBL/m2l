<?php
session_start();

// Connexion BDD
$conn = new PDO("mysql:host=localhost:3306;dbname=afarrugia_apm2l31;charset=utf8", "root", "");

// Vérifier ID
if (!isset($_GET['id'])) {
    die("ID manquant");
}

$id = $_GET['id'];

// Suppression
$stmt = $conn->prepare("DELETE FROM utilisateur WHERE idUser = :id");
   $stmt->bindParam(":id", $id);
    $stmt->execute();

// Redirection vers la liste
 header("Location: ../../index.php?m2lMP=gererintervenant");
    exit();
?>