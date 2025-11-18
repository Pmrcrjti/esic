-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 11/11/2025 às 13:32
-- Versão do servidor: 10.4.28-MariaDB
-- Versão do PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

START TRANSACTION;

SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */
;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */
;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */
;
/*!40101 SET NAMES utf8mb4 */
;

--
-- Banco de dados: `esic`
--
CREATE DATABASE IF NOT EXISTS `esic_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `esic_db`;

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

CREATE TABLE `categorias` (
    `id` int(11) NOT NULL,
    `nome` varchar(100) NOT NULL,
    `descricao` text DEFAULT NULL,
    `icone` varchar(50) DEFAULT NULL,
    `cor` varchar(7) DEFAULT '#007bff',
    `prazo_dias` int(11) DEFAULT 20,
    `ativo` tinyint(1) DEFAULT 1,
    `ordem` int(11) DEFAULT 0,
    `created_at` timestamp NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO
    `categorias` (
        `id`,
        `nome`,
        `descricao`,
        `icone`,
        `cor`,
        `prazo_dias`,
        `ativo`,
        `ordem`,
        `created_at`,
        `updated_at`
    )
VALUES (
        1,
        'Informações Gerais',
        'Solicitações de informações gerais da administração pública',
        'fas fa-info-circle',
        '#007bff',
        20,
        1,
        1,
        '2025-10-14 14:32:54',
        '2025-10-14 14:32:54'
    ),
    (
        2,
        'Contratos e Licitações',
        'Informações sobre contratos, licitações e processos de compra',
        'fas fa-file-contract',
        '#007bff',
        20,
        1,
        2,
        '2025-10-14 14:32:54',
        '2025-10-14 14:32:54'
    ),
    (
        3,
        'Recursos Humanos',
        'Informações sobre servidores, folha de pagamento e concursos',
        'fas fa-users',
        '#007bff',
        20,
        1,
        3,
        '2025-10-14 14:32:54',
        '2025-10-14 14:32:54'
    ),
    (
        4,
        'Orçamento e Finanças',
        'Informações orçamentárias, financeiras e contábeis',
        'fas fa-dollar-sign',
        '#007bff',
        20,
        1,
        4,
        '2025-10-14 14:32:54',
        '2025-10-14 14:32:54'
    );

-- --------------------------------------------------------

--
-- Estrutura para tabela `configuracoes`
--

CREATE TABLE `configuracoes` (
    `id` int(11) NOT NULL,
    `chave` varchar(100) NOT NULL,
    `valor` text DEFAULT NULL,
    `descricao` text DEFAULT NULL,
    `tipo` enum(
        'text',
        'textarea',
        'number',
        'boolean',
        'select'
    ) DEFAULT 'text',
    `opcoes` text DEFAULT NULL,
    `categoria` varchar(50) DEFAULT 'geral',
    `created_at` timestamp NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `configuracoes`
--

INSERT INTO
    `configuracoes` (
        `id`,
        `chave`,
        `valor`,
        `descricao`,
        `tipo`,
        `opcoes`,
        `categoria`,
        `created_at`,
        `updated_at`
    )
VALUES (
        1,
        'sistema_nome',
        'E-SIC - Sistema Eletrônico de Informações ao Cidadão',
        'Nome do sistema',
        'text',
        NULL,
        'geral',
        '2025-10-14 14:32:54',
        '2025-10-14 14:32:54'
    ),
    (
        2,
        'sistema_email',
        'esic@exemplo.gov.br',
        'Email principal do sistema',
        'text',
        NULL,
        'geral',
        '2025-10-14 14:32:54',
        '2025-10-14 14:32:54'
    ),
    (
        3,
        'sistema_telefone',
        '(11) 1234-5678',
        'Telefone de contato',
        'text',
        NULL,
        'geral',
        '2025-10-14 14:32:54',
        '2025-10-14 14:32:54'
    ),
    (
        4,
        'prazo_padrao_dias',
        '20',
        'Prazo padrão para resposta (dias)',
        'number',
        NULL,
        'geral',
        '2025-10-14 14:32:54',
        '2025-10-14 14:32:54'
    );

-- --------------------------------------------------------

--
-- Estrutura para tabela `orgaos`
--

CREATE TABLE `orgaos` (
    `id` int(11) NOT NULL,
    `nome` varchar(150) NOT NULL,
    `sigla` varchar(10) DEFAULT NULL,
    `descricao` text DEFAULT NULL,
    `email` varchar(100) DEFAULT NULL,
    `telefone` varchar(20) DEFAULT NULL,
    `endereco` text DEFAULT NULL,
    `responsavel` varchar(100) DEFAULT NULL,
    `ativo` tinyint(1) DEFAULT 1,
    `ordem_exibicao` int(11) DEFAULT 0,
    `created_at` timestamp NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `orgaos`
--

INSERT INTO
    `orgaos` (
        `id`,
        `nome`,
        `sigla`,
        `descricao`,
        `email`,
        `telefone`,
        `endereco`,
        `responsavel`,
        `ativo`,
        `ordem_exibicao`,
        `created_at`,
        `updated_at`
    )
VALUES (
        1,
        'Secretaria Municipal de Administração',
        'SMA',
        NULL,
        'administracao@exemplo.gov.br',
        NULL,
        NULL,
        NULL,
        1,
        0,
        '2025-10-14 14:32:54',
        '2025-10-14 14:32:54'
    ),
    (
        2,
        'Secretaria Municipal de Finanças',
        'SMF',
        NULL,
        'financas@exemplo.gov.br',
        NULL,
        NULL,
        NULL,
        1,
        0,
        '2025-10-14 14:32:54',
        '2025-10-14 14:32:54'
    ),
    (
        3,
        'Gabinete do Prefeito',
        'GAB',
        NULL,
        'gabinete@exemplo.gov.br',
        NULL,
        NULL,
        NULL,
        1,
        0,
        '2025-10-14 14:32:54',
        '2025-10-14 14:32:54'
    );

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedidos`
--

