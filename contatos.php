<?php
	include_once('./core/class.login.php');
	include_once('./core/class.dbConnection.php');
	$conn = new dbConnection;
	$usr = new class_login($conn);
	if(!$usr->logado()) {
		header("location: login.php");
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
					Contatos
				</div>
				<div id="toolbar" class="toolbarColumn">
					<div class="toolbarButton black">
						<a href="./leads.incluir.php"><img src="./images/btn_add.png" /><span>Incluir alvo</span></a>
					</div>
				</div>
			</div>
			<div id="carrosselEtapas" >
			<?php
				if($usr->getNivel() == 0) {
					$SQL = "SELECT id, nome, contato, cidade, telefone, tipoNegocio FROM lds_clientes ORDER BY nome";
				} else {
					$SQL = "SELECT id, nome, contato, cidade, telefone, tipoNegocio FROM lds_clientes WHERE vendedor = '" . $usr->getLogin() . "' ORDER BY nome";
				}

				$RES = mysqli_query($conn->getLink(), $SQL);
				
				if(mysqli_num_rows($RES) > 0) {
					
					echo('<table class="table table-striped">' . "\n");
					echo('<thead>' . "\n");
					echo('<td>Nome</td>');
					echo('<td>Contato</td>');
					echo('<td>Cidade</td>');
					echo('<td>Telefone</td>' . "\n");
					echo('<td>Neg&oacute;cio</td>' . "\n");
					echo('<td>&nbsp;</td>' . "\n");
					echo('</thead>' . "\n");
					echo('<tbody>');
					while($linha = mysqli_fetch_assoc($RES)) {
						$id = $linha['id'];
						$nome = $linha['nome'];
						$contato = $linha['contato'];
						$telefone = $linha['telefone'];
						$cidade = $linha['cidade'];
						$link = '<a href="./cliente.atualizar.php?cliente=' . $id . '"><img src="./images/btn_edit.png" /></a>';
						switch($linha['tipoNegocio']) {
							case '1': $tipoNegocio = 'A&ccedil;ougue';break;
							case '2': $tipoNegocio = 'Bar';break;
							case '3': $tipoNegocio = 'Cozinha';break;
							case '4': $tipoNegocio = 'Farmácia';break;
							case '5': $tipoNegocio = 'Horti-Fruti';break;
							case '6': $tipoNegocio = 'Lanchonete';break;
							case '7': $tipoNegocio = 'Mercado';break;
							case '8': $tipoNegocio = 'Padaria';break;
							case '9': $tipoNegocio = 'Petshop';break;
							case '10': $tipoNegocio = 'Restaurante';break;
						}
						//$tipoNegocio = $linha['tipoNegocio'];
						echo("<tr><td>$nome</td><td>$contato</td><td>$cidade</td><td>$telefone</td><td>$tipoNegocio</td><td>$link</td></tr>\n");
					}
					echo('</tbody>');
					echo('</table>');
					
				} else {
					echo('<div class="alert alert-info">Não foram encontrados clientes para exibição</div>');
				}
			
			?>
			</div>
		
		</div>		
		<?php include_once('./snippets/bottom.php'); ?>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
	</body>
</html>