<?php

namespace App\Controllers;

use App\Helpers\Response;
use App\Helpers\Validator;
use App\Models\Cliente;

class ClienteController extends Controller
{
    private Cliente $model;

    public function __construct()
    {
        $this->model = new Cliente();
    }

    public function index(): void
    {
        $clientes = $this->model->findAll();
        Response::success($clientes, 'Clientes listados com sucesso.');
    }

    public function show(string $id): void
    {
        $cliente = $this->model->findById($this->getIdFromPath($id));

        if ($cliente === null) {
            Response::notFound("Cliente com ID {$id} não encontrado.");
        }

        Response::success($cliente, 'Cliente encontrado.');
    }

    public function contratos(string $id): void
    {
        $intId = $this->getIdFromPath($id);

        if ($this->model->findById($intId) === null) {
            Response::notFound("Cliente com ID {$id} não encontrado.");
        }

        $contratos = $this->model->findContratos($intId);
        Response::success($contratos, "Contratos do cliente {$id} listados com sucesso.");
    }

    public function store(): void
    {
        $data      = $this->getRequestBody();
        $validator = new Validator();

        $validator
            ->required($data, ['nome', 'cpf_cnpj', 'email', 'telefone'])
            ->email($data, 'email')
            ->in($data, 'tipo_pessoa', ['fisica', 'juridica']);

        if (!$validator->passes()) {
            Response::error('Dados inválidos.', 422, $validator->errors());
        }

        if ($this->model->findByCpfCnpj($data['cpf_cnpj']) !== null) {
            Response::error("Já existe um cliente cadastrado com o CPF/CNPJ '{$data['cpf_cnpj']}'.", 409);
        }

        $cliente = $this->model->create($data);

        if ($cliente === null) {
            Response::serverError('Não foi possível criar o cliente.');
        }

        Response::created($cliente, 'Cliente criado com sucesso.');
    }

    public function update(string $id): void
    {
        $intId = $this->getIdFromPath($id);

        $existing = $this->model->findById($intId);
        if ($existing === null) {
            Response::notFound("Cliente com ID {$id} não encontrado.");
        }

        $data      = $this->getRequestBody();
        $validator = new Validator();

        $validator
            ->required($data, ['nome', 'cpf_cnpj', 'email', 'telefone'])
            ->email($data, 'email')
            ->in($data, 'tipo_pessoa', ['fisica', 'juridica']);

        if (!$validator->passes()) {
            Response::error('Dados inválidos.', 422, $validator->errors());
        }

        $duplicate = $this->model->findByCpfCnpj($data['cpf_cnpj']);
        if ($duplicate !== null && (int) $duplicate['id'] !== $intId) {
            Response::error("Já existe outro cliente cadastrado com o CPF/CNPJ '{$data['cpf_cnpj']}'.", 409);
        }

        $cliente = $this->model->update($intId, $data);

        if ($cliente === null) {
            Response::serverError('Não foi possível atualizar o cliente.');
        }

        Response::success($cliente, 'Cliente atualizado com sucesso.');
    }

    public function destroy(string $id): void
    {
        $intId = $this->getIdFromPath($id);

        if ($this->model->findById($intId) === null) {
            Response::notFound("Cliente com ID {$id} não encontrado.");
        }

        $deleted = $this->model->delete($intId);

        if (!$deleted) {
            Response::serverError('Não foi possível remover o cliente.');
        }

        Response::noContent();
    }
}
