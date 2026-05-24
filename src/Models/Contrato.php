<?php

namespace App\Models;

use App\Database\Model;

class Contrato extends Model
{
    protected string $table = 'contratos';

    protected array $fillable = [
        'cliente_id',
        'imovel_id',
        'tipo_contrato',
        'data_inicio',
        'data_fim',
        'valor_mensal',
        'valor_total',
        'status',
        'observacoes',
    ];

    public function findAllWithRelations(): array
    {
        $sql = "
            SELECT
                c.*,
                cl.nome  AS cliente_nome,
                cl.email AS cliente_email,
                i.nome   AS imovel_nome,
                i.endereco AS imovel_endereco
            FROM {$this->table} c
            JOIN clientes cl ON cl.id = c.cliente_id
            JOIN imoveis  i  ON i.id  = c.imovel_id
            ORDER BY c.id ASC
        ";
        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    public function findByIdWithRelations(int $id): ?array
    {
        $sql = "
            SELECT
                c.*,
                cl.nome  AS cliente_nome,
                cl.email AS cliente_email,
                i.nome   AS imovel_nome,
                i.endereco AS imovel_endereco
            FROM {$this->table} c
            JOIN clientes cl ON cl.id = c.cliente_id
            JOIN imoveis  i  ON i.id  = c.imovel_id
            WHERE c.id = :id
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();

        return $result !== false ? $result : null;
    }

    public function findAtivos(): array
    {
        $sql = "
            SELECT
                c.*,
                cl.nome  AS cliente_nome,
                i.nome   AS imovel_nome
            FROM {$this->table} c
            JOIN clientes cl ON cl.id = c.cliente_id
            JOIN imoveis  i  ON i.id  = c.imovel_id
            WHERE c.status = 'ativo'
            ORDER BY c.data_inicio DESC
        ";
        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    public function findByCliente(int $clienteId): array
    {
        $sql = "
            SELECT c.*, i.nome AS imovel_nome
            FROM {$this->table} c
            JOIN imoveis i ON i.id = c.imovel_id
            WHERE c.cliente_id = :cliente_id
            ORDER BY c.data_inicio DESC
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':cliente_id' => $clienteId]);

        return $stmt->fetchAll();
    }

    public function findByImovel(int $imovelId): array
    {
        $sql = "
            SELECT c.*, cl.nome AS cliente_nome
            FROM {$this->table} c
            JOIN clientes cl ON cl.id = c.cliente_id
            WHERE c.imovel_id = :imovel_id
            ORDER BY c.data_inicio DESC
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':imovel_id' => $imovelId]);

        return $stmt->fetchAll();
    }
}
