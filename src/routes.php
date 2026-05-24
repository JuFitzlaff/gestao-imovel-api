<?php

use App\Helpers\Router;

$router = new Router();

$router->get('/tipo-imoveis',          'TipoImovelController', 'index');
$router->get('/tipo-imoveis/{id}',     'TipoImovelController', 'show');
$router->post('/tipo-imoveis',         'TipoImovelController', 'store');
$router->put('/tipo-imoveis/{id}',     'TipoImovelController', 'update');
$router->delete('/tipo-imoveis/{id}',  'TipoImovelController', 'destroy');

$router->get('/imoveis',               'ImovelController', 'index');
$router->get('/imoveis/disponiveis',   'ImovelController', 'disponiveis');
$router->get('/imoveis/{id}',          'ImovelController', 'show');
$router->post('/imoveis',              'ImovelController', 'store');
$router->put('/imoveis/{id}',          'ImovelController', 'update');
$router->delete('/imoveis/{id}',       'ImovelController', 'destroy');

$router->get('/clientes',              'ClienteController', 'index');
$router->get('/clientes/{id}',         'ClienteController', 'show');
$router->get('/clientes/{id}/contratos', 'ClienteController', 'contratos');
$router->post('/clientes',             'ClienteController', 'store');
$router->put('/clientes/{id}',         'ClienteController', 'update');
$router->delete('/clientes/{id}',      'ClienteController', 'destroy');

$router->get('/contratos',             'ContratoController', 'index');
$router->get('/contratos/ativos',      'ContratoController', 'ativos');
$router->get('/contratos/{id}',        'ContratoController', 'show');
$router->post('/contratos',            'ContratoController', 'store');
$router->put('/contratos/{id}',        'ContratoController', 'update');
$router->delete('/contratos/{id}',     'ContratoController', 'destroy');

return $router;
