<?php
class class_login
{
	private $conn;
	private $userName;
	private $fullName;
	private $nivel;

	public function getNomeCompleto()
	{
		return $this->fullName;
	}

	public function getLogin()
	{
		return $this->userName;
	}

	public function getNivel()
	{
		return $this->nivel;
	}

	public function setNomeCompleto($nome)
	{
		$this->fullName = mb_convert_encoding(stripslashes($nome), 'UTF-8', 'ISO-8859-1');
	}

	public function setUserName($login)
	{
		$this->userName = mb_convert_encoding(stripslashes($login), 'UTF-8', 'ISO-8859-1');
	}

	public function setNovaSenha($senhaAtual, $senhaNova)
	{
		$hashAnterior = md5($this->conn->getStaticSalt() . $senhaAtual);
		$hashNovo = md5($this->conn->getStaticSalt() . $senhaNova);

		$sql = "UPDATE lds_usuarios SET senha = '$hashNovo' WHERE email = '$this->userName' AND senha = '$hashAnterior';";
		$res = mysqli_query($this->conn, $sql);
	}

	public function logado()
	{
		$login = explode('|', $_SESSION[$this->conn->getSessionName()]['login']);
		if (isset($login[1])) {
			return (md5($this->conn->getStaticSalt() . $login[1]) == $login[0]);
		} else {
			return false;
		}
	}

	public function loginSistema($login, $senha)
	{
		$hash = md5($this->conn->getStaticSalt() . $senha);
		$login = strtolower(stripslashes($login));
		$sql = "SELECT email, nome, ativado, nivel FROM lds_usuarios WHERE ativado = '1' AND senha = '$hash' AND email = '$login' ";
		addToLog($sql);
		$res = mysqli_query($this->conn->getLink(), $sql);
		if (mysqli_num_rows($res) == 1) {
			$linha = mysqli_fetch_array($res);
			$this->userName = $linha['email'];
			$this->fullName = $linha['nome'];
			$this->nivel = $linha['nivel'];
			$_SESSION[$this->conn->getSessionName()]['login'] = md5($this->conn->getStaticSalt() . $this->userName) . '|' . $this->userName;
			return true;
		} else {
			return false;
		}
	}

	private function autoLogin($login, $hash)
	{
		$sql = "SELECT email, nome, ativado, nivel FROM lds_usuarios WHERE ativado = '1' AND email = '$login' AND senha = '$hash' ";
		$res = mysqli_query($this->conn->getLink(), $sql);
		if (mysqli_num_rows($res) == 1) {
			$linha = mysqli_fetch_array($res);
			$this->userName = $linha['email'];
			$this->fullName = $linha['nome'];
			$this->nivel = $linha['nivel'];
			$_SESSION[$this->conn->getSessionName()]['login'] = md5($this->conn->getStaticSalt() . $this->userName) . '|' . $this->userName;
			return true;
		} else {
			return false;
		}
	}

	public function logOut()
	{
		$this->userName = "";
		$this->fullName = "";
		$this->nivel = 99;
		$_SESSION[$this->conn->getSessionName()]['login'] = '';
	}

	public function __construct($conn)
	{
		$this->conn = $conn;

		if (!isset($_SESSION[$this->conn->getSessionName()]['login'])) {
			$_SESSION[$this->conn->getSessionName()]['login'] = '';
		}

		if ($_SESSION[$this->conn->getSessionName()]['login'] == '') {
			$this->userName = "";
			$this->fullName = "";
		} else {
			$login = explode('|', $_SESSION[$this->conn->getSessionName()]['login']);
			if (md5($this->conn->getStaticSalt() . $login[1]) == $login[0]) {
				$aux = $login[1];
				$sql = "SELECT email, nome, nivel, ativado FROM lds_usuarios WHERE ativado = '1' AND email = '$aux'";
				$res = mysqli_query($this->conn->getLink(), $sql);
				if (mysqli_num_rows($res) == 1) {
					$linha = mysqli_fetch_array($res);
					$this->userName = $linha['email'];
					$this->fullName = $linha['nome'];
					$this->nivel = $linha['nivel'];
					$_SESSION[$this->conn->getSessionName()]['login'] = md5($this->conn->getStaticSalt() . $this->userName) . '|' . $this->userName;
				} else {
					addToLog('SESSION FAIL');
					$this->logOut();
					header("Location: index.php");
					// throw new Exception("SESSION FAIL - " . $_SESSION[$this->conn->getSessionName()]['login']);
				}
			} else {
				addToLog('SESSION FAIL');
				throw new Exception("SESSION HACK - " . $_SESSION[$this->conn->getSessionName()]['login']);
			}
		}
	}
}
