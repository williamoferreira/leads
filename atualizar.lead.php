<?php
	
	if (!(isset($_GET['lead']))) {
		header('location: ./leads.php');
	} else {
		include_once('./core/class.dbConnection.php');
		include_once('./core/class.lead.php');
		include_once('./core/class.usuario.php');
		include_once('./core/class.clientes.php');
		include_once('./core/class.login.php');
		$conn = new dbConnection;
		$usr = new class_login($conn);
		
		if(!$usr->logado()) {
			header("location: ./login.php");
		}
		
		$codigo = (int) $_GET['lead'];
		
		$lead = new class_lead($conn, $codigo);
		
		$cliente = new class_cliente($conn, $lead->getCliente());
		$usuario = new class_usuario($conn, $lead->getVendedor());
		
		if(isset($_POST['hdn_lead'])) {
			$lead->setVendedor($_POST['cbx_vendedor']);
			$lead->setProjetista($_POST['cbx_projetista']);
			$lead->setValor($_POST['edt_orcamento']);
			$lead->setEtapa($_POST['rdo_etapa']);
			$lead->setSituacao($_POST['rdo_situacao']);
			$lead->setPrevisao($_POST['txt_previsao']);
			$lead->Salvar();
			header('Location: ./leads.php');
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
				<?php
					switch($lead->getEtapa()) {
						case 0: echo('				<div id="subtitulo" class="toolbarWide etapa0">Contato</div>');break;
						case 1: echo('				<div id="subtitulo" class="toolbarWide etapa1">Contato</div>');break;
						case 2: echo('				<div id="subtitulo" class="toolbarWide etapa2">Contato</div>');break;
						case 3: echo('				<div id="subtitulo" class="toolbarWide etapa3">Contato</div>');break;
						case 4: echo('				<div id="subtitulo" class="toolbarWide etapa4">Contato</div>');break;
						case 5: echo('				<div id="subtitulo" class="toolbarWide etapa5">Contato</div>');break;
						case 6: echo('				<div id="subtitulo" class="toolbarWide etapa6">Contato</div>');break;
					}
				?>
			</div>

			<form action="./atualizar.lead.php?lead=<?php echo($codigo); ?>" method="post" name="frm_atualizarlead" id="frm_atualizarlead">
				<input type="hidden" name="hdn_lead" id="hdn_lead" value="<?php echo($codigo); ?>" />
				
				<div class="form-group">
					<label for="txt_nome" >Nome</label>
					<input type="text" id="edt_nome" name="edt_nome" class="form-control" placeholder="Nome" readonly value="<?php echo($cliente->getNome()); ?>" />
				</div>
				
				<div class="form-group">
					<label for="txt_cidade" >Cidade</label>
					<input type="text" id="edt_cidade" name="edt_cidade" class="form-control" placeholder="Cidade" readonly value="<?php echo($cliente->getCidade()); ?>" />
				</div>

				<div class="form-group">
					<label for="txt_telefone" >Telefone</label>
					<input type="tel" id="edt_telefone" name="edt_telefone" class="form-control" placeholder="Telefone" maxlength="15" data-mask="(00) 0000-0000" data-mask-selectonfocus="true" readonly value="<?php echo($cliente->getTelefone()); ?>"/>
				</div>

				<div class="form-group">
					<label for="lbl_tipoNegocio" >Tipo de negócio</label>
					<input type="tel" id="edt_tipoNegocio" name="edt_tipoNegocio" class="form-control" placeholder="Tipo de negócio" readonly value="<?php echo($cliente->getTipoNegocioLong()); ?>"/>
				</div>
				
				<div class="form-group">
					<label for="cbx_vendedor">Vendedor</label>
					<select name="cbx_vendedor" id="cbx_vendedor" class="form-control">
						<option value="-1">Não informado</option>
						<?php
							$ListaUsuarios = "SELECT nome, email FROM lds_usuarios ORDER BY nome";
							$RES = mysqli_query($conn->getLink(), $ListaUsuarios);
							while ($linha = mysqli_fetch_assoc($RES)) {
									echo('						<option value="' . $linha['email'] .'"' . (($linha['email'] == $lead->getVendedor()) ? ' selected ' : '') . '>' . $linha['nome'] . '</option>' . "\n");
								}
						?>
					</select>
				</div>
				
				<div class="form-group">
					<label for="cbx_projetista">Projetsita</label>
					<select name="cbx_projetista" id="cbx_projetista" class="form-control">
						<option value="-1">Não informado</option>
						<?php
							$ListaUsuarios = "SELECT nome, email FROM lds_usuarios ORDER BY nome";
							$RES = mysqli_query($conn->getLink(), $ListaUsuarios);
							while ($linha = mysqli_fetch_assoc($RES)) {
									echo('						<option value="' . $linha['email'] .'"' . (($linha['email'] == $lead->getProjetista()) ? ' selected ' : '') . '>' . $linha['nome'] . '</option>' . "\n");
								}
						?>
					</select>
				</div>
				
				<div class="form-group">
					<label for="txt_orcamento">Or&ccedil;amento</label>
					<div class="input-group">
						<span class="input-group-addon">R$</span>
						<input type="number" id="edt_orcamento" name="edt_orcamento" class="form-control" placeholder="Orçamento" value="<?php echo($lead->getValor()); ?>" />
						<span class="input-group-addon">,00</span>
					</div>
				</div>
				
				<div class="form-group">
					<label for="txt_previsao">Previs&atilde;o</label>
					<input type="date" id="txt_previsao" name="txt_previsao" class="form-control" placeholder="Previs&atilde;o de fechamento">
				</div>
				
				<div class="form-group fieldsetBox">
					<label>Estágio atual</label>
					<div id="radio-group-etapa" name="radio-group-etapa">
						<input type="radio" name="rdo_etapa" id="rdo_etapa0" class="radio-etapa" value="0" class="rdo_etapa" <?php if($lead->getEtapa() == '0') {echo 'checked';} ?> /><label id="lbl_etapa0" name="lbl_etapa0" for="rdo_etapa0" class="label-etapa"></label>
						<input type="radio" name="rdo_etapa" id="rdo_etapa1" class="radio-etapa" value="1" class="rdo_etapa" <?php if($lead->getEtapa() == '1') {echo 'checked';} ?>/><label id="lbl_etapa1" name="lbl_etapa1" for="rdo_etapa1" class="label-etapa"></label>
						<input type="radio" name="rdo_etapa" id="rdo_etapa2" class="radio-etapa" value="2" class="rdo_etapa" <?php if($lead->getEtapa() == '2') {echo 'checked';} ?>/><label id="lbl_etapa2" name="lbl_etapa2" for="rdo_etapa2" class="label-etapa"></label>
						<input type="radio" name="rdo_etapa" id="rdo_etapa3" class="radio-etapa" value="3" class="rdo_etapa" <?php if($lead->getEtapa() == '3') {echo 'checked';} ?>/><label id="lbl_etapa3" name="lbl_etapa3" for="rdo_etapa3" class="label-etapa"></label>
						<input type="radio" name="rdo_etapa" id="rdo_etapa4" class="radio-etapa" value="4" class="rdo_etapa" <?php if($lead->getEtapa() == '4') {echo 'checked';} ?>/><label id="lbl_etapa4" name="lbl_etapa4" for="rdo_etapa4" class="label-etapa"></label>
						<input type="radio" name="rdo_etapa" id="rdo_etapa5" class="radio-etapa" value="5" class="rdo_etapa" <?php if($lead->getEtapa() == '5') {echo 'checked';} ?>/><label id="lbl_etapa5" name="lbl_etapa5" for="rdo_etapa5" class="label-etapa"></label>
					</div>
					<div id="legenda-etapa" name="legenda-etapa">
						<?php
							switch($lead->getEtapa()) {
								case '0': echo('lead');break;
								case '1': echo('atendimento');break;
								case '2': echo('projeto');break;
								case '3': echo('orçamento');break;
								case '4': echo('negociação');break;
								case '5': echo('fechamento');break;
								default: echo('&nbsp;');
							}
						?>
					</div>
				</div>
				
				<div id="radio-group-situacao" name="radio-group-situacao">
					<input type="radio" name="rdo_situacao" id="rdo_situacao1" value="-1" class="radio_situacao" <?php if($lead->getSituacao() == -1) echo('checked'); ?> /><label for="rdo_situacao1" class="label-situacao">rejeitado</label>
					<input type="radio" name="rdo_situacao" id="rdo_situacao2" value="0" class="radio_situacao" <?php if($lead->getSituacao() == 0) echo('checked'); ?> /><label for="rdo_situacao2" class="label-situacao">em an&aacute;lise</label>
					<input type="radio" name="rdo_situacao" id="rdo_situacao3" value="1" class="radio_situacao" <?php if($lead->getSituacao() == 1) echo('checked'); ?> /><label for="rdo_situacao3" class="label-situacao">aprovado</label>
				</div>
				
				<button class="btn btn-primary btn-block btn-lg" type="submit" value="avancar" >atualizar lead</button>
				
			</form>
<script src="//cdn.jsdelivr.net/webshim/1.14.5/polyfiller.js"></script>
<script language="javascript">
var radios = document.querySelectorAll('input[type=radio][name="rdo_etapa"]');

function changeHandler(event) {
	switch(this.value) {
		case '0': document.getElementById('legenda-etapa').innerHTML  = 'lead';console.log('lead');break;
		case '1': document.getElementById('legenda-etapa').innerHTML  = 'atendimento';console.log('atendimento');break;
		case '2': document.getElementById('legenda-etapa').innerHTML  = 'projeto';console.log('projeto');break;
		case '3': document.getElementById('legenda-etapa').innerHTML  = 'orçamento';console.log('orçamento');break;
		case '4': document.getElementById('legenda-etapa').innerHTML  = 'negociação';console.log('negociação');break;
		case '5': document.getElementById('legenda-etapa').innerHTML  = 'fechamento';console.log('fechamento');break;
		default : document.getElementById('legenda-etapa').innerHTML  = '';
	}
}

Array.prototype.forEach.call(radios, function(radio) {
   radio.addEventListener('change', changeHandler);
});

webshim.setOptions("forms-ext", {
	"date": {
		"openOnFocus": true,
		"calculateWidth": false,
		"popover": {
			"position": {
				"my": "left middle",
				"at": "right middle"
			},
			"appendTo": "element",
			"inline": "fade"
		}
	}
});
webshims.polyfill('forms forms-ext');
$.webshims.formcfg = {
en: {
    dFormat: '-',
    dateSigns: '-',
    patterns: {
        d: "yy-mm-dd"
    }
}
};
</script>

		</div>		
		<?php include_once('./snippets/bottom.php'); ?>
	</body>
</html>