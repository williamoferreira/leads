<?php
	include_once('./core/class.login.php');
	include_once('./core/class.dbConnection.php');
	$conn = new dbConnection;
	$usr = new class_login($conn);
	if(!$usr->logado()) {
		header("location: login.php");
	}
	if($usr->getNivel() != 0) {
		header("location: leads.php");
	}
	
	if($usr->getNivel() != 0) {
		$selecionado = $usr->getLogin();
	}
	

function clientesPorTipo($AValue = '') {
	//Clientes por tipo
	$conn = new dbConnection;
	if(!empty($AValue)) {
		$SQL = "SELECT COUNT(lds_leads.id) AS 'qtde', tipoNegocio FROM lds_leads INNER JOIN lds_clientes ON cliente = lds_clientes.id WHERE situacao = 0 AND lds_leads.vendedor = '$selecionado' GROUP BY tipoNegocio ORDER BY tipoNegocio";
	} else {
		$SQL = "SELECT COUNT(lds_leads.id) AS 'qtde', tipoNegocio FROM lds_leads INNER JOIN lds_clientes ON cliente = lds_clientes.id WHERE situacao = 0 GROUP BY tipoNegocio ORDER BY tipoNegocio";
	}
	
	$RES = mysqli_query($conn->getLink(), $SQL);
	if(mysqli_num_rows($RES) > 0) {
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
			echo(",\n					['$Tipo', $Qtde]");
		}
	}
	return false;
}
	
function prevsPorVendedor() {
	$conn = new dbConnection;
	$SQL = "SELECT lds_usuarios.nome AS 'nome', lds_leads.vendedor AS 'email', SUM(lds_leads.valor) AS 'valor' FROM lds_leads INNER JOIN lds_usuarios ON lds_leads.vendedor = lds_usuarios.email WHERE lds_leads.situacao = 0 GROUP BY lds_leads.vendedor";
	$RES = mysqli_query($conn->getLink(), $SQL);
	while($linha = mysqli_fetch_assoc($RES)) {
		$Nome = $linha['nome'];
		$Valor = $linha['valor'];
		echo(",\n					['$Nome', $Valor]");
	}
	return false;
}

function vendasPorMes() {
	$conn = new dbConnection;
	$SQL = "SELECT lds_usuarios.nome AS 'vendedor', SUM(lds_leads.valor) AS 'total', MONTH(data_situacao) AS 'mes' FROM  lds_leads INNER JOIN 	lds_usuarios ON lds_usuarios.email = lds_leads.vendedor WHERE lds_leads.situacao = 1 AND YEAR(data_situacao) = 2017 GROUP BY lds_leads.vendedor, mes";
	$RES = mysqli_query($conn->getLink(), $SQL);
	while($linha = mysqli_fetch_assoc($RES)) {
		$vendedor = $linha['vendedor'];
		$total = $linha['total'];
		switch($linha['mes']) {
			case 1: $mes = 'Jan'; break;
			case 2: $mes = 'Fev'; break;
			case 3: $mes = 'Mar'; break;
			case 4: $mes = 'Abr'; break;
			case 5: $mes = 'Mai'; break;
			case 6: $mes = 'Jun'; break;
			case 7: $mes = 'Jul'; break;
			case 8: $mes = 'Ago'; break;
			case 9: $mes = 'Set'; break;
			case 10: $mes = 'Out'; break;
			case 11: $mes = 'Nov'; break;
			case 12: $mes = 'Dez'; break;
		}
		$mes = $linha['mes'];
		echo(",\n					['$vendedor', $total, '$mes']");
	}
	return false;
}

function leadsPorEtapa() {
	$conn = new dbConnection();
	$SQL = "SELECT etapa, count(id) AS 'total' FROM lds_leads WHERE etapa < 6 GROUP BY etapa";
	$RES = mysqli_query($conn->getLink(), $SQL);
	while($linha = mysqli_fetch_assoc($RES)) {
		switch($linha['etapa']) {
			case 0: $etapa = 'alvo'; break;
			case 1: $etapa = 'atendimento'; break;
			case 2: $etapa = 'projeto'; break;
			case 3: $etapa = 'orçamento'; break;
			case 4: $etapa = 'negociação'; break;
			case 5: $etapa = 'fechamento'; break;
		}
		//$etapa = $linha['etapa'];
		$total = $linha['total'];
		echo(",\n					['$etapa', $total]");
	}
	return false;
}

