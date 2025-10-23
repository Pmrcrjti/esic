-- Tabela de Pedidos de Informação
CREATE TABLE IF NOT EXISTS `pedidos` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `protocolo` varchar(50) NOT NULL UNIQUE,
    `titulo` varchar(255) NOT NULL,
    `descricao` text NOT NULL,
    `nome_solicitante` varchar(255) NOT NULL,
    `email` varchar(255) DEFAULT NULL,
    `documento` varchar(20) DEFAULT NULL,
    `tipo_pessoa` enum('cpf', 'cnpj') DEFAULT NULL,
    `tipo_usuario` enum(
        'cidadao',
        'anonimo',
        'interno'
    ) DEFAULT 'cidadao',
    `orgao_id` int(11) DEFAULT NULL,
    `status` enum(
        'aguardando',
        'em_analise',
        'respondido',
        'negado',
        'prorrogado'
    ) DEFAULT 'aguardando',
    `resposta` text DEFAULT NULL,
    `data_resposta` datetime DEFAULT NULL,
    `respondido_por` int(11) DEFAULT NULL,
    `prazo_resposta` date DEFAULT NULL,
    `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `protocolo` (`protocolo`),
    KEY `documento` (`documento`),
    KEY `email` (`email`),
    KEY `status` (`status`),
    KEY `orgao_id` (`orgao_id`),
    KEY `respondido_por` (`respondido_por`),
    CONSTRAINT `fk_pedidos_orgao` FOREIGN KEY (`orgao_id`) REFERENCES `orgaos` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_pedidos_usuario` FOREIGN KEY (`respondido_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Tabela de Anexos dos Pedidos
CREATE TABLE IF NOT EXISTS `pedidos_anexos` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `pedido_id` int(11) NOT NULL,
    `nome_arquivo` varchar(255) NOT NULL,
    `caminho_arquivo` varchar(500) NOT NULL,
    `tamanho` int(11) NOT NULL,
    `tipo_mime` varchar(100) DEFAULT NULL,
    `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `pedido_id` (`pedido_id`),
    CONSTRAINT `fk_anexos_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Tabela de Histórico/Tramitação dos Pedidos
CREATE TABLE IF NOT EXISTS `pedidos_historico` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `pedido_id` int(11) NOT NULL,
    `usuario_id` int(11) DEFAULT NULL,
    `acao` varchar(100) NOT NULL,
    `descricao` text DEFAULT NULL,
    `status_anterior` varchar(50) DEFAULT NULL,
    `status_novo` varchar(50) DEFAULT NULL,
    `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `pedido_id` (`pedido_id`),
    KEY `usuario_id` (`usuario_id`),
    CONSTRAINT `fk_historico_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_historico_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
