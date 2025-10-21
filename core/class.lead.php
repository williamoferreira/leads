<?php
include_once('./core/log.php');
// PHPMailer removido pq essa versão não é compatível com PHP mais moderno....
// include_once('./core/phpmailer/PHPMailerAutoload.php');

class class_lead
{
	private $conn;
	private $id;
	private $MODE;
	private $cliente;
	private $etapa;
	private $vendedor;
	private $projetista;
	private $valor;
	private $previsao;
	private $situacao;
	private $justificativa;
	private $dataSituacao;
	private $dataCadastro;
	private $dataFechamento;

	private $notificarVendedor;
	private $notificarProjetista;

	public function __construct($conn, $id = '')
	{
		$this->conn = $conn;
		$this->notificarVendedor = 0;
		$this->notificarProjetista = 0;
		if ($id > 0) {
			$this->__load($id);
		} else {
			$this->__clear();
		}
	}

	private function __clear()
	{
		$this->id = -1;
		$this->MODE = 'INS';
		$this->cliente = -1;
		$this->vendedor = '';
		$this->projetista = '';
		$this->etapa = 0;
		$this->valor = (float) 0.0;
		$this->previsao = "0";
		$this->situacao = 0;
		$this->dataSituacao = "0";
		$this->dataCadastro = '0000-00-00 00:00:00';
		$this->justificativa = "0";
		$this->dataFechamento = '0000-00-00';
	}

	private function __load($id)
	{
		$SQL = "SELECT id, cliente, vendedor, projetista, etapa, valor, data_cadastro, previsao, situacao, data_situacao, justificativa, data_fechamento FROM lds_leads WHERE id = '$id'";

		$res = mysqli_query($this->conn->getLink(), $SQL);
		$linha = mysqli_fetch_assoc($res);

		$this->cliente = (int) $linha['cliente'];
		$this->etapa = $linha['etapa'];
		$this->valor = (float) $linha['valor'];
		$this->vendedor = $linha['vendedor'];
		$this->projetista = $linha['projetista'];
		$this->previsao = $linha['previsao'];
		$this->situacao = $linha['situacao'];
		$this->dataSituacao = $linha['data_situacao'];
		$this->dataCadastro = $linha['data_cadastro'];
		$this->justificativa = $linha['justificativa'];
		$this->dataFechamento = $linha['data_fechamento'];
		$this->id = $linha['id'];
		$this->MODE = 'EDT';
	}


	public function setVendedor($AValue)
	{
		if ($this->vendedor != $AValue) {
			$this->vendedor = $AValue;
			$this->notificarVendedor = 1;
		}
		return null;
	}

	public function setProjetista($AValue)
	{
		if ($this->projetista != $AValue) {
			$this->projetista = $AValue;
			$this->notificarProjetista = 1;
		}
		return null;
	}

	public function setValor($AValue)
	{
		$this->valor = $AValue;
		return null;
	}

	public function setPrevisao($AValue)
	{
		$this->previsao = $AValue;
		return null;
	}

	public function setEtapa($AValue)
	{
		switch ($AValue) {
			case 0:
				$this->etapa = 0;
				break;
			case 1:
				$this->etapa = 1;
				$this->setDataCadastro(date('Y-m-d H:i:s'));
				break;
			case 2:
				$this->etapa = 2;
				break;
			case 3:
				$this->etapa = 3;
				break;
			case 4:
				$this->etapa = 4;
				break;
			case 5:
				$this->etapa = 5;
				break;
			default:
				throw new Exception("Código de etapa inválido [$AValue]!");
		}
	}

	public function setDataFechamento($AValue)
	{
		$aux = strtotime($AValue);
		$this->dataFechamento = date('Y-m-d', $aux);
	}

	public function setCliente($AValue)
	{
		$this->cliente = $AValue;
		return null;
	}

	public function setSituacao($AValue)
	{
		if ($AValue != $this->situacao) {
			$this->dataSituacao = date('Y-m-d H:i:s');
			switch ($AValue) {
				case 1:
					$this->situacao = 1;
					break;
				case -1:
					$this->situacao = -1;
					break;
				default:
					$this->situacao = 0;
			}
		}
	}

