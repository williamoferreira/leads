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
		
			<div id="barraSubTitulo">
				<div id="subtitulo" class="toolbarColumn">
					usuários
				</div>
				<div id="toolbar" class="toolbarColumn">
					<div class="toolbarButton black"><a href="usuarios.inserir.php"><img src="./images/btn_add.png" /><span>Incluir usuário</span></a></div>
				</div>
			</div>

<?php

	$conn = new dbConnection;
	
	$SQL = "SELECT email, nome, nivel, ativado FROM lds_usuarios";
	
	$res = mysqli_query($conn->getLink(), $SQL);
	
	if (mysqli_num_rows($res) > 0) {
		echo('<table class="table table-striped">' . "\n");
		
		echo('<thead>' . "\n");
		echo('<td>Nome</td>');
		echo('<td>Nivel</td>');
		echo('<td>Ativado</td>' . "\n");
		echo('<td>&nbsp;</td>' . "\n");
		echo('</thead>' . "\n");
		
		while($linha = mysqli_fetch_assoc($res)) {
			$nome = $linha['nome'];
			$email = $linha['email'];
			$nivel = $linha['nivel'];
			$ativado = $linha['ativado'];
			echo('<tr>');
			echo("<td>$nome</td>");
			switch($nivel) {
				case 0: echo('<td><span class="label label-danger">Gestor</span></td>');break;
				case 1: echo('<td><span class="label label-success">Projetos</span></td>');break;
				case 2: echo('<td><span class="label label-success">Vendas</span></td>');break;
				case 3: echo('<td><span class="label label-success">Marketing</span></td>');break;
			}
			if ($ativado == 1) { 
				echo('<td><span class="label label-primary">S</span></td>');
			} else {
				echo('<td><span class="label label-default">N</span></td>'); 
			}
			
			echo("<td><a href=\"./usuarios.alterar.php?usr=$email\"><img src=\"./images/btn_edit.png\"</a></td>");
			echo('</tr>');
		}
		
		echo('</table>' . "\n");
	} else {
		echo('<div class="well">Sem dados para exibir no momento</div>');
	}
?>

		</div>
		
		
		<?php include_once('./snippets/bottom.php'); ?>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
	</body>
</html>