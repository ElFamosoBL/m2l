<?php
class UtilisateurDAO{

    /**
     * Méthode qui retourne un objet utilsateur grace à son login et son mdp.
     * @param login
     * @param mdp
     * @return Utilisateur
     */
    public static function verification($loginUser, $mdp){

        $requetePrepa = DBConnex::getInstance()->prepare("select * from Utilisateur where loginUser=:loginUser and mdp=:mdp " );
        $requetePrepa->bindParam(":loginUser", $loginUser);
        $requetePrepa->bindParam(":mdp", $mdp);
        $requetePrepa->execute();

        $res = $requetePrepa->fetch();

        if ($res != null) {
            return new Utilisateur($res['idUser'], $res['nom'], $res['prenom'], $res['login'], $res['mdp'], $res['statut'], $res['idFonct'], $res['idLigue'], $res['idClub']);
        }

    }


    public static  function fonctionUser($login) {
    
        $requetePrepa = DBConnex::getInstance()->prepare("select idFonc from Utilisateur where login=:login" );
        $requetePrepa->bindParam( ":login", $login);
        $requetePrepa->execute();
        $requetePrepa->fetch(PDO::FETCH_ASSOC); 
        return $requetePrepa;
    }


    public static function getUser($idUser) {
        $requetePrepa = DBConnex::getInstance()->prepare("select * from utilisateur where iduser=:idUser ");
        $requetePrepa->bindParam( ":idUser", $idUser);
        $requetePrepa->execute();
        $resultat = $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
        return $resultat;
    }


    public static function getToutIntervenant(){

        $prepa = DBConnex::getInstance()->prepare("select * from utilisateur where statut = 'Salarie' OR statut = 'Benevole' ");
        $prepa->bindParam( ":idUser", $idUser);
        $prepa->execute();
        $resultat = $prepa->fetchAll(PDO::FETCH_ASSOC); 
        return $resultat;
    }

public static function tentatives($loginUser){

    $prepa = DBConnex::getInstance()->prepare("update utilisateur SET nb_tentatives = nb_tentatives + 1 WHERE loginUser= :loginUser");
    $prepa->bindParam(":loginUser", $loginUser);
    $prepa->execute();
    $res = $prepa->fetch();
    return $res;
}

public static function getTentativesUser($loginUser){

    $prepa = DBConnex::getInstance()->prepare("select nb_tentatives from utilisateur where loginUser= :loginUser");
    $prepa->bindParam(":loginUser", $loginUser);
    $prepa->execute();
    $res = $prepa->fetch();
    return $res;
}



}



?>