	public function setDataCadastro($AValue)
	{
		if ($this->dataCadastro == '0000-00-00 00:00:00') {
			$this->dataCadastro = $AValue;
		}
	}

	public function setJustificativa($AValue)
	{
		$this->justificativa = htmlentities($AValue, ENT_QUOTES, 'UTF-8');
	}

	public function getCliente()
	{
		return $this->cliente;
	}

	public function getEtapa()
	{
		return $this->etapa;
	}

	public function getEtapaLong()
	{
		switch ($this->etapa) {
			case 0:
				return "Lead";
				break;
			case 1:
				return "Atendimento";
				break;
			case 2:
				return "Projeto";
				break;
			case 3:
				return "Orçamento";
				break;
			case 4:
				return "Negociação";
				break;
			case 5:
				return "Fechamento";
				break;
		}
	}

	public function getVendedor()
	{
		return $this->vendedor;
	}

	public function getProjetista()
	{
		return $this->projetista;
	}

	public function getValor()
	{
		if ($this->valor == 0) {
			return "";
		} else {
			return $this->valor;
		}
	}

	public function getPrevisao()
	{
		return $this->previsao;
	}

	public function getDataFechamento()
	{
		return $this->dataFechamento;
	}

	public function getSituacao()
	{
		return $this->situacao;
	}

	public function getDataCadastro()
	{
		return $this->dataCadastro;
	}

	public function getJustificativa()
	{
		if ($this->justificativa == 0) {
			return '';
		} else {
			return $this->justificativa;
		}
	}

	public function getID()
	{
		return $this->id;
	}

	private function __save()
	{
		$SQL = "INSERT INTO lds_leads (cliente, etapa, vendedor, projetista, valor, previsao, situacao, data_situacao, data_cadastro, justificativa, data_fechamento) VALUES ('$this->cliente', '$this->etapa', '$this->vendedor', '$this->projetista', '$this->valor', '$this->previsao', '$this->situacao', '$this->dataSituacao', '$this->dataCadastro', '$this->justificativa', '$this->dataFechamento')";
		$res = mysqli_query($this->conn->getLink(), $SQL);
		if (mysqli_errno($this->conn->getLink())) {
			addToLog("Erro ao salvar novo cliente!");
			throw new Exception('Erro ao salvar novo cliente!');
		} else {
			$this->id =  mysqli_insert_id($this->conn->getLink());
			$this->MODE = 'EDT';

			//$this->sendEMail();

			return null;
		}
	}

	private function __update()
	{
		$SQL = "UPDATE lds_leads SET cliente = '$this->cliente', etapa = '$this->etapa', vendedor = '$this->vendedor', projetista = '$this->projetista', valor = '$this->valor', previsao = '$this->previsao', situacao = '$this->situacao', data_situacao = '$this->dataSituacao', data_cadastro = '$this->dataCadastro', justificativa = '$this->justificativa', data_fechamento = '$this->dataFechamento' WHERE id = '$this->id'";
		$res = mysqli_query($this->conn->getLink(), $SQL);
		if (mysqli_errno($this->conn->getLink())) {
			addToLog("Erro ao atualizar lead! | " . $SQL);
			throw new Exception("Erro ao atualizar lead! [$this->id]");
		}
	}

	private function __delete()
	{
		if ($this->MODE != "EDT") {
			throw new Exception("Nenhum lead aberto para exclusão!");
		}

		$SQL = "DELETE FROM lds_leads WHERE id = '$this->id'";
		$RES = mysqli_query($this->conn->getLink(), $SQL);
		if (mysqli_error($this->conn->getLink())) {
			addToLog("Erro ao excluir lead! [$this->id]");
			throw new Exception("Erro ao excluir lead! [$this->id]");
		}
	}

	private function sendEMail()
	{
		return null;
	}

	public function Salvar()
	{
		if ($this->MODE == 'INS') {
			$this->__save();
		} else {
			$this->__update();
		}
	}

	public function Excluir()
	{
		$this->__delete();
	}
}
