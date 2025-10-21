<?php
include_once('./core/class.dbConnection.php');
include_once('./core/class.login.php');

$usr = new class_login(new dbConnection);

if ($usr->logado()) {
	header("location:index.php");
} elseif (isset($_POST['inputPassword'])) {
	if (!$usr->loginSistema($_POST['inputEmail'], $_POST['inputPassword'])) {
		$error = '<div class="alert alert-warning"><strong>Aviso!</strong> e-Mail ou senha inv&aacute;lidos.</div>';
	} else {
		switch ($usr->getNivel()) {
			case 0:
				header("Location:leads.php");
				break;
			case 1:
				header("Location:leads.php");
				break;
			case 2:
				header("Location:leads.php");
				break;
			case 3:
				header("Location:telemarketing.php");
				break;
		}
	}
}
?>

<!doctype html>
<html lang="pt-BR">

<head>
	<?php include_once('./snippets/head.meta.php'); ?>
</head>

<body>

	<div class="container">

		<div id="painel-logo-index">
			<img height="300" src="./images/maca.png" />
		</div>

		<form class="form-signin" action="./login.php" method="POST">
			<div class="form-group">
				<label for="inputEmail" class="sr-only">e-Mail</label>
				<input type="email" id="inputEmail" name="inputEmail" class="form-control" placeholder="e-Mail" required autofocus />
			</div>
			<div class="form-group">
				<label for="inputPassword" class="sr-only">Senha</label>
				<input type="password" id="inputPassword" name="inputPassword" class="form-control" placeholder="Senha" required />
			</div>

			<br />
			<button class="btn btn-lg btn-primary btn-block" type="submit">Entrar</button>
			<br /><br />

		</form>
	</div>
	<?php include_once('./snippets/bottom.php'); ?>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
</body>

</html>