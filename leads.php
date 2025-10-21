<?php
include_once('./core/class.login.php');
include_once('./core/class.dbConnection.php');
include_once('./core/functions.php');
$conn = new dbConnection;
$usr = new class_login($conn);

if (!$usr->logado()) {
	header("location: login.php");
}

switch ($usr->getNivel()) {
	case 0:
		if (isset($_GET['vendedor']) && validaEmail($_GET['vendedor'])) {
			$selecionado = $_GET['vendedor'];
		}
		if (isset($_GET['status'])) {
			switch ($_GET['status']) {
				case "rejeitados":
					$status = -1;
					break;
				case "andamento":
					$status = 0;
					break;
				case "finalizados":
					$status = 1;
					break;
			}
		}
		break;
	case 2:
		$selecionado = $usr->getLogin();
		break;
}
?>

<!doctype html>
<html lang="pt-BR">

<head>
	<?php include_once('./snippets/head.meta.php'); ?>

</head>

<body>
	<?php include_once('./snippets/top.php'); ?>

	<div class="container wide">
		<div id="barraSubTitulo">
			<div id="subtitulo" class="toolbarColumn">
				Alvos em andamento
			</div>
			<div id="toolbar" class="toolbarColumn">
				<div class="toolbarButton black">
					<a href="./leads.incluir.php"><img src="./images/btn_add.png" /><span>Incluir alvo</span></a>
				</div>
			</div>
		</div>
		<?php if ($usr->getNivel() == 0) { ?>

			<div class="form-group">
				<select id="cbx_filtro_vendedor" name="cbx_filtro_vendedor" onchange='atualizarLista()'>
					<option value="">Todos os vendedores</option>
					<?php
					$SQL = "SELECT email, nome FROM lds_usuarios WHERE ativado = 1 ORDER BY nome";
					$RES = mysqli_query($conn->getLink(), $SQL);
					while ($linha = mysqli_fetch_assoc($RES)) {
						if (isset($selecionado)) {
							echo ('					<option value="' . $linha['email'] . '"' . (($selecionado == $linha['email']) ? ' selected ' : '')  . '>' . $linha['nome'] . '</option>' . "\n");
						} else {
							echo ('					<option value="' . $linha['email'] . '">' . $linha['nome'] . '</option>' . "\n");
						}
					}

					?>
				</select>

				<select id="cbx_filtro_status" name="cbx_filtro_status" onchange='atualizarLista()'>
					<option value="" selected>Qualquer situação</option>
					<option value="-1" <?php if (isset($status) && ($status == -1)) {
											echo ('selected');
										} ?>>Rejeitados</option>
					<option value="0" <?php if (isset($status) && ($status == 0)) {
											echo ('selected');
										} ?>>Em andamento</option>
					<option value="1" <?php if (isset($status) && ($status == 1)) {
											echo ('selected');
										} ?>>Aprovados</option>
				</select>
			</div>
		<?php } ?>

		<div id="carrosselEtapas">
			<div id="lista-leads">
				<?php
				for ($i = 0; $i < 6; $i++) {

					switch ($usr->getNivel()) {
						case 0:
							if (isset($selecionado)) {
								$filtroVendedor = "AND lds_leads.vendedor = '$selecionado'";
							} else {
								$filtroVendedor =  '';
							}

							if (isset($status)) {
								$filtroStatus = "AND situacao = $status";
							} else {
								$filtroStatus = '';
							}

							$SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = $i $filtroStatus $filtroVendedor ORDER BY etapa, previsao, nome";
							break;

						case 1:
							$SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = $i AND situacao = 0 ORDER BY etapa, previsao, nome";
							break;
						case 2:
							$SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = $i AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome";
							break;
						case 3:
							$SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = $i AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome";
							break;
					}




					$RES = mysqli_query($conn->getLink(), $SQL);
					if ($linha = mysqli_fetch_assoc($RES)) {
						$total = $linha['total'];
						$valorTotal = 'R$ ' . number_format($total, 2, ',', '.');
					}

					switch ($i) {
						case 0:
							echo ('					<div id="atendimentos" class="grupo-leads etapa0">' . "\n");
							echo ('						<a href="#lista-etapa0" data-toggle="collapse">' . "\n");
							echo ('							<h4><span>Alvo</span><small>' . $valorTotal . '</small></h4>' . "\n");
							echo ('						</a>' . "\n");
							break;
						case 1:
							echo ('					<div id="atendimentos" class="grupo-leads etapa1">' . "\n");
							echo ('						<a href="#lista-etapa1" data-toggle="collapse">' . "\n");
							echo ('							<h4><span>Atendimento</span><small>' . $valorTotal . '</small></h4>' . "\n");
							echo ('						</a>' . "\n");
							break;
						case 2:
							echo ('					<div id="atendimentos" class="grupo-leads etapa2">' . "\n");
							echo ('						<a href="#lista-etapa2" data-toggle="collapse">' . "\n");
							echo ('							<h4><span>Projeto</span><small>' . $valorTotal . '</small></h4>' . "\n");
							echo ('						</a>' . "\n");
							break;
						case 3:
							echo ('					<div id="atendimentos" class="grupo-leads etapa3">' . "\n");
							echo ('						<a href="#lista-etapa3" data-toggle="collapse">' . "\n");
							echo ('							<h4><span>Orçamento</span><small>' . $valorTotal . '</small></h4>' . "\n");
							echo ('						</a>' . "\n");
							break;
						case 4:
							echo ('					<div id="atendimentos" class="grupo-leads etapa4">' . "\n");
							echo ('						<a href="#lista-etapa4" data-toggle="collapse">' . "\n");
							echo ('							<h4><span>Negocia&ccedil;&atilde;o</span><small>' . $valorTotal . '</small></h4>' . "\n");
							echo ('						</a>' . "\n");
							break;
						case 5:
							echo ('					<div id="atendimentos" class="grupo-leads etapa5">' . "\n");
							echo ('						<a href="#lista-etapa5" data-toggle="collapse">' . "\n");
							echo ('							<h4><span>Fechamento</span><small>' . $valorTotal . '</small></h4>' . "\n");
							echo ('						</a>' . "\n");
							break;
					}

					switch ($usr->getNivel()) {
						case 0:

							if (isset($selecionado)) {
								$filtroVendedor = "AND lds_leads.vendedor = '$selecionado'";
							} else {
								$filtroVendedor =  '';
							}

							if (isset($status)) {
								$filtroStatus = "AND situacao = $status";
							} else {
								$filtroStatus = '';
							}

							$SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = $i $filtroStatus $filtroVendedor ORDER BY etapa, previsao, nome";
							//$SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = $i $filtroStatus $filtroVendedor ORDER BY etapa, previsao, nome"; 
							break;
						case 1:
							$SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = $i AND situacao = 0 ORDER BY etapa, previsao, nome";
							break;
						case 2:
							$SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = $i AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome";
							break;
						case 3:
							$SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = $i AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome";
							break;
					}

					$RES = mysqli_query($conn->getLink(), $SQL);
					echo ('					<div id="lista-etapa' . $i . '" class="collapse in">' . "\n");
					if (mysqli_num_rows($RES) > 0) {
						while ($linha = mysqli_fetch_assoc($RES)) {
							$id = $linha['id'];
							$nome = $linha['nome'];
							$cidade = $linha['cidade'];
							$orcamento =  number_format($linha['valor'], 2, ',', '.');

							if (strtotime($linha['data_cadastro']) == 0) {
								$dataCadastro = ' -- ';
							} else {
								$dataCadastro = date('d-m-Y', strtotime($linha['data_cadastro']));
							}

							echo ('						<a class="painelLead" href="./leads.atualizar.php?lead=' . $id . '">' . "\n");
							echo ('							<div class="nomeLead">' . $nome . '</div>' . "\n");
							echo ('							<div class="cidadeLead">' . $cidade . '</div>' . "\n");
							//echo('<div class="dataCadastroLead">' . $dataCadastro . '</div>');
							echo ('							<div class="orcamentoLead">R$ ' . $orcamento . '</div>');
							echo ('						</a>' . "\n");
						}
					} else {
						//echo('							<div class="alert alert-info">' . 'Nenhum atendimento cadastrado para o período' . '</div>' . "\n");
					}
					echo ('					</div>' . "\n");		//div lista-etapa#  | linha: 166
					echo ('				</div>' . "\n");		//div .grupo-leads  | linha: 104, 110, 116, 122, 128, 134

				}

				?>
			</div>
		</div>

		<?php
		if (isset($selecionado)) {
			$SQL = "SELECT COUNT(lds_leads.id) AS 'qtde', tipoNegocio FROM lds_leads INNER JOIN lds_clientes ON cliente = lds_clientes.id WHERE situacao = 0 AND lds_leads.vendedor = '$selecionado' GROUP BY tipoNegocio ORDER BY tipoNegocio";
		} else {
			$SQL = "SELECT COUNT(lds_leads.id) AS 'qtde', tipoNegocio FROM lds_leads INNER JOIN lds_clientes ON cliente = lds_clientes.id WHERE situacao = 0 GROUP BY tipoNegocio ORDER BY tipoNegocio";
		}
		$RES = mysqli_query($conn->getLink(), $SQL);
		if (mysqli_num_rows($RES) > 0) {
			echo ('			<div id="leadTipoNegocio" >' . "\n");
			echo ('				<ul class="list-group">' . "\n");
			while ($Linha = mysqli_fetch_assoc($RES)) {
				$Qtde = $Linha['qtde'];
				switch ($Linha['tipoNegocio']) {
					case 1:
						$Tipo = 'Açougue';
						break;
					case 2:
						$Tipo = 'Bar';
						break;
					case 3:
						$Tipo = 'Cozinha';
						break;
					case 4:
						$Tipo = 'Farmácia';
						break;
					case 5:
						$Tipo = 'Horti-fruti';
						break;
					case 6:
						$Tipo = 'Lanchonete';
						break;
					case 7:
						$Tipo = 'Mercado';
						break;
					case 8:
						$Tipo = 'Padaria';
						break;
					case 9:
						$Tipo = 'Petshop';
						break;
					case 10:
						$Tipo = 'Restaurante';
						break;
					case 11:
						$Tipo = 'Mat. para construção';
						break;
					default:
						$Tipo = 'Indefinido';
						break;
				}
				echo ('					<li class="list-group-item">' . $Tipo . '<span class="badge badge-info">' . $Qtde . '</span></li>' . "\n");
			}
			echo ('				</ul>' . "\n");
			echo ('			</div>' . "\n");
		}
		?>

	</div>

	<?php include_once('./snippets/bottom.php'); ?>
	<script language="javascript">
		var atualizarLista = function() {
			listaVendedor = document.getElementById('cbx_filtro_vendedor');
			listaStatus = document.getElementById('cbx_filtro_status');

			if (listaVendedor.value != "") {
				var vendedor = listaVendedor.value;
			}

			if (listaStatus.value != "") {
				switch (listaStatus.value) {
					case "-1":
						var status = "rejeitados";
						break;
					case "0":
						var status = "andamento";
						break;
					case "1":
						var status = "finalizados";
						break;
				}
			}

			var params = '';

			if (typeof vendedor != 'undefined') {
				params = '?vendedor=' + vendedor;
			}

			if (typeof status != 'undefined') {
				if (params != '') {
					params += '&status=' + status;
				} else {
					params += '?status=' + status;
				}
			}

			window.location.replace("./leads.php" + params);
		}
	</script>
</body>

</html>