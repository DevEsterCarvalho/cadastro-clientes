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
          <div class="text-h6">{{ isEditing ? 'Editar Demanda' : 'Nova Demanda' }}</div>
        </q-card-section>

        <q-card-section>
          <DemandForm
            :clients="clients"
            :initialData="selectedDemandData"
            @submit="handleSubmitDemand"
          />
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
            <div class="text-h6">{{ demand.title }}</div>

            <div class="text-caption">Cliente: {{ getClientName(demand.client_id) }}</div>

            <div class="text-caption">
              Prioridade: {{ demand.priority }} | Setor: {{ demand.sector }}
            </div>

            <div class="text-caption">
              Status: <strong>{{ demand.status }}</strong>
            </div>

            <div class="text-caption q-mt-xs">
              Tempo: {{ demand.estimated_time }}h / {{ demand.spent_time }}h
            </div>

            <div class="row q-gutter-sm q-mt-sm">
              <q-badge v-if="demand.charged" color="positive"> Cobrada </q-badge>
              <q-badge v-if="demand.returned" color="warning"> Retornou </q-badge>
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
import { ref, onMounted } from 'vue';
import DemandForm from '../components/demands/DemandForm.vue';
import type { Demand } from '../types/Demand';
import type { DemandFormData } from '../types/demand-form';
import {
  createDemand,
  getDemands,
  updateDemand,
  deleteDemandById,
} from '../services/demands.service';
import { getClients } from '../services/clients.service';

interface Client {
  id: number;
  name: string;
}

const showForm = ref(false);
const isEditing = ref(false);
const selectedDemandId = ref<number | null>(null);
const selectedDemandData = ref<DemandFormData | null>(null);

const demands = ref<Demand[]>([]);
const clients = ref<Client[]>([]);

onMounted(async () => {
  const [demandsResponse, clientsResponse] = await Promise.all([getDemands(), getClients()]);
  demands.value = demandsResponse.data;
  clients.value = clientsResponse.data;
});

const handleSubmitDemand = async (data: DemandFormData) => {
  const payload = {
    client_id: data.clienteId,
    title: data.titulo,
    priority: data.prioridade,
    sector: data.setor,
    responsible: data.responsavel,
    tester: data.quemDeveTestar,
    detailed_description: data.descricaoDetalhada,
    estimated_time: data.tempoEstimado,
  };

  if (isEditing.value && selectedDemandId.value) {
    const response = await updateDemand(selectedDemandId.value, payload);

    const index = demands.value.findIndex((d) => d.id === selectedDemandId.value);
    if (index !== -1) {
      demands.value[index] = response.data;
    }
  } else {
    const response = await createDemand(payload);
    demands.value.push(response.data);
  }

  resetState();
};

const deleteDemand = async (id: number) => {
  await deleteDemandById(id);
  demands.value = demands.value.filter((d) => d.id !== id);
};

const editDemand = (demand: Demand) => {
  isEditing.value = true;
  selectedDemandId.value = demand.id;

  selectedDemandData.value = {
    clienteId: demand.client_id,
    titulo: demand.title,
    prioridade: demand.priority,
    setor: demand.sector,
    responsavel: demand.responsible,
    quemDeveTestar: demand.tester,
    descricaoDetalhada: demand.detailed_description,
    anexos: demand.attachments ?? '',
    cobradaDoCliente: demand.charged,
    tempoEstimado: demand.estimated_time,
    tempoGasto: demand.spent_time,
    status: demand.status,
    flagRetornou: demand.returned,
  };
  showForm.value = true;
};

const resetState = () => {
  showForm.value = false;
  isEditing.value = false;
  selectedDemandId.value = null;
  selectedDemandData.value = null;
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
