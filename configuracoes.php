<?php
	include_once('./core/class.login.php');
	include_once('./core/class.dbConnection.php');
	$conn = new dbConnection;
	$usr = new class_login($conn);
	if(!$usr->logado()) {
		header("location: login.php");
	}
	
	if($usr->getNivel() != 0) {
		header("Location:index.php");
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
			<div id="barraSubTitulo">
				<div id="subtitulo" class="toolbarWide">
					Configura&ccedil;&otilde;es
				</div>
			</div>
			<div id="corpo-tela-config">
				<a href="./metas.php" class="botao-config" id="icone-metas"><div class="icone"></div><span>Metas por vendedor</span></a>
				<a href="./usuarios.php" class="botao-config" id="icone-usuarios"><div class="icone"></div><span>Cadastro de usu&aacute;rios</span></a>
			</div>			
		</div>		
		<?php include_once('./snippets/bottom.php'); ?>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
	</body>
</html>