CREATE TABLE `pedidos` (
    `id` int(11) NOT NULL,
    `protocolo` varchar(20) NOT NULL,
    `nome_solicitante` varchar(100) NOT NULL,
    `email_solicitante` varchar(100) NOT NULL,
    `cpf_solicitante` varchar(11) DEFAULT NULL,
    `cnpj_solicitante` varchar(14) DEFAULT NULL,
    `telefone_solicitante` varchar(20) DEFAULT NULL,
    `endereco_solicitante` text DEFAULT NULL,
    `cep_solicitante` varchar(8) DEFAULT NULL,
    `cidade_solicitante` varchar(100) DEFAULT NULL,
    `estado_solicitante` varchar(2) DEFAULT NULL,
    `categoria_id` int(11) NOT NULL,
    `orgao_id` int(11) DEFAULT NULL,
    `assunto` varchar(200) NOT NULL,
    `descricao_pedido` text NOT NULL,
    `justificativa` text DEFAULT NULL,
    `forma_recebimento` enum(
        'email',
        'postal',
        'presencial'
    ) DEFAULT 'email',
    `endereco_postal` text DEFAULT NULL,
    `tipo_pessoa` enum('fisica', 'juridica') DEFAULT 'fisica',
    `anexos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`anexos`)),
    `ip_solicitante` varchar(45) DEFAULT NULL,
    `user_agent` text DEFAULT NULL,
    `status` enum(
        'aguardando',
        'em_analise',
        'respondido',
        'negado',
        'prorrogado'
    ) DEFAULT 'aguardando',
    `prazo_atendimento` date DEFAULT NULL,
    `data_resposta` timestamp NULL DEFAULT NULL,
    `resposta` text DEFAULT NULL,
    `anexos_resposta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`anexos_resposta`)),
    `usuario_responsavel_id` int(11) DEFAULT NULL,
    `observacoes_internas` text DEFAULT NULL,
    `prioridade` enum(
        'baixa',
        'normal',
        'alta',
        'urgente'
    ) DEFAULT 'normal',
    `created_at` timestamp NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `pedidos`
--

INSERT INTO
    `pedidos` (
        `id`,
        `protocolo`,
        `nome_solicitante`,
        `email_solicitante`,
        `cpf_solicitante`,
        `cnpj_solicitante`,
        `telefone_solicitante`,
        `endereco_solicitante`,
        `cep_solicitante`,
        `cidade_solicitante`,
        `estado_solicitante`,
        `categoria_id`,
        `orgao_id`,
        `assunto`,
        `descricao_pedido`,
        `justificativa`,
        `forma_recebimento`,
        `endereco_postal`,
        `tipo_pessoa`,
        `anexos`,
        `ip_solicitante`,
        `user_agent`,
        `status`,
        `prazo_atendimento`,
        `data_resposta`,
        `resposta`,
        `anexos_resposta`,
        `usuario_responsavel_id`,
        `observacoes_internas`,
        `prioridade`,
        `created_at`,
        `updated_at`
    )
