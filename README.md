# WebService REST — Gestão de Imóveis

WebService REST BackEnd desenvolvido em PHP 8.1+ com banco de dados PostgreSQL, sem uso de frameworks externos. Segue os princípios da arquitetura REST e orientação a objetos.

---

## Estrutura do Projeto

```bash
gestaoimovel-api/
├── public/
│   ├── index.php          # Ponto de entrada da API
│   └── .htaccess          # Reescrita de URL (Apache)
├── src/
│   ├── Config/
│   │   └── Database.php   # Configuração PDO/PostgreSQL (Singleton)
│   ├── Database/
│   │   └── Model.php      # Model base com CRUD genérico
│   ├── Models/
│   │   ├── TipoImovel.php
│   │   ├── Imovel.php
│   │   ├── Cliente.php
│   │   └── Contrato.php
│   ├── Controllers/
│   │   ├── Controller.php         # Controller base abstrato
│   │   ├── TipoImovelController.php
│   │   ├── ImovelController.php
│   │   ├── ClienteController.php
│   │   └── ContratoController.php
│   ├── Helpers/
│   │   ├── Response.php   # Respostas JSON padronizadas
│   │   ├── Validator.php  # Validação de dados de entrada
│   │   └── Router.php     # Roteador REST
│   └── routes.php         # Definição de todas as rotas
├── database.sql           # Script SQL de criação do banco
├── nginx.conf             # Configuração de exemplo para Nginx
├── composer.json
├── .env                   # Variáveis de ambiente (não versionar)
└── .env.example           # Modelo de variáveis de ambiente
```

---

## Entidades

| Entidade     | Tabela         | Descrição                                      |
|--------------|----------------|------------------------------------------------|
| TipoImovel   | tipo_imoveis   | Categorias de imóvel (Residencial, Comercial…) |
| Imovel       | imoveis        | Imóveis cadastrados no sistema                 |
| Cliente      | clientes       | Pessoas físicas ou jurídicas                   |
| Contrato     | contratos      | Contratos de locação ou venda                  |

---

## Rotas da API

### TipoImovel — `/api/tipo-imoveis`

| Método | Rota                    | Ação                        |
|--------|-------------------------|-----------------------------|
| GET    | /api/tipo-imoveis       | Listar todos                |
| GET    | /api/tipo-imoveis/{id}  | Buscar por ID               |
| POST   | /api/tipo-imoveis       | Criar novo                  |
| PUT    | /api/tipo-imoveis/{id}  | Atualizar existente         |
| DELETE | /api/tipo-imoveis/{id}  | Remover                     |

### Imovel — `/api/imoveis`

| Método | Rota                        | Ação                        |
|--------|-----------------------------|-----------------------------|
| GET    | /api/imoveis                | Listar todos (com tipo)     |
| GET    | /api/imoveis/disponiveis    | Listar disponíveis          |
| GET    | /api/imoveis/{id}           | Buscar por ID               |
| POST   | /api/imoveis                | Criar novo                  |
| PUT    | /api/imoveis/{id}           | Atualizar existente         |
| DELETE | /api/imoveis/{id}           | Remover                     |

### Cliente — `/api/clientes`

| Método | Rota                          | Ação                           |
|--------|-------------------------------|--------------------------------|
| GET    | /api/clientes                 | Listar todos                   |
| GET    | /api/clientes/{id}            | Buscar por ID                  |
| GET    | /api/clientes/{id}/contratos  | Contratos do cliente           |
| POST   | /api/clientes                 | Criar novo                     |
| PUT    | /api/clientes/{id}            | Atualizar existente            |
| DELETE | /api/clientes/{id}            | Remover                        |

### Contrato — `/api/contratos`

| Método | Rota                      | Ação                        |
|--------|---------------------------|-----------------------------|
| GET    | /api/contratos            | Listar todos (com relações) |
| GET    | /api/contratos/ativos     | Listar contratos ativos     |
| GET    | /api/contratos/{id}       | Buscar por ID               |
| POST   | /api/contratos            | Criar novo                  |
| PUT    | /api/contratos/{id}       | Atualizar existente         |
| DELETE | /api/contratos/{id}       | Remover                     |

---

## Instalação

### Pré-requisitos

- PHP 8.1 ou superior
- Extensão `pdo_pgsql` habilitada
- PostgreSQL 13 ou superior
- Composer
- Servidor web (Apache com `mod_rewrite` ou Nginx)

### Passo a passo

**1. Clonar ou descompactar o projeto**
```bash
git clone https://github.com/JuFitzlaff/gestao-imovel-api.git
```

```bash
unzip gestao-imovel-api.zip
```

**2. Instalar dependências (autoload)**
```bash
composer install
```

**3. Configurar variáveis de ambiente (alterar conforme uso)**

```bash
cp .env.example .env
```

**4. Criar o banco de dados**
```bash
psql -U postgres -c "CREATE DATABASE gestaoimovel;"
psql -U postgres -d gestaoimovel -f database.sql
```

**5. Configurar servidor web**
- Apache: apontar DocumentRoot para /var/www/gestaoimovel-api/public
- Nginx: usar o arquivo nginx.conf como referência


## Rodando o Servidor (Desenvolvimento)

Para testes locais, use o servidor embutido do PHP sem precisar configurar Apache ou Nginx:

