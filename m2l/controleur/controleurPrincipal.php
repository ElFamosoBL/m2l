<?php

$m2lMP = new Menu("m2lMP");

if(isset($_GET['m2lMP'])){
	$_SESSION['m2lMP']= $_GET['m2lMP'];
} else {
	if(!isset($_SESSION['m2lMP'])){
		$_SESSION['m2lMP']="accueil";
	}
}

$m2lMP->ajouterComposant($m2lMP->creerItemLien("accueil", "Accueil"));
$m2lMP->ajouterComposant($m2lMP->creerItemLien("services", "Services"));
$m2lMP->ajouterComposant($m2lMP->creerItemLien("locaux", "Locaux"));

$messageErreurConnexion='';


//Tester la connexion


 if(isset($_POST['login'])){
	print("POST: ");
	print_r($_POST);
	$_SESSION['nb_tentatives'] = UtilisateurDAO::getTentativesUser($_POST['login']);
	print_r($_SESSION['nb_tentatives']);
	if($_SESSION['nb_tentatives'] && $_SESSION['nb_tentatives'][0]<= 20 && isset($_POST['login'])){
		$_SESSION['identification'] = UtilisateurDAO::verification($_POST['login'], $_POST['mdp']);
		
		

		if($_SESSION['identification']){
			$_SESSION['m2lMP']="accueil";
			
			$_POST['login'] = NULL;
		}
		else{
			UtilisateurDAO::tentatives($_POST['login']);
			$_POST['login'] = NULL;
			print_r($_SESSION);
			print_r($_POST);

			$messageErreurConnexion='Login ou mot de passe incorrect ! ';

		}

		


	}
 }
 



if(isset($_SESSION['identification'])&& $_SESSION['identification']){


	// Partie RH;
	if(isset($_SESSION['identification'])&& $_SESSION['identification']->getStatut() == 'ResponsableRH'){

		$m2lMP->ajouterComposant($m2lMP->creerItemLien("gererbulletins", "Bulletins de salaire"));
		$m2lMP->ajouterComposant($m2lMP->creerItemLien("gerercontrats", "Contrats"));
		$m2lMP->ajouterComposant($m2lMP->creerItemLien("gererfonctions", "Fonctions"));
		$m2lMP->ajouterComposant($m2lMP->creerItemLien("gererintervenant", "Intervenants"));

	}


	// Partie Salarié

	if(isset($_SESSION['identification'])&& $_SESSION['identification']->getStatut() == 'Salarie'){

		$m2lMP->ajouterComposant($m2lMP->creerItemLien("gererInformations", "Mes informations"));
		$m2lMP->ajouterComposant($m2lMP->creerItemLien("Contrats", "Contrats"));
		$m2lMP->ajouterComposant($m2lMP->creerItemLien("Bulletins", "Bulletins"));
	


	}


	// Partie Bénévole

	if(isset($_SESSION['identification'])&& $_SESSION['identification']->getStatut() == 'Benevole'){

		$m2lMP->ajouterComposant($m2lMP->creerItemLien("gererInformations", "Mes informations"));
	}

	// Partie Secrétaire

	if(isset($_SESSION['identification'])&& $_SESSION['identification']->getStatut() == 'Secretaire'){

		$m2lMP->ajouterComposant($m2lMP->creerItemLien("gererClub", "Clubs"));
		
	}

	// Partie Responsable Formation

	if(isset($_SESSION['identification'])&& $_SESSION['identification']->getStatut() == 'ResponsableForm'){

		$m2lMP->ajouterComposant($m2lMP->creerItemLien("gererFormation", "Gerer Formations"));
		
	}

	$m2lMP->ajouterComposant($m2lMP->creerItemLien("connexion", "Se déconnecter"));
}
else{
	$m2lMP->ajouterComposant($m2lMP->creerItemLien("connexion", "Se connecter"));
}

$menuPrincipalM2L = $m2lMP->creerMenu($_SESSION['m2lMP'],'m2lMP');


include_once dispatcher::dispatch($_SESSION['m2lMP']);




 