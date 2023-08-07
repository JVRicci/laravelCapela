-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 16-Maio-2023 às 21:31
-- Versão do servidor: 10.4.27-MariaDB
-- versão do PHP: 8.2.0

create database bancocapela;
use bancocapela;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `bancocapela`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `anoscatequeses`
--

CREATE TABLE `anoscatequeses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ano` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `anoscatequeses`
--

INSERT INTO `anoscatequeses` (`id`, `ano`) VALUES
(1, '1° Ano'),
(5, '1° Ano de Crisma'),
(2, '2° Ano'),
(6, '2° Ano de Crisma'),
(3, '3° Ano'),
(7, '3° Ano de Crisma'),
(4, '4° Ano');

-- --------------------------------------------------------

--
-- Estrutura da tabela `catequistas`
--

CREATE TABLE `catequistas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `idContato` bigint(20) UNSIGNED NOT NULL,
  `idEndereco` bigint(20) UNSIGNED NOT NULL,
  `idTurma` int(11) DEFAULT NULL,
  `nome` varchar(255) NOT NULL,
  `nascimento` date NOT NULL,
  `ativo` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `catequistas`
--

INSERT INTO `catequistas` (`id`, `idContato`, `idEndereco`, `idTurma`, `nome`, `nascimento`, `ativo`, `created_at`, `updated_at`) VALUES
(1, 3, 3, 0, 'Ana Maria de Souza', '1998-02-20', 'Ativo', '2022-07-21 20:14:47', '2022-07-21 20:14:47');

-- --------------------------------------------------------

--
-- Estrutura da tabela `catequizandos`
--

CREATE TABLE `catequizandos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `idContato` bigint(20) UNSIGNED NOT NULL,
  `idEndereco` bigint(20) UNSIGNED NOT NULL,
  `idResponsavel` bigint(20) UNSIGNED NOT NULL,
  `idTurma` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `nascimento` date NOT NULL,
  `ativo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `catequizandos`
--

INSERT INTO `catequizandos` (`id`, `idContato`, `idEndereco`, `idResponsavel`, `idTurma`, `nome`, `nascimento`, `ativo`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 2, 1, 'Janaina', '2022-02-03', 'Ativo', '2022-07-21 19:44:59', '2022-10-13 20:38:42'),
(2, 5, 5, 3, 1, 'Matheus', '1999-07-25', 'Ativo', '2022-07-25 21:10:51', '2022-10-13 20:38:48'),
(3, 6, 6, 4, 0, 'Ana Maria de Souza', '2222-02-20', 'Ativo', '2022-07-25 23:08:49', '2022-10-13 22:30:01'),
(4, 7, 7, 5, 1, 'Larissa Chaves', '2005-01-02', 'Ativo', '2022-07-26 23:05:57', '2023-03-23 05:58:04'),
(5, 10, 10, 6, 1, 'James Aparecido', '2019-03-22', 'Ativo', '2023-03-23 05:48:53', '2023-03-23 05:48:53');

-- --------------------------------------------------------

--
-- Estrutura da tabela `contas`
--

CREATE TABLE `contas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `valor` varchar(255) DEFAULT NULL,
  `categoria` varchar(255) DEFAULT NULL,
  `fornecedor` varchar(255) DEFAULT NULL,
  `vencimento` varchar(255) DEFAULT NULL,
  `responsavel` varchar(255) DEFAULT NULL,
  `pagamento` date DEFAULT NULL,
  `formaPagamento` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `contas`
--

