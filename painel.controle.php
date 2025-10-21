<?php
	include_once('./core/class.login.php');
	include_once('./core/class.dbConnection.php');
	$usr = new class_login(new dbConnection);
	// if($usr->getNivel() != 0) {
		// header("location: index.php");
	// }
	
	if(!$usr->logado()) {
		header("location: login.php");
	}
	
	include_once("./core/class.usuario.php");
	
	$usuario = new class_usuario(new dbConnection, $usr->getLogin());
	
	if(isset($_POST['txt_nome'])) {
		$usuario->setNome($_POST['txt_nome']);
		$usuario->setAtivado(1);
		if($_POST['txt_password1'] != '') {
			$usuario->setSenha($_POST['txt_password1'], $_POST['txt_password2']);
		}
		try {
			$usuario->save($usr->getLogin());
			unset($usuario);
			header('location: ./index.php');			
		} catch (Exception $e) {
			$error = $e->getMessage();
		}
		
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
					atualização de usuário
				</div>
			</div>
			
			<?php 
				if (isset($error)) {
					echo('<div class="alert alert-warning">' . $error . '</div>');
				}
			?>
			
			<form action="./painel.controle.php" method="POST" onsubmit="return validaSenha()">
				<div class="form-group">
					<label for="txt_email">e-Mail</label>
					<input type="email" id="txt_email" name="txt_email" class="form-control" placeholder="e-Mail" required disabled autofocus value="<?php echo($usuario->getLogin()); ?>" />
				</div>
				
				<div class="form-group">
					<label for="txt_nome">Nome</label>
					<input type="text" id="txt_nome" name="txt_nome" class="form-control" placeholder="Nome" required value="<?php echo($usuario->getNome()); ?>"/>
				</div>
				
				<div class="form-group">
					<label for="txt_password1">Digite a senha <div class="botao-ajuda">?<div class="texto-ajuda">Deixe em branco caso não queira trocar a senha</div></div></label>
					<input type="password" id="txt_password1" name="txt_password1" class="form-control" placeholder="Senha..."  />
				</div>
				
				<div class="form-group">
					<label for="txt_password2">Redigite a senha</label>
					<input type="password" id="txt_password2" name="txt_password2" class="form-control" placeholder="Repita a senha..."  />
				</div>
				
				<button class="btn btn-primary btn-block btn-lg" type="submit">Salvar</button>
			</form>
			
			<script language="javascript">
			var validaSenha = function() {
				passwd1 = document.getElementById('txt_password1').value;
				passwd2 = document.getElementById	('txt_password2').value;
				if(passwd1 == passwd2) {
					return true;
					document.getElementById('txt_password1').className  = 'form-control';
					document.getElementById('txt_password2').className  = 'form-control';
				} else {
					window.alert('As senhas não coincidem');
					document.getElementById('txt_password1').classList.add("invalidField");
					document.getElementById('txt_password2').classList.add("invalidField");
					return false;
				}
			}
			</script>
			
		</div>		
		
		<?php include_once('./snippets/bottom.php'); ?>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
	</body>
</html>