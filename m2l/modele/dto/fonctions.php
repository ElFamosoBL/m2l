<?php


class Fonctions{

private $idFonction;
private $libelle

public function __construct($unIdFonction,$unLibelle)
{
    $this->idFonction=$unBulletin;
    $this->libelle=$unLibelle;
}

public function getIdFonction(){
    return $this->idFonction;
}
public function getLibelle(){
    return $this->libelle;
}

public function setIdFonction(int $unIdFonction){
    $this->idFonction=$unIdFonction;
}

public function setUnLibelle(int $unLibelle){
    $this->libelle=$unLibelle;
}