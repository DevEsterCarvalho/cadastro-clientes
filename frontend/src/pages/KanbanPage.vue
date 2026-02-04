<template>
  <q-page padding class="bg-grey-1">
    <h4 class="text-h5 q-mb-md">Kanban de Demandas</h4>

    <div class="row no-wrap q-gutter-md kanban-container">
      <div v-for="status in statuses" :key="status" class="kanban-column">
        <q-card flat bordered>
          <q-card-section class="bg-primary text-white">
            <div class="text-subtitle1">{{ status }}</div>
          </q-card-section>

          <q-separator />

          <q-card-section class="q-gutter-sm">
            <q-card v-for="demand in demandsByStatus(status)" :key="demand.id" class="shadow-1">
              <q-card-section>
                <div class="text-subtitle2">{{ demand.titulo }}</div>
                <div class="text-caption text-grey">Cliente: {{ demand.clienteNome }}</div>

                <div class="row items-center q-mt-sm">
                  <q-chip dense color="secondary" text-color="white">
                    {{ demand.prioridade }}
                  </q-chip>

                  <q-space />

                  <q-icon v-if="demand.cobradaDoCliente" name="attach_money" color="green" />
                </div>
                <!-- select com status -->
                <q-select
                  class="q-mt-sm"
                  dense
                  outlined
                  label="Status"
                  :options="statuses"
                  v-model="demand.status"
                  @update:model-value="updateStatus(demand)"
                />
              </q-card-section>
            </q-card>

            <div
              v-if="demandsByStatus(status).length === 0"
              class="text-caption text-grey text-center q-mt-md"
            >
              Nenhuma demanda
            </div>
          </q-card-section>
        </q-card>
      </div>
    </div>
  </q-page>
</template>

<script setup lang="ts">
import { ref } from 'vue';

interface Demand {
  id: number;
  titulo: string;
  clienteNome: string;
  prioridade: string;
  status: string;
  cobradaDoCliente: boolean;
  tempoEstimado: number;
  tempoGasto: number;
}

const statuses = [
  'Backlog',
  'Autorização',
  'Fila',
  'Em desenvolvimento',
  'Teste',
  'Deploy',
  'Concluído',
];

//mock de clientes para teste de layout
const demands = ref<Demand[]>([
  {
    id: 1,
    titulo: 'Integração API Pagamentos',
    clienteNome: 'Empresa X',
    prioridade: 'Alta',
    status: 'Backlog',
    cobradaDoCliente: true,
    tempoEstimado: 8,
    tempoGasto: 0,
  },
  {
    id: 2,
    titulo: 'Ajuste layout mobile',
    clienteNome: 'Empresa Y',
    prioridade: 'Média',
    status: 'Em desenvolvimento',
    cobradaDoCliente: false,
    tempoEstimado: 4,
    tempoGasto: 2,
  },
]);

const demandsByStatus = (status: string) => demands.value.filter((d) => d.status === status);

const updateStatus = (demand: Demand) => {
  console.log('Atualizar status no backend:', demand);
};
</script>

<style scoped>
.kanban-container {
  overflow-x: auto;
}

.kanban-column {
  min-width: 300px;
}
</style>
