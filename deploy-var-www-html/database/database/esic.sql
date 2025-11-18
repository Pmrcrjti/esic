-- Banco de Dados E-SIC - Rio Claro
-- Sistema Eletrônico do Serviço de Informação ao Cidadão
-- Estrutura Completa

SET FOREIGN_KEY_CHECKS = 0;

-- =====================================================
-- TABELA: usuarios
-- =====================================================
CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `nome` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `senha` VARCHAR(255) NOT NULL,
    `cpf` VARCHAR(14) UNIQUE,
    `telefone` VARCHAR(20),
    `endereco` TEXT,
    `cidade` VARCHAR(100),
    `uf` VARCHAR(2),
    `cep` VARCHAR(10),
    `tipo_usuario` ENUM(
        'cidadao',
        'funcionario',
        'administrador'
    ) DEFAULT 'cidadao',
    `ativo` BOOLEAN DEFAULT TRUE,
    `email_verificado` BOOLEAN DEFAULT FALSE,
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deletado_em` TIMESTAMP NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: pedidos
-- =====================================================
CREATE TABLE IF NOT EXISTS `pedidos` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `protocolo` VARCHAR(20) NOT NULL UNIQUE,
    `usuario_id` INT NOT NULL,
    `assunto` VARCHAR(500) NOT NULL,
    `descricao` LONGTEXT NOT NULL,
    `tipo_informacao` VARCHAR(100),
    `urgencia` ENUM('normal', 'urgente') DEFAULT 'normal',
    `status` ENUM(
        'rascunho',
        'enviado',
        'recebido',
        'em_analise',
        'respondido',
        'parcialmente_respondido',
        'negado',
        'arquivado'
    ) DEFAULT 'rascunho',
    `data_envio` DATETIME,
    `data_resposta_prevista` DATE,
    `data_resposta_real` DATETIME,
    `resposta` LONGTEXT,
    `tipo_resposta_dada` ENUM(
        'acesso_total',
        'acesso_parcial',
        'informacao_inexistente',
        'sigilo_legal'
    ) DEFAULT 'acesso_total',
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
    INDEX (`protocolo`),
    INDEX (`status`),
    INDEX (`usuario_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: recursos
-- =====================================================
CREATE TABLE IF NOT EXISTS `recursos` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `pedido_id` INT NOT NULL,
    `tipo_recurso` ENUM(
        'primeira_instancia',
        'segunda_instancia',
        'cgu'
    ) DEFAULT 'primeira_instancia',
    `motivo` LONGTEXT NOT NULL,
    `status` ENUM(
        'pendente',
        'em_analise',
        'respondido',
        'negado',
        'arquivado'
    ) DEFAULT 'pendente',
    `data_envio` DATETIME,
    `data_resposta_prevista` DATE,
    `data_resposta` DATETIME,
    `resposta` LONGTEXT,
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
    INDEX (`status`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: anexos
-- =====================================================
CREATE TABLE IF NOT EXISTS `anexos` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `pedido_id` INT,
    `recurso_id` INT,
    `nome_arquivo` VARCHAR(255) NOT NULL,
    `caminho_arquivo` VARCHAR(500) NOT NULL,
    `tipo_arquivo` VARCHAR(50),
    `tamanho_arquivo` INT,
    `descricao` TEXT,
    `tipo_anexo` ENUM(
        'pedido',
        'recurso',
        'resposta'
    ) DEFAULT 'pedido',
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
    FOREIGN KEY (`recurso_id`) REFERENCES `recursos` (`id`) ON DELETE CASCADE,
    INDEX (`pedido_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: esic_logs_sistema
-- =====================================================
CREATE TABLE IF NOT EXISTS `esic_logs_sistema` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `usuario_id` INT,
    `acao` VARCHAR(100) NOT NULL,
    `descricao` TEXT,
    `tipo_log` ENUM(
        'acesso',
        'criacao',
        'edicao',
        'delecao',
        'erro',
        'info'
    ) DEFAULT 'info',
    `tabela_afetada` VARCHAR(100),
    `registro_id` INT,
    `ip_endereco` VARCHAR(45),
    `user_agent` TEXT,
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
    INDEX (`tipo_log`),
    INDEX (`criado_em`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: configuracoes
-- =====================================================
CREATE TABLE IF NOT EXISTS `configuracoes` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `chave` VARCHAR(100) NOT NULL UNIQUE,
    `valor` LONGTEXT,
    `tipo` ENUM(
        'string',
        'int',
        'boolean',
        'json'
    ) DEFAULT 'string',
    `descricao` TEXT,
    `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: email_queue
-- =====================================================
CREATE TABLE IF NOT EXISTS `email_queue` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `para` VARCHAR(255) NOT NULL,
    `assunto` VARCHAR(255) NOT NULL,
    `corpo` LONGTEXT NOT NULL,
    `prioridade` ENUM('baixa', 'normal', 'alta') DEFAULT 'normal',
    `status` ENUM(
        'pendente',
        'enviado',
        'falha'
    ) DEFAULT 'pendente',
    `tentativas` INT DEFAULT 0,
    `ultima_tentativa` DATETIME,
    `erro_mensagem` TEXT,
    `agendado_para` DATETIME,
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (`status`),
    INDEX (`criado_em`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: notificacoes
-- =====================================================
CREATE TABLE IF NOT EXISTS `notificacoes` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `usuario_id` INT NOT NULL,
    `titulo` VARCHAR(255) NOT NULL,
    `mensagem` TEXT NOT NULL,
    `tipo` ENUM(
        'info',
        'aviso',
        'erro',
        'sucesso'
    ) DEFAULT 'info',
    `lida` BOOLEAN DEFAULT FALSE,
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
    INDEX (`lida`),
    INDEX (`criado_em`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =====================================================
-- DADOS INICIAIS - CONFIGURAÇÕES
-- =====================================================
INSERT INTO
    `configuracoes` (
        `chave`,
        `valor`,
        `tipo`,
        `descricao`
    )
VALUES (
        'orgao_nome',
        'Prefeitura Municipal de Rio Claro',
        'string',
        'Nome do órgão'
    ),
    (
        'orgao_endereco',
        'Rua Exemplo, 123',
        'string',
        'Endereço do órgão'
    ),
    (
        'orgao_telefone',
        '(24) 3354-0000',
        'string',
        'Telefone do órgão'
    ),
    (
        'orgao_email',
        'esic@rioclaro.rj.gov.br',
        'string',
        'Email do órgão'
    ),
    (
        'prazo_primeira_instancia',
        '20',
        'int',
        'Prazo em dias úteis para resposta primeira instância'
    ),
    (
        'prazo_segunda_instancia',
        '10',
        'int',
        'Prazo em dias úteis para resposta segunda instância'
    ),
    (
        'prazo_cgu',
        '15',
        'int',
        'Prazo em dias úteis para resposta CGU'
    );

SET FOREIGN_KEY_CHECKS = 1;
