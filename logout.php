<?php
	include_once('./core/class.login.php');
	include_once('./core/class.dbConnection.php');
	$usr = new class_login(new dbConnection);
	if($usr->logado()) {
		$usr->logOut();
	}
	header("location: ./login.php");
?>