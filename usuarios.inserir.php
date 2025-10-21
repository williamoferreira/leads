<?php
	include_once('./core/class.login.php');
	include_once('./core/class.dbConnection.php');
	$conn = new dbConnection;
	$usr = new class_login($conn);
	
	if($usr->getNivel() != 0) {
		header("location: index.php");
	}
	
	if(isset($_POST['txt_email'])) {
		try {
			include_once("./core/class.usuario.php");		
			$usuario = new class_usuario($conn, $email);
			$usuario->setLogin($_POST['txt_email']);
			$usuario->setNome($_POST['txt_nome']);
			$usuario->setNivel($_POST['cbx_nivel']);
			$usuario->setAtivado($_POST['chk_ativado'] == 'on');
			$usuario->setSenha($_POST['txt_password1'], $_POST['txt_password2']);
			$usuario->save('william@siberiaprojetos.com.br');
			unset($usuario);		
			header('location: ./usuarios.php');
		} catch(exception $e) {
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
					cadastro de usuário
				</div>
			</div>
			
			<?php 
				if (isset($error)) {
					echo('<div class="alert alert-warning">' . $error . '</div>');
				}
			?>

			<form action="./usuarios.inserir.php" method="post">
				<div class="form-group">
					<label for="txt_email">e-Mail</label>
					<input type="email" id="txt_email" name="txt_email" class="form-control" placeholder="e-Mail" required autofocus />
				</div>
				
				<div class="form-group">
					<label for="txt_email">Nome</label>
					<input type="text" id="txt_nome" name="txt_nome" class="form-control" placeholder="Nome" required />
				</div>
				
				<div class="form-group">
					<label for="txt_password1">Digite a senha</label>
					<input type="password" id="txt_password1" name="txt_password1" class="form-control" placeholder="Senha..." required />
				</div>
				
				<div class="form-group">
					<label for="txt_password2">Redigite a senha (confirmação)</label>
					<input type="password" id="txt_password2" name="txt_password2" class="form-control" placeholder="Redigite a senha..." required />
				</div>
				
				<div class="form-group">
					<label for="cbx_nivel">N&iacute;vel de acesso</label>
					<select class="form-control selectpicker" id="cbx_nivel" name="cbx_nivel">
						<option value="0">Gestor</option>
						<option value="1">Projetista</option>
						<option value="2" selected>Vendedor</option>
						<option value="3">Telemarketing</option>
					</select>
				</div>
				
				<div class="form-group">
					<label>&nbsp;</label>
					<input type="checkbox" name="chk_ativado" id="chk_ativado" checked />
					<label for="chk_ativado">
						<span id="img_check" name="img_check"></span>
						Ativado
					</label>
				</div>
				
				<button class="btn btn-primary btn-block btn-lg" type="submit">Salvar</button>
			</form>
			
		</div>
		
		<script language="javascript">
			var validaSenha = function() {
				passwd1 = document.getElementById('txt_password1').value;
				passwd2 = document.getElementById('txt_password2').value;
				if(passwd1 == passwd2) {
					return true;
				} else {
					window.alert('As senhas não coincidem');
					return false;
				}
			}
		</script>
		
		<?php include_once('./snippets/bottom.php'); ?>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
	</body>
</html>