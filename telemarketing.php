<?php
	include_once('./core/class.login.php');
	include_once('./core/class.dbConnection.php');
	$conn = new dbConnection;
	$usr = new class_login($conn);
	if(!$usr->logado()) {
		header("location: login.php");
	}
	// if(($usr->getNivel() != 0) && ($usr->getNivel() != 3)){
		// header("location: index.php");
	// }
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
					Telemarketing
				</div>
			</div>
			<?php			
				$SQL = 'select lds_leads.id as "id", lds_leads.data_cadastro as "data_cadastro", lds_clientes.nome as "nome", lds_clientes.cidade as "cidade", lds_clientes.telefone as "telefone", lds_clientes.tipoNegocio as "tipoNegocio" from lds_leads inner join lds_clientes on lds_clientes.id = lds_leads.cliente where etapa = 0 and situacao = 0 order by data_cadastro; ';
				$RES = mysqli_query($conn->getLink(), $SQL);
				
				if(mysqli_num_rows($RES) > 0) {
					
					echo('<table class="table table-striped">' . "\n");
					echo('<thead>' . "\n");
					echo('<td>Nome</td>');
					echo('<td>Cidade</td>');
					echo('<td>Telefone</td>' . "\n");
					echo('<td>Neg&oacute;cio</td>' . "\n");
					echo('<td>&nbsp;</td>' . "\n");
					echo('</thead>' . "\n");
					echo('<tbody>');
					while($linha = mysqli_fetch_assoc($RES)) {
						$id = $linha['id'];
						$nome = $linha['nome'];
						$telefone = $linha['telefone'];
						$cidade = $linha['cidade'];
						$dataCadastro = $linha['data_cadastro'];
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
						echo("<tr><td>$nome</td><td>$cidade</td><td>$telefone</td><td>$tipoNegocio</td><td><a href=\"./leads.atualizar.php?lead=$id\"><img src=\"./images/btn_evolve.png\" /></a></td></tr>\n");
					}
					echo('</tbody>');
					echo('</table>');
					
				} else {
					echo('<div class="alert alert-info">Não foram encontrados alvos para exibição</div>');
				}
			
			?>
		
		
		</div>		
		<?php include_once('./snippets/bottom.php'); ?>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
	</body>
</html>