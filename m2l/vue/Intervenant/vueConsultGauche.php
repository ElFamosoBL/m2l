<br></br>
	
<nav class="sidenav">
<div class="intervenant">
        <br></br>
    <h3 class="titreListe">Les Intervenants</h3>
    
    <ul>



<?php foreach ($lesIntervenants as $intervenant): ?>
    <div>
        <h3>ID User :<?= htmlspecialchars($intervenant['idUser']) ?></h3>
        <p>Nom : <?= htmlspecialchars($intervenant['nom']) ?> </p>
		<p>Prenom : <?= htmlspecialchars($intervenant['prenom']) ?> </p>
		<p>Login : <?= htmlspecialchars($intervenant['loginUser']) ?> </p>
		<p>Statut : <?= htmlspecialchars($intervenant['statut']) ?> </p>
        <p>idFonc : <?= htmlspecialchars($intervenant['idFonct']) ?> </p>
		

        <!-- Bouton modifier -->
		  <?php if ($_SESSION['identification']->getStatut() == 'ResponsableRH'): ?>
        <form action="vue/Intervenant/vueMoifierInter.php" method="GET">
            <input type="hidden" name="id" value="<?= $intervenant['idUser'] ?>">
            <button type="submit">Modifier</button>
        </form>
		<form action="vue/Intervenant/vueSupprimerInter.php" method="GET">
            <input type="hidden" name="id" value="<?= $intervenant['idUser'] ?>">
            <button type="submit">Supprimer</button>
        </form>
		 <?php endif; ?>
    </div>
<?php endforeach; ?>
	
    </ul>
	<?php if ($_SESSION['identification']->getStatut() == 'ResponsableRH'): ?>
		<form action="vue/Intervenant/vueCreerInter.php" method="GET">
            <button type="submit">Nouvel Intervenant</button>
        </form>
	<?php endif; ?>
    
</nav>


