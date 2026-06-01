<?php

class contratDAO{
    public static  function getContratsUtilisateur($idUser) {
    
        $requetePrepa = DBConnex::getInstance()->prepare("select * from contrat where idUser = :idUser" );
        $requetePrepa->bindParam( ":idUser", $idUser);
        $requetePrepa->execute();
        $resultat = $requetePrepa->fetchAll(PDO::FETCH_ASSOC); 
        return $resultat;
    }

     public static  function getAllContrat() {
    
        $requetePrepa = DBConnex::getInstance()->prepare("select * from contrat ");
        $requetePrepa->execute();
        $resultat = $requetePrepa->fetchAll(PDO::FETCH_ASSOC); 
        return $resultat;
    }
}

