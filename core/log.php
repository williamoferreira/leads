<?php
	function addToLog($message) {
		$handle = fopen($_SERVER['DOCUMENT_ROOT'] . '/estoque.log', 'a+');
		fwrite($handle, date('Y-m-d H:i:s -> ') . $message . "\n");
		fclose($handle);
	}
	
	function addToDBLog($conn, $user, $registro, $tabela, $mensagem) {
		$sql = "INSERT INTO est_log (log_usuario, log_tabela, log_registro, log_mensagem) VALUES ('$user', '$tabela', '$registro', '$mensagem')";
		$res = mysqli_query($conn, $sql);
	}
?>