<?php
include_once('./core/log.php');
class dbConnection
{
	private $dbLogin = 'root';
	private $dbPass = '';
	private $dbServer = 'localhost';
	private $dbName = 'sistema_leads';
	private $Link = null;
	private $timeZone = 'America/Sao_Paulo';
	private $staticSalt = 'd110e1bad11b6044471a35362296ce37';
	private $sessionName = 'TESTE_LEADS';

	public function LoadConfigDefault()
	{
		$this->dbLogin  = 'root';
		$this->dbPass   = '';
		$this->dbServer = 'localhost';
		$this->dbName   = 'sistema_leads';
	}

	public function getLink()
	{
		return $this->Link;
	}

	function loadEnv()
	{
		$envFilePath = $_SERVER['DOCUMENT_ROOT'] . '/.env';

		if (!file_exists($envFilePath)) {
			throw new Exception(".env file not found at: " . $envFilePath);
		}
		$envFileValues = parse_ini_file($envFilePath, FALSE, INI_SCANNER_TYPED);
		if ($envFileValues) {
			$this->dbLogin		= $envFileValues['DATABASE_USERNAME'] ? $envFileValues['DATABASE_USERNAME'] : $this->dbLogin;
			$this->dbPass		= $envFileValues['DATABASE_PASSWORD'] ? $envFileValues['DATABASE_PASSWORD'] : $this->dbPass;
			$this->dbServer		= $envFileValues['DATABASE_SERVER'] ? $envFileValues['DATABASE_SERVER'] : $this->dbServer;
			$this->dbName		= $envFileValues['DATABASE_SCHEMA'] ? $envFileValues['DATABASE_SCHEMA'] : $this->dbName;
			$this->timeZone		= $envFileValues['TIMEZONE'] ? $envFileValues['TIMEZONE'] : $this->timeZone;
			$this->staticSalt	= $envFileValues['STATIC_SALT'] ? $envFileValues['STATIC_SALT'] : $this->staticSalt;
			$this->sessionName	= $envFileValues['SESSION_NAME'] ? $envFileValues['SESSION_NAME'] : $this->sessionName;
		}
	}


	public function __construct()
	{

		$this->LoadConfigDefault();
		$this->loadEnv();

		date_default_timezone_set($this->timeZone);
		session_name(md5($this->sessionName));
		session_start();

		error_reporting(E_ALL ^ E_NOTICE);

		$this->Link = mysqli_connect($this->dbServer, $this->dbLogin, $this->dbPass, $this->dbName) or die("OOPS! <br> Database Connection problems! Does your passport Ok on the air port?");
		mysqli_set_charset($this->Link, "utf8");
	}

	public function getSessionName()
	{
		return $this->sessionName;
	}

	public function getTimeZone()
	{
		return $this->timeZone;
	}

	public function getStaticSalt()
	{
		return $this->staticSalt;
	}
}
