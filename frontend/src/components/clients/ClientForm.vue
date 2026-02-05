<template>
  <q-form @submit.prevent="handleSubmit" class="q-gutter-md">
    <q-input
      v-model="form.name"
      label="Nome"
      outlined
      :rules="[(val) => !!val || 'Nome é obrigatório']"
    />

    <q-input
      v-model="form.email"
      label="Email"
      type="email"
      outlined
      :rules="[(val) => !!val || 'Email é obrigatório']"
    />

    <q-input v-model="form.whatsapp" label="WhatsApp" outlined />

    <q-toggle v-model="form.avisarPorWhatsapp" label="Avisar por WhatsApp" />

    <q-toggle v-model="form.avisarPorEmail" label="Avisar por Email" />

    <q-input v-model="form.observacao" label="Observação" type="textarea" outlined />

    <div class="row justify-end">
      <q-btn label="Salvar" type="submit" color="primary" />
    </div>
  </q-form>
</template>

<script setup lang="ts">
import { reactive, watch } from 'vue';
import type { ClientFormData } from '../../types/client-form.ts';

const props = defineProps<{
  initialData?: ClientFormData | null;
}>();

const emit = defineEmits<{ (e: 'submit', data: ClientFormData): void }>();

const form = reactive<ClientFormData>({
  name: '',
  email: '',
  whatsapp: '',
  avisarPorEmail: false,
  avisarPorWhatsapp: false,
  observacao: '',
});

watch(
  () => props.initialData,
  (newData) => {
    if (newData) {
      Object.assign(form, newData);
    }
  },
  { immediate: true },
);
const handleSubmit = () => {
  emit('submit', { ...form });
};
</script>
