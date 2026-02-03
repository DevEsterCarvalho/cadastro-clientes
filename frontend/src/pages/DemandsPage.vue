<template>
  <q-page padding class="bg-grey-1">
    <!-- cabeçalho -->
    <div class="row items-center justify-between q-mb-md">
      <h4 class="text-h5">Demandas</h4>
      <q-btn label="Nova Demanda" color="primary" icon="add" @click="showForm = true" />
    </div>

    <!-- modal Nova Demanda -->
    <q-dialog v-model="showForm">
      <q-card style="min-width: 600px; max-width: 90vw">
        <q-card-section>
          <div class="text-h6">Nova Demanda</div>
        </q-card-section>

        <q-card-section>
          <DemandForm :clients="clients" @submit="handleCreateDemand" />
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cancelar" color="primary" v-close-popup />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- lista de Demandas -->
    <q-list class="q-gutter-md">
      <q-card
        v-for="demand in demands"
        :key="demand.id"
        flat
        bordered
        class="q-pa-md shadow-1 rounded-borders"
      >
        <div class="row justify-between items-start">
          <!-- Info -->
          <div>
            <div class="text-h6">{{ demand.titulo }}</div>

            <div class="text-caption">Cliente: {{ getClientName(demand.clienteId) }}</div>

            <div class="text-caption">
              Prioridade: {{ demand.prioridade }} | Setor: {{ demand.setor }}
            </div>

            <div class="text-caption">
              Status: <strong>{{ demand.status }}</strong>
            </div>

            <div class="text-caption q-mt-xs">
              Tempo: {{ demand.tempoEstimado }}h / {{ demand.tempoGasto }}h
            </div>

            <div class="row q-gutter-sm q-mt-sm">
              <q-badge v-if="demand.cobradaDoCliente" color="positive"> Cobrada </q-badge>
              <q-badge v-if="demand.flagRetornou" color="warning"> Retornou </q-badge>
            </div>
          </div>

          <!-- ações -->
          <div class="row q-gutter-sm">
            <q-btn flat round icon="edit" color="primary" @click="editDemand(demand)" />
            <q-btn flat round icon="delete" color="negative" @click="deleteDemand(demand.id)" />
          </div>
        </div>
      </q-card>
    </q-list>
  </q-page>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import DemandForm from '../components/demands/DemandForm.vue';

type KanbanStatus =
  | 'Backlog'
  | 'Autorização'
  | 'Fila'
  | 'Em desenvolvimento'
  | 'Teste'
  | 'Deploy'
  | 'Concluído';

interface DemandFormData {
  clienteId: number;
  titulo: string;
  prioridade: 'Baixa' | 'Média' | 'Alta';
  setor: string;
  responsavel: string;
  quemDeveTestar: string;
  descricaoDetalhada: string;
  anexos: string;
  cobradaDoCliente: boolean;
  tempoEstimado: number;
  tempoGasto: number;
  status: KanbanStatus;
  flagRetornou: boolean;
}

interface Demand extends DemandFormData {
  id: number;
  dataCadastro: string;
}

interface Client {
  id: number;
  name: string;
}

const showForm = ref(false);

//mock de clientes para teste de layout igual ao clientsPage
// mock de clientes (depois vem do backend)
const clients = ref<Client[]>([
  { id: 1, name: 'Cliente A' },
  { id: 2, name: 'Cliente B' },
]);

const demands = ref<Demand[]>([]);

const handleCreateDemand = (data: DemandFormData) => {
  demands.value.push({
    id: Date.now(),
    dataCadastro: new Date().toISOString(),
    ...data,
  });
  showForm.value = false;
};

const deleteDemand = (id: number) => {
  demands.value = demands.value.filter((d) => d.id !== id);
};

const editDemand = (demand: Demand) => {
  console.log('Editar demanda:', demand);
};

const getClientName = (clientId: number) => {
  return clients.value.find((c) => c.id === clientId)?.name || '—';
};
</script>

<style scoped>
.rounded-borders {
  border-radius: 8px;
}
</style>