```bash
php -S localhost:8000 -t public
```

Todas as requisições para `http://localhost:8000/` serão direcionadas para `public/index.php`.

---

## Testando os Endpoints

Utilize **Postman**, **Insomnia**, **Bruno** ou `curl`. Exemplos abaixo com `curl`.

### Tipos de Imóvel

```bash
curl -X GET http://localhost:8000/api/tipo-imoveis -H "Accept: application/json"

curl -X GET http://localhost:8000/api/tipo-imoveis/1 -H "Accept: application/json"

curl -X POST http://localhost:8000/api/tipo-imoveis \
  -H "Content-Type: application/json" \
  -d '{"nome": "Terreno", "descricao": "Terreno sem construção"}'

curl -X PUT http://localhost:8000/api/tipo-imoveis/1 \
  -H "Content-Type: application/json" \
  -d '{"nome": "Terreno", "descricao": "Lote ou terreno sem edificação"}'

curl -X DELETE http://localhost:8000/api/tipo-imoveis/1 -H "Accept: application/json"
```

### Imóveis

```bash
curl -X GET http://localhost:8000/api/imoveis -H "Accept: application/json"

curl -X GET http://localhost:8000/api/imoveis/disponiveis -H "Accept: application/json"

curl -X GET http://localhost:8000/api/imoveis/1 -H "Accept: application/json"

curl -X POST http://localhost:8000/api/imoveis \
  -H "Content-Type: application/json" \
  -d '{
    "nome": "Sítio Primavera",
    "endereco": "Estrada Rural km 10",
    "cidade": "Campinas",
    "estado": "SP",
    "tipo_imovel_id": 4,
    "area_m2": 5000,
    "valor": 850000,
    "disponivel": true
  }'

curl -X PUT http://localhost:8000/api/imoveis/1 \
  -H "Content-Type: application/json" \
  -d '{
    "nome": "Apartamento Centro - Reformado",
    "endereco": "Rua das Flores, 100, Apto 201",
    "cidade": "São Paulo",
    "estado": "SP",
    "tipo_imovel_id": 1,
    "area_m2": 75,
    "valor": 2800,
    "disponivel": true
  }'

curl -X DELETE http://localhost:8000/api/imoveis/1 -H "Accept: application/json"
```

### Clientes

```bash
curl -X GET http://localhost:8000/api/clientes -H "Accept: application/json"

curl -X GET http://localhost:8000/api/clientes/1 -H "Accept: application/json"

curl -X GET http://localhost:8000/api/clientes/1/contratos -H "Accept: application/json"

curl -X POST http://localhost:8000/api/clientes \
  -H "Content-Type: application/json" \
  -d '{
    "nome": "Carlos Mendes",
    "cpf_cnpj": "111.222.333-44",
    "email": "carlos@email.com",
    "telefone": "(11) 98888-7777",
    "tipo_pessoa": "fisica"
  }'

curl -X PUT http://localhost:8000/api/clientes/1 \
  -H "Content-Type: application/json" \
  -d '{
    "nome": "Carlos Mendes",
    "cpf_cnpj": "111.222.333-44",
    "email": "carlos.mendes@email.com",
    "telefone": "(11) 97777-6666",
    "tipo_pessoa": "fisica"
  }'

curl -X DELETE http://localhost:8000/api/clientes/1 -H "Accept: application/json"
```

### Contratos

```bash
curl -X GET http://localhost:8000/api/contratos -H "Accept: application/json"

curl -X GET http://localhost:8000/api/contratos/ativos -H "Accept: application/json"

curl -X GET http://localhost:8000/api/contratos/1 -H "Accept: application/json"

curl -X POST http://localhost:8000/api/contratos \
  -H "Content-Type: application/json" \
  -d '{
    "cliente_id": 1,
    "imovel_id": 1,
    "tipo_contrato": "venda",
    "data_inicio": "2024-10-01",
    "valor_total": 2500000,
    "status": "ativo"
  }'

curl -X PUT http://localhost:8000/api/contratos/1 \
  -H "Content-Type: application/json" \
  -d '{
    "cliente_id": 1,
    "imovel_id": 1,
    "tipo_contrato": "locacao",
    "data_inicio": "2024-10-01",
    "data_fim": "2025-10-01",
    "valor_mensal": 2500,
    "status": "encerrado",
    "observacoes": "Contrato encerrado por acordo entre as partes"
  }'

curl -X DELETE http://localhost:8000/api/contratos/1 -H "Accept: application/json"
```

---

## Formato das Respostas

Todas as respostas seguem o envelope JSON padrão:

```json
{
  "success": true,
  "message": "Descrição da operação",
  "data": { ... }
}
```

Em caso de erro:

```json
{
  "success": false,
  "message": "Descrição do erro",
  "errors": {
    "campo": "Mensagem de validação"
  }
}
```

---

## Códigos HTTP Utilizados

| Código | Significado                        |
|--------|------------------------------------|
| 200    | OK — Requisição bem-sucedida       |
| 201    | Created — Recurso criado           |
| 204    | No Content — Recurso removido      |
| 400    | Bad Request — Dados inválidos      |
| 404    | Not Found — Recurso não encontrado |
| 409    | Conflict — Duplicidade de dados    |
| 422    | Unprocessable Entity — Validação   |
| 500    | Internal Server Error              |
