<?php
	include_once('./core/log.php');
	class class_cliente {
		private $conn;
		private $id;
		private $Nome;
		private $Contato;
		private $Cidade;
		private $Telefone;
		private $Celular;
		private $EMail;
		private $TipoNegocio;
		private $Vendedor;
		private $MODE;
		
		public function __construct($conn, $id = -1) {
			$this->conn = $conn;
			$this->__clear();
			if ($id >= 0) {
				$this->__load($id);
			}
		}		
		
		private function __clear() {
			$this->Nome = '';
			$this->Cidade = '';
			$this->Contato = '';
			$this->TipoNegocio = '';
			$this->Telefone = '';
			$this->Celular = '';
			$this->EMail = '';
			$this->Vendedor = '';
			$this->MODE = 'INS';
		}
		
		private function __load($id) {
			$SQL = "SELECT id, nome, contato, cidade, telefone, celular, email, tipoNegocio, vendedor FROM lds_clientes WHERE id = '$id'";
			
			$res = mysqli_query($this->conn->getLink(), $SQL);
			if ($linha = mysqli_fetch_assoc($res)) {
				$this->id = $linha['id'];
				$this->Nome = $linha['nome'];
				$this->Contato = $linha['contato'];
				$this->Cidade = $linha['cidade'];
				$this->TipoNegocio = $linha['tipoNegocio'];
				$this->Telefone = $linha['telefone'];
				$this->Celular = $linha['celular'];
				$this->EMail = $linha['email'];
				$this->Vendedor = $linha['vendedor'];
				$this->MODE = 'EDT';
			} else {
				throw new Exception("Erro ao abrir cliente [$id]!");
			}
		}
		
		public function setNome($AValue) {
			$this->Nome = $AValue;
			return null;
		}
		
		public function setCidade($AValue) {
			$this->Cidade = $AValue;
			return null;
		}
		
		public function setTipoNegocio($AValue) {
			$this->TipoNegocio = $AValue;
			return null;
		}
		
		public function setTelefone($AValue) {
			$this->Telefone = $AValue;
			return null;
		}
		
		public function setCelular($AValue) {
			$this->Celular = $AValue;
		}
		
		public function setEMail($AValue) {
			$this->EMail = $AValue;
		}
		
		public function setContato($AValue) {
			$this->Contato = $AValue;
		}
		
		public function setVendedor($AValue) {
			$this->Vendedor = $AValue;
		}
		
		public function getID() {
			return $this->id;
		}
		
		public function getNome() {
			return $this->Nome;
		}
		
		public function getContato() {
			return $this->Contato;
		}
		
		public function getCidade() {
			return $this->Cidade;
		}
		
		public function getTelefone() {
			return $this->Telefone;
		}
		
		public function getCelular() {
			return $this->Celular;
		}
		
		public function getEMail() {
			return $this->EMail;
		}
		
		public function getTipoNegocio() {
			return $this->TipoNegocio;
		}
		
		public function getVendedor(){
			return $this->Vendedor;
		}
		
		public function getTipoNegocioLong() {
			switch ($this->TipoNegocio) {
				case 1: return 'Açougue'; break;
				case 2: return 'Bar'; break;
				case 3: return 'Cozinha'; break;
				case 4: return 'Farm&aacute;cia'; break;
				case 5: return 'Horti-fruti'; break;
				case 6: return 'Lanchonete'; break;
				case 7: return 'Mercado'; break;
				case 8: return 'Padaria'; break;
				case 9: return 'Petshop'; break;
				case 10: return 'Restaurante'; break;
				case 11: return 'Materiais para construção'; break;
				default: throw new Exception("Tipo de negócio inválido! [$this->TipoNegocio]"); break;
			}
		}	
		
		private function __save() {
			$SQL = "INSERT INTO lds_clientes (nome, contato, cidade, telefone, celular, email, tipoNegocio, vendedor) VALUES ('$this->Nome', '$this->Contato', '$this->Cidade', '$this->Telefone', '$this->Celular', '$this->EMail', '$this->TipoNegocio', '$this->Vendedor')";
			
			$res = mysqli_query($this->conn->getLink(), $SQL);
			
			if (mysqli_errno($this->conn->getLink())) {
				addToLog("Erro ao salvar novo cliente!");
				throw new Exception ('Erro ao salvar novo cliente!');
			} else {
				$this->id =  mysqli_insert_id($this->conn->getLink());
				$this->MODE = 'EDT';
				return null;				
			}
		}
		
		private function __update() {
			$SQL = "UPDATE lds_clientes SET nome = '$this->Nome', contato = '$this->Contato', cidade = '$this->Cidade', tipoNegocio = '$this->TipoNegocio', telefone = '$this->Telefone', celular = '$this->Celular', email = '$this->EMail', vendedor = '$this->Vendedor' WHERE id = '$this->id'";
			$res = mysqli_query($this->conn->getLink(), $SQL);	
			
			if (mysqli_errno($this->conn->getLink())) {
				addToLog("Erro ao salvar novo cliente!" . " | " . mysqli_error($this->conn->getLink()));
				throw new Exception ('Erro ao atualizar cliente!');
			}
		}
		
		public function Salvar() {
			if ($this->MODE == 'INS') {
				$this->__save();
				$this->MODE = 'EDT';
			} else {
				$this->__update();
				$this->MODE = 'EDT';
			}
		}
		
	}

?>