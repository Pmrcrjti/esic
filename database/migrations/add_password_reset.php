<?php

/**
 * Migration: Adicionar campos de recuperação de senha
 * Data: 2025-11-03
 */

require_once __DIR__ . '/../../app/config/Database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    echo "🔄 Iniciando migração para adicionar campos de recuperação de senha...\n";

    // Verificar se as colunas já existem
    $stmt = $pdo->query("DESCRIBE usuarios reset_token");
    $columnExists = $stmt->rowCount() > 0;

    if ($columnExists) {
        echo "✓ Colunas de recuperação de senha já existem.\n";
    } else {
        // Adicionar coluna reset_token
        $pdo->exec("
            ALTER TABLE usuarios
            ADD COLUMN reset_token varchar(255) NULL AFTER senha,
            ADD COLUMN reset_expires timestamp NULL AFTER reset_token
        ");

        echo "✓ Colunas reset_token e reset_expires adicionadas à tabela usuarios.\n";
    }

    // Adicionar coluna 'tipo' se não existir (para diferenciar cidadão de interno)
    try {
        $stmt = $pdo->query("DESCRIBE usuarios tipo");
        $tipoExists = $stmt->rowCount() > 0;
    } catch (Exception $e) {
        $tipoExists = false;
    }

    if (!$tipoExists) {
        $pdo->exec("
            ALTER TABLE usuarios
            ADD COLUMN tipo enum('cidadao', 'interno') DEFAULT 'interno' AFTER perfil
        ");
        echo "✓ Coluna tipo adicionada à tabela usuarios.\n";
    } else {
        echo "✓ Coluna tipo já existe.\n";
    }

    echo "\n✅ Migração concluída com sucesso!\n";
} catch (Exception $e) {
    echo "❌ Erro na migração: " . $e->getMessage() . "\n";
    exit(1);
}
