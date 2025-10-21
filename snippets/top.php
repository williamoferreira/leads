
		<div id="barraTitulo">
			<div id="logoSite">
				<a href="./"><img height="24" width="24" src="./images/638884156448635569.png" id="iconeSite" /><span>Empresa Ma&ccedil;&atilde;</span></a>
			</div>
			<div id="usuario">
				<a href="./painel.controle.php"><span><?php echo($usr->getNomeCompleto()); ?></span></a><a href="./logout.php"><img src="./images/icon-logout.png" /></a>
			</div>
		</div>
		
		<div id="barraFerramentas">
<?php
	switch($usr->getNivel()) {
		case 0: 
?>
			<div id="leads" class="toolbarButton"><a href="./leads.php"><div class="icone"></div><span>Alvos</span></a></div>
			<div id="contatos" class="toolbarButton"><a href="./contatos.php"><div class="icone"></div><span>Contatos</span></a></div>
			<div id="telemarketing" class="toolbarButton"><a href="./telemarketing.php"><div class="icone"></div><span>Telemarketing</span></a></div>
			<div id="estatisticas" class="toolbarButton"><a href="./estatisticas.php"><div class="icone"></div><span>Estat&iacute;sticas</span></a></div>
			<div id="config" class="toolbarButton"><a href="./configuracoes.php"><div class="icone"></div><span>Configura&ccedil;&otilde;es</span></a></div>
<?php
		break;
		case 1: 
?>
			<div i="leads" class="toolbarButton"><a href="./leads.php"><div class="icone"></div><span>Alvos</span></a></div>
			<div id="contatos" class="toolbarButton"><a href="./contatos.php"><div class="icone"></div><span>Contatos</span></a></div>
<?php
		break;
		case 2: 
?>
			<div id="leads" class="toolbarButton"><a href="./leads.php"><div class="icone"></div><span>Alvos</span></div>
			<div id="contatos" class="toolbarButton"><a href="./contatos.php"><div class="icone"></div><span>Contatos</span></a></div>
<?php
		break;
		case 3: 
?>
			<div id="contatos" class="toolbarButton"><a href="./contatos.php"><div class="icone"></div><span>Contatos</span></a></div>
			<div id="telemarketing" class="toolbarButton"><a href="./telemarketing.php"><div class="icone"></div><span>Telemarketing</span></a></div>
<?php 
		break;
	} //fim switch
?>
	
<?php
	// <div class="toolbarColumn">
		// <div id="caixaPesquisa">
			// <form>
				// <input type="text" placeholder="pesquise aqui..." />
				// <button><img src="./images/btn_search.png" /></button>
			// </form>
		// </div>
	// </div>
?>
		</div>
	
