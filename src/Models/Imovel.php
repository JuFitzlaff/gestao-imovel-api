<?php

namespace App\Models;

use App\Database\Model;

class Imovel extends Model
{
    protected string $table = 'imoveis';

    protected array $fillable = [
        'nome',
        'endereco',
        'cidade',
        'estado',
        'cep',
        'area_m2',
        'valor',
        'descricao',
        'tipo_imovel_id',
        'disponivel',
    ];

    public function findAllWithTipo(): array
    {
        $sql = "
            SELECT i.*, t.nome AS tipo_nome
            FROM {$this->table} i
            LEFT JOIN tipo_imoveis t ON t.id = i.tipo_imovel_id
            ORDER BY i.id ASC
        ";
        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    public function findByIdWithTipo(int $id): ?array
    {
        $sql = "
            SELECT i.*, t.nome AS tipo_nome
            FROM {$this->table} i
            LEFT JOIN tipo_imoveis t ON t.id = i.tipo_imovel_id
            WHERE i.id = :id
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();

        return $result !== false ? $result : null;
    }

    public function findDisponiveis(): array
    {
        $sql = "
            SELECT i.*, t.nome AS tipo_nome
            FROM {$this->table} i
            LEFT JOIN tipo_imoveis t ON t.id = i.tipo_imovel_id
            WHERE i.disponivel = TRUE
            ORDER BY i.id ASC
        ";
        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }
}
