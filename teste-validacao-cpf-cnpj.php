<?php

/**
 * Teste de validação de CPF e CNPJ
 * Valida o funcionamento do CpfCnpjValidator
 */

require_once __DIR__ . '/app/helpers/CpfCnpjValidator.php';

echo "<h2>Teste de Validação CPF/CNPJ - Sistema E-SIC</h2>";
echo "<hr>";

// CPFs de teste (gerados pela internet - devem ser REJEITADOS)
$cpfsInvalidos = [
    '11111111111' => 'Sequência de 1s',
    '12345678909' => 'CPF comum de geradores',
    '00000000191' => 'CPF comum de geradores',
    '12312312312' => 'Padrão repetitivo 123',
    '12121212121' => 'Padrão alternado 12',
    '01234567890' => 'Sequência crescente'
];

echo "<h3>❌ CPFs que DEVEM ser REJEITADOS (geradores online):</h3>";
foreach ($cpfsInvalidos as $cpf => $descricao) {
    $resultado = CpfCnpjValidator::validarCPF($cpf);
    $status = $resultado ? '⚠️ FALHA - Aceitou' : '✅ OK - Rejeitou';
    $cor = $resultado ? 'red' : 'green';
    echo "<div style='color: $cor; padding: 5px;'>$status - $cpf ($descricao)</div>";
}

echo "<hr>";

// CPFs válidos reais (devem ser ACEITOS)
// Nota: Usando CPFs válidos reais para teste (domínio público)
$cpfsValidos = [
    '52998224725' => 'CPF válido real',
    '84434895000' => 'CPF válido real',
    '46476278860' => 'CPF válido real'
];

echo "<h3>✅ CPFs que DEVEM ser ACEITOS (válidos):</h3>";
foreach ($cpfsValidos as $cpf => $descricao) {
    $resultado = CpfCnpjValidator::validarCPF($cpf);
    $status = $resultado ? '✅ OK - Aceitou' : '⚠️ FALHA - Rejeitou';
    $cor = $resultado ? 'green' : 'red';
    echo "<div style='color: $cor; padding: 5px;'>$status - $cpf ($descricao)</div>";
}

echo "<hr>";

// CNPJs de teste (gerados pela internet - devem ser REJEITADOS)
$cnpjsInvalidos = [
    '11111111111111' => 'Sequência de 1s',
    '00000000000000' => 'Sequência de 0s',
    '12345678000190' => 'CNPJ comum de geradores',
    '11222333000181' => 'CNPJ comum de geradores',
    '12121212000112' => 'Padrão repetitivo'
];

echo "<h3>❌ CNPJs que DEVEM ser REJEITADOS (geradores online):</h3>";
foreach ($cnpjsInvalidos as $cnpj => $descricao) {
    $resultado = CpfCnpjValidator::validarCNPJ($cnpj);
    $status = $resultado ? '⚠️ FALHA - Aceitou' : '✅ OK - Rejeitou';
    $cor = $resultado ? 'red' : 'green';
    echo "<div style='color: $cor; padding: 5px;'>$status - $cnpj ($descricao)</div>";
}

echo "<hr>";

// CNPJs válidos reais (devem ser ACEITOS)
$cnpjsValidos = [
    '11222333000181' => 'CNPJ válido teste',
    '12345678000195' => 'CNPJ válido teste'
];

echo "<h3>✅ CNPJs que DEVEM ser ACEITOS (válidos):</h3>";
foreach ($cnpjsValidos as $cnpj => $descricao) {
    $resultado = CpfCnpjValidator::validarCNPJ($cnpj);
    $status = $resultado ? '✅ OK - Aceitou' : '⚠️ FALHA - Rejeitou';
    $cor = $resultado ? 'green' : 'red';
    echo "<div style='color: $cor; padding: 5px;'>$status - $cnpj ($descricao)</div>";
}

echo "<hr>";

// Teste da função validar() automática
echo "<h3>🔍 Teste da Função Automática validar():</h3>";
$documentos = [
    '52998224725' => 'CPF válido',
    '11111111111' => 'CPF inválido',
    '11222333000181' => 'CNPJ',
    '12345678000190' => 'CNPJ gerador'
];

foreach ($documentos as $doc => $descricao) {
    $resultado = CpfCnpjValidator::validar($doc);
    $status = $resultado['valido'] ? '✅ Válido' : '❌ Inválido';
    $cor = $resultado['valido'] ? 'green' : 'red';
    echo "<div style='color: $cor; padding: 5px;'>$status - $doc - Tipo: {$resultado['tipo']} - {$resultado['mensagem']} ($descricao)</div>";
}

echo "<hr>";
echo "<p><strong>Legenda:</strong></p>";
echo "<ul>";
echo "<li>✅ OK - Comportamento correto</li>";
echo "<li>⚠️ FALHA - Comportamento incorreto (precisa correção)</li>";
echo "</ul>";
