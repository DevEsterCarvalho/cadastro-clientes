# Este projeto é um desafio de cadastro de clientes e de demandas.

## O foco do MVP é permitir:

- Cadastro de clientes
- Cadastro de demandas vinculadas a clientes
- Visualização e movimentação das demandas em um quadro Kanban
- Relatório mensal de demandas por cliente

## Stacks

- Backend: Laravel
- Frontend: Vue 3 (Composition API) + Quasar
- Banco: Postgres

## Etapa 1 — Modelagem do Banco (MER)

- Comecei criando a modelagem de Dados, escolhi o Draw.io por se tratar de uma plataforma que já utilizava.
- Criei as as tabelas de **clients (Armazena os dados cadastrais dos clientes)** e **demands(Armazena as demandas relacionadas a um cliente)** para atender ao escopo do MVP.
- O relacionamento entre clientes e demandas foi modelado como 1:N, pois entendo que um cliente pode possuir várias demandas ao longo do tempo.

- Os campos **created_at** e **updated_at** foram mantidos por serem padrão do Laravel e auxiliarem no controle de histórico, sem impactar o escopo do MVP.

- O desafio menciona um campo de feedback no relatório mensal, porém não especifica persistência ou histórico, para o MVP, eu tratei o feedback de forma simples, dentro da tabela de demanda e utilizando apenas para exibição nno relatório.

![MER](.\docs\mer.drawio.png)

## Etapa 2 — Front-end

O front-end do sistema está sendo desenvolvido utilizando Vue 3 (Composition API) com o framework Quasar, conforme solicitado no desafio.

A organização do projeto foi pensada de forma modular, separando páginas, componentes e serviços, com foco em facilitar manutenção e entendimento do código.

### A implementação segue a ordem:

- Cadastro de clientes
- Cadastro de demandas
- Kanban
- Relatório mensal

### Organização modular:

- Páginas: cadastro de clientes, cadastro de demandas, Kanban, relatório mensal
- Componentes: formulários e cards de clientes e demandas
- Services: centralizam requisições HTTP à API
- Types: garantem tipagem consistente com o backend

### Funcionalidades implementadas:

- Cadastro e edição de clientes
- Cadastro e edição de demandas
- Kanban de demandas com alteração de status
- Relatório mensal por cliente, filtrável por mês
- Exclusão de clientes e demandas com atualização dinâmica das listas
- Campo de feedback exibido no relatório
- Validações importantes no backend (email único, campos obrigatórios)

Para o cadastro de clientes, foi criado um componente de formulário reutilizável, separado da página principal.

Para o cadastro de demandas foi desenvolvido seguindo os requisitos mínimos definidos no desafio, mantendo consistência visual e de comportamento com a tela de cadastro de clientes.

- O campo de anexos/mídias aceita links em formato de texto
- A demanda é criada inicialmente com status definido pelo usuário (ex: Backlog)
- A data de cadastro é sempre controlada pelo backend

### Campo `data_cadastro`

O campo **data_cadastro** na criação de uma demanda é um atributo obrigatório do desafio, porém **não é preenchido manualmente pelo usuário**.

A data é:

- Gerada automaticamente no **backend** no momento da criação da demanda
- Persistida no banco de dados
- Retornada para o frontend após o cadastro

Essa decisão foi tomada para:

- Garantir confiabilidade dos dados
- Evitar manipulação manual de datas pelo usuário
- Seguir boas práticas de responsabilidade do backend

---

### Padrão visual e experiência do usuário

O layout da tela de cadastro de demandas segue o **mesmo padrão visual** adotado na tela de cadastro de clientes, mantendo:

- A mesma paleta de cores
- Estrutura de formulário semelhante
- Componentes reutilizáveis
- Experiência uniforme de navegação

Essa padronização foi adotada para:

- Melhorar a usabilidade
- Facilitar a manutenção do código

### O Kanban de demandas é responsável por exibir as demandas organizadas por status, conforme os estágios definidos no desafio:

- Backlog
- Autorização
- Fila
- Em desenvolvimento
- Teste
- Deploy
- Concluído

Cada demanda é exibida em uma coluna correspondente ao seu status atual e a
mudança de status é feita através de um seletor (select).

### Relatório Mensal por Cliente

Tela dedicada à visualização de demandas por cliente e mês.

Informações exibidas conforme solicitado:

- Demandas do cliente no mês selecionado
- Status de cada demanda
- Indicação se foi cobrada
- Tempo estimado
- Tempo gasto
- Campo de feedback (texto)

---

## Etapa 3 — Back-end e Banco de dados

Após baixar e configurar o PostGree e o Laravel, iniciei a criação dsa Migrations, seguindo os seguintes passos:

### Passo 1 — Migrations

- clients
- demands

### Passo 2 — Models

- Client
- Demand

### Passo 3 — Controllers (API)

- ClientController
- DemandController
- ReportController

### Passo 4 — Rotas

- /clients
- /demands
- /reports/client/{id}

### Funcionalidades do backend

