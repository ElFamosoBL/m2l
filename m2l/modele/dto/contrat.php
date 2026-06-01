<?php
class contrat{

    private $idContrat;
    private $dateDebut;
    private $dateFin;
    private $typeContrat;
    private $nbHeures;
    private $idUser;

    public function __construct($unidContrat, $unedateDebut, $dateFin, $unTypeContrat, $unnbHeures, $idUser){

        $this->idContrat=unidContrat;
        $this->dateDebut=unedateDebut;
        $this->dateFin=dateFin;
        $this->typeContrat=unTypeContrat;
        $this->unnbHeures=unnbHeures;
        $this->idUser=idUser;


    }

    public function getIdContrat(){
		return $this->idContrat;
	}

	public function setIdContrat($idContrat){
		$this->idContrat = $idContrat;
	}

	public function getDateDebut(){
		return $this->dateDebut;
	}

	public function setDateDebut($dateDebut){
		$this->dateDebut = $dateDebut;
	}

	public function getDateFin(){
		return $this->dateFin;
	}

	public function setDateFin($dateFin){
		$this->dateFin = $dateFin;
	}

	public function getTypeContrat(){
		return $this->typeContrat;
	}

	public function setTypeContrat($typeContrat){
		$this->typeContrat = $typeContrat;
	}

	public function getNbHeures(){
		return $this->nbHeures;
	}

	public function setNbHeures($nbHeures){
		$this->nbHeures = $nbHeures;
	}

	public function getIdUser(){
		return $this->idUser;
	}

	public function setIdUser($idUser){
		$this->idUser = $idUser;
	}


}

?>