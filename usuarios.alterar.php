<?php
	include_once('./core/class.login.php');
	include_once('./core/class.dbConnection.php');
	$usr = new class_login(new dbConnection);
	if($usr->getNivel() != 0) {
		header("location: index.php");
	}
	
	include_once("./core/class.usuario.php");
	$email = $_GET['usr'];
	$usuario = new class_usuario(new dbConnection, $email);
	
	if(isset($_POST['txt_nome'])) {
		$usuario->setNome($_POST['txt_nome']);
		$usuario->setNivel((int)$_POST['cbx_nivel']);
		$usuario->setAtivado($_POST['chk_ativado'] == 'on');
		
		if($_POST['txt_password1'] != '') {
			$usuario->setSenha($_POST['txt_password1'], $_POST['txt_password2']);
		}
		try {
			$usuario->save('william@siberiaprojetos.com.br');
			unset($usuario);
			header('location: ./usuarios.php');			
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
			
			<form action="./usuarios.alterar.php?usr=<?php echo($email);?>" method="POST" onsubmit="return validaSenha()">
				<div class="form-group">
					<label for="txt_email" class="sr-only">e-Mail</label>
					<input type="email" id="txt_email" name="txt_email" class="form-control" placeholder="e-Mail" required disabled autofocus value="<?php echo($usuario->getLogin()); ?>" />
				</div>
				
				<div class="form-group">
					<label for="txt_nome" class="sr-only">Nome</label>
					<input type="text" id="txt_nome" name="txt_nome" class="form-control" placeholder="Nome" required value="<?php echo($usuario->getNome()); ?>"/>
				</div>
				
				<div class="form-group">
					<label for="txt_password1" class="sr-only">Nome</label>
					<input type="password" id="txt_password1" name="txt_password1" class="form-control" placeholder="Senha..."  />
				</div>
				
				<div class="form-group">
					<label for="txt_password2" class="sr-only">Nome</label>
					<input type="password" id="txt_password2" name="txt_password2" class="form-control" placeholder="Repita a senha..."  />
				</div>
				
				<div class="form-group">
					<label for="cbx_nivel" class="sr-only">N&iacute;vel de acesso</label>
					<select class="form-control selectpicker" id="cbx_nivel" name="cbx_nivel">
						<option value="0" <?php echo($usuario->getNivel() == 0 ? 'selected' : '') ;?>>Gestor</option>
						<option value="1" <?php echo($usuario->getNivel() == 1 ? 'selected' : '') ;?>>Projetista</option>
						<option value="2" <?php echo($usuario->getNivel() == 2 ? 'selected' : '') ;?>>Vendedor</option>
					</select>
				</div>
				
				<div class="form-group">
					<label>&nbsp;</label>
					<input type="checkbox" name="chk_ativado" id="chk_ativado" <?php echo($usuario->getAtivadoShort() == 1 ? 'checked' : ('')) ;?>/>
					<label for="chk_ativado">
						<span id="img_check" name="img_check"></span>
						Ativado
					</label>
				</div>
				
				<button class="btn btn-primary btn-block btn-lg" type="submit">Salvar</button>
			</form>
			
			<script language="javascript">
			var validaSenha = function() {
				passwd1 = document.getElementById('txt_password1').value;
				passwd2 = document.getElementById	('txt_password2').value;
				if(passwd1 == passwd2) {
					return true;
				} else {
					window.alert('As senhas não coincidem');
					return false;
				}
			}
			</script>
			
		</div>		
		
		<?php include_once('./snippets/bottom.php'); ?>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
	</body>
</html>