<br></br>
	
<nav class="sidenav">
<div class="bulletin">
        <br></br>
    <h3 class="titreListe">Les Bulletins</h3>
    
    <ul>



<?php foreach ($lesBulletins as $bulletin): ?>
    <div>
        <h3>ID Bulletin :<?= htmlspecialchars($bulletin['idbulletin']) ?></h3>
        <p>Mois : <?= htmlspecialchars($bulletin['mois']) ?> </p>
		<p>Annee : <?= htmlspecialchars($bulletin['annee']) ?> </p>
		<p>PDF Contrat : <?= htmlspecialchars($bulletin['bulletinPDF']) ?> </p>
		<p>idContrat : <?= htmlspecialchars($bulletin['idContrat']) ?> </p>
		

        <!-- Bouton modifier -->
		  <?php if ($_SESSION['identification']->getStatut() == 'ResponsableRH'): ?>
        <form action="vue/bulletin/vueModifierBulletin.php" method="GET">
            <input type="hidden" name="id" value="<?= $bulletin['idbulletin'] ?>">
            <button type="submit">Modifier</button>
        </form>
		<form action="vue/bulletin/vueSupprimerBulletin.php" method="GET">
            <input type="hidden" name="id" value="<?= $bulletin['idbulletin'] ?>">
            <button type="submit">Supprimer</button>
        </form>
		 <?php endif; ?>
    </div>
<?php endforeach; ?>
	
    </ul>
	<?php if ($_SESSION['identification']->getStatut() == 'ResponsableRH'): ?>
		<form action="vue/bulletin/vueCreerBulletin.php" method="GET">
            <button type="submit">Nouveau Bulletin</button>
        </form>
	<?php endif; ?>
    
</nav>


