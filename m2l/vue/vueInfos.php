<div class="conteneur">
	<header>
		<?php include 'haut.php' ;?>
	</header>
	<main>
		<div class='Infos'>
            <br>
            <br>
            <?php
                foreach($lesInfos as $Infos) {
                 echo "<h3>Id : " . $Infos['idUser'] . "</h3>";
                echo "<p>Nom : " .  $Infos['nom'] . "</p>";
                echo "<p>Prénom : " .  $Infos['prenom'] . "</p>";
                echo "<p>Login : " .  $Infos['loginUser'] . "</p>";
                echo "<p>Statut : " .  $Infos['statut'] . "</p>";
                }
               
            ?>
        </div>
	</main>
	<footer>
		<?php include 'bas.php' ;?>
	</footer>
</div>