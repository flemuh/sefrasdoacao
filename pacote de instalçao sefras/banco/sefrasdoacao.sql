-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: 08-Mar-2016 às 02:06
-- Versão do servidor: 10.1.10-MariaDB
-- PHP Version: 5.6.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sefrasdoacao`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `atendente`
--

CREATE TABLE `atendente` (
  `IDAtendente` int(11) NOT NULL,
  `Nome` varchar(20) NOT NULL,
  `Nivel` int(11) NOT NULL,
  `Usuario` varchar(200) NOT NULL,
  `Senha` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `doacao`
--

CREATE TABLE `doacao` (
  `IDDoacao` int(11) NOT NULL,
  `IDDoador` int(11) NOT NULL,
  `IDAtendente` int(11) NOT NULL,
  `DataAtendimento` date NOT NULL,
  `DataRetirada` date NOT NULL,
  `EnderecoRetirada` varchar(100) NOT NULL,
  `TamanhoDoacao` varchar(20) NOT NULL,
  `Observacao` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `doador`
--

CREATE TABLE `doador` (
  `IDDoador` int(11) NOT NULL,
  `Nome` varchar(200) NOT NULL,
  `DataNascimento` date NOT NULL,
  `Telefone` varchar(30) NOT NULL,
  `TelefoneOpcional` varchar(30) DEFAULT NULL,
  `Email` varchar(100) NOT NULL,
  `Rua` varchar(150) NOT NULL,
  `Bairro` varchar(20) NOT NULL,
  `Numero` smallint(6) NOT NULL,
  `CEP` int(11) NOT NULL,
  `Cidade` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `itemdoado`
--

CREATE TABLE `itemdoado` (
  `IDItemDoado` int(11) NOT NULL,
  `IDDoacao` int(11) NOT NULL,
  `IDProduto` int(11) NOT NULL,
  `Descricao` varchar(250) NOT NULL,
  `Quantidade` int(11) NOT NULL,
  `UnidadeMedida` varchar(10) NOT NULL,
  `Valor` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `motorista`
--

CREATE TABLE `motorista` (
  `IDMotorista` int(11) NOT NULL,
  `Nome` varchar(100) NOT NULL,
  `CNH` char(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `produto`
--

CREATE TABLE `produto` (
  `IDProduto` int(11) NOT NULL,
  `Descricao` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `veiculo`
--

CREATE TABLE `veiculo` (
  `IDVeiculo` int(11) NOT NULL,
  `Placa` char(8) NOT NULL,
  `Modelo` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `viagem`
--

CREATE TABLE `viagem` (
  `IDViagem` int(11) NOT NULL,
  `IDMotorista` int(11) NOT NULL,
  `IDVeiculo` int(11) NOT NULL,
  `DataViagem` date NOT NULL,
  `HoraSaida` time NOT NULL,
  `HoraChegada` time NOT NULL,
  `KMInicial` int(11) NOT NULL,
  `KMFinal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `atendente`
--
ALTER TABLE `atendente`
  ADD PRIMARY KEY (`IDAtendente`);

--
-- Indexes for table `doacao`
--
ALTER TABLE `doacao`
  ADD PRIMARY KEY (`IDDoacao`),
  ADD KEY `FK_Doacao_Doador` (`IDDoador`),
  ADD KEY `FK_Doacao_Atendente` (`IDAtendente`);

--
-- Indexes for table `doador`
--
ALTER TABLE `doador`
  ADD PRIMARY KEY (`IDDoador`);

--
-- Indexes for table `itemdoado`
--
ALTER TABLE `itemdoado`
  ADD PRIMARY KEY (`IDItemDoado`),
  ADD KEY `FK_ItemDoado_Doacao` (`IDDoacao`),
  ADD KEY `FK_ItemDoado_Produto` (`IDProduto`);

--
-- Indexes for table `motorista`
--
ALTER TABLE `motorista`
  ADD PRIMARY KEY (`IDMotorista`);

--
-- Indexes for table `produto`
--
ALTER TABLE `produto`
  ADD PRIMARY KEY (`IDProduto`);

--
-- Indexes for table `veiculo`
--
ALTER TABLE `veiculo`
  ADD PRIMARY KEY (`IDVeiculo`);

--
-- Indexes for table `viagem`
--
ALTER TABLE `viagem`
  ADD PRIMARY KEY (`IDViagem`),
  ADD KEY `FK_Viagem_Motorista` (`IDMotorista`),
  ADD KEY `FK_Viagem_Veiculo` (`IDVeiculo`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `atendente`
--
ALTER TABLE `atendente`
  MODIFY `IDAtendente` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `doacao`
--
ALTER TABLE `doacao`
  MODIFY `IDDoacao` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `doador`
--
ALTER TABLE `doador`
  MODIFY `IDDoador` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `itemdoado`
--
ALTER TABLE `itemdoado`
  MODIFY `IDItemDoado` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `motorista`
--
ALTER TABLE `motorista`
  MODIFY `IDMotorista` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `produto`
--
ALTER TABLE `produto`
  MODIFY `IDProduto` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `veiculo`
--
ALTER TABLE `veiculo`
  MODIFY `IDVeiculo` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `viagem`
--
ALTER TABLE `viagem`
  MODIFY `IDViagem` int(11) NOT NULL AUTO_INCREMENT;
--
-- Constraints for dumped tables
--

--
-- Limitadores para a tabela `doacao`
--
ALTER TABLE `doacao`
  ADD CONSTRAINT `FK_Doacao_Atendente` FOREIGN KEY (`IDAtendente`) REFERENCES `atendente` (`IDAtendente`),
  ADD CONSTRAINT `FK_Doacao_Doador` FOREIGN KEY (`IDDoador`) REFERENCES `doador` (`IDDoador`);

--
-- Limitadores para a tabela `itemdoado`
--
ALTER TABLE `itemdoado`
  ADD CONSTRAINT `FK_ItemDoado_Doacao` FOREIGN KEY (`IDDoacao`) REFERENCES `doacao` (`IDDoacao`),
  ADD CONSTRAINT `FK_ItemDoado_Produto` FOREIGN KEY (`IDProduto`) REFERENCES `produto` (`IDProduto`);

--
-- Limitadores para a tabela `viagem`
--
ALTER TABLE `viagem`
  ADD CONSTRAINT `FK_Viagem_Motorista` FOREIGN KEY (`IDMotorista`) REFERENCES `motorista` (`IDMotorista`),
  ADD CONSTRAINT `FK_Viagem_Veiculo` FOREIGN KEY (`IDVeiculo`) REFERENCES `veiculo` (`IDVeiculo`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
