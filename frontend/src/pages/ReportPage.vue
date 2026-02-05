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
          <q-btn
            label="Filtrar"
            color="primary"
            class="full-width"
            :loading="loading"
            @click="fetchReport"
          />
        </div>
      </div>
    </q-card>

    <!-- relatório -->
    <q-card v-for="demand in demands" :key="demand.id" flat bordered class="q-pa-md">
      <div class="row justify-between items-start">
        <div>
          <div class="text-h6">{{ demand.title }}</div>
          <div class="text-caption">Status: {{ demand.status }}</div>
          <div class="text-caption">Cobrado: {{ demand.charged ? 'Sim' : 'Não' }}</div>
          <div class="text-caption">Tempo estimado: {{ demand.estimated_time }}h</div>
          <div class="text-caption">Tempo gasto: {{ demand.spent_time }}h</div>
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

    <div v-if="demands && demands.length === 0" class="text-center text-grey q-mt-lg">
      Nenhuma demanda encontrada para o filtro selecionado.
    </div>
  </q-page>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Notify } from 'quasar';
import { getMonthlyReport } from '../services/reports.service';
import { getClients } from '../services/clients.service';
import type { Demand } from '../types/Demand';
import type { Client } from '../types/Client';

const clients = ref<Client[]>([]);
const demands = ref<Demand[]>([]);
const loading = ref(false);

const clientOptions = ref<{ label: string; value: number }[]>([]);

const selectedClientId = ref<number | null>(null);
const selectedMonth = ref('');

const fetchClients = async () => {
  const { data } = await getClients();
  clients.value = data;
  clientOptions.value = data.map((c: Client) => ({
    label: c.name,
    value: c.id,
  }));
};

const fetchReport = async () => {
  if (!selectedClientId.value || !selectedMonth.value) {
    Notify.create({
      type: 'warning',
      message: 'Selecione cliente e mês',
    });
    return;
  }

  try {
    loading.value = true;
    const month = selectedMonth.value.slice(0, 7);
    const { data } = await getMonthlyReport(selectedClientId.value, month);
    demands.value = data.map((d: Demand) => ({
      ...d,
      feedback: d.feedback || '',
    }));
  } catch {
    Notify.create({
      type: 'negative',
      message: 'Erro ao carregar relatório',
    });
  } finally {
    loading.value = false;
  }
};
onMounted(fetchClients);
</script>
