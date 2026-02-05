<template>
  <q-form @submit.prevent="handleSubmit" class="q-gutter-md">
    <!-- cliente -->
    <q-select
      v-model="form.clienteId"
      :options="clients"
      option-label="name"
      option-value="id"
      label="Cliente"
      outlined
      emit-value
      map-options
      :rules="[(val) => !!val || 'Cliente obrigatório']"
    />

    <!-- prioridade -->
    <q-input v-model="form.titulo" label="Título" outlined />
    <q-select
      v-model="form.prioridade"
      label="Prioridade"
      outlined
      :options="[
        { label: 'Alta', value: 'alta' },
        { label: 'Média', value: 'media' },
        { label: 'Baixa', value: 'baixa' },
      ]"
    />
    <q-input v-model="form.setor" label="Setor" outlined />

    <!-- pessoas -->
    <q-input v-model="form.responsavel" label="Responsável" outlined />
    <q-input v-model="form.quemDeveTestar" label="Quem deve testar" outlined />

    <!-- detalhes -->
    <q-input
      v-model="form.descricaoDetalhada"
      label="Descrição detalhada"
      type="textarea"
      outlined
    />
    <q-input v-model="form.anexos" label="Anexos / Links" outlined />

    <!-- controle -->
    <div class="row q-gutter-md">
      <q-input
        v-model.number="form.tempoEstimado"
        type="number"
        label="Tempo estimado (h)"
        outlined
      />
      <q-input v-model.number="form.tempoGasto" type="number" label="Tempo gasto (h)" outlined />
    </div>

    <div class="row q-gutter-md">
      <q-toggle v-model="form.cobradaDoCliente" label="Cobrada do cliente" />
      <q-toggle v-model="form.flagRetornou" label="Retornou" />
    </div>

    <!-- status -->
    <q-select v-model="form.status" label="Status" outlined :options="statusOptions" />

    <!--ação de salvar -->
    <div class="row justify-end">
      <q-btn label="Salvar" type="submit" color="primary" />
    </div>
  </q-form>
</template>

<script setup lang="ts">
import { reactive, watch } from 'vue';
import type { DemandFormData } from '../../types/demand-form';

interface Client {
  id: number;
  name: string;
}

const props = defineProps<{
  clients: Client[];
  initialData?: DemandFormData | null;
}>();

const emit = defineEmits<{
  (e: 'submit', data: DemandFormData): void;
}>();

const statusOptions = [
  'Backlog',
  'Autorização',
  'Fila',
  'Em desenvolvimento',
  'Teste',
  'Deploy',
  'Concluído',
];

const form = reactive<DemandFormData>({
  clienteId: 0,
  titulo: '',
  prioridade: 'media',
  setor: '',
  responsavel: '',
  quemDeveTestar: '',
  descricaoDetalhada: '',
  anexos: '',
  cobradaDoCliente: false,
  tempoEstimado: 0,
  tempoGasto: 0,
  status: 'Backlog',
  flagRetornou: false,
});

watch(
  () => props.initialData,
  (data) => {
    if (data) {
      Object.assign(form, data);
    }
  },
  { immediate: true },
);

const handleSubmit = () => {
  emit('submit', { ...form });
};
</script>