- Clientes: listar, criar, atualizar, deletar
- Demandas: listar, criar, atualizar, atualizar status, deletar
- Relatórios: listar demandas mensais por cliente

## Regras:

As demandas possuem relacionamento direto com clientes através de chave estrangeira (client_id), garantindo integridade referencial, ou seja client_id referencia clients.id, se um cliente for deletado, as demandas dele também serão.

### Backend — Clientes

A API de clientes foi construída usando Laravel e o padrão REST.

A ClientController é responsável por centralizar todas as operações relacionadas aos clientes, como listar/buscar, criar e editar/atualziar os registros de clientes.

As validações são feitas diretamente na controller para garantir que os dados enviados pelo frontend sejam consistentes (por exemplo: nome obrigatório e e-mail válido e único).

O uso do Eloquent ORM facilita a comunicação com o banco de dados, deixando o código mais legível e evitando SQL manual.

O frontend se comunica com a API por meio de requisições HTTP que retornam JSON, mantendo uma separação clara entre interface e regras de negócio.

### Backend — Demandas

A `DemandController` gerencia todas as operações relacionadas às demandas:

- **index()**: lista todas as demandas cadastradas
- **store()**: cria uma nova demanda, validando campos obrigatórios e garantindo integridade com o cliente (`client_id`)
- **update()**: atualiza os dados da demanda, podendo alterar título, prioridade, setor, responsável, tester, descrição e tempo estimado
- **updateStatus()**: permite atualizar apenas o status da demanda (Backlog, Autorização, Fila, Em desenvolvimento, Teste, Deploy, Concluído)

### Rotas da API

- **Clientes**
  - `GET /api/clients`: lista clientes
  - `POST /api/clients`: cria cliente
  - `PUT /api/clients/{id}`: atualiza cliente
  - `DELETE /api/clients{id}`: deleta cliente

- **Demandas**
  - `GET /api/demands`: lista demandas
  - `POST /api/demands`: cria demanda
  - `PATCH /api/demands/{id}`: atualiza demanda
  - `PATCH /api/demands/{id}/status`: atualiza somente o status da demanda
  - `DELETE /api/demands{id}`: deleta demanda

- **Relatórios**
  - `GET /api/reports/client/{id}?month=YYYY-MM`: retorna relatório mensal do cliente

---

### Organização dos Services e Types no Frontend

Para facilitar a manutenção e garantir consistência entre frontend e backend, foi adotada uma separação clara entre services e types.

## Services (src/services)

Os services são responsáveis pela comunicação com a API, centralizando todas as requisições HTTP em um único lugar.

Cada entidade possui seu próprio service:

- clients.service.ts
- demands.service.ts
- reports.service.ts

### Types (src/types)

Os types definem os formatos dos dados retornados e enviados para a API, garantindo tipagem no frontend.

Foram criados types específicos para:

- Client
- Demand
- MonthlyClientReport

# Como rodar o projeto:

## Backend (Laravel + Postgres)

### clonar repositório

git clone <repo_url>
cd backend

### instalar dependências

composer install

### copiar arquivo de ambiente e configurar

cp .env.example .env

### editar .env com banco Postgres

### gerar chave da aplicação

php artisan key:generate

### rodar migrations

php artisan migrate

## iniciar servidor

php artisan serve

## clonar repositório

git clone <repo_url>
cd backend

### instalar dependências

composer install

### copiar arquivo de ambiente e configurar

cp .env.example .env

### editar .env com banco Postgres

### gerar chave da aplicação

php artisan key:generate

### rodar migrations

php artisan migrate

### iniciar servidor

php artisan serve

## Frontend (Vue 3 + Quasar)

```
cd frontend
npm install
quasar dev
```

### Estrutura de pastas

```
backend/
  app/
    Http/
      Controllers/Api/
        ClientController.php
        DemandController.php
        ReportController.php
  database/
    migrations/
  routes/
    api.php

frontend/
  src/
    pages/
    components/
      clients/
      demands/
    services/
    types/
```

### Dúvidas e Premissas

- O campo feedback não possui histórico, apenas exibição no relatório
- Data de cadastro é gerada automaticamente pelo backend
- Deleção de cliente deleta automaticamente as demandas associadas
- Validações críticas (nome, e-mail único) foram implementadas no backend
- Utilizei um campo de data padrão do Quasar, considerando apenas mês e ano no processamento, mantendo compatibilidade com o backend e simplicidade no MVP.

---

### Checklist do MVP

- Cadastro de clientes
- Edição de clientes
- Exclusão de clientes
- Cadastro de demandas
- Edição de demandas
- Exclusão de demandas
- Kanban de demandas com alteração de status
- Relatório mensal por cliente
- Validações backend
  -- Diferenciais Implementados
- Kanban com atualização dinâmica
- Relatório filtrável por mês
- Componentes de formulário reutilizáveis
- Atualização da lista de clientes/demandas sem reload da página

### Tecnologias e versões

- Laravel 10.x
- PHP 8.2+
- Postgres 15+
- Node.js 20+
- Vue 3 + Quasar 2.x
