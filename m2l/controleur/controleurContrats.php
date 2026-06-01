<?php

// if (isset($_SESSION['login']) && $_SESSION['login'] && $_SESSION['statut'] == "salarie") {
    if (isset($_SESSION['identification'])) {
        $lesContrats = contratDAO::getContratsUtilisateur($_SESSION['identification']->getIdUser());
    
    } 
    if (isset($_SESSION['identification']) && $_SESSION['identification']->getStatut() == 'ResponsableRH') {
        $lesContrats = ContratDAO::getAllContrat();
    
    }
// }else {
//         $_SESSION['m2lMP'] = "accueil";
//         header("location: index.php");
//     }
require_once 'vue/vueContrat.php' ; 
//require_once 'vue/Contrat/vueModifierContrat.php' ;
?>
