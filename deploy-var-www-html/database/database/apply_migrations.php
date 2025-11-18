<?php

/**
 * Script para aplicar migrações do E-SIC
 * Execute: php database/apply_migrations.php
 */

require_once __DIR__ . '/../app/config/Database.php';

echo "=== Aplicando Migrações do E-SIC ===\n\n";

$migrationsDir = __DIR__ . '/migrations';
$migrationsApplied = [];

if (!is_dir($migrationsDir)) {
    echo "❌ Diretório de migrações não encontrado: $migrationsDir\n";
    exit(1);
}

$files = glob($migrationsDir . '/*.php');
sort($files);

foreach ($files as $migrationFile) {
    $filename = basename($migrationFile);
    echo "📋 Executando: $filename\n";

    try {
        include $migrationFile;
        $migrationsApplied[] = $filename;
    } catch (Exception $e) {
        echo "❌ Erro em $filename: " . $e->getMessage() . "\n";
        exit(1);
    }

    echo "\n";
}

echo "=== Resultado ===\n";
echo "✅ Migrações aplicadas com sucesso: " . count($migrationsApplied) . "\n";
foreach ($migrationsApplied as $migration) {
    echo "  ✓ $migration\n";
}
echo "\n";
