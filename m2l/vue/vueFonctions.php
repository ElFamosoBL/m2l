<html>
<div class="conteneur">
	<header>
		<?php include 'haut.php' ;?>
	</header>
	<main>
		<div class="">
			<div class="Fonction">
			<br>
			<br>
			<?php
			// parcourir un tableau d'objet
					foreach ($lesFonctions as $Fonction) {
						echo "<h3>ID Bulletin : " . $Fonction['idFonction'] . "</h3>";
						echo "<p>Mois : " . $Fonction['unLibelle'] . "</p>";
						


						echo "<br>";
					}

					echo "<br>";
				
			?>
		</div>	
	</main>
	<footer>
		<?php include 'bas.php' ;?>
	</footer>
</div>
</html>