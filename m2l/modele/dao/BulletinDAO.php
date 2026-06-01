<?php

class BulletinDAO{
    public static function getBulletinsContrat($idContrat) {
    
        $requetePrepa = DBConnex::getInstance()->prepare("select * from bulletin where idContrat = :idContrat" );
        $requetePrepa->bindParam( ":idContrat", $idContrat);
        $requetePrepa->execute();
        $resultat = $requetePrepa->fetchAll(PDO::FETCH_ASSOC); 
        return $resultat;
    }
    public static function getAllBulletin() {
    
        $requetePrepa = DBConnex::getInstance()->prepare("select * from bulletin" );
        $requetePrepa->execute();
        $resultat = $requetePrepa->fetchAll(PDO::FETCH_ASSOC); 
        return $resultat;
    }
}

?>