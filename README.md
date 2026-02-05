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

- ndicação se foi cobrada

- Tempo estimado

- Tempo gasto

- Campo de feedback (texto)

### Filtro por mês:

Utilizei um campo de data padrão do Quasar, considerando apenas mês e ano no processamento, mantendo compatibilidade com o backend e simplicidade no MVP.

O relatório utiliza filtros com computed, atualizando automaticamente conforme cliente e mês selecionados.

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

## Regras:

As demandas possuem relacionamento direto com clientes através de chave estrangeira (client_id), garantindo integridade referencial, ou seja client_id referencia clients.id, se um cliente for deletado, as demandas dele também serão.
