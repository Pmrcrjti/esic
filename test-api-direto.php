<?php
// Script para testar chamada direta à API
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Teste Direto API</title>
    <style>
        body {
            font-family: monospace;
            padding: 20px;
        }

        .box {
            background: #f0f0f0;
            padding: 15px;
            margin: 10px 0;
            border-left: 4px solid #333;
        }

        button {
            padding: 10px 20px;
            margin: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .respondido {
            background: green;
            color: white;
        }

        .em_analise {
            background: blue;
            color: white;
        }

        pre {
            background: white;
            padding: 10px;
            border: 1px solid #ccc;
        }
    </style>
</head>

<body>
    <h1>Teste Direto da API - Alterar Status</h1>

    <div class="box">
        <p><strong>Este script envia requisições AJAX diretas para a API, exatamente como o admin-pedidos.php faz.</strong></p>
        <p>Clique nos botões abaixo para testar cada status:</p>
    </div>

    <button class="respondido" onclick="testarStatus('respondido')">Alterar para RESPONDIDO</button>
    <button class="em_analise" onclick="testarStatus('em_analise')">Alterar para EM_ANALISE</button>
    <button onclick="testarStatus('aguardando')">Alterar para AGUARDANDO</button>

    <h2>Console de Log:</h2>
    <pre id="log"></pre>

    <h2>Resposta da API:</h2>
    <pre id="response"></pre>

    <script>
        function log(msg) {
            const logEl = document.getElementById('log');
            const timestamp = new Date().toLocaleTimeString();
            logEl.textContent += `[${timestamp}] ${msg}\n`;
        }

        function testarStatus(novoStatus) {
            log(`Iniciando teste para status: ${novoStatus}`);

            const formData = new FormData();
            formData.append('action', 'alterar_status');
            formData.append('pedido_id', '1'); // ID do primeiro pedido
            formData.append('status', novoStatus);

            log(`Dados enviados: action=alterar_status, pedido_id=1, status=${novoStatus}`);

            fetch('api/pedidos-admin.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    log('Resposta recebida!');
                    document.getElementById('response').textContent = JSON.stringify(data, null, 2);

                    if (data.success) {
                        log(`✓ Sucesso! Status anterior: ${data.data.status_anterior || 'vazio'}`);
                        log(`✓ Novo status: ${data.data.novo_status}`);
                        log(`✓ Status verificado: ${data.data.status_verificado}`);
                        log(`✓ Linhas afetadas: ${data.data.linhas_afetadas}`);

                        // Verificar imediatamente o que foi salvo
                        setTimeout(() => {
                            verificarStatus();
                        }, 500);
                    } else {
                        log(`✗ Erro: ${data.message}`);
                    }
                })
                .catch(error => {
                    log(`✗ Erro na requisição: ${error.message}`);
                    document.getElementById('response').textContent = error.toString();
                });
        }

        function verificarStatus() {
            log('Verificando status no banco...');
            fetch('verificar-status-atual.php')
                .then(response => response.json())
                .then(data => {
                    log(`Status atual no banco: ${data.status || 'vazio/null'}`);
                })
                .catch(error => {
                    log(`Erro ao verificar: ${error.message}`);
                });
        }

        log('Sistema pronto. Clique em um botão para testar.');
    </script>
</body>

</html>