function graficoMetas($vendedor) {
	$conn = new dbConnection;
	$dados = [];
	
	for($i = 1; $i <= 12; $i++) {
		
		$MSQL = "SELECT valor FROM lds_nivelmeta WHERE usuario = '$vendedor' AND (MONTH(inicio) = '$i' AND YEAR(inicio) = '2017')";
		$MRES = mysqli_query($conn->getLink(), $MSQL);
		
		if(mysqli_num_rows($MRES) == 1) {
			$mlinha = mysqli_fetch_assoc($MRES);
			$meta = $mlinha['valor'];
		} else {
			$meta = 0;
		}
		
		$ASQL = "SELECT sum(valor) AS 'valor' FROM lds_leads WHERE situacao = 1 AND (YEAR(data_situacao) = '2017' AND MONTH(data_situacao) = '$i') AND vendedor = '$vendedor'";
		$ARES = mysqli_query($conn->getLink(), $ASQL);
		
		if(mysqli_num_rows($ARES) == 1) {
			$alinha = mysqli_fetch_assoc($ARES);
			$alcancado = $alinha['valor'];
			if(is_null($alcancado)) {
				$alcancado = 0;				
			}
		} else {		
			$alcancado = 0;
		}
		
		switch($i) {
			case 1: $mes = 'Jan'; break;
			case 2: $mes = 'Fev'; break;
			case 3: $mes = 'Mar'; break;
			case 4: $mes = 'Abr'; break;
			case 5: $mes = 'Mai'; break;
			case 6: $mes = 'Jun'; break;
			case 7: $mes = 'Jul'; break;
			case 8: $mes = 'Ago'; break;
			case 9: $mes = 'Set'; break;
			case 10: $mes = 'Out'; break;
			case 11: $mes = 'Nov'; break;
			case 12: $mes = 'Dez'; break;
		}
		
		echo(",\n					['$mes', $alcancado, $meta]");
		
		//$dados[$i] = array('vendedor' => $email, 'nome' => $nome, 'meta' => $meta, 'alcancado' => $alcancado);
	}
	
	return false;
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
					Estat&iacute;sticas
				</div>
			</div>
			<div id="clientesPorTipo" class="areaGrafico"></div>
			<div id="prevsVendedor" class="areaGrafico"></div>
			<div id="fechamentosMes" class="areaGrafico"></div>
			<div id="leadsPorEtapa" class="areaGrafico"></div>
<?php
	$SQL = "SELECT email FROM lds_usuarios WHERE ativado = 1";
	$RES = mysqli_query($conn->getLink(), $SQL);
	while($linha = mysqli_fetch_assoc($RES)) {
		$idGrafico = md5('graficoMetas' . $linha['email']);
		echo('			<div id="' . $idGrafico . '" class="areaGrafico"></div>' . "\n");
	}
?>
		</div>
		
		
		<?php include_once('./snippets/bottom.php'); ?>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
		<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
		<script type="text/javascript">
			google.charts.load('current', {'packages':['corechart']});
			google.charts.setOnLoadCallback(drawCharts);
			function drawCharts() {
/* Tipos de negócio */
				var options = {
					title: 'Tipos de negócio'
				};

				var data = google.visualization.arrayToDataTable([
					['Tipo', 'QTDE']
					<?php echo(clientesPorTipo()); ?>]);
				
				var chart = new google.visualization.PieChart(document.getElementById('clientesPorTipo'));
				chart.draw(data, options);
				
/* Previsão por vendedor */
				var options = {
					title: 'Previsão por vendedor'
				};
				var data = google.visualization.arrayToDataTable([
					['Nome', 'Valor']
					<?php echo(prevsPorVendedor()); ?>]);
					
				var prevsVendedor = new google.visualization.ColumnChart(document.getElementById("prevsVendedor"));
				prevsVendedor.draw(data, options);
				
/* Vendas por mês */
				var options = {
					title: 'Vendas por mês'
				};
				var data = google.visualization.arrayToDataTable([
					['Vendedor', 'Vendido', 'Mês']
					<?php echo(vendasPorMes()) ?>]);
					
				var fechamentosMes = new google.visualization.PieChart(document.getElementById('fechamentosMes'));
				fechamentosMes.draw(data, options);

/* Alvos por etapa */
				var options = {
					title: 'Alvos por etapa'
				};
				var data = google.visualization.arrayToDataTable([
					['Etapa', 'Total']
					<?php echo(leadsPorEtapa()) ?>]);
					
				var leadsPorEtapa = new google.visualization.PieChart(document.getElementById('leadsPorEtapa'));
				leadsPorEtapa.draw(data, options);
				
/* Desempenho dos vendedores */				
<?php
	$SQL = "SELECT nome, email FROM lds_usuarios WHERE ativado = 1";
	$RES = mysqli_query($conn->getLink(), $SQL);
	while($linha = mysqli_fetch_assoc($RES)) {
		$idGrafico = md5('graficoMetas' . $linha['email']);
		echo("				var options = {" . "\n");
		echo("					title: 'Desempenho: " . $linha['nome'] . "'," . "\n");
		echo("					hAxis: {title: 'Meses'}," . "\n");
		echo("					seriesType: 'bars'," . "\n");
		echo("					series: {1: {type: 'line'}}" . "\n");
		echo("				};" . "\n");
		echo("				var data = google.visualization.arrayToDataTable([" . "\n");
		echo("					['Mês', 'Alcançado', 'Meta']" . "\n");
		echo(graficoMetas($linha['email']) . "\n");
		echo('				]);' . "\n");
		echo('				var graficoMetas = new google.visualization.ComboChart(document.getElementById("' . $idGrafico . '"));' . "\n");
		echo('				graficoMetas.draw(data, options);' . "\n");
	}
?>
	
			}
			
		</script>


		
	</body>
</html>