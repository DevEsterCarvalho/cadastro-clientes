<template>
  <q-page padding class="bg-grey-1 q-gutter-md">
    <!-- filtros -->
    <q-card flat bordered class="q-pa-md">
      <div class="row q-col-gutter-md items-end">
        <div class="col-12 col-md-4">
          <q-select
            v-model="selectedClientId"
            :options="clientOptions"
            label="Cliente"
            outlined
            emit-value
            map-options
          />
        </div>

        <div class="col-12 col-md-3">
          <q-input v-model="selectedMonth" type="date" label="Mês" outlined />
        </div>

        <div class="col-12 col-md-2">
          <q-btn label="Filtrar" color="primary" class="full-width" />
        </div>
      </div>
    </q-card>

    <!-- relatório -->
    <q-card v-for="demand in filteredDemands" :key="demand.id" flat bordered class="q-pa-md">
      <div class="row justify-between items-start">
        <div>
          <div class="text-h6">{{ demand.titulo }}</div>
          <div class="text-caption">Status: {{ demand.status }}</div>
          <div class="text-caption">Cobrado: {{ demand.cobrada ? 'Sim' : 'Não' }}</div>
          <div class="text-caption">Tempo estimado: {{ demand.tempoEstimado }}h</div>
          <div class="text-caption">Tempo gasto: {{ demand.tempoGasto }}h</div>
        </div>
      </div>

      <q-input
        v-model="demand.feedback"
        label="Feedback"
        type="textarea"
        outlined
        class="q-mt-md"
      />
    </q-card>

    <div v-if="filteredDemands.length === 0" class="text-center text-grey q-mt-lg">
      Nenhuma demanda encontrada para o filtro selecionado.
    </div>
  </q-page>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';

interface Client {
  id: number;
  name: string;
}

interface Demand {
  id: number;
  clientId: number;
  titulo: string;
  status: string;
  cobrada: boolean;
  tempoEstimado: number;
  tempoGasto: number;
  mes: string;
  feedback: string;
}

// mock de clientes (depois vem do backend)
const clients: Client[] = [
  { id: 1, name: 'Empresa A' },
  { id: 2, name: 'Empresa B' },
];

const clientOptions = clients.map((c) => ({
  label: c.name,
  value: c.id,
}));

// mock de demandas (depois vem do backend)
const demands = ref<Demand[]>([
  {
    id: 1,
    clientId: 1,
    titulo: 'Ajuste no relatório',
    status: 'Concluído',
    cobrada: true,
    tempoEstimado: 5,
    tempoGasto: 6,
    mes: '2026-02',
    feedback: '',
  },
  {
    id: 2,
    clientId: 1,
    titulo: 'Bug no cadastro',
    status: 'Em desenvolvimento',
    cobrada: false,
    tempoEstimado: 3,
    tempoGasto: 2,
    mes: '2026-02',
    feedback: '',
  },
]);

const selectedClientId = ref<number | null>(null);
const selectedMonth = ref('');

const filteredDemands = computed(() => {
  return demands.value.filter(
    (d) =>
      (!selectedClientId.value || d.clientId === selectedClientId.value) &&
      (!selectedMonth.value || d.mes === selectedMonth.value.slice(0, 7)),
  );
});
</script>