VALUES (
        2,
        'P2025000001',
        'Dalmo Vieira da Silva',
        'dalmo@rioclaro.rj.gov.br',
        '80112447791',
        NULL,
        NULL,
        NULL,
        NULL,
        NULL,
        NULL,
        0,
        3,
        'Valor total gasto com licitações no último trimestre',
        'Solicito, com base na Lei nº 12.527/2011 (Lei de Acesso à Informação), informações detalhadas sobre os gastos realizados com licitações e contratos pelo [nome do órgão ou entidade] no último trimestre (período de [mês/ano] a [mês/ano]).\r\n\r\nEspecificamente, peço:\r\n\r\nO valor total empenhado e pago em decorrência de licitações concluídas nesse período;\r\n\r\nA quantidade de licitações realizadas;\r\n\r\nO tipo de modalidade de cada licitação (ex.: pregão, concorrência, dispensa, inexigibilidade);\r\n\r\nO objeto principal das licitações (ex.: obras, serviços, compras, etc.);\r\n\r\nSe possível, a planilha consolidada ou base de dados contendo as informações acima em formato aberto (CSV, XLS ou ODS).\r\n\r\nCaso alguma dessas informações não esteja disponível de forma consolidada, peço que sejam encaminhados os relatórios ou planilhas já existentes no órgão que contenham esses dados.\r\n\r\nRessalto que a informação solicitada tem caráter público e não envolve dados pessoais ou sigilosos, conforme o art. 3º e o art. 7º da Lei nº 12.527/2011.',
        NULL,
        'email',
        NULL,
        '',
        NULL,
        NULL,
        NULL,
        'aguardando',
        '2025-11-24',
        NULL,
        NULL,
        NULL,
        NULL,
        NULL,
        'normal',
        '2025-11-04 12:50:31',
        '2025-11-04 13:28:26'
    ),
    (
        3,
        'P2025000002',
        'Dalmo Vieira da Silva',
        'dalmo@rioclaro.rj.gov.br',
        '80112447791',
        NULL,
        NULL,
        NULL,
        NULL,
        NULL,
        NULL,
        0,
        2,
        'Licitação de 20-23',
        'Solicito contração de empresas que prestam serviço de informática.',
        NULL,
        'email',
        NULL,
        '',
        NULL,
        NULL,
        NULL,
        'aguardando',
        '2025-12-01',
        NULL,
        NULL,
        NULL,
        NULL,
        NULL,
        'normal',
        '2025-11-11 12:07:51',
        '2025-11-11 12:07:51'
    );

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedido_historico`
--

CREATE TABLE `pedido_historico` (
    `id` int(11) NOT NULL,
    `pedido_id` int(11) NOT NULL,
    `usuario_id` int(11) DEFAULT NULL,
    `acao` varchar(50) NOT NULL,
    `descricao` text DEFAULT NULL,
    `dados_anteriores` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (
        json_valid(`dados_anteriores`)
    ),
    `dados_novos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dados_novos`)),
    `ip` varchar(45) DEFAULT NULL,
    `user_agent` text DEFAULT NULL,
    `data_acao` timestamp NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `recursos`
--

CREATE TABLE `recursos` (
    `id` int(11) NOT NULL,
    `protocolo` varchar(20) NOT NULL,
    `pedido_id` int(11) NOT NULL,
    `tipo` enum(
        'primeira_instancia',
        'segunda_instancia',
        'terceira_instancia'
    ) DEFAULT 'primeira_instancia',
    `motivo` text NOT NULL,
    `justificativa` text NOT NULL,
    `anexos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`anexos`)),
    `status` enum(
        'pendente',
        'em_andamento',
        'deferido',
        'indeferido'
    ) DEFAULT 'pendente',
    `prazo_resposta` date DEFAULT NULL,
    `data_resposta` timestamp NULL DEFAULT NULL,
    `resposta` text DEFAULT NULL,
    `anexos_resposta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`anexos_resposta`)),
    `usuario_responsavel_id` int(11) DEFAULT NULL,
    `observacoes_internas` text DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `logs_sistema`
--

CREATE TABLE `logs_sistema` (
    `id` int(11) NOT NULL,
    `usuario_id` int(11) DEFAULT NULL,
    `acao` varchar(100) NOT NULL,
    `detalhes` text DEFAULT NULL,
    `data_log` timestamp NULL DEFAULT current_timestamp(),
    `ip` varchar(45) DEFAULT NULL,
    `user_agent` text DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
    `id` int(11) NOT NULL,
    `nome` varchar(100) NOT NULL,
    `email` varchar(100) NOT NULL,
    `senha` varchar(255) NOT NULL,
    `reset_token` varchar(255) DEFAULT NULL,
    `reset_expires` timestamp NULL DEFAULT NULL,
    `cpf` varchar(11) DEFAULT NULL,
    `telefone` varchar(20) DEFAULT NULL,
    `cargo` varchar(100) DEFAULT NULL,
    `orgao_id` int(11) DEFAULT NULL,
    `perfil` enum(
        'administrador',
        'operador',
        'consulta'
    ) DEFAULT 'operador',
    `tipo` enum('cidadao', 'interno') DEFAULT 'interno',
    `ativo` tinyint(1) DEFAULT 1,
    `ultimo_login` timestamp NULL DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO
    `usuarios` (
        `id`,
        `nome`,
        `email`,
        `senha`,
        `reset_token`,
        `reset_expires`,
        `cpf`,
        `telefone`,
        `cargo`,
        `orgao_id`,
        `perfil`,
        `tipo`,
        `ativo`,
        `ultimo_login`,
        `created_at`,
        `updated_at`
    )
VALUES (
        1,
        'Administrador',
        'admin@exemplo.gov.br',
        '$2y$10$ni4ED45h3MjEcQgmilYmp.AzwyKuA/gu3AK3FKbqwhytnxov5JgAW',
        NULL,
        NULL,
        NULL,
        NULL,
        NULL,
        NULL,
        'administrador',
        'interno',
        1,
        '2025-11-11 12:08:27',
        '2025-10-14 14:32:54',
        '2025-11-11 12:08:27'
    ),
    (
        3,
        'Dalmo Vieira da Silva',
        'dalmo@rioclaro.rj.gov.br',
        '$2y$10$5gDtxbkeZkGcQwdAnEjEL.wraZO..cmZjEZvHotvG2XtRFxfD2XwG',
        '7b45c28f1953861dc4d4694e772ddcc1d397218cf4a699dbdb3ccc0280bc129c',
        '2025-11-04 19:25:59',
        '80112447791',
        NULL,
        NULL,
        NULL,
        'operador',
        'cidadao',
        1,
        '2025-11-11 12:03:41',
        '2025-11-04 12:06:41',
        '2025-11-11 12:03:41'
    );

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `categorias`
--
ALTER TABLE `categorias` ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `configuracoes`
--
ALTER TABLE `configuracoes`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `chave` (`chave`);

--
-- Índices de tabela `orgaos`
--
ALTER TABLE `orgaos` ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `pedidos`
--
ALTER TABLE `pedidos`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `protocolo` (`protocolo`),
ADD KEY `categoria_id` (`categoria_id`),
ADD KEY `orgao_id` (`orgao_id`),
ADD KEY `usuario_responsavel_id` (`usuario_responsavel_id`),
ADD KEY `status` (`status`),
ADD KEY `prazo_atendimento` (`prazo_atendimento`);

--
-- Índices de tabela `pedido_historico`
--
ALTER TABLE `pedido_historico`
ADD PRIMARY KEY (`id`),
ADD KEY `pedido_id` (`pedido_id`),
ADD KEY `usuario_id` (`usuario_id`),
ADD KEY `data_acao` (`data_acao`);

--
-- Índices de tabela `recursos`
--
ALTER TABLE `recursos`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `protocolo` (`protocolo`),
ADD KEY `pedido_id` (`pedido_id`),
ADD KEY `usuario_responsavel_id` (`usuario_responsavel_id`),
ADD KEY `status` (`status`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `email` (`email`),
ADD KEY `orgao_id` (`orgao_id`);

--
-- Índices de tabela `logs_sistema`
--
ALTER TABLE `logs_sistema`
ADD PRIMARY KEY (`id`),
ADD KEY `usuario_id` (`usuario_id`),
ADD KEY `data_log` (`data_log`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 5;

--
-- AUTO_INCREMENT de tabela `configuracoes`
--
ALTER TABLE `configuracoes`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 5;

--
-- AUTO_INCREMENT de tabela `orgaos`
--
ALTER TABLE `orgaos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 4;

--
-- AUTO_INCREMENT de tabela `pedidos`
--
ALTER TABLE `pedidos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 4;

--
-- AUTO_INCREMENT de tabela `pedido_historico`
--
ALTER TABLE `pedido_historico`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `recursos`
--
ALTER TABLE `recursos` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 4;

--
-- AUTO_INCREMENT de tabela `logs_sistema`
--
ALTER TABLE `logs_sistema`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

COMMIT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */
;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */
;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */
;
