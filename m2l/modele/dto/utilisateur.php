<?php
class Utilisateur{
    
	private $idUser;
	private $nom;
	private $prenom;
	private $login;
    private $mdp;
	private $statut;
	private $idFonct;
	private $idLigue;
	private $idClub;
	

	public function __construct($id, $nom, $prenom, $login, $mdp, $statut, $idFonct, $idLigue, $idClub){
		$this->idUser = $id;
		$this->nom = $nom;
		$this->prenom = $prenom;
		$this->login = $login;
		$this->mdp = $mdp;
		$this->statut = $statut;
		$this->idFonct = $idFonct;
		$this->idLigue = $idLigue;
		$this->idClub = $idClub;
	}

	public function getIdUser(){
		return $this->idUser;
	}

	public function setIdUser($idUser){
		$this->idUser = $idUser;
	}

	public function getNom(){
		return $this->nom;
	}

	public function setNom($nom){
		$this->nom = $nom;
	}

	public function getPrenom(){
		return $this->prenom;
	}

	public function setPrenom($prenom){
		$this->prenom = $prenom;
	}

	public function getLogin(){
		return $this->login;
	}

	public function setLogin($login){
		$this->login = $login;
	}

	public function getMdp(){
		return $this->mdp;
	}

	public function setMdp($mdp){
		$this->mdp = $mdp;
	}

	public function getStatut(){
		return $this->statut;
	}

	public function setStatut($statut){
		$this->statut = $statut;
	}

	public function getIdFonct(){
		return $this->idFonct;
	}

	public function setIdFonct($idFonct){
		$this->idFonct = $idFonct;
	}

	public function getIdLigue(){
		return $this->idLigue;
	}

	public function setIdLigue($idLigue){
		$this->idLigue = $idLigue;
	}

	public function getIdClub(){
		return $this->idClub;
	}

	public function setIdClub($idClub){
		$this->idClub = $idClub;
	}
}
?>

		

		