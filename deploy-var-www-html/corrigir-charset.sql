-- Script para corrigir codificação UTF-8 dos dados no banco de dados
-- Este script assume que os dados foram salvos em latin1 mas a coluna está como utf8mb4

-- Corrigir tabela pedidos
ALTER TABLE pedidos CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Converter coluna por coluna para evitar problemas
UPDATE pedidos
SET
    assunto = CONVERT(
        CAST(
            CONVERT(assunto USING latin1) AS BINARY
        ) USING utf8mb4
    ),
    descricao_pedido = CONVERT(
        CAST(
            CONVERT(descricao_pedido USING latin1) AS BINARY
        ) USING utf8mb4
    ),
    justificativa = CONVERT(
        CAST(
            CONVERT(justificativa USING latin1) AS BINARY
        ) USING utf8mb4
    ),
    endereco_solicitante = CONVERT(
        CAST(
            CONVERT(
                endereco_solicitante USING latin1
            ) AS BINARY
        ) USING utf8mb4
    ),
    cidade_solicitante = CONVERT(
        CAST(
            CONVERT(
                cidade_solicitante USING latin1
            ) AS BINARY
        ) USING utf8mb4
    ),
    endereco_postal = CONVERT(
        CAST(
            CONVERT(endereco_postal USING latin1) AS BINARY
        ) USING utf8mb4
    ),
    resposta = CONVERT(
        CAST(
            CONVERT(resposta USING latin1) AS BINARY
        ) USING utf8mb4
    ),
    observacoes_internas = CONVERT(
        CAST(
            CONVERT(
                observacoes_internas USING latin1
            ) AS BINARY
        ) USING utf8mb4
    )
WHERE
    1 = 1;

-- Corrigir outras tabelas também
ALTER TABLE categorias CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE orgaos CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE configuracoes CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE usuarios CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
