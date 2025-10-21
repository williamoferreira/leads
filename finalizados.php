<?php
	include_once('./core/class.login.php');
	include_once('./core/class.dbConnection.php');
	include_once('./core/functions.php');
	$conn = new dbConnection;
	$usr = new class_login($conn);
	
	if(!$usr->logado()) {
		header("location: login.php");
	}
	
	switch($usr->getNivel()){
		case 0:
			if (isset($_GET['vendedor']) && validaEmail($_GET['vendedor'])) {
				$selecionado = $_GET['vendedor'];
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
					Alvos finalizados
				</div>
				<div id="toolbar" class="toolbarColumn">
					<div class="toolbarButton black">
						<a href="./leads.incluir.php"><img src="./images/btn_add.png" /><span>Incluir alvo</span></a>
					</div>
				</div>
			</div>
			<?php if($usr->getNivel() == 0) { ?>
			<div class="form-group">
				<select id="cbx_filtro_vendedor" name="cbx_filtro_vendedor" onchange='if (this.value == "") {window.location.replace("./leads.php");} else {window.location.replace("./leads.php?vendedor=" + this.value);}'>
					<option value="">Exibir todos</option>
					<?php						
						$SQL = "SELECT email, nome FROM lds_usuarios WHERE ativado = 1 ORDER BY nome";
						$RES = mysqli_query($conn->getLink(), $SQL);
						while($linha = mysqli_fetch_assoc($RES)) {
							if(isset($selecionado)) {
								echo('<option value="' . $linha['email'] . '"' . (($selecionado == $linha['email']) ? ' selected ' : '')  . '>' . $linha['nome'] . '</option>');
							} else {
								echo('<option value="' . $linha['email'] . '">' . $linha['nome'] . '</option>');
							}
						}
						
					?>
				</select>
			</div>
			<?php } ?>
			<div id="carrosselEtapas" >

				<div id="lista-leads">
					<div id="atendimentos" class="grupo-leads etapa0">
						<a href="#lista-etapa0" data-toggle="collapse">
							<h4><span>Alvos</span><small>&nbsp;</small></h4>
						</a>
							<?php
								
								switch($usr->getNivel()) {
									case 0: 
										if(isset($selecionado)) {
											$SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 0 AND situacao = 0 AND lds_leads.vendedor = '" . $selecionado . "' ORDER BY etapa, previsao, nome"; 
										} else {
											$SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 0 AND situacao = 0 ORDER BY etapa, previsao, nome"; 
										}
									break;
									case 1: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 0 AND situacao = 0 ORDER BY etapa, previsao, nome"; break;
									case 2: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 0 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
									case 3: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 0 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
								}
								
								//$SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 1 AND situacao = 0 ORDER BY etapa, previsao, nome"; 
								
								$RES = mysqli_query($conn->getLink(), $SQL);
								echo('<div id="lista-etapa0" class="collapse in">');
								if (mysqli_num_rows($RES) > 0) {
									while ($linha = mysqli_fetch_assoc($RES)) {
										$id = $linha['id'];
										$nome = $linha['nome'];
										$cidade = $linha['cidade'];
										
										if (strtotime($linha['data_cadastro']) == 0) {
											$dataCadastro = ' -- '; 
										} else {
											$dataCadastro = date('d-m-Y', strtotime($linha['data_cadastro']));
										}
									
										echo('<a class="painelLead" href="./leads.atualizar.php?lead=' . $id . '">');
										echo('<div class="nomeLead">' . $nome . '</div>');
										echo('<div class="cidadeLead">' . $cidade . '</div>');
										//echo('<div class="dataCadastroLead">' . $dataCadastro . '</div>');
										echo('</a>');
									}
								} else {
									//echo('<div class="alert alert-info">' . 'Nenhum atendimento cadastrado para o período' . '</div>');
								}
								echo('</div>');
							?>
					</div>
					
					<div id="atendimentos" class="grupo-leads etapa1">
						<a href="#lista-etapa1" data-toggle="collapse"><h4>
							<span>atendimento</span>
							<small>&nbsp;</small>
						</h4></a>
							<?php
								
								switch($usr->getNivel()) {
									case 0: 
										if(isset($selecionado)) {
											$SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 1 AND situacao = 0 AND lds_leads.vendedor = '" . $selecionado . "' ORDER BY etapa, previsao, nome"; 
										} else {
											$SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 1 AND situacao = 0 ORDER BY etapa, previsao, nome"; 
										}
									break;
									case 1: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 1 AND situacao = 0 ORDER BY etapa, previsao, nome"; break;
									case 2: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 1 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
									case 3: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 1 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
								}
								
								//$SQL = "SELECT lds_leads.id as 'id', nome, cidade, data_cadastro FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 1 AND situacao = 0 ORDER BY etapa, previsao, nome"; 
								
								$RES = mysqli_query($conn->getLink(), $SQL);
								echo('<div id="lista-etapa1" class="collapse in">');
								if (mysqli_num_rows($RES) > 0) {
									while ($linha = mysqli_fetch_assoc($RES)) {
										$id = $linha['id'];
										$nome = $linha['nome'];
										$cidade = $linha['cidade'];
										
										if (strtotime($linha['data_cadastro']) == 0) {
											$dataCadastro = ' -- '; 
										} else {
											$dataCadastro = date('d-m-Y', strtotime($linha['data_cadastro']));
										}
									
										echo('<a class="painelLead" href="./leads.atualizar.php?lead=' . $id . '">');
										echo('<div class="nomeLead">' . $nome . '</div>');
										echo('<div class="cidadeLead">' . $cidade . '</div>');
										//echo('<div class="dataCadastroLead">' . $dataCadastro . '</div>');
										echo('</a>');
									}
								} else {
									//echo('<div class="alert alert-info">' . 'Nenhum atendimento cadastrado para o período' . '</div>');
								}
								echo('</div>');
							?>
					</div>
					<div id="projetos" class="grupo-leads etapa2">
						<a href="#lista-etapa2" data-toggle="collapse"><h4>
							<span>projetos</span>
							<?php
								switch($usr->getNivel()) {
									case 0: 
										if(isset($selecionado)) {
											$SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 2 AND situacao = 0 AND lds_leads.vendedor = '" . $selecionado . "' ORDER BY etapa, previsao, nome"; 
										} else {
											$SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 2 AND situacao = 0 ORDER BY etapa, previsao, nome"; 
										}									
									break;
									case 1: $SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 2 AND situacao = 0 ORDER BY etapa, previsao, nome"; break;
									case 2: $SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 2 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
									case 3: $SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 2 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
								}
								$RES = mysqli_query($conn->getLink(), $SQL);
								if($linha = mysqli_fetch_assoc($RES)) {
									$total = $linha['total'];
									echo('<small> R$ ' . number_format($total, 2, ',', '.') . '</small>');
								}
							?>
						</h4></a>
							<?php

								switch($usr->getNivel()) {
									case 0:
										if(isset($_GET['vendedor']) && validaEmail($_GET['vendedor'])) {
											$SQL = "SELECT lds_leads.id as 'id', nome, cidade, previsao, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 2 AND situacao = 0 AND lds_leads.vendedor = '" . $_GET['vendedor'] . "' ORDER BY etapa, previsao, nome"; 
										} else {
											$SQL = "SELECT lds_leads.id as 'id', nome, cidade, previsao, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 2 AND situacao = 0 ORDER BY etapa, previsao, nome";
										}
									break;									
									case 1: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, previsao, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 2 AND situacao = 0 ORDER BY etapa, previsao, nome"; break;
									case 2: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, previsao, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 2 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
									case 3: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, previsao, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 2 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
								}
								$RES = mysqli_query($conn->getLink(), $SQL);
								echo('<div id="lista-etapa2" class="collapse in">');
								if (mysqli_num_rows($RES) > 0) {
									while ($linha = mysqli_fetch_assoc($RES)) {
										$id = $linha['id'];
										$nome = $linha['nome'];
										$cidade = $linha['cidade'];
										$orcamento =  number_format ( $linha['valor'] , 2, ',' , '.' ) ;
										if (strtotime($linha['previsao']) == 0) {
											$previsao = ' -- '; 
										} else {
											$previsao = date('d-m-Y', strtotime($linha['previsao']));
										}										
										echo('<a class="painelLead " href="./leads.atualizar.php?lead=' . $id . '">');
										echo('<div class="nomeLead">' . $nome . '</div>');
										echo('<div class="cidadeLead">' . $cidade . '</div>');
										//echo('<div class="previsaoLead">' . $previsao . '</div>');
										echo('<div class="orcamentoLead">R$ ' . $orcamento . '</div>');
										echo('</a>');
									}
								} else {
									//echo('<div class="alert alert-info">' . 'Nenhum projeto cadastrado para o período' . '</div>');
								}
								echo('</div>');
							?>
					</div>
					<div id="orçamentos" class="grupo-leads etapa3">
						<a href="#lista-etapa3" data-toggle="collapse"><h4>
							<span>orçamentos</span>
							<?php
								switch($usr->getNivel()) {
									case 0: 
										if(isset($selecionado)) {
											$SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 3 AND situacao = 0 AND lds_leads.vendedor = '" . $selecionado . "' ORDER BY etapa, previsao, nome"; 
										} else {
											$SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 3 AND situacao = 0 ORDER BY etapa, previsao, nome"; 
										}
									break;
									case 1: $SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 3 AND situacao = 0 ORDER BY etapa, previsao, nome"; break;
									case 2: $SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 3 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
									case 3: $SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 3 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
								}
								$RES = mysqli_query($conn->getLink(), $SQL);
								if($linha = mysqli_fetch_assoc($RES)) {
									$total = $linha['total'];
									echo('<small> R$ ' . number_format($total, 2, ',', '.') . '</small>');
								}
							?>
						</h4></a>
							<?php

								switch($usr->getNivel()) {
									case 0: 
									
										if(isset($_GET['vendedor']) && validaEmail($_GET['vendedor'])) {
											$SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 3 AND situacao = 0 AND lds_leads.vendedor = '" . $_GET['vendedor'] . "' ORDER BY etapa, previsao, nome"; 
										} else {
											$SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 3 AND situacao = 0 ORDER BY etapa, previsao, nome";
										}
									break;
									case 1: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 3 AND situacao = 0 ORDER BY etapa, previsao, nome"; break;
									case 2: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 3 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
									case 3: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 3 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
								}
								$RES = mysqli_query($conn->getLink(), $SQL);
								echo('<div id="lista-etapa3" class="collapse in">');
								if (mysqli_num_rows($RES) > 0) {
									while ($linha = mysqli_fetch_assoc($RES)) {
										$id = $linha['id'];
										$nome = $linha['nome'];
										$cidade = $linha['cidade'];
										$orcamento =  number_format ( $linha['valor'] , 2, ',' , '.' ) ;
										echo('<a class="painelLead " href="./leads.atualizar.php?lead=' . $id . '">');
										echo('<div class="nomeLead">' . $nome . '</div>');
										echo('<div class="cidadeLead">' . $cidade . '</div>');
										echo('<div class="orcamentoLead">R$ ' . $orcamento . '</div>');
										echo('</a>');
									}
								} else {
									//echo('<div class="alert alert-info">' . 'Nenhum orçamento cadastrado para o período' . '</div>');
								}
								echo('</div>');
							?>
					</div>
					<div id="negociações" class="grupo-leads etapa4">
						<a href="#lista-etapa4" data-toggle="collapse"><h4>
							<span>negociações</span>
							<?php
								switch($usr->getNivel()) {
									case 0: 
										if(isset($selecionado)) {
											$SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 4 AND situacao = 0 AND lds_leads.vendedor = '" . $selecionado . "' ORDER BY etapa, previsao, nome"; 
										} else {
											$SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 4 AND situacao = 0 ORDER BY etapa, previsao, nome"; 
										}
									break;
									case 1: $SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 4 AND situacao = 0 ORDER BY etapa, previsao, nome"; break;
									case 2: $SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 4 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
									case 3: $SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 4 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
								}
								$RES = mysqli_query($conn->getLink(), $SQL);
								if($linha = mysqli_fetch_assoc($RES)) {
									$total = $linha['total'];
									echo('<small> R$ ' . number_format($total, 2, ',', '.') . '</small>');
								}
							?>
						</h4></a>
							<?php

								switch($usr->getNivel()) {
									case 0:									
										if(isset($_GET['vendedor']) && validaEmail($_GET['vendedor'])) {
											$SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 4 AND situacao = 0 AND lds_leads.vendedor = '" . $_GET['vendedor'] . "' ORDER BY etapa, previsao, nome"; 
										} else {
											$SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 4 AND situacao = 0 ORDER BY etapa, previsao, nome";
										}
									break;
									case 1: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 4 AND situacao = 0 ORDER BY etapa, previsao, nome"; break;
									case 2: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 4 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
									case 3: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 4 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
								}
								$RES = mysqli_query($conn->getLink(), $SQL);
								echo('<div id="lista-etapa4" class="collapse in">');
								if (mysqli_num_rows($RES) > 0) {
									while ($linha = mysqli_fetch_assoc($RES)) {
										$id = $linha['id'];
										$nome = $linha['nome'];
										$cidade = $linha['cidade'];
										$orcamento =  number_format ( $linha['valor'] , 2, ',' , '.' ) ;
										echo('<a class="painelLead " href="./leads.atualizar.php?lead=' . $id . '">');
										echo('<div class="nomeLead">' . $nome . '</div>');
										echo('<div class="cidadeLead">' . $cidade . '</div>');
										echo('<div class="orcamentoLead">R$ ' . $orcamento . '</div>');
										echo('</a>');
									}
								} else {
									//echo('<div class="alert alert-info">' . 'Nenhuma negocia&ccedil;&atilde;o cadastrada' . '</div>');
								}
								echo('</div>');
							?>
					</div>
					<div id="fechamentos" class="grupo-leads etapa5">
						<a href="#lista-etapa5" data-toggle="collapse"><h4>
							<span>fechamentos</span>
							<?php
								switch($usr->getNivel()) {
									case 0: 
										if(isset($selecionado)) {
											$SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 5 AND situacao = 0 AND lds_leads.vendedor = '" . $selecionado . "' ORDER BY etapa, previsao, nome"; 
										} else {
											$SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 5 AND situacao = 0 ORDER BY etapa, previsao, nome"; 
										}
									break;
									case 1: $SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 5 AND situacao = 0 ORDER BY etapa, previsao, nome"; break;
									case 2: $SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 5 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
									case 3: $SQL = "SELECT SUM(valor) as total FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 5 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
								}
								$RES = mysqli_query($conn->getLink(), $SQL);
								if($linha = mysqli_fetch_assoc($RES)) {
									$total = $linha['total'];
									echo('<small> R$ ' . number_format($total, 2, ',', '.') . '</small>');
								}
							?>
						</h4></a>
							<?php

								switch($usr->getNivel()) {
									case 0: 
										if(isset($_GET['vendedor']) && validaEmail($_GET['vendedor'])) {
											$SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 5 AND situacao = 0 AND lds_leads.vendedor = '" . $_GET['vendedor'] . "' ORDER BY etapa, previsao, nome"; 
										} else {
											$SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 5 AND situacao = 0 ORDER BY etapa, previsao, nome"; 
										}										
									break;
									case 1: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE etapa = 5 AND situacao = 0 ORDER BY etapa, previsao, nome"; break;
									case 2: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 5 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
									case 3: $SQL = "SELECT lds_leads.id as 'id', nome, cidade, valor FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE (etapa = 5 AND situacao = 0) AND lds_leads.vendedor = '" . $usr->getLogin() . "' ORDER BY etapa, previsao, nome"; break;
								}
								$RES = mysqli_query($conn->getLink(), $SQL);
								echo('<div id="lista-etapa5" class="collapse in">');
								if (mysqli_num_rows($RES) > 0) {									
									while ($linha = mysqli_fetch_assoc($RES)) {
										$id = $linha['id'];
										$nome = $linha['nome'];
										$cidade = $linha['cidade'];
										$orcamento =  number_format ( $linha['valor'] , 2, ',' , '.' ) ;
										echo('<a class="painelLead " href="./leads.atualizar.php?lead=' . $id . '">');
										echo('<div class="nomeLead">' . $nome . '</div>');
										echo('<div class="cidadeLead">' . $cidade . '</div>');
										echo('<div class="orcamentoLead">R$ ' . $orcamento . '</div>');
										echo('</a>');
									}
									
								} else {
									//echo('<div class="alert alert-info">' . 'Nenhum fechamento cadastrado para o período' . '</div>');
								}
								echo('</div>');
							?>
					</div>
					
				</div>
			</div>
			

			<?php
				if(isset($selecionado)) {
					$SQL = "SELECT COUNT(lds_leads.id) AS 'qtde', tipoNegocio FROM lds_leads INNER JOIN lds_clientes ON cliente = lds_clientes.id WHERE situacao = 0 AND lds_leads.vendedor = '$selecionado' GROUP BY tipoNegocio ORDER BY tipoNegocio";
				} else {
					$SQL = "SELECT COUNT(lds_leads.id) AS 'qtde', tipoNegocio FROM lds_leads INNER JOIN lds_clientes ON cliente = lds_clientes.id WHERE situacao = 0 GROUP BY tipoNegocio ORDER BY tipoNegocio";
				}
				$RES = mysqli_query($conn->getLink(), $SQL);
				if(mysqli_num_rows($RES) > 0) {
					echo('<div id="leadTipoNegocio" ><ul class="list-group">');
					while($Linha = mysqli_fetch_assoc($RES)) {
						$Qtde = $Linha['qtde'];
						switch($Linha['tipoNegocio']){
							case 1: $Tipo = 'Açougue';break;
							case 2: $Tipo = 'Bar';break;							
							case 3: $Tipo = 'Cozinha';break;							
							case 4: $Tipo = 'Farmácia';break;				
							case 5: $Tipo = 'Horti-fruti';break;
							case 6: $Tipo = 'Lanchonete';break;							
							case 7: $Tipo = 'Mercado';break;
							case 8: $Tipo = 'Padaria';break;
							case 9: $Tipo = 'Petshop';break;
							case 10: $Tipo = 'Restaurante';break;
							case 11: $Tipo = 'Mat. para construção';break;
							default: $Tipo = 'Indefinido';break;
						}
						echo('<li class="list-group-item">' . $Tipo . '<span class="badge badge-info">' . $Qtde . '</span></li>');
					}
					echo('</ul></div>');
				}
			?>
			
		</div>		
		<?php include_once('./snippets/bottom.php'); ?>
	</body>
</html>