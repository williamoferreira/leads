<?php
	include_once('./core/class.login.php');
	include_once('./core/class.dbConnection.php');
	include_once('./core/functions.php');
	$conn = new dbConnection;
	$usr = new class_login($conn);
	
	if(!$usr->logado()) {
		header("location: login.php");
	}
	
	$anoSelecionado = 2017;
	$emailSelecionado = '';
	
	if(isset($_GET['vendedor'])) {
		$emailSelecionado = $_GET['vendedor'];
	}	
		
	for($i = 1; $i <= 12; $i++) {
		$metas[$i]['valor'] = 0;
		$metas[$i]['id'] = '';
		switch($i) {
			case 1: $mes[$i]['label'] = "Janeiro";break;
			case 2: $mes[$i]['label'] = "Fevereiro";break;
			case 3: $mes[$i]['label'] = "Março";break;
			case 4: $mes[$i]['label'] = "Abril";break;
			case 5: $mes[$i]['label'] = "Maio";break;
			case 6: $mes[$i]['label'] = "Junho";break;
			case 7: $mes[$i]['label'] = "Julho";break;
			case 8: $mes[$i]['label'] = "Agosto";break;
			case 9: $mes[$i]['label'] = "Setembro";break;
			case 10: $mes[$i]['label'] = "Outubro";break;
			case 11: $mes[$i]['label'] = "Novembro";break;
			case 12: $mes[$i]['label'] = "Dezembro";break;
		}
	}
	
	if(!empty($emailSelecionado)) {
		$MSQL = "SELECT id, valor, inicio FROM lds_nivelmeta WHERE usuario = '$emailSelecionado' AND '$anoSelecionado' = YEAR(inicio) ORDER BY inicio";
		$MRES = mysqli_query($conn->getLink(), $MSQL);
		while($MLinha = mysqli_fetch_assoc($MRES)) {
			$j = date('n', strtotime($MLinha['inicio']));
			$metas[$j]['id'] = $MLinha['id'];
			$metas[$j]['valor'] = $MLinha['valor'];
		}
	}
	
	if(isset($_POST['email'])) {
		
		$Sano = $_POST['ano'];
		$Semail = $_POST['email'];
		
		$metas[1]['valor'] = (int) $_POST['meta-mes-1'];
		$metas[2]['valor'] = (int) $_POST['meta-mes-2'];
		$metas[3]['valor'] = (int) $_POST['meta-mes-3'];
		$metas[4]['valor'] = (int) $_POST['meta-mes-4'];
		$metas[5]['valor'] = (int) $_POST['meta-mes-5'];
		$metas[6]['valor'] = (int) $_POST['meta-mes-6'];
		$metas[7]['valor'] = (int) $_POST['meta-mes-7'];
		$metas[8]['valor'] = (int) $_POST['meta-mes-8'];
		$metas[9]['valor'] = (int) $_POST['meta-mes-9'];
		$metas[10]['valor'] = (int) $_POST['meta-mes-10'];
		$metas[11]['valor'] = (int) $_POST['meta-mes-11'];
		$metas[12]['valor'] = (int) $_POST['meta-mes-12'];
		
		for($i = 1;$i <= 12; $i++) {
			$SQL = "REPLACE INTO lds_nivelmeta VALUES ('" .
					$metas[$i]['id'] . "', '" . 
					$Semail . "', '" . 
					1 . "', '" . 
					$metas[$i]['valor'] . "', '" . 
					date($Sano . '-' . $i . '-1') . "')";
			$RES = mysqli_query($conn->getLink(), $SQL);
		}
	}
	
	//SQL Meta atual:
	//select * from lds_nivelmeta where ('06' >= month(inicio)) AND ('2017' >= year(inicio)) order by inicio;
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
					Configuração de metas
				</div>
			</div>
			<div>
			<?php 
				
				echo("\n" . '<div class="vmeta">');
	
				if(!empty($emailSelecionado)) {
					echo("\n" . '<form name="form-meta" id="form-meta" action="./metas.php?vendedor=' . $emailSelecionado . '" method="POST" enctype="multipart/formdata">');
				} else {
					echo("\n" . '<form name="form-meta" id="form-meta" action="./metas.php" method="POST" enctype="multipart/formdata">');
				}
				echo("\n	<h3>$nome</h3>");
				
				
				$VSQL = "SELECT email, nome FROM lds_usuarios ORDER BY nome";
				$VRES = mysqli_query($conn->getLink(), $VSQL);
				
				echo('<div class="form-group form-group-limited">');
				echo("\n" . "<select class=\"form-control selectpicker\" id=\"cbx_vendedor\" name=\"cbx_vendedor\" onchange=\"if(this.value != '') {window.location.replace('./metas.php?vendedor=' + this.value);}\">");
				echo('<option value="" disabled selected>----SELECIONE----</option>');
				while($VLinha = mysqli_fetch_assoc($VRES)) {				
					$nome = $VLinha['nome'];
					$email = $VLinha['email'];
					echo("\n" . "<option value='$email'" . (($email == $emailSelecionado) ? 'selected' : '') . ">$nome</option>");
				}
				echo("\n" . '</select>');
				echo('</div>');
				echo('<div class="form-group form-group-limited">');
				echo('<select id="cbx_ano" name="cbx_ano" class="form-control selectpicker">');
				echo('	<option value="2017" selected>2017</option>');
				echo('</select>');
				echo('</div>');
				
				echo('<div class="lista-meses">');				
				echo('<form name="frm_configuracaoMeta" id="frm_configuracaoMeta" method="POST" action="./metas.php" enctype="multipart/formdata">');
				echo('<input type="hidden" name="email" id="email" value="' . $emailSelecionado . '"/>');
				echo('<input type="hidden" name="ano" id="ano" value="' . $anoSelecionado . '"/>');
				for($i = 1; $i <= 12; $i++) {
					echo("\n" . '		<div class="listaMetas">');
					echo("\n" . '			<div class="camposMetas">');
					echo("\n" . '				<div class="colunaMeta"><label>'.$mes[$i]['label'].'</label><input name="meta-mes-'. $i .'" id="meta-mes-'. $i .'" type="number" value="' . $metas[$i]['valor'] . '" /></div>');
					echo("\n" . '			</div>');								
					echo("\n" . '		</div>');							
				}
				echo('</div>');
				
				echo("\n" . '		<div class="form-group right"><button class="btn btn-primary btn-lg" type="submit">Salvar</button></div>');	
				echo("\n" . '</form>' . "\n");
				echo("\n" . '</div>' . "\n");
				
			?>
			</div>		
		</div>		
<?php include_once('./snippets/bottom.php'); ?>

	</body>
</html>