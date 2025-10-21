<?php
include_once('./core/class.login.php');
include_once('./core/class.dbConnection.php');
$conn = new dbConnection;
$usr = new class_login($conn);
if (!$usr->logado()) {
	header("location: ./login.php");
}
/*	
	switch(date('m')) {
		case 01: $mes = 'Janeiro'; break;
		case 02: $mes = 'Fevereiro'; break;
		case 03: $mes = 'Março'; break;
		case 04: $mes = 'Abril'; break;
		case 05: $mes = 'Maio'; break;
		case 06: $mes = 'Junho'; break;
		case 07: $mes = 'Julho'; break;
		case 08: $mes = 'Agosto'; break;
		case 09: $mes = 'Setembro'; break;
		case 10: $mes = 'Outubro'; break;
		case 11: $mes = 'Novembro'; break;
		case 12: $mes = 'Dezembro'; break;
		default: $mes = 'Indefinido';
	}
*/
$mes = date('l');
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
			<div id="subtitulo">
				dashboard
			</div>
		</div>
		<div class="lista-resumo">
			<label>Alvos por etapa neste m&ecirc;s de <?php echo ($mes); ?></label>
			<?php
			$SQL = "SELECT etapa, count(id) as 'total' FROM lds_leads WHERE MONTH(previsao) = MONTH(NOW()) AND YEAR(previsao) = YEAR(NOW()) GROUP BY etapa;";
			$RES = mysqli_query($conn->getLink(), $SQL);
			if (mysqli_num_rows($RES) == 0) {
				echo ('<div class="alert alert-info">' . 'Nenhum lead cadastrado para este m&ecirc;s' . '</div>');
			} else {
				echo ('<ul class="list-group">');
				while ($linha = mysqli_fetch_assoc($RES)) {
					switch ($linha['etapa']) {
						case 0:
							$etapa = 'leads';
							break;
						case 1:
							$etapa = 'atendimentos';
							break;
						case 2:
							$etapa = 'projetos';
							break;
						case 3:
							$etapa = 'orçamentos';
							break;
						case 4:
							$etapa = 'negociações';
							break;
						case 5:
							$etapa = 'fechamentos';
							break;
					}
					$total = $linha['total'];
					echo ('<li class="list-group-item">' . $etapa . '<span class="badge">' . $total . '</span></li>');
				}
				echo ('</ul>');
			}
			?>
		</div>


		<div class="lista-resumo">
			<label>Alvos por situação</label>
			<?php
			$SQL = "SELECT situacao, count(id) as 'total' FROM lds_leads WHERE MONTH(data_situacao) = MONTH(NOW()) AND YEAR(data_situacao) = YEAR(NOW()) GROUP BY situacao ORDER BY situacao DESC;";
			$RES = mysqli_query($conn->getLink(), $SQL);
			if (mysqli_num_rows($RES) == 0) {
				echo ('<div class="alert alert-info">' . 'Nenhum lead cadastrado para este m&ecirc;s' . '</div>');
			} else {
				echo ('<ul class="list-group">');
				while ($linha = mysqli_fetch_assoc($RES)) {
					switch ($linha['situacao']) {
						case -1:
							$situacao = 'Rejeitados';
							break;
						case 0:
							$situacao = 'em andamento';
							break;
						case 1:
							$situacao = 'Fechados';
							break;
					}
					$total = $linha['total'];
					echo ('<li class="list-group-item">' . $situacao . '<span class="badge">' . $total . '</span></li>');
				}
				echo ('</ul>');
			}
			?>
		</div>


	</div>
	<?php include_once('./snippets/bottom.php'); ?>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
</body>

</html>