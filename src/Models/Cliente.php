<?php

namespace App\Models;

use App\Database\Model;

class Cliente extends Model
{
    protected string $table = 'clientes';

    protected array $fillable = [
        'nome',
        'cpf_cnpj',
        'email',
        'telefone',
        'endereco',
        'cidade',
        'estado',
        'cep',
        'tipo_pessoa',
    ];

    public function findByCpfCnpj(string $cpfCnpj): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM {$this->table} WHERE cpf_cnpj = :cpf_cnpj"
        );
        $stmt->execute([':cpf_cnpj' => $cpfCnpj]);
        $result = $stmt->fetch();

        return $result !== false ? $result : null;
    }

    public function findByNome(string $nome): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM {$this->table} WHERE LOWER(nome) LIKE LOWER(:nome) ORDER BY nome ASC"
        );
        $stmt->execute([':nome' => "%{$nome}%"]);

        return $stmt->fetchAll();
    }

    public function findContratos(int $clienteId): array
    {
        $sql = "
            SELECT c.*, i.nome AS imovel_nome, i.endereco AS imovel_endereco
            FROM contratos c
            JOIN imoveis i ON i.id = c.imovel_id
            WHERE c.cliente_id = :cliente_id
            ORDER BY c.data_inicio DESC
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':cliente_id' => $clienteId]);

        return $stmt->fetchAll();
    }
}
