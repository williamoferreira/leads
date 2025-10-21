/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.8.3-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: sistema_leads
-- ------------------------------------------------------
-- Server version	11.8.3-MariaDB-0+deb13u1 from Debian

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `lds_clientes`
--

DROP TABLE IF EXISTS `lds_clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `lds_clientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `contato` varchar(100) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `telefone` varchar(15) DEFAULT NULL,
  `celular` varchar(15) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `tipoNegocio` int(11) DEFAULT NULL,
  `vendedor` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lds_clientes`
--

LOCK TABLES `lds_clientes` WRITE;
/*!40000 ALTER TABLE `lds_clientes` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `lds_clientes` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `lds_leads`
--

DROP TABLE IF EXISTS `lds_leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `lds_leads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente` int(11) NOT NULL,
  `etapa` int(11) DEFAULT 0,
  `vendedor` varchar(255) DEFAULT NULL,
  `projetista` varchar(255) DEFAULT NULL,
  `valor` double DEFAULT 0,
  `data_cadastro` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `previsao` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `data_fechamento` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `situacao` int(11) NOT NULL DEFAULT 0,
  `data_situacao` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `justificativa` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lds_leads`
--

LOCK TABLES `lds_leads` WRITE;
/*!40000 ALTER TABLE `lds_leads` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `lds_leads` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `lds_logs`
--

DROP TABLE IF EXISTS `lds_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `lds_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `log_usuario` varchar(255) DEFAULT NULL,
  `log_tabela` varchar(100) DEFAULT NULL,
  `log_registro` varchar(1000) DEFAULT NULL,
  `log_mensagem` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lds_logs`
--

LOCK TABLES `lds_logs` WRITE;
/*!40000 ALTER TABLE `lds_logs` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `lds_logs` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `lds_nivelmeta`
--

DROP TABLE IF EXISTS `lds_nivelmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `lds_nivelmeta` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(255) NOT NULL,
  `tipoparticipacao` int(11) NOT NULL DEFAULT 1,
  `valor` double NOT NULL DEFAULT 0,
  `inicio` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lds_nivelmeta`
--

LOCK TABLES `lds_nivelmeta` WRITE;
/*!40000 ALTER TABLE `lds_nivelmeta` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `lds_nivelmeta` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `lds_usuarios`
--

DROP TABLE IF EXISTS `lds_usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `lds_usuarios` (
  `email` varchar(255) NOT NULL,
  `nome` varchar(200) DEFAULT NULL,
  `senha` varchar(32) DEFAULT NULL,
  `nivel` int(11) DEFAULT -1,
  `ativado` int(11) DEFAULT 0,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lds_usuarios`
--

LOCK TABLES `lds_usuarios` WRITE;
/*!40000 ALTER TABLE `lds_usuarios` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `lds_usuarios` VALUES
('admin@admin.com','Administrador','b543374bbf044459f246e949b6b39beb',0,1);
/*!40000 ALTER TABLE `lds_usuarios` ENABLE KEYS */;
UNLOCK TABLES;
commit;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2025-10-20 22:16:40
