<?php
// if (isset($_SESSION['login']) && $_SESSION['login'] && $_SESSION['statut'] == "salarie" || "Benevole" || "ResponsableRH" || "ResponsableForm" || "Secretaire" ) {
    if (isset($_SESSION['identification'])) {
    $lesInfos = UtilisateurDAO::getUser($_SESSION['identification']->getIdUser());

}else{

}
require_once 'vue/vueInfos.php'
?>