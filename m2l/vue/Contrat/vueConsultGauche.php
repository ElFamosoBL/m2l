<nav class="sidenav">
<div class="contrat">
        <br></br>
    <h3 class="titreListe">Les Contrats</h3>
    
    <ul>



<?php foreach ($lesContrats as $contrat): ?>
    <div>
        <h3>ID Contrat :<?= htmlspecialchars($contrat['idContrat']) ?></h3>
        <p>Debut : <?= htmlspecialchars($contrat['dateDebut']) ?> </p>
		<p>Fin : <?= htmlspecialchars($contrat['dateFin']) ?> </p>
		<p>Type Contrat : <?= htmlspecialchars($contrat['typeContrat']) ?> </p>
		<p>Nb Heures : <?= htmlspecialchars($contrat['nbHeures']) ?> </p>
		

        <!-- Bouton modifier -->
		  <?php if ($_SESSION['identification']->getStatut() == 'ResponsableRH'): ?>
        <form action="vue/Contrat/vueModifierContrat.php" method="GET">
            <input type="hidden" name="id" value="<?= $contrat['idContrat'] ?>">
            <button type="submit">Modifier</button>
        </form>
		<form action="vue/Contrat/vueSupprimer.php" method="GET">
            <input type="hidden" name="id" value="<?= $contrat['idContrat'] ?>">
            <button type="submit">Supprimer</button>
        </form>
		 <?php endif; ?>
    </div>
<?php endforeach; ?>
	
    </ul>
	<?php if ($_SESSION['identification']->getStatut() == 'ResponsableRH'): ?>
		<form action="vue/Contrat/vueCreerContrat.php" method="GET">
            <button type="submit">Nouveau Contrat</button>
        </form>
	<?php endif; ?>
    
</nav>


