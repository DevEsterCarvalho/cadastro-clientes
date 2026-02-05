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
                <div class="text-subtitle2">{{ demand.title }}</div>
                <div class="text-caption text-grey">
                  Cliente: {{ getClientName(demand.client_id) }}
                </div>

                <div class="row items-center q-mt-sm">
                  <q-chip dense color="secondary" text-color="white">
                    {{ demand.priority }}
                  </q-chip>

                  <q-space />

                  <q-icon v-if="demand.charged" name="attach_money" color="green" />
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
import { ref, onMounted } from 'vue';
import type { Demand, DemandStatus } from '../types/Demand.ts';
import { getDemands, updateDemandStatus } from '../services/demands.service';
import { Notify } from 'quasar';
import { getClients } from '../services/clients.service';
import type { Client } from '../types/Client';

const statuses: DemandStatus[] = [
  'Backlog',
  'Autorização',
  'Fila',
  'Em desenvolvimento',
  'Teste',
  'Deploy',
  'Concluído',
];

const clients = ref<Client[]>([]);
const demands = ref<Demand[]>([]);
const loading = ref(false);

const fetchDemands = async () => {
  try {
    loading.value = true;
    const { data } = await getDemands();
    demands.value = data;
  } catch {
    Notify.create({
      type: 'negative',
      message: 'Erro ao carregar demandas',
    });
  } finally {
    loading.value = false;
  }
};

const demandsByStatus = (status: string) => demands.value.filter((d) => d.status === status);

const updateStatus = async (demand: Demand) => {
  try {
    await updateDemandStatus(demand.id, demand.status);
    Notify.create({
      type: 'positive',
      message: 'Status atualizado',
    });
  } catch {
    Notify.create({
      type: 'negative',
      message: 'Erro ao atualizar status',
    });
  }
};

const fetchClients = async () => {
  const response = await getClients();
  clients.value = response.data;
};

const getClientName = (clientId: number) => {
  return clients.value.find((c) => c.id === clientId)?.name || '—';
};

onMounted(async () => {
  await Promise.all([fetchDemands(), fetchClients()]);
});

onMounted(fetchDemands);
</script>

<style scoped>
.kanban-container {
  overflow-x: auto;
}

.kanban-column {
  min-width: 300px;
}
</style>
