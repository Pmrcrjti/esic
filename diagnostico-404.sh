# Script de Diagnóstico Automático - Erro 404
# Execute este arquivo no servidor via SSH

echo "=== DIAGNÓSTICO AUTOMÁTICO E-SIC 404 ==="
echo "Data: $(date)"
echo "Servidor: $(hostname)"
echo ""

# 1. Verificar diretório principal
echo "1. Verificando diretório /var/www/html/esic/..."
if [ -d "/var/www/html/esic" ]; then
    echo "✅ Diretório existe"
    echo "Arquivos encontrados:"
    ls -la /var/www/html/esic/ | head -10
    echo ""

    # Contar arquivos
    total_files=$(find /var/www/html/esic -type f | wc -l)
    echo "Total de arquivos: $total_files"

    # Verificar index.php
    if [ -f "/var/www/html/esic/index.php" ]; then
        echo "✅ index.php existe"
        echo "Tamanho: $(stat -c%s /var/www/html/esic/index.php) bytes"
    else
        echo "❌ index.php não encontrado"
    fi
else
    echo "❌ Diretório /var/www/html/esic não existe"
    echo "Criando diretório..."
    sudo mkdir -p /var/www/html/esic
fi

echo ""

# 2. Verificar permissões
echo "2. Verificando permissões..."
ls -ld /var/www/html/esic/
echo "Proprietário atual: $(stat -c%U:%G /var/www/html/esic)"

# 3. Verificar LiteSpeed
echo ""
echo "3. Verificando LiteSpeed..."
if systemctl is-active --quiet litespeed; then
    echo "✅ LiteSpeed está rodando"
else
    echo "❌ LiteSpeed parado"
    echo "Tentando iniciar..."
    sudo systemctl start litespeed
fi

# Status detalhado
systemctl status litespeed --no-pager -l

echo ""

# 4. Verificar .htaccess
echo "4. Verificando .htaccess..."
if [ -f "/var/www/html/esic/.htaccess" ]; then
    echo "✅ .htaccess existe"
    echo "Primeiras linhas:"
    head -5 /var/www/html/esic/.htaccess

    # Verificar RewriteBase
    if grep -q "RewriteBase /esic/" /var/www/html/esic/.htaccess; then
        echo "✅ RewriteBase configurado para /esic/"
    else
        echo "⚠️ RewriteBase pode estar incorreto"
        grep "RewriteBase" /var/www/html/esic/.htaccess
    fi
else
    echo "❌ .htaccess não encontrado"

    # Verificar se existe versão para LiteSpeed
    if [ -f "/var/www/html/esic/.htaccess-litespeed" ]; then
        echo "📁 Encontrado .htaccess-litespeed"
        echo "Copiando para .htaccess..."
        sudo cp /var/www/html/esic/.htaccess-litespeed /var/www/html/esic/.htaccess
    fi
fi

echo ""

# 5. Teste de conectividade interna
echo "5. Testando acesso interno..."
if command -v curl >/dev/null 2>&1; then
    echo "Testando localhost..."
    curl -I http://localhost/esic/ 2>/dev/null || echo "❌ Erro no acesso localhost"

    echo "Testando 127.0.0.1..."
    curl -I http://127.0.0.1/esic/ 2>/dev/null || echo "❌ Erro no acesso 127.0.0.1"
else
    echo "curl não disponível"
fi

echo ""

# 6. Verificar logs recentes
echo "6. Verificando logs recentes..."
if [ -f "/usr/local/lsws/logs/error.log" ]; then
    echo "Últimos erros do LiteSpeed:"
    sudo tail -5 /usr/local/lsws/logs/error.log
else
    echo "Log de erro não encontrado"
fi

echo ""

# 7. Verificar espaço em disco
echo "7. Verificando espaço em disco..."
df -h /var/www/html

echo ""

# 8. Arquivo de teste
echo "8. Criando arquivo de teste..."
cat > /tmp/teste-esic.php << 'EOF'
<?php
echo "=== TESTE E-SIC ===\n";
echo "Data: " . date('Y-m-d H:i:s') . "\n";
echo "Servidor: " . $_SERVER['SERVER_NAME'] . "\n";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "\n";
echo "Script: " . $_SERVER['SCRIPT_NAME'] . "\n";
echo "Diretório atual: " . __DIR__ . "\n";
echo "Arquivos no diretório:\n";
print_r(glob('*'));
?>
EOF

sudo cp /tmp/teste-esic.php /var/www/html/esic/
sudo chown dalmo:dalmo /var/www/html/esic/teste-esic.php

echo "✅ Arquivo teste criado: /var/www/html/esic/teste-esic.php"

echo ""
echo "=== RESUMO DO DIAGNÓSTICO ==="
echo "1. Diretório E-SIC: $([ -d "/var/www/html/esic" ] && echo "✅ OK" || echo "❌ FALTANDO")"
echo "2. Arquivo index.php: $([ -f "/var/www/html/esic/index.php" ] && echo "✅ OK" || echo "❌ FALTANDO")"
echo "3. LiteSpeed: $(systemctl is-active --quiet litespeed && echo "✅ RODANDO" || echo "❌ PARADO")"
echo "4. .htaccess: $([ -f "/var/www/html/esic/.htaccess" ] && echo "✅ OK" || echo "❌ FALTANDO")"
echo ""
echo "Para testar, acesse:"
echo "https://rioclaro.rj.gov.br/esic/teste-esic.php"
echo ""
echo "Se ainda não funcionar, execute:"
echo "sudo systemctl restart litespeed"
echo "sudo chown -R dalmo:dalmo /var/www/html/esic"
echo "sudo chmod -R 755 /var/www/html/esic"
