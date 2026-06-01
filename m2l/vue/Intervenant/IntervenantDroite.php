<div class="articles">
        <?php
        if(!isset($_GET['intervenant']) && isset($tableau)){
            echo "<div class=\"article\"><br><h1 class=\"titre\">Détails de l'intervenant:</h1>";
            echo $tableau->afficherFormulaire();
            echo "</div><br>";
        }

        if(isset($leMenuInscrits)){
            echo "<div class=\"article\"><br><h1 class=\"titre\">Intervenants inscrits:</h1>";
            echo $leMenuInscrits;

            echo "</div><br>";
        } elseif(isset($aucunInscrit)) {

            echo "<div class=\"article\"><br><h1 class=\"titre\">Intervenants inscrits:</h1>";
            echo $aucunInscrit;
            echo "</div><br>";
        } elseif(isset($tableauIntervenantsIntro) && isset($tableauxIntervenants)){

            echo "<div class=\"article\"><br><h1 class=\"titre\">Intervenants inscrits (Inscriptions fermées):</h1>";
            if(isset($erreurEffectif)){
                echo $erreurEffectif;
            }
            echo $tableauIntervenantsIntro->afficherFormulaire();
            foreach($tableauxIntervenants as $unFormulaire){
                $unFormulaire->afficherFormulaire();
            }
            echo "</div><br>";
        }


        ?>

    <?php
        if(isset($_GET['intervenant']) && isset($leMenuFormationsIntervenant)){

            echo "<div class=\"article\"><br><h1 class=\"titre\">Inscrit au(x) formation(s):</h1>";
            echo $leMenuFormationsIntervenant;

            echo "</div><br>";
        }

    ?>
</div>

</div>
