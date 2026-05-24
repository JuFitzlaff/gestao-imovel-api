<?php

namespace App\Controllers;

use App\Helpers\Response;
use App\Helpers\Validator;
use App\Models\TipoImovel;

class TipoImovelController extends Controller
{
    private TipoImovel $model;

    public function __construct()
    {
        $this->model = new TipoImovel();
    }

    public function index(): void
    {
        $tipos = $this->model->findAll();
        Response::success($tipos, 'Tipos de imóvel listados com sucesso.');
    }

    public function show(string $id): void
    {
        $tipo = $this->model->findById($this->getIdFromPath($id));

        if ($tipo === null) {
            Response::notFound("Tipo de imóvel com ID {$id} não encontrado.");
        }

        Response::success($tipo, 'Tipo de imóvel encontrado.');
    }

    public function store(): void
    {
        $data      = $this->getRequestBody();
        $validator = new Validator();

        $validator->required($data, ['nome']);

        if (!$validator->passes()) {
            Response::error('Dados inválidos.', 422, $validator->errors());
        }

        $tipo = $this->model->create($data);

        if ($tipo === null) {
            Response::serverError('Não foi possível criar o tipo de imóvel.');
        }

        Response::created($tipo, 'Tipo de imóvel criado com sucesso.');
    }

    public function update(string $id): void
    {
        $intId = $this->getIdFromPath($id);

        if ($this->model->findById($intId) === null) {
            Response::notFound("Tipo de imóvel com ID {$id} não encontrado.");
        }

        $data      = $this->getRequestBody();
        $validator = new Validator();

        $validator->required($data, ['nome']);

        if (!$validator->passes()) {
            Response::error('Dados inválidos.', 422, $validator->errors());
        }

        $tipo = $this->model->update($intId, $data);

        if ($tipo === null) {
            Response::serverError('Não foi possível atualizar o tipo de imóvel.');
        }

        Response::success($tipo, 'Tipo de imóvel atualizado com sucesso.');
    }

    public function destroy(string $id): void
    {
        $intId = $this->getIdFromPath($id);

        if ($this->model->findById($intId) === null) {
            Response::notFound("Tipo de imóvel com ID {$id} não encontrado.");
        }

        $deleted = $this->model->delete($intId);

        if (!$deleted) {
            Response::serverError('Não foi possível remover o tipo de imóvel.');
        }

        Response::noContent();
    }
}
