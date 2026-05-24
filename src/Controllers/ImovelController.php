<?php

namespace App\Controllers;

use App\Helpers\Response;
use App\Helpers\Validator;
use App\Models\Imovel;

class ImovelController extends Controller
{
    private Imovel $model;

    public function __construct()
    {
        $this->model = new Imovel();
    }

    public function index(): void
    {
        $imoveis = $this->model->findAllWithTipo();
        Response::success($imoveis, 'Imóveis listados com sucesso.');
    }

    public function disponiveis(): void
    {
        $imoveis = $this->model->findDisponiveis();
        Response::success($imoveis, 'Imóveis disponíveis listados com sucesso.');
    }

    public function show(string $id): void
    {
        $imovel = $this->model->findByIdWithTipo($this->getIdFromPath($id));

        if ($imovel === null) {
            Response::notFound("Imóvel com ID {$id} não encontrado.");
        }

        Response::success($imovel, 'Imóvel encontrado.');
    }

    public function store(): void
    {
        $data      = $this->getRequestBody();
        $validator = new Validator();

        $validator
            ->required($data, ['nome', 'endereco', 'cidade', 'estado', 'tipo_imovel_id'])
            ->positiveInt($data, 'tipo_imovel_id')
            ->numeric($data, 'area_m2')
            ->numeric($data, 'valor');

        if (!$validator->passes()) {
            Response::error('Dados inválidos.', 422, $validator->errors());
        }

        if (!isset($data['disponivel'])) {
            $data['disponivel'] = true;
        }

        $imovel = $this->model->create($data);

        if ($imovel === null) {
            Response::serverError('Não foi possível criar o imóvel.');
        }

        Response::created($imovel, 'Imóvel criado com sucesso.');
    }

    public function update(string $id): void
    {
        $intId = $this->getIdFromPath($id);

        if ($this->model->findById($intId) === null) {
            Response::notFound("Imóvel com ID {$id} não encontrado.");
        }

        $data      = $this->getRequestBody();
        $validator = new Validator();

        $validator
            ->required($data, ['nome', 'endereco', 'cidade', 'estado', 'tipo_imovel_id'])
            ->positiveInt($data, 'tipo_imovel_id')
            ->numeric($data, 'area_m2')
            ->numeric($data, 'valor');

        if (!$validator->passes()) {
            Response::error('Dados inválidos.', 422, $validator->errors());
        }

        $imovel = $this->model->update($intId, $data);

        if ($imovel === null) {
            Response::serverError('Não foi possível atualizar o imóvel.');
        }

        Response::success($imovel, 'Imóvel atualizado com sucesso.');
    }

    public function destroy(string $id): void
    {
        $intId = $this->getIdFromPath($id);

        if ($this->model->findById($intId) === null) {
            Response::notFound("Imóvel com ID {$id} não encontrado.");
        }

        $deleted = $this->model->delete($intId);

        if (!$deleted) {
            Response::serverError('Não foi possível remover o imóvel.');
        }

        Response::noContent();
    }
}
