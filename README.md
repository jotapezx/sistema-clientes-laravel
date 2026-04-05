# Sistema de Cadastro de Clientes - API REST

API completa para gerenciamento de clientes (CRUD, soft delete, validações, paginação e filtros).  
Desenvolvida com **Laravel 13.3.0**, **PostgreSQL 16** e **Docker**. Ideal para portfólio ou como base para sistemas empresariais.

## Funcionalidades

- Criar, listar, buscar, atualizar e deletar clientes
- Soft delete (exclusão lógica) com restauração
- Force delete (exclusão física permanente)
- Validação de dados (CPF único, e-mail único, data de nascimento, etc.)
- Paginação e filtros dinâmicos (por nome, CPF, e-mail, status, cidade, estado)
- Respostas JSON com códigos HTTP apropriados (201, 200, 404, 422, etc.)

## Tecnologias utilizadas

- **Laravel 13.3.0** – Framework PHP para APIs
- **PostgreSQL 16** – Banco de dados relacional
- **Docker** & **Docker Compose** – Containerização da aplicação e do banco
- **Postman** – Testes manuais dos endpoints

## 🐳 Como executar o projeto com Docker

### Pré-requisitos

- [Docker](https://www.docker.com/products/docker-desktop/) e [Docker Compose](https://docs.docker.com/compose/install/) instalados
- Portas `8000` (Laravel) e `5432` (PostgreSQL) livres

### Passo a passo

1. **Clone o repositório**
   ```bash
   git clone https://github.com/jotapezx/sistema-clientes-laravel.git
   cd sistema-clientes-laravel

2. **Configure o arquivo .env**

Copie o arquivo de exemplo e ajuste se necessário (já vem configurado para Docker):
cp .env.example .env

3. **Suba os containers**

docker-compose up -d

4. **Instale as dependências do Composer**

docker-compose exec app composer install

5. **Gere a chave da aplicação**

docker-compose exec app php artisan key:generate

6. **Execute as migrations**

docker-compose exec app php artisan migrate

7. **A API estará disponível em**

http://localhost:8000

#### Endpoints da API
Todas as rotas são prefixadas com /api.

*Método*	  *Endpoint*	                           *Descrição*
GET	          /api/clientes	                           Listar clientes (paginado, com filtros opcionais)
POST	      /api/clientes	                           Criar um novo cliente
GET	          /api/clientes/{id}                       Buscar cliente por ID
PUT	/api      /clientes/{id}	                       Atualizar cliente (parcial ou total)
DELETE	      /api/clientes/{id}	                   Soft delete (marcar deleted_at)
POST	      /api/clientes/{id}/restore	           Restaurar cliente deletado
DELETE	      /api/clientes/{id}/force	               Deletar fisicamente (force delete)

##### Exemplos de requisição e resposta


**Criar cliente (POST /api/clientes)**

*Requisição*:

{
    "nome_completo": "João Silva",
    "cpf": "123.456.789-00",
    "email": "joao@email.com",
    "telefone": "11999999999",
    "data_nascimento": "1990-05-20",
    "logradouro": "Rua das Flores",
    "numero": "100",
    "bairro": "Centro",
    "cidade": "São Paulo",
    "estado": "SP",
    "cep": "01000-000",
    "status": "ativo"
}

*Resposta (201 Created)*:

{
    "id": 1,
    "nome_completo": "João Silva",
    "cpf": "12345678900",
    "email": "joao@email.com",
    "telefone": "11999999999",
    "data_nascimento": "1990-05-20",
    "logradouro": "Rua das Flores",
    "numero": "100",
    "complemento": null,
    "bairro": "Centro",
    "cidade": "São Paulo",
    "estado": "SP",
    "cep": "01000-000",
    "status": "ativo",
    "created_at": "2025-04-05T20:15:00.000000Z",
    "updated_at": "2025-04-05T20:15:00.000000Z",
    "deleted_at": null
}



**Listar clientes (GET /api/clientes)**

*Resposta (200 OK)*:

{
    "current_page": 1,
    "data": [ /* array de clientes */ ],
    "first_page_url": "http://localhost:8000/api/clientes?page=1",
    "from": 1,
    "last_page": 5,
    "last_page_url": "http://localhost:8000/api/clientes?page=5",
    "links": [...],
    "next_page_url": "http://localhost:8000/api/clientes?page=2",
    "path": "http://localhost:8000/api/clientes",
    "per_page": 15,
    "prev_page_url": null,
    "to": 15,
    "total": 75
}



**Atualizar cliente (PUT /api/clientes/1)**

*Requisição (parcial)*

{
    "status": "inativo"
}

*Resposta (200 OK): objeto do cliente atualizado.*



**Soft delete (DELETE /api/clientes/1)**

*Resposta (200 OK)*:

{
    "mensagem": "Cliente desativado com sucesso"
}



**Restaurar (POST /api/clientes/1/restore)**

*Resposta (200 OK)*:

{
    "mensagem": "Cliente restaurado com sucesso"
}



**Testando com Postman**

Configure os headers globais:
Accept: application/json
Content-Type: application/json (para POST/PUT)

Importe a coleção (opcional) ou crie manualmente as requisições conforme os exemplos acima.


👨‍💻 Autor

João Pedro - [jotapezx](https://github.com/jotapezx)
