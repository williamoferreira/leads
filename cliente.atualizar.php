<?php
	include_once('./core/class.login.php');
	include_once('./core/class.dbConnection.php');
	include_once('./core/class.clientes.php');
	
	$conn = new dbConnection;
	$usr = new class_login($conn);
	
	if(!$usr->logado()) {
		header("location: ./login.php");
	}
	
	$id = (integer) $_GET['cliente'];
	
	$cliente = new class_cliente($conn, $id);
	
	if(isset($_POST['txt_nome'])) {
		try {
			
			$cliente->setNome($_POST['txt_nome']);
			$cliente->setCidade($_POST['txt_cidade']);
			$cliente->setTelefone($_POST['txt_telefone']);
			$cliente->setTipoNegocio($_POST['cbx_tipoNegocio']);
			$cliente->setCelular($_POST['txt_celular']);
			$cliente->setEMail($_POST['txt_email']);
			if(isset($_POST['cbx_vendedor'])) {
				$cliente->setVendedor($_POST['cbx_vendedor']);
			}
			$cliente->Salvar();
			
			//header("location: ./leads.php");
			header("location: ./contatos.php");
		} catch(Exception $e) {
			$erro = '<div class="alert alert-warning">'. $e->getMessage() . '</div>';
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
			
			<?php if(isset($erro)) echo($erro); ?>
		
			<div id="barraSubTitulo">
				<div id="subtitulo" class="toolbarColumn">
					cadastro de cliente
				</div>
				<div id="toolbar" class="toolbarColumn">
			
				</div>
			</div>

			<form name="frm_incluir" id="frm_incluir" action="./cliente.atualizar.php?cliente=<?php echo($id);?>" method="post" >			
			
				<div class="form-group form-group-limited">
					<label for="txt_nome">Nome</label>
					<input type="text" id="txt_nome" name="txt_nome" class="form-control input-lg" placeholder="Nome" value="<?php echo($cliente->getNome()); ?>" required />
				</div>
				
				<div class="form-group form-group-limited">
					<label for="txt_contato">Contato</label>
					<input type="text" id="txt_contato" name="txt_contato" class="form-control input-lg" placeholder="Contato" value="<?php echo($cliente->getContato()); ?>" />
				</div>

				<div class="form-group form-group-limited">
					<label for="txt_cidade">Cidade</label>
					<input type="text" id="txt_cidade" name="txt_cidade" class="form-control input-lg" placeholder="Cidade" value="<?php echo($cliente->getCidade()); ?>" required />
				</div>

				<div class="form-group form-group-limited">
					<label for="txt_telefone">Telefone</label>
					<input type="tel" id="txt_telefone" name="txt_telefone" class="form-control input-lg" placeholder="Telefone" value="<?php echo($cliente->getTelefone()); ?>" maxlength="15" required />
				</div>

				<div class="form-group form-group-limited">
					<label for="txt_celular">Celular</label>
					<input type="tel" id="txt_celular" name="txt_celular" class="form-control input-lg" placeholder="Celular" value="<?php echo($cliente->getCelular()); ?>" maxlength="15" />
				</div>

				<div class="form-group form-group-limited">
					<label for="txt_email">e-Mail</label>
					<input type="tel" id="txt_email" name="txt_email" class="form-control input-lg" placeholder="e-Mail" value="<?php echo($cliente->getEMail()); ?>"/>
				</div>

				<div class="form-group form-group-limited">
					<label for="cbx_tipoNegocio">Tipo de negócio</label>
					<select class="form-control selectpicker input-lg" name="cbx_tipoNegocio" id="cbx_tipoNegocio" required >
						<option value="1" <?php if($cliente->getTipoNegocio() == 1) { echo('selected'); } ?>>Açougue</option>
						<option value="2" <?php if($cliente->getTipoNegocio() == 2) { echo('selected'); } ?>>Bar</option>
						<option value="3" <?php if($cliente->getTipoNegocio() == 3) { echo('selected'); } ?>>Cozinha</option>
						<option value="4" <?php if($cliente->getTipoNegocio() == 4) { echo('selected'); } ?>>Farmácia</option>
						<option value="5" <?php if($cliente->getTipoNegocio() == 5) { echo('selected'); } ?>>Horti-fruti</option>
						<option value="6" <?php if($cliente->getTipoNegocio() == 6) { echo('selected'); } ?>>Lanchonete</option>
						<option value="11" <?php if($cliente->getTipoNegocio() == 11) { echo('selected'); } ?>>Materiais para construção</option>
						<option value="7" <?php if($cliente->getTipoNegocio() == 7) { echo('selected'); } ?>>Mercado</option>
						<option value="8" <?php if($cliente->getTipoNegocio() == 8) { echo('selected'); } ?>>Padaria</option>
						<option value="9" <?php if($cliente->getTipoNegocio() == 9) { echo('selected'); } ?>>Petshop</option>
						<option value="10" <?php if($cliente->getTipoNegocio() == 10) { echo('selected'); } ?>>Restaurante</option>						
					</select>
				</div>
				
<?php
	if($usr->getNivel() == 0) {
		echo('				<div class="form-group form-group-limited">' . "\n");
		echo('					<label for="cbx_vendedor">Vendedor</label>' . "\n");
		echo('					<select class="form-control selectpicker input-lg" name="cbx_vendedor" id="cbx_vendedor">' . "\n");
		echo('						<option value="" selected disabled>---SELECIONE UM VENDEDOR---</option>' . "\n");
		$VSQL = 'SELECT email, nome FROM lds_usuarios WHERE ativado = 1 ORDER BY nome';
		$VRES = mysqli_query($conn->getLink(), $VSQL);
		
		while($linha = mysqli_fetch_assoc($VRES)) {
			echo('						<option value="' . $linha['email'] . '"' . ($cliente->getVendedor() == $linha['email'] ? 'selected ' : '') . '>' . $linha['nome'] . '</option>' . "\n");
		}
		echo('					</select>' . "\n");
		echo('				</div>' . "\n");

	}
?>
				<div class="form-group right">
					<button class="btn btn-primary btn-lg" type="submit">Salvar</button>
				</div>
				
			</form>

		</div>
		<?php include_once('./snippets/bottom.php'); ?>

	</body>
</html>