INSERT INTO `contas` (`id`, `descricao`, `valor`, `categoria`, `fornecedor`, `vencimento`, `responsavel`, `pagamento`, `formaPagamento`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Pacote de feijão', '10,50', 'Unico', 'Ana karla', '2022-12-30', 'ANA MARIA DE SOUZA RICCI', '2022-12-30', 'dinheiro', 'Pago', '2022-11-04 20:40:57', '2022-12-30 21:17:58');

-- --------------------------------------------------------

--
-- Estrutura da tabela `contatos`
--

CREATE TABLE `contatos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `telefone` varchar(255) NOT NULL,
  `celular` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `contatos`
--

INSERT INTO `contatos` (`id`, `telefone`, `celular`, `email`, `created_at`, `updated_at`) VALUES
(1, '(17)9887-7665', '(17)98877-665', 'anamaria@gmail.com', '2022-07-21 19:44:17', '2022-07-21 19:44:17'),
(2, '(17)9887-7665', '(17)98877-665', 'anamaria@gmail.com', '2022-07-21 19:44:59', '2022-07-21 19:44:59'),
(3, '(17)9887-7665', '(17)98877-665', 'anamaria@gmail.com', '2022-07-21 20:14:47', '2022-07-21 20:14:47'),
(4, '(17)9887-7665', '(17)98877-665', 'anamaria@gmail.com', '2022-07-21 20:57:44', '2022-10-13 20:20:00'),
(5, '(17)9887-7665', '(11)11112-2222', 'anamaria@gmail.com', '2022-07-25 21:10:51', '2022-07-25 21:10:51'),
(6, '(17)9887-7665', '(17)98877-665', 'anamaria@gmail.com', '2022-07-25 23:08:49', '2022-07-25 23:08:49'),
(7, '(17)9887-7665', '(17)98877-665', 'anamaria@gmail.com', '2022-07-26 23:05:57', '2022-07-26 23:05:57'),
(8, '(17)9883-5932', '(22)22222-2222', 'jvricci99@gmail.com', '2022-12-09 22:47:49', '2022-12-09 22:47:49'),
(9, '(00)0000-0000', '(98)83593-24', 'jvricci99@gmail.com', '2022-12-09 22:48:52', '2022-12-09 22:48:52'),
(10, '(17)9883-5932', '(22)22222-2222', 'jvricci99@gmail.com', '2023-03-23 05:48:53', '2023-03-23 05:48:53');

-- --------------------------------------------------------

--
-- Estrutura da tabela `dizimistas`
--

CREATE TABLE `dizimistas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `idContato` bigint(20) UNSIGNED NOT NULL,
  `idEndereco` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(255) NOT NULL,
  `nascimento` date NOT NULL,
  `cpf` varchar(255) NOT NULL,
  `estadoCivil` varchar(255) NOT NULL,
  `tipoCasamento` varchar(255) DEFAULT NULL,
  `conjuge` varchar(255) DEFAULT NULL,
  `conjugeNascimento` varchar(255) DEFAULT NULL,
  `ativo` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `dizimistas`
--

INSERT INTO `dizimistas` (`id`, `idContato`, `idEndereco`, `nome`, `nascimento`, `cpf`, `estadoCivil`, `tipoCasamento`, `conjuge`, `conjugeNascimento`, `ativo`, `created_at`, `updated_at`) VALUES
(1, 4, 4, 'Ana Maria de Souza', '1998-11-05', '111.222.333-44', 'casado', 'igreja', 'James Aparecido Riccii', '1234-02-02', 'Ativo', '2022-07-21 20:57:44', '2022-10-13 20:20:00'),
(2, 8, 8, 'James Aparecido de Souza Ricci', '1996-05-01', '111.111.111-11', 'solteiro', 'nenhum', NULL, NULL, 'Ativo', '2022-12-09 22:47:49', '2022-12-09 22:47:49'),
(3, 9, 9, 'Joao Vitor de Souza Ricci', '1998-11-05', '450.489.688-59', 'solteiro', 'nenhum', NULL, NULL, 'Ativo', '2022-12-09 22:48:52', '2022-12-09 22:48:52');

-- --------------------------------------------------------

--
-- Estrutura da tabela `dizimos`
--

CREATE TABLE `dizimos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `idDizimista` bigint(20) UNSIGNED NOT NULL,
  `qtdRecebida` varchar(255) NOT NULL,
  `dataRecebimento` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `dizimos`
--

INSERT INTO `dizimos` (`id`, `idDizimista`, `qtdRecebida`, `dataRecebimento`, `created_at`, `updated_at`) VALUES
(5, 3, '10,50', '2022-12-09', '2022-12-09 22:49:15', '2022-12-09 22:49:15'),
(8, 2, '20,60', '1998-11-10', '2022-12-09 22:51:12', '2022-12-09 22:51:12'),
(9, 1, '20,60', '2022-12-09', '2022-12-09 23:30:26', '2022-12-09 23:30:26'),
(12, 1, '20,60', '2022-12-09', '2022-12-10 00:26:10', '2022-12-10 00:26:10'),
(14, 1, '20,60', '2022-12-09', '2022-12-10 01:00:07', '2022-12-10 01:00:07'),
(15, 2, '20,30', '2022-12-09', '2022-12-10 03:47:13', '2022-12-10 03:47:13'),
(16, 2, '10,50', '2222-02-20', '2022-12-10 03:47:28', '2022-12-10 03:47:28'),
(17, 2, '50', '2022-05-05', '2022-12-10 03:47:42', '2022-12-10 03:47:42');

-- --------------------------------------------------------

--
-- Estrutura da tabela `doacoes`
--

CREATE TABLE `doacoes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `idDoador` bigint(20) UNSIGNED NOT NULL,
  `descricao` varchar(255) NOT NULL,
  `destino` varchar(255) NOT NULL,
  `dataRecebimento` date NOT NULL,
  `tipoDoacao` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `doacoes`
--

INSERT INTO `doacoes` (`id`, `idDoador`, `descricao`, `destino`, `dataRecebimento`, `tipoDoacao`, `created_at`, `updated_at`) VALUES
(4, 2, 'Pacote de Arroz', 'Comunidade', '2022-01-03', 'Material', '2023-01-03 23:58:49', '2023-01-03 23:58:49'),
(5, 3, 'Pacote de feijão 2', 'Comunidade', '2022-03-02', 'Material', '2023-01-04 00:10:37', '2023-01-04 00:10:37'),
(8, 5, 'Teste', 'Externo', '2023-01-04', 'Material', '2023-01-04 22:07:56', '2023-01-04 22:07:56'),
(9, 5, 'teste 2', 'Comunidade', '2023-01-04', 'Material', '2023-01-04 22:08:14', '2023-01-04 22:08:14'),
(13, 4, 'Pacote de Carne', 'Externo', '2023-01-20', 'Espécie', '2023-01-20 23:19:15', '2023-01-20 23:19:15'),
(14, 4, 'Pacote de feijão', 'Comunidade', '2022-12-20', 'Espécie', '2023-01-21 00:54:23', '2023-01-21 00:54:23');

-- --------------------------------------------------------

--
-- Estrutura da tabela `doadores`
--

CREATE TABLE `doadores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `doadores`
--

INSERT INTO `doadores` (`id`, `nome`, `created_at`, `updated_at`) VALUES
(1, 'João', '2022-07-21 20:56:35', '2022-07-21 20:56:35'),
(2, 'James Aparecido Ricci', '2022-11-02 05:27:18', '2022-11-02 05:27:18'),
(3, 'Leonardo', '2022-12-03 21:33:20', '2022-12-03 21:33:20'),
(4, 'Leonardo', '2022-12-03 21:33:23', '2022-12-03 21:33:23'),
(5, 'Leeo', '2022-12-03 21:33:54', '2022-12-03 21:33:54');

-- --------------------------------------------------------

--
-- Estrutura da tabela `encontros`
--

CREATE TABLE `encontros` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `idTurma` bigint(20) UNSIGNED NOT NULL,
  `descricao` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `encontros`
--

INSERT INTO `encontros` (`id`, `idTurma`, `descricao`, `created_at`, `updated_at`) VALUES
(1, 2, 'Primeiro encontro do ano', '2022-07-26 23:09:39', '2022-07-26 23:09:39'),
(2, 2, 'Segundo encontro do ano', '2022-07-26 23:11:08', '2022-07-26 23:11:08'),
(3, 1, 'Primeiro Encontro do Ano', '2022-10-13 20:53:35', '2022-10-13 20:53:35'),
(9, 1, 'Segundo encontro do Ano', '2022-10-18 21:39:27', '2022-10-18 21:39:27'),
(10, 1, 'Terceiro encontro', '2022-10-18 21:39:42', '2022-10-18 21:39:42'),
(11, 1, 'Quarto encontro', '2022-10-18 21:39:58', '2022-10-18 21:39:58'),
(14, 1, '6° encontro', '2022-11-04 22:44:08', '2022-11-04 22:44:08'),
(15, 1, 'Primeiro Encontro do Ano', '2023-03-23 05:49:12', '2023-03-23 05:49:12');

-- --------------------------------------------------------

--
-- Estrutura da tabela `enderecos`
--

CREATE TABLE `enderecos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `endereco` varchar(50) NOT NULL,
  `cep` varchar(10) NOT NULL,
  `numero` varchar(10) NOT NULL,
  `cidade` varchar(50) NOT NULL,
  `bairro` varchar(50) NOT NULL,
  `uf` varchar(3) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `enderecos`
--

INSERT INTO `enderecos` (`id`, `endereco`, `cep`, `numero`, `cidade`, `bairro`, `uf`, `created_at`, `updated_at`) VALUES
(1, 'Rua 25 de Outubro', '14787-255', '20', 'Barretos', 'Derby Club', 'SP', '2022-07-21 19:44:17', '2022-07-21 19:44:17'),
(2, 'Rua 25 de Outubro', '14787-255', '20', 'Barretos', 'Derby Club', 'SP', '2022-07-21 19:44:59', '2022-07-21 19:44:59'),
(3, 'Rua 25 de Outubro', '14787-255', '20', 'Barretos', 'Derby Club', 'SP', '2022-07-21 20:14:47', '2022-07-21 20:14:47'),
(4, 'Rua 25 de Outubro', '14787-255', '20', 'Barretos', 'Derby Club', 'SP', '2022-07-21 20:57:44', '2022-10-13 20:20:00'),
(5, 'Alameda Indonésia', '14755-555', '36', 'Barretos', 'Califórnia', 'SP', '2022-07-25 21:10:51', '2022-07-25 21:10:51'),
(6, 'Rua 25 de Outubru', '14787-255', '35', 'Barretos', 'Derby Club', 'SP', '2022-07-25 23:08:49', '2022-07-25 23:08:49'),
(7, 'Alameda Indonésia', '14787-255', '20', 'Barretos', 'Derby Club', 'SP', '2022-07-26 23:05:57', '2022-07-26 23:05:57'),
(8, 'Rua 25 de Dezembro', '14787-244', '5', 'Barretos', 'Derby', 'SP', '2022-12-09 22:47:49', '2022-12-09 22:47:49'),
(9, 'Rua 25 de Dezembro', '14787-244', '25', 'Barretos', 'Derby', 'SP', '2022-12-09 22:48:52', '2022-12-09 22:48:52'),
(10, 'Rua 25 de Dezembro', '14787-244', '129', 'Barretos', 'Los Angeles', 'SP', '2023-03-23 05:48:53', '2023-03-23 05:48:53');

-- --------------------------------------------------------

--
-- Estrutura da tabela `eventos`
--

CREATE TABLE `eventos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `idResponsavel` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(255) NOT NULL,
  `data` date NOT NULL,
  `descricao` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `eventos`
--

INSERT INTO `eventos` (`id`, `idResponsavel`, `nome`, `data`, `descricao`, `created_at`, `updated_at`) VALUES
(1, 1, 'Festa de São João', '2022-08-30', 'Festa oitunina de São João', '2022-07-22 18:10:23', '2022-07-22 18:10:23'),
(2, 1, 'Ano novo Chines', '2023-01-05', 'Ano novo chines', '2022-11-08 17:09:31', '2022-11-08 17:09:31'),
(4, 2, 'Festa de Ano Novo', '2022-12-31', 'Festa de comemoração do ano novo', '2022-11-22 23:44:15', '2022-11-22 23:44:15');

-- --------------------------------------------------------

--
-- Estrutura da tabela `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `faltas`
--

CREATE TABLE `faltas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `faltasCatequese` int(11) DEFAULT NULL,
  `faltasMissa` int(11) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `idCatequizando` bigint(20) UNSIGNED NOT NULL,
  `idEncontro` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `faltas`
--

INSERT INTO `faltas` (`id`, `faltasCatequese`, `faltasMissa`, `estado`, `created_at`, `updated_at`, `idCatequizando`, `idEncontro`) VALUES
(1, 3, 0, 'Ativo', NULL, '2022-11-04 22:44:08', 1, 1),
(2, 2, 3, 'Ativo', NULL, '2022-11-02 05:13:37', 2, 2),
(3, 0, 0, 'Ativo', NULL, NULL, 3, 3),
(4, 1, 0, 'Ativo', NULL, '2022-12-30 21:17:12', 4, NULL),
(5, 0, NULL, 'ativo', '2023-03-23 05:48:53', '2023-03-23 05:48:53', 5, NULL),
(6, 0, NULL, 'ativo', '2023-03-23 05:49:12', '2023-03-23 05:49:12', 1, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2022_07_11_174203_create_endereco', 1),
(7, '2022_07_11_174259_create_contato', 1),
(8, '2022_07_11_174547_create_dizimista', 1),
(9, '2022_07_12_193526_create_dizimos', 1),
(10, '2022_07_13_125534_create_doadores', 1),
(11, '2022_07_13_133622_create_doacoes', 1),
(12, '2022_07_13_192510_create_contas', 1),
(13, '2022_07_14_140531_create_sessions_table', 1),
(14, '2022_07_19_183904_create_responsavel', 1),
(15, '2022_07_20_122234_create_faltas', 1),
(16, '2022_07_20_122742_create_turmas', 1),
(17, '2022_07_20_124606_create_catequista', 1),
(18, '2022_07_20_125554_create_catequizandos', 1),
(19, '2022_07_22_142451_create_eventos', 2),
(20, '2022_07_26_125823_create_encontros', 3),
(21, '2022_08_16_143923_add_idcatequizando_to_faltas_table', 4),
(22, '2022_08_16_182259_add_idencontrros_to_faltas', 4),
(23, '2022_09_06_192834_add_null_contas', 4),
(24, '2022_10_18_175005_alter_encontros', 5),
(25, '2022_10_18_175456_alter_encontros', 6),
(26, '2023_03_28_110112_anos_catequese', 7);

-- --------------------------------------------------------

--
-- Estrutura da tabela `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `responsavels`
--

CREATE TABLE `responsavels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `responsavel` varchar(255) NOT NULL,
  `nascResponsavel` date NOT NULL,
  `estadoCivil` varchar(255) NOT NULL,
  `tipoCasamento` varchar(255) NOT NULL,
  `padrinho` varchar(255) NOT NULL,
  `madrinha` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `responsavels`
--

INSERT INTO `responsavels` (`id`, `responsavel`, `nascResponsavel`, `estadoCivil`, `tipoCasamento`, `padrinho`, `madrinha`, `created_at`, `updated_at`) VALUES
(1, 'Eliseu', '2010-01-01', 'igreja', 'igreja', 'Teste', 'Testa', '2022-07-21 19:44:17', '2022-07-21 19:44:17'),
(2, 'Eliseu', '2010-01-01', 'igreja', 'igreja', 'Teste', 'Testa', '2022-07-21 19:44:59', '2022-07-21 19:44:59'),
(3, 'James', '1989-07-25', 'igreja', 'igreja', 'Eliseu', 'Eliane', '2022-07-25 21:10:51', '2022-07-25 21:10:51'),
(4, 'James', '0222-02-22', 'ambos', 'ambos', 'Jagunço', 'Lampiona', '2022-07-25 23:08:49', '2022-07-25 23:08:49'),
(5, 'Manoel Chaves', '1968-06-05', 'igreja', 'igreja', 'Eliseu', 'Lampiona', '2022-07-26 23:05:57', '2022-07-26 23:05:57'),
(6, 'João', '2009-03-22', 'igreja', 'igreja', 'Diego', 'Maria', '2023-03-23 05:48:53', '2023-03-23 05:48:53');

-- --------------------------------------------------------

--
-- Estrutura da tabela `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('IPPHiy7DCC0H1nhgAHO3xLIBiD3bFbRBgSxcMvk4', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/113.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoic1F6QTVBVWVwdnpnYlVxWE40blpHMWNWMTZpb25rc1lvWVVobERIaiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jb25zLWNhdGVxdWVzZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoyMToicGFzc3dvcmRfaGFzaF9zYW5jdHVtIjtzOjYwOiIkMnkkMTAkaEVFUXZYLzZ0Zm1ETE9FbnBvN3YwZXkub1hBaS4xY1dMeVp2ODRVUnB5Lk45MTZxYTNUVy4iO30=', 1684264524);

-- --------------------------------------------------------

--
-- Estrutura da tabela `turmas`
--

CREATE TABLE `turmas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `idCatequista` int(11) NOT NULL,
  `diaEncontro` varchar(255) NOT NULL,
  `formacao` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `turmas`
--

INSERT INTO `turmas` (`id`, `idCatequista`, `diaEncontro`, `formacao`, `created_at`, `updated_at`) VALUES
(1, 1, 'Domingo', 'Ano 1', '2022-07-21 21:39:29', '2022-07-21 21:39:29'),
(2, 1, 'Segunda-Feira', 'Ano 4', '2022-07-26 23:06:17', '2022-07-26 23:06:17');

-- --------------------------------------------------------

--
-- Estrutura da tabela `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(1, 'jvricci', 'jvricci99@gmail.com', NULL, '$2y$10$hEEQvX/6tfmDLOEnpo7v0ey.oXAi.1cWLyZv84URpy.N916qa3TW.', NULL, NULL, NULL, 'zQCZvsqQ397EpBWqecvHEfhPQEFmoTerks2TSnHl2DdONNgRVvVHzMeLfh3I', NULL, NULL, '2022-07-21 19:42:42', '2022-07-21 19:42:42'),
(2, 'ANA MARIA DE SOUZA RICCI', 'ana.maria@gmail.com', NULL, '$2y$10$UEoyqMoleF6bZfDysI43W.8ltuvGr3J6r1W4rK4VOfSwtX4uF0MQ.', NULL, NULL, NULL, NULL, NULL, NULL, '2022-11-08 22:36:41', '2022-11-08 22:36:41');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `anoscatequeses`
--
ALTER TABLE `anoscatequeses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `anoscatequeses_ano_unique` (`ano`);

--
-- Índices para tabela `catequistas`
--
ALTER TABLE `catequistas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `catequistas_idcontato_foreign` (`idContato`),
  ADD KEY `catequistas_idendereco_foreign` (`idEndereco`);

--
-- Índices para tabela `catequizandos`
--
ALTER TABLE `catequizandos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `catequizandos_idcontato_foreign` (`idContato`),
  ADD KEY `catequizandos_idendereco_foreign` (`idEndereco`),
  ADD KEY `catequizandos_idresponsavel_foreign` (`idResponsavel`);

--
-- Índices para tabela `contas`
--
ALTER TABLE `contas`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `contatos`
--
ALTER TABLE `contatos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `dizimistas`
--
ALTER TABLE `dizimistas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dizimistas_idcontato_foreign` (`idContato`),
  ADD KEY `dizimistas_idendereco_foreign` (`idEndereco`);

--
-- Índices para tabela `dizimos`
--
ALTER TABLE `dizimos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dizimos_iddizimista_foreign` (`idDizimista`);

--
-- Índices para tabela `doacoes`
--
ALTER TABLE `doacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doacoes_iddoador_foreign` (`idDoador`);

--
-- Índices para tabela `doadores`
--
ALTER TABLE `doadores`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `encontros`
--
ALTER TABLE `encontros`
  ADD PRIMARY KEY (`id`),
  ADD KEY `encontros_idturma_foreign` (`idTurma`);

--
-- Índices para tabela `enderecos`
--
ALTER TABLE `enderecos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `eventos_idresponsavel_foreign` (`idResponsavel`);

--
-- Índices para tabela `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Índices para tabela `faltas`
--
ALTER TABLE `faltas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faltas_idcatequizando_foreign` (`idCatequizando`),
  ADD KEY `faltas_idencontro_foreign` (`idEncontro`);

--
-- Índices para tabela `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Índices para tabela `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Índices para tabela `responsavels`
--
ALTER TABLE `responsavels`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Índices para tabela `turmas`
--
ALTER TABLE `turmas`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `anoscatequeses`
--
ALTER TABLE `anoscatequeses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `catequistas`
--
ALTER TABLE `catequistas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `catequizandos`
--
ALTER TABLE `catequizandos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `contas`
--
ALTER TABLE `contas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `contatos`
--
ALTER TABLE `contatos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `dizimistas`
--
ALTER TABLE `dizimistas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `dizimos`
--
ALTER TABLE `dizimos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de tabela `doacoes`
--
ALTER TABLE `doacoes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `doadores`
--
ALTER TABLE `doadores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `encontros`
--
ALTER TABLE `encontros`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `enderecos`
--
ALTER TABLE `enderecos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `faltas`
--
ALTER TABLE `faltas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de tabela `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `responsavels`
--
ALTER TABLE `responsavels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `turmas`
--
ALTER TABLE `turmas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `catequistas`
--
ALTER TABLE `catequistas`
  ADD CONSTRAINT `catequistas_idcontato_foreign` FOREIGN KEY (`idContato`) REFERENCES `contatos` (`id`),
  ADD CONSTRAINT `catequistas_idendereco_foreign` FOREIGN KEY (`idEndereco`) REFERENCES `enderecos` (`id`);

--
-- Limitadores para a tabela `catequizandos`
--
ALTER TABLE `catequizandos`
  ADD CONSTRAINT `catequizandos_idcontato_foreign` FOREIGN KEY (`idContato`) REFERENCES `contatos` (`id`),
  ADD CONSTRAINT `catequizandos_idendereco_foreign` FOREIGN KEY (`idEndereco`) REFERENCES `enderecos` (`id`),
  ADD CONSTRAINT `catequizandos_idresponsavel_foreign` FOREIGN KEY (`idResponsavel`) REFERENCES `responsavels` (`id`);

--
-- Limitadores para a tabela `dizimistas`
--
ALTER TABLE `dizimistas`
  ADD CONSTRAINT `dizimistas_idcontato_foreign` FOREIGN KEY (`idContato`) REFERENCES `contatos` (`id`),
  ADD CONSTRAINT `dizimistas_idendereco_foreign` FOREIGN KEY (`idEndereco`) REFERENCES `enderecos` (`id`);

--
-- Limitadores para a tabela `dizimos`
--
ALTER TABLE `dizimos`
  ADD CONSTRAINT `dizimos_iddizimista_foreign` FOREIGN KEY (`idDizimista`) REFERENCES `dizimistas` (`id`);

--
-- Limitadores para a tabela `doacoes`
--
ALTER TABLE `doacoes`
  ADD CONSTRAINT `doacoes_iddoador_foreign` FOREIGN KEY (`idDoador`) REFERENCES `doadores` (`id`);

--
-- Limitadores para a tabela `encontros`
--
ALTER TABLE `encontros`
  ADD CONSTRAINT `encontros_idturma_foreign` FOREIGN KEY (`idTurma`) REFERENCES `turmas` (`id`);

--
-- Limitadores para a tabela `eventos`
--
ALTER TABLE `eventos`
  ADD CONSTRAINT `eventos_idresponsavel_foreign` FOREIGN KEY (`idResponsavel`) REFERENCES `users` (`id`);

--
-- Limitadores para a tabela `faltas`
--
ALTER TABLE `faltas`
  ADD CONSTRAINT `faltas_idcatequizando_foreign` FOREIGN KEY (`idCatequizando`) REFERENCES `catequizandos` (`id`),
  ADD CONSTRAINT `faltas_idencontro_foreign` FOREIGN KEY (`idEncontro`) REFERENCES `encontros` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
