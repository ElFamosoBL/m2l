<div class="contrat">
    <br>
    <h3 class="titreListe">Modification de l'intervenant</h3>

<?php
session_start();

// Connexion BDD
$conn = new PDO("mysql:host=localhost:3306;dbname=afarrugia_apm2l31;charset=utf8", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Vérifier que l'id existe
if (!isset($_GET['id']) && !isset($_POST['id'])) {
    die("ID manquant");
}

// Récupération de l'id (GET au début, POST après submit)
$id = isset($_POST['id']) ? $_POST['id'] : $_GET['id'];

// 🔄 SI FORMULAIRE ENVOYÉ → UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $loginUser = $_POST["loginUser"];
    $mdp = $_POST["mdp"];
    $statut = $_POST["statut"];
    $idFonct = $_POST["idFonct"];

    // Vérification simple
    if (empty($nom) || empty($prenom) || empty($loginUser) || empty($mdp) || empty($statut) || empty($idFonct)) {
        die("Tous les champs doivent être remplis");
    }

    $stmt = $conn->prepare("
        UPDATE utilisateur 
        SET nom = :nom, prenom = :prenom, loginUser = :loginUser, mdp = :mdp, statut = :statut, idFonct = :idFonct 
        WHERE idUser = :id
    ");

    $stmt->bindParam(":nom", $nom);
    $stmt->bindParam(":prenom", $prenom);
    $stmt->bindParam(":loginUser", $loginUser);
    $stmt->bindParam(":mdp", $mdp);
    $stmt->bindParam(":statut", $statut);
    $stmt->bindParam(":idFonct", $idFonct);
    $stmt->bindParam(":id", $id);

    $stmt->execute();

    // Redirection
    header("Location: ../../index.php?m2lMP=gererintervenant");
    exit();
}

// 🔍 SINON → AFFICHAGE DES DONNÉES
$stmt = $conn->prepare("SELECT * FROM utilisateur WHERE idUser = :id");
$stmt->bindParam(":id", $id);
$stmt->execute();

$unIntervenant = $stmt->fetch();

if (!$unIntervenant) {
    die("Intervenant introuvable");
}
?>

    <!-- Affichage actuel -->
    <h3>Nom : <?= htmlspecialchars($unIntervenant['nom']) ?></h3>
    <p>Prénom : <?= htmlspecialchars($unIntervenant['prenom']) ?></p>
    <p>Login : <?= htmlspecialchars($unIntervenant['loginUser']) ?></p>
    <p>Mot de passe : <?= htmlspecialchars($unIntervenant['mdp']) ?></p>
    <p>Statut : <?= htmlspecialchars($unIntervenant['statut']) ?></p>
    <p>idFonct : <?= htmlspecialchars($unIntervenant['idFonct']) ?></p>

    <br>

    <!-- Formulaire -->
    <form method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($unIntervenant['idUser']) ?>">

        <input type="text" name="nom" value="<?= htmlspecialchars($unIntervenant['nom']) ?>" required>
        <input type="text" name="prenom" value="<?= htmlspecialchars($unIntervenant['prenom']) ?>" required>
        <input type="text" name="loginUser" value="<?= htmlspecialchars($unIntervenant['loginUser']) ?>" required>
        <input type="text" name="mdp" value="<?= htmlspecialchars($unIntervenant['mdp']) ?>" required>
        <input type="text" name="statut" value="<?= htmlspecialchars($unIntervenant['statut']) ?>" required>
        <input type="number" name="idFonct" value="<?= htmlspecialchars($unIntervenant['idFonct']) ?>" required>

        <button type="submit">Enregistrer</button>
    </form>

</div>