<?php

namespace App\Models;

use App\Database\Model;

class TipoImovel extends Model
{
    protected string $table = 'tipo_imoveis';

    protected array $fillable = [
        'nome',
        'descricao',
    ];

    public function findByNome(string $nome): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM {$this->table} WHERE LOWER(nome) = LOWER(:nome)"
        );
        $stmt->execute([':nome' => $nome]);
        $result = $stmt->fetch();

        return $result !== false ? $result : null;
    }
}
