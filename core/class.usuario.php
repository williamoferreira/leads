<?php
	include_once("./core/log.php");
	class class_usuario {
		private $conn;
		private $login;
		private $nome;
		private $senha;
		private $nivel;
		private $ativado;
		private $mode;

		public function getNome() {
			return $this->nome;
		}
		
		public function getLogin() {
			return $this->login;
		}
		
		public function getAtivadoShort() {
			return ($this->ativado == 1);
		}
		
		public function getAtivadoLong() {
			if ($this->ativado == 1) {
				return "ativado";
			} else {
				return "desativado";
			}
		}
		
		public function getNivel() {
			return $this->nivel;
		}
		
		public function getNivelLong() {
			switch ($this->nivel) {
				case 0: return ("Gestor"); break;
				case 1: return ("Projetista"); break;
				case 2: return ("Vendedor"); break;
				case 3: return ("Telemarketing"); break;
			}
		}
		
		public function setNome($nome) {
			$this->nome = ucwords(utf8_encode(strtolower(stripslashes($nome))));
			return null;
		}
		
		public function setLogin($login) {
			$this->login = utf8_encode(strtolower(stripslashes($login)));
			return null;
		}
		
		public function setSenha($senha1, $senha2) {
			if(md5('pb1010dgA' . $senha1) == md5('pb1010dgA' . $senha2)) {
				$this->senha = md5('pb1010dgA' . $senha1);
				return null;
			} else {
				addToLog("Senhas não conferem");
				throw new Exception("Senhas digitadas não conferem!");
			}
		}
		
		public function setNivel($nivel) {
			switch ($nivel) {
				case 0 : $this->nivel = 0; break;
				case 1 : $this->nivel = 1; break;
				case 2 : $this->nivel = 2; break;
				case 3 : $this->nivel = 3; break;
				default: $this->nivel = 99; break;
			}
		}
		
		public function setAtivado($value) {
			$this->ativado = ($value == 1 ? 1 : 0);
		}
		
		private function _insert($user) {
			$sql = "INSERT INTO lds_usuarios (email, nome, senha, nivel, ativado) VALUES ('$this->login', '$this->nome', '$this->senha', '$this->nivel', '$this->ativado')";		
			$res = mysqli_query($this->conn->getLink(), $sql);
			if (mysqli_errno($this->conn->getLink())) {
				addToLog("Erro ao inserir usuário! : " . mysqli_errno($this->conn->getLink()) . ' -> ' . mysqli_error($this->conn->getLink()));
				throw new Exception('Erro ao inserir usuário!');
			} else {
				$this->mode = 'UPD';
			}
		}
		
		private function _update($user) {
			$sql = "UPDATE lds_usuarios SET nome = '$this->nome', nivel = '$this->nivel', ativado = '$this->ativado', senha = '$this->senha' WHERE email = '$this->login'";
			$res = mysqli_query($this->conn->getLink(), $sql);
		}
		
		public function save($user) {
			switch($this->mode) {
				case 'INS' : $this->_insert($user); break;
				case 'UPD' : $this->_update($user); break;
			}
		}
		
		public function __construct($conn, $login = "") {
			
			$this->conn = $conn;
		
			if(trim($login) == "") {
				$this->nome = "Não definido";
				$this->login = "undefined";
				$this->senha = "Não definido";
				$this->nivel = 99;
				$this->ativado = 0;
				$this->mode = 'INS';
			} else {
				$sql = "SELECT nome, email, senha, ativado, nivel FROM lds_usuarios WHERE email = '$login' LIMIT 1";
				$res = mysqli_query($this->conn->getLink(), $sql);
				if($linha = mysqli_fetch_array($res)) {
					$this->nome = $linha['nome'];
					$this->login =  $linha['email'];
					$this->senha = $linha['senha'];
					$this->nivel = $linha['nivel'];
					$this->ativado = $linha['ativado'];
					$this->mode = 'UPD';
				}
			}
		}
		
		public function reload() {
			$sql = "SELECT nome, email, senha, ativado FROM lds_usuarios WHERE email = '$this->login'";
			$res = mysqli_query($this->conn->getLink(), $sql);
			if($linha = mysqli_fetch_array($res)) {
				$this->nome = $linha['nome'];
				$this->login =  $linha['email'];
				$this->senha = $linha['senha'];
				$this->nivel = $linha['nivel'];
				$this->ativado = $linha['ativado'];
			}
		}
		
		public function getHistorico($limit = 0) {
			try {
				$sql = 'SELECT log_id, log_hora, log_mensagem FROM est_log WHERE log_usuario = "' . $this->login . '" ORDER BY log_hora DESC';
				if($limit > 0) { $sql .= ' LIMIT ' . $limit; }
				$res = mysqli_query($this->conn->getLink(), $sql);
				$contador = 0;
				$aux = array();
				while($linha = mysqli_fetch_array($res)) {
					$aux[$contador++] = array('id' => $linha['log_id'], 'hora' => $linha['log_hora'], 'mensagem' => $linha['log_mensagem']);
				}
				return $aux;
			} catch (Exception $e) {
				addToLog('Erro ao buscar histórico do usuário ' . $this->login, $e->getMessage());
				throw new Exception('Erro ao buscar histórico do usuário ' . $this->login);
			}
		}
		
	}
	
	
?>