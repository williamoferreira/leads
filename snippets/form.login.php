<?php
	if($usr->logado()) {
		header("location:index.php");
	}

	if(isset($_POST['inputPassword'])) {
		if(!$usr->loginSistema($_POST['inputEmail'], $_POST['inputPassword'] )) {
			$error = '<div class="alert alert-warning"> <strong>Aviso!</strong> e-Mail ou senha inv&aacute;lidos.</div>';
		} else {
			header("Location:index.php");
		}
	}
	
	
	$loginForm = '
		<div id="painel-logo-index">
			<img src="./images/logo-siberia-vertical.png" />
		</div>';

	if(isset($error)) { $loginForm .= $error; }
	$loginForm .= 
		'<form class="form-signin" action="./login.php" method="POST">
			<div class="form-group">
				<label for="inputEmail" class="sr-only">e-Mail</label>
				<input type="email" id="inputEmail" name="inputEmail" class="form-control" placeholder="e-Mail" required autofocus />
			</div>
			<div class="form-group">
				<label for="inputPassword" class="sr-only">Senha</label>
				<input type="password" id="inputPassword"  name="inputPassword" class="form-control" placeholder="Senha" required />
			</div>

			<br/><br/>
			<button class="btn btn-lg btn-primary btn-block" type="submit">Entrar</button>
			<br/><br/>
		</form>';
?>
<?php
	// <div class="checkbox">
		// <input type="checkbox" name="chk_lembrar" id="chk_lembrar"/>
		// <label for="chk_lembrar">
			// <span id="img_check" name="img_check"></span>
			// Salvar senha
		// </label>
	// </div>
?>