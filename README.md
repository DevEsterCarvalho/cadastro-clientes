# Este projeto é um desafio de cadastro de clientes.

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

Para o cadastro de clientes, foi criado um componente de formulário reutilizável, separado da página principal.

### A implementação segue a ordem:

- Cadastro de clientes
- Cadastro de demandas
- Kanban
- Relatório mensal
