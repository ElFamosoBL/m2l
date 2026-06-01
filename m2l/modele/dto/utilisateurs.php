<?php
class Utilisateurs{
    private array $utilisateurs;

    public function __construct($array){
        if(is_array($array)) {
            $this->utilisateurs = $array;
        }
    }

    public function getUtilisateurs(){
        return $this->utilisateurs;
    }

    public function getUtilisateursById(String $id){
        foreach($this->utilisateurs as $unIntervenant){
            if($unIntervenant->getIdUser() === $id){
                return $unIntervenant;
            }
        }

        return null;
    }

    public function getNom(){
        foreach($this->utilisateurs as $unIntervenant){
            if($unIntervenant->getNom() === $id){
                return $unIntervenant;
            }
        }

        return null;
    }

}
?>