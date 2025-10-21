<?php	
	include_once('./core/class.dbConnection.php');
	include_once('./core/class.login.php');
	include_once('./core/class.lead.php');
	
	$conn = new dbConnection;
	$usr = new class_login($conn);
	
	if(!$usr->logado()) {
		header("location: ./login.php");
	}
	
	if(!$usr->getNivel() == 0) {
		header("location: leads.php");
	}
	
	if(!isset($_GET['lead'])) {
		header("location: leads.php");
	}

	$codigo = (int) $_GET['lead'];

	$lead = new class_lead($conn, $codigo);
	
	try {
		$lead->Excluir();
		header("location: ./leads.php");
	} catch(Exception $e) {
		header("location: ./leads.atualizar.php?lead=' . $codigo . '");
	}
?>