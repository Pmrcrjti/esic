<?php

/**
 * Script para verificar e criar tabelas de pedidos
 * Execute este arquivo para garantir que as tabelas existam
 */

require_once 'app/config/Database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    echo "<h2>Verificação e Criação de Tabelas - E-SIC</h2>";
    echo "<pre>";

    // Verificar se a tabela pedidos existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'pedidos'");
    $existe = $stmt->rowCount() > 0;

    if ($existe) {
        echo "✓ Tabela 'pedidos' já existe.\n";

        // Verificar colunas
        $stmt = $pdo->query("SHOW COLUMNS FROM pedidos");
        $colunas = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "  Colunas encontradas: " . implode(', ', $colunas) . "\n\n";

        if (!in_array('documento', $colunas)) {
            echo "✗ ERRO: Coluna 'documento' não encontrada!\n";
            echo "  Adicionando coluna 'documento'...\n";
            $pdo->exec("ALTER TABLE pedidos ADD COLUMN documento varchar(20) DEFAULT NULL AFTER email");
            $pdo->exec("ALTER TABLE pedidos ADD INDEX idx_documento (documento)");
            echo "✓ Coluna 'documento' adicionada com sucesso!\n\n";
        }
    } else {
        echo "✗ Tabela 'pedidos' não existe. Criando...\n\n";

        // Criar tabela pedidos
        $sql_pedidos = "CREATE TABLE `pedidos` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `protocolo` varchar(50) NOT NULL,
            `titulo` varchar(255) NOT NULL,
            `descricao` text NOT NULL,
            `nome_solicitante` varchar(255) NOT NULL,
            `email` varchar(255) DEFAULT NULL,
            `documento` varchar(20) DEFAULT NULL,
            `tipo_pessoa` enum('cpf','cnpj') DEFAULT NULL,
            `tipo_usuario` enum('cidadao','anonimo','interno') DEFAULT 'cidadao',
            `orgao_id` int(11) DEFAULT NULL,
            `status` enum('aguardando','em_analise','respondido','negado','prorrogado') DEFAULT 'aguardando',
            `resposta` text DEFAULT NULL,
            `data_resposta` datetime DEFAULT NULL,
            `respondido_por` int(11) DEFAULT NULL,
            `prazo_resposta` date DEFAULT NULL,
            `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `protocolo` (`protocolo`),
            KEY `idx_documento` (`documento`),
            KEY `idx_email` (`email`),
            KEY `idx_status` (`status`),
            KEY `idx_orgao` (`orgao_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        $pdo->exec($sql_pedidos);
        echo "✓ Tabela 'pedidos' criada com sucesso!\n\n";
    }

    // Verificar tabela pedidos_anexos
    $stmt = $pdo->query("SHOW TABLES LIKE 'pedidos_anexos'");
    if ($stmt->rowCount() === 0) {
        echo "Criando tabela 'pedidos_anexos'...\n";
        $sql_anexos = "CREATE TABLE `pedidos_anexos` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `pedido_id` int(11) NOT NULL,
            `nome_arquivo` varchar(255) NOT NULL,
            `caminho_arquivo` varchar(500) NOT NULL,
            `tamanho` int(11) NOT NULL,
            `tipo_mime` varchar(100) DEFAULT NULL,
            `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `pedido_id` (`pedido_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql_anexos);
        echo "✓ Tabela 'pedidos_anexos' criada!\n\n";
    } else {
        echo "✓ Tabela 'pedidos_anexos' já existe.\n\n";
    }

    // Verificar tabela pedidos_historico
    $stmt = $pdo->query("SHOW TABLES LIKE 'pedidos_historico'");
    if ($stmt->rowCount() === 0) {
        echo "Criando tabela 'pedidos_historico'...\n";
        $sql_historico = "CREATE TABLE `pedidos_historico` (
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
            KEY `usuario_id` (`usuario_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql_historico);
        echo "✓ Tabela 'pedidos_historico' criada!\n\n";
    } else {
        echo "✓ Tabela 'pedidos_historico' já existe.\n\n";
    }

    echo "======================================\n";
    echo "✓ VERIFICAÇÃO CONCLUÍDA COM SUCESSO!\n";
    echo "======================================\n\n";
    echo "Todas as tabelas necessárias estão criadas e prontas para uso.\n";
    echo "Você pode acessar:\n";
    echo "- <a href='index.php'>Página Inicial</a>\n";
    echo "- <a href='meus-pedidos.php'>Meus Pedidos</a>\n";
    echo "</pre>";
} catch (Exception $e) {
    echo "<pre>";
    echo "✗ ERRO: " . $e->getMessage() . "\n";
    echo "\nDetalhes:\n";
    echo $e->getTraceAsString();
    echo "</pre>";
}
