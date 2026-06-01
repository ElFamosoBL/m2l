<?php


if (isset($_SESSION['identification']) && $_SESSION['identification']->getStatut() == 'ResponsableRH') {
        $lesIntervenants = UtilisateurDAO::getToutIntervenant();
    
    }


require_once 'vue/vueIntervenant.php'
?>