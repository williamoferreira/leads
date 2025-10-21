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
			$cliente->Salvar();
			
			
			$lead = new class_lead(new dbConnection);
			$lead->setCliente((integer) $cliente->getID());
			$lead->Salvar();
			
			
			unset($cliente);
			unset($lead);
			
			header("location: ./leads.php");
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

			<form action="./incluir.lead.php" method="post" >

				<div class="form-group">
					<label for="txt_nome" class="sr-only">Nome</label>
					<input type="text" id="txt_nome" name="txt_nome" class="form-control" placeholder="Nome" required autofocus />
				</div>
				
				<div class="form-group">
					<label for="txt_cidade" class="sr-only">Cidade</label>
					<input type="text" id="txt_cidade" name="txt_cidade" class="form-control" placeholder="Cidade" required />
				</div>

				<div class="form-group">
					<label for="txt_telefone" class="sr-only">Telefone</label>
					<input type="tel" id="txt_telefone" name="txt_telefone" class="form-control" placeholder="Telefone" maxlength="15" required data-mask="(00) 0000-0000" data-mask-selectonfocus="true"/>
				</div>

				<div class="form-group">
					<label for="cbx_tipoNegocio" class="sr-only">Tipo de negócio</label>
					<select class="form-control selectpicker" name="cbx_tipoNegocio" id="cbx_tipoNegocio">
						<option value="1">Açougue</option>
						<option value="2">Bar</option>
						<option value="3">Cozinha</option>
						<option value="4">Farmácia</option>
						<option value="5">Horti-fruti</option>
						<option value="6">Lanchonete</option>
						<option value="7">Mercado</option>
						<option value="8">Padaria</option>
						<option value="9">Petshop</option>
						<option value="10">Restaurante</option>
					</select>
				</div>
				
				<button class="btn btn-primary btn-block btn-lg" type="submit">Salvar</button>
				
			</form>
		</div>		
		<?php include_once('./snippets/bottom.php'); ?>
	</body>
</html>