<?php
class Bulletin{

private $idbulletin;
private $mois;
private $annee;
private $bulletinPDF;
private $idContrat;

public function __construct($unBulletin,$unmois, $uneannee,$unbulletinPDF,$unidContrat)
{
    $this->idbulletin=$unBulletin;
    $this->mois=$unmois;
    $this->annee=$uneannee;
    $this->bulletinPDF=$unbulletinPDF;
    $this->idContrat=$unidContrat;
}


public function getidBulletin(){
    return $this->idbulletin;
}
public function getmois(){
    return $this->mois;
}
public function getannee(){
    return $this->annee;
}
public function getBulletinPDF(){
    return $this->bulletinPdf;
}
public function getidContrat(){
    return $this->idContrat;
}



public function setidBulletin(int $unBulletin){
    $this->idbulletin=$unBulletin;
}

public function setmois(int $unmois){
    $this->idbulletin=$unmois;
}

public function setannee(int $uneannee){
    $this->annee=$uneannee;
}

public function setbulletinPDF(int $unbulletinPDF){
    $this->annee=$unbulletinPDF;
}

public function setidContrat(int $unidContrat){
    $this->annee=$unidContrat;
}


}
