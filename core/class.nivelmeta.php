<?php

class class_NivelMeta
{
	private $conn;
	private $id;
	private $usuario;
	private $tipoParticipacao;
	//1: Vendedor 
	//2: projetista
	private $valor;
	private $inicio;

	////////////////////////////////
	/* REGION SETTERS */

	public function setUsuario($AValue)
	{
		$this->usuario = $AValue;
		return null;
	}

	public function setTipoParticipacao($AValue)
	{
		$this->tipoParticipacao = ($AValue == 2 ? 2 : 1);
		return null;
	}

	public function setValor($AValue)
	{
		$this->valor = $AValue;
		return null;
	}

	public function setInicio($AValue)
	{
		$this->inicio = $AValue;
		return null;
	}

	///////////////////////////////
	/* REGION GETTERS */

	public function getUsuario()
	{
		return $this->usuario;
	}

	public function getTipoParticipacao()
	{
		return $this->tipoParticipacao;
	}

	public function getValor()
	{
		return (float) $this->valor;
	}

	public function getInicio()
	{
		return $this->inicio;
	}

	public function getID()
	{
		return $this->id;
	}

	public function getTipoParticipacaoLong()
	{
		if ($this->tipoParticipacao == 1) {
			return "Vendedor";
		} else {
			return "Projetista";
		}
	}

	///////////////////////////////
	/* REGION CONSTRUTORES */

	public function __construct($conn, $ID = -1)
	{
		$this->conn = $conn;
		$this->__clear();
		if ($ID >= 0)
			$this->__load($ID);
	}

	private function __load($ID)
	{
		$SQL = "SELECT id, usuario, tipoparticipacao, valor, inicio FROM lds_nivelmeta WHERE id = '$ID'";
		$RES = mysqli_query($this->conn->getLink(), $SQL);
		if ($linha = mysqli_fetch_assoc($RES)) {
			$this->id 				= $linha['id'];
			$this->usuario 			= $linha['usuario'];
			$this->tipoParticipacao = $linha['tipoparticipacao'];
			$this->valor			= $linha['valor'];
			$this->inicio			= $linha['inicio'];
		} else {
			throw new Exception("Meta não encontrada!");
		}
		unset($linha);
		unset($RES);
		unset($SQL);
	}

	private function __clear()
	{
		$this->id = -1;
		$this->usuario = '';
		$this->tipoParticipacao = 1;
		$this->valor = 0.0;
		$this->inicio = '2010-01-01';
	}
}

// create table lds_nivelmeta (
// id int not null auto_increment primary key,
// usuario varchar(255) not null,
// tipoparticipacao int not null default 1,
// valor double not null default 0.0,
// inicio timestamp
// ) engine=innodb;
