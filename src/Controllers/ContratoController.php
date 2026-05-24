<?php

namespace App\Controllers;

use App\Helpers\Response;
use App\Helpers\Validator;
use App\Models\Contrato;

class ContratoController extends Controller
{
    private Contrato $model;

    public function __construct()
    {
        $this->model = new Contrato();
    }

    public function index(): void
    {
        $contratos = $this->model->findAllWithRelations();
        Response::success($contratos, 'Contratos listados com sucesso.');
    }

    public function ativos(): void
    {
        $contratos = $this->model->findAtivos();
        Response::success($contratos, 'Contratos ativos listados com sucesso.');
    }

    public function show(string $id): void
    {
        $contrato = $this->model->findByIdWithRelations($this->getIdFromPath($id));

        if ($contrato === null) {
            Response::notFound("Contrato com ID {$id} não encontrado.");
        }

        Response::success($contrato, 'Contrato encontrado.');
    }

    public function store(): void
    {
        $data      = $this->getRequestBody();
        $validator = new Validator();

        $validator
            ->required($data, ['cliente_id', 'imovel_id', 'tipo_contrato', 'data_inicio'])
            ->positiveInt($data, 'cliente_id')
            ->positiveInt($data, 'imovel_id')
            ->in($data, 'tipo_contrato', ['locacao', 'venda'])
            ->in($data, 'status', ['ativo', 'encerrado', 'cancelado'])
            ->date($data, 'data_inicio')
            ->date($data, 'data_fim')
            ->numeric($data, 'valor_mensal')
            ->numeric($data, 'valor_total');

        if (!$validator->passes()) {
            Response::error('Dados inválidos.', 422, $validator->errors());
        }

        if (!isset($data['status'])) {
            $data['status'] = 'ativo';
        }

        $contrato = $this->model->create($data);

        if ($contrato === null) {
            Response::serverError('Não foi possível criar o contrato.');
        }

        Response::created($contrato, 'Contrato criado com sucesso.');
    }

    public function update(string $id): void
    {
        $intId = $this->getIdFromPath($id);

        if ($this->model->findById($intId) === null) {
            Response::notFound("Contrato com ID {$id} não encontrado.");
        }

        $data      = $this->getRequestBody();
        $validator = new Validator();

        $validator
            ->required($data, ['cliente_id', 'imovel_id', 'tipo_contrato', 'data_inicio'])
            ->positiveInt($data, 'cliente_id')
            ->positiveInt($data, 'imovel_id')
            ->in($data, 'tipo_contrato', ['locacao', 'venda'])
            ->in($data, 'status', ['ativo', 'encerrado', 'cancelado'])
            ->date($data, 'data_inicio')
            ->date($data, 'data_fim')
            ->numeric($data, 'valor_mensal')
            ->numeric($data, 'valor_total');

        if (!$validator->passes()) {
            Response::error('Dados inválidos.', 422, $validator->errors());
        }

        $contrato = $this->model->update($intId, $data);

        if ($contrato === null) {
            Response::serverError('Não foi possível atualizar o contrato.');
        }

        Response::success($contrato, 'Contrato atualizado com sucesso.');
    }

    public function destroy(string $id): void
    {
        $intId = $this->getIdFromPath($id);

        if ($this->model->findById($intId) === null) {
            Response::notFound("Contrato com ID {$id} não encontrado.");
        }

        $deleted = $this->model->delete($intId);

        if (!$deleted) {
            Response::serverError('Não foi possível remover o contrato.');
        }

        Response::noContent();
    }
}
