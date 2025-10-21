<?php
	include_once('./core/class.login.php');
	include_once('./core/class.dbConnection.php');
	$usr = new class_login(new dbConnection);
	if($usr->getNivel() != 0) {
		header("location: index.php");
	}
?>

<!doctype html>
<html lang="pt-BR">
	<head>
		<?php include_once('./snippets/head.meta.php'); ?>
	</head>
	<body>
	
		<?php include_once('./snippets/top.php'); ?>
		
		<div class="container">
		
			<?php 
				if(isset($_GET['usr'])) {
					include_once('./snippets/form.atualizacao.usuario.php');
				} elseif (isset($_GET['incluir'])){
					include_once('./snippets/form.cadastro.usuario.php');
				} else {
					include_once('./snippets/form.listar.usuario.php');
				}
			?>
		</div>
		
		
		<?php include_once('./snippets/bottom.php'); ?>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
	</body>
</html>