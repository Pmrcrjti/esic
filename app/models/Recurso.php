<?php

namespace App\Models;

class Recurso extends BaseModel
{
    protected $table = 'recursos';

    protected $fillable = [
        'pedido_id',
        'protocolo',
        'tipo_recurso',
        'justificativa',
        'instancia',
        'status',
        'decisao',
        'data_interposicao',
        'prazo_resposta',
        'data_resposta',
        'resposta',
        'usuario_responsavel_id',
        'observacoes_internas',
        'anexos'
    ];

    /**
     * Get recursos by pedido ID
     */
    public function getByPedidoId($pedidoId)
    {
        $sql = "SELECT r.*, u.nome as usuario_responsavel_nome
                FROM {$this->table} r
                LEFT JOIN usuarios u ON r.usuario_responsavel_id = u.id
                WHERE r.pedido_id = ?
                ORDER BY r.instancia, r.created_at";

        return $this->db->fetchAll($sql, [$pedidoId]);
    }

    /**
     * Get contador for year (for protocol generation)
     */
    public function getContadorAno($ano)
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE YEAR(created_at) = ?";
        $result = $this->db->fetch($sql, [$ano]);
        return (int) $result['total'];
    }

    /**
     * Get tipos de recurso
     */
    public function getTipos()
    {
        return [
            'nao_fornecimento' => 'Não fornecimento da informação',
            'negativa_acesso' => 'Negativa de acesso à informação',
            'informacao_incompleta' => 'Informação fornecida incompleta',
            'cobranca_indevida' => 'Cobrança indevida de taxas',
            'prazo_nao_cumprido' => 'Prazo não cumprido',
            'classificacao_indevida' => 'Classificação indevida da informação'
        ];
    }

    /**
     * Verificar se pode criar recurso
     */
    public function canCreateRecurso($pedidoId, $tipo)
    {
        // Verificar se pedido existe
        $sql = "SELECT id FROM pedidos WHERE id = ? LIMIT 1";
        $pedido = $this->db->fetch($sql, [$pedidoId]);

        if (!$pedido) {
            return false;
        }

        // Verificar se já existe recurso deste tipo para este pedido
        $sql = "SELECT id FROM {$this->table} WHERE pedido_id = ? AND tipo_recurso = ? LIMIT 1";
        $existing = $this->db->fetch($sql, [$pedidoId, $tipo]);

        return empty($existing);
    }
    /**
     * Calcular prazo de resposta para recurso (10 dias úteis por instância)
     */
    public function calculateDeadline($tipo = null)
    {
        $businessDays = 10; // Padrão para primeira instância
        $count = 0;
        $date = new \DateTime();

        while ($count < $businessDays) {
            $date->modify('+1 day');
            $weekDay = $date->format('N');

            // Pular fins de semana
            if ($weekDay < 6) {
                $count++;
            }
        }

        return $date->format('Y-m-d H:i:s');
    }

    /**
     * Verificar se pode interpor recurso para um pedido
     */
    public function podeInterporRecurso($pedidoId)
    {
        // Buscar pedido para verificar status
        $sql = "SELECT * FROM pedidos WHERE id = ? LIMIT 1";
        $pedido = $this->db->fetch($sql, [$pedidoId]);

        if (!$pedido) {
            return ['pode' => false, 'motivo' => 'Pedido não encontrado'];
        }

        // Só pode recurso se foi respondido ou negado
        if (!in_array($pedido['status'], ['respondido', 'negado'])) {
            return ['pode' => false, 'motivo' => 'Aguardando resposta do pedido'];
        }

        // Verificar se ainda está no prazo (10 dias úteis após resposta)
        if (!$pedido['data_resposta']) {
            return ['pode' => false, 'motivo' => 'Data de resposta não definida'];
        }

        $dataResposta = new \DateTime($pedido['data_resposta']);
        $prazoRecurso = $this->adicionarDiasUteis($dataResposta, 10);
        $agora = new \DateTime();

        if ($agora > $prazoRecurso) {
            return ['pode' => false, 'motivo' => 'Prazo para recurso expirado'];
        }

        // Verificar quantos recursos já foram interpostos
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE pedido_id = ? LIMIT 1";
        $result = $this->db->fetch($sql, [$pedidoId]);
        $recursos = $result['count'] ?? 0;

        if ($recursos >= 2) {
            return ['pode' => false, 'motivo' => 'Limite de recursos atingido'];
        }

        return [
            'pode' => true,
            'prazo_limite' => $prazoRecurso->format('d/m/Y'),
            'dias_restantes' => $agora->diff($prazoRecurso)->days
        ];
    }

    /**
     * Obter recursos de um pedido
     */
    public function getRecursosPedido($pedidoId)
    {
        return $this->getByPedidoId($pedidoId);
    }

    /**
     * Criar novo recurso
     */
    public function createRecurso($dados)
    {
        // Gerar protocolo para o recurso
        $year = date('Y');
        $randomPart = strtoupper(substr(md5(uniqid()), 0, 6));
        $sequencePart = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $protocoloRecurso = "{$year}-REC-{$randomPart}-{$sequencePart}";

        // Preparar dados
        $dadosCompletos = [
            'pedido_id' => $dados['pedido_id'],
            'protocolo' => $protocoloRecurso,
            'tipo_recurso' => $dados['tipo'] ?? 'primeira_instancia',
            'justificativa' => $dados['justificativa'],
            'status' => 'em_andamento',
            'prazo_resposta' => $this->calculateDeadline($dados['tipo'] ?? null),
            'data_interposicao' => date('Y-m-d H:i:s'),
            'anexos' => isset($dados['arquivo_anexo']) ? json_encode([$dados['arquivo_anexo']]) : null
        ];

        $recursoId = $this->create($dadosCompletos);

        if ($recursoId) {
            return $this->findById($recursoId);
        }

        return null;
    }

    /**
     * Adicionar dias úteis a uma data
     */
    private function adicionarDiasUteis(\DateTime $data, $diasUteis)
    {
        $diasAdicionados = 0;
        $novaData = clone $data;

        while ($diasAdicionados < $diasUteis) {
            $novaData->add(new \DateInterval('P1D'));

            // Verificar se não é fim de semana (sábado = 6, domingo = 0)
            if ($novaData->format('w') != 0 && $novaData->format('w') != 6) {
                $diasAdicionados++;
            }
        }

        return $novaData;
    }
}
