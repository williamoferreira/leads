<?php
	include_once('./core/class.login.php');
	include_once('./core/class.dbConnection.php');
	$conn = new dbConnection;
	$usr = new class_login($conn);
	if(!$usr->logado()) {
		header("location: ./login.php");
	}	
	
	if(isset($_POST['txt_nome'])) {
		try {
			
			include_once('./core/class.lead.php');
			include_once('./core/class.clientes.php');
			$cliente = new class_cliente($conn);
			$cliente = new class_cliente($conn);
			$cliente->setNome($_POST['txt_nome']);
			$cliente->setCidade($_POST['txt_cidade']);
			$cliente->setTelefone($_POST['txt_telefone']);
			$cliente->setTipoNegocio($_POST['cbx_tipoNegocio']);
			$cliente->setCelular($_POST['txt_celular']);
			$cliente->setEMail($_POST['txt_email']);
			$cliente->setVendedor($usr->getLogin());
			$cliente->Salvar();
			
			
			$lead = new class_lead(new dbConnection);
			$lead->setCliente((integer) $cliente->getID());
			$lead->Salvar();

			//header("location: ./leads.php");
			header("location: ./leads.atualizar.php?lead=" . $lead->getID());
		} catch(Exception $e) {
			echo('<div class="well">'. $e->getMessage() . '</div>');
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
				<div id="subtitulo" class="toolbarColumn">
					cadastro de cliente
				</div>
				<div id="toolbar" class="toolbarColumn">
			
				</div>
			</div>

			<form name="frm_incluir" id="frm_incluir" action="./leads.incluir.php" method="post" >

				<div class="form-group form-group-limited">
					<label for="txt_nome">Nome</label>
					<input type="text" id="txt_nome" name="txt_nome" class="form-control input-lg" placeholder="Nome" required autofocus />
				</div>
				
				<div class="form-group form-group-limited">
					<label for="txt_contato">Contato</label>
					<input type="text" id="txt_contato" name="txt_contato" class="form-control input-lg" placeholder="Contato"  />
				</div>

				<div class="form-group form-group-limited">
					<label for="txt_telefone">Telefone</label>
					<input type="tel" id="txt_telefone" name="txt_telefone" class="form-control input-lg" placeholder="Telefone" maxlength="15" required/>
				</div>

				<div class="form-group form-group-limited">
					<label for="txt_celular">Celular</label>
					<input type="tel" id="txt_celular" name="txt_celular" class="form-control input-lg" placeholder="Celular" maxlength="15" />
				</div>

				<div class="form-group form-group-limited">
					<label for="txt_email">e-Mail</label>
					<input type="email" id="txt_email" name="txt_email" class="form-control input-lg" placeholder="e-Mail" />
				</div>
				
				<div class="form-group form-group-limited">
					<label for="txt_cidade">Cidade</label>
					<input type="text" id="txt_cidade" name="txt_cidade" class="form-control input-lg" placeholder="Cidade" required />
				</div>

				<div class="form-group form-group-limited">
					<label for="cbx_tipoNegocio">Tipo de negócio</label>
					<select class="form-control selectpicker input-lg" name="cbx_tipoNegocio" id="cbx_tipoNegocio" required >
						<option value="-1" disabled selected>-- SELECIONE --</option>
						<option value="1">Açougue</option>
						<option value="2">Bar</option>
						<option value="3">Cozinha</option>
						<option value="4">Farmácia</option>
						<option value="5">Horti-fruti</option>
						<option value="6">Lanchonete</option>
						<option value="11">Materiais para construção</option>
						<option value="7">Mercado</option>
						<option value="8">Padaria</option>
						<option value="9">Petshop</option>
						<option value="10">Restaurante</option>						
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
			echo('						<option value="' . $linha['email'] . '">' . $linha['nome'] . '</option>' . "\n");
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