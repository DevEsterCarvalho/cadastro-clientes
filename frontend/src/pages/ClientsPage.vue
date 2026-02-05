<template>
  <q-page padding class="bg-grey-1">
    <!-- cabeçalho -->
    <div class="row items-center justify-between q-mb-md">
      <h4 class="text-h5">Clientes</h4>
      <q-btn label="Novo Cliente" color="primary" @click="showForm = true" icon="add" />
    </div>

    <!-- modal/lista de Novo Cliente -->
    <q-dialog v-model="showForm">
      <q-card style="min-width: 400px">
        <q-card-section>
          <div class="text-h6">{{ isEditing ? 'Editar Cliente' : 'Novo Cliente' }}</div>
        </q-card-section>

        <q-card-section>
          <ClientForm :initialData="selectedClientData" @submit="handleSubmitClient" />
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cancelar" color="primary" v-close-popup @click="resetFormState" />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- lista de Clientes -->
    <q-list padding class="q-gutter-md">
      <q-card
        v-for="client in clients"
        :key="client.id"
        flat
        bordered
        class="q-pa-md shadow-1 rounded-borders"
      >
        <div class="row justify-between items-start">
          <!-- informações do cliente -->
          <div>
            <div class="text-h6">{{ client.name }}</div>
            <div class="text-caption">Email: {{ client.email }}</div>
            <div class="text-caption">WhatsApp: {{ client.whatsapp }}</div>
            <div class="text-caption" v-if="client.observacao">Obs: {{ client.observacao }}</div>

            <div class="row q-gutter-sm q-mt-sm">
              <q-toggle v-model="client.avisarPorEmail" label="Avisar por Email" dense />
              <q-toggle v-model="client.avisarPorWhatsapp" label="Avisar por WhatsApp" dense />
            </div>
          </div>

          <!-- botões de aaçoes (editar e excluir cliente) -->
          <div class="row q-gutter-sm">
            <q-btn flat round icon="edit" color="primary" @click="editClient(client)" />
            <q-btn flat round icon="delete" color="negative" @click="deleteClient(client.id)" />
          </div>
        </div>
      </q-card>
    </q-list>
    <!--<div>Teste de renderização</div>-->
  </q-page>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import ClientForm from '../components/clients/ClientForm.vue';
import type { ClientFormData } from '../types/client-form.ts';
import {
  getClients,
  createClient,
  updateClient,
  deleteClientById,
} from '../services/clients.service';
import type { ClientViewModel } from '../types/Client';
import { mapClientFromApi } from '../mappers/client.mapper';

const showForm = ref(false);
const isEditing = ref(false);
const selectedClientId = ref<number | null>(null);
const selectedClientData = ref<ClientFormData | null>(null);
const clients = ref<ClientViewModel[]>([]);

onMounted(async () => {
  try {
    const response = await getClients();
    clients.value = response.data.map(mapClientFromApi);
  } catch (error) {
    console.error('Erro ao carregar clientes', error);
  }
});

const handleSubmitClient = async (data: ClientFormData) => {
  const payload = {
    name: data.name,
    email: data.email,
    whatsapp: data.whatsapp,
    notify_by_email: data.avisarPorEmail,
    notify_by_whatsapp: data.avisarPorWhatsapp,
    observation: data.observacao,
  };

  try {
    if (isEditing.value && selectedClientId.value) {
      //vai atualizar
      const response = await updateClient(selectedClientId.value, payload);

      const index = clients.value.findIndex((c) => c.id === selectedClientId.value);

      if (index !== -1) {
        clients.value[index] = mapClientFromApi(response.data);
      }
    } else {
      const response = await createClient(payload);
      clients.value.push(mapClientFromApi(response.data));
    }
    resetFormState();
  } catch (error) {
    console.error('Erro ao salvar cliente', error);
  }
};

const resetFormState = () => {
  showForm.value = false;
  isEditing.value = false;
  selectedClientId.value = null;
  selectedClientData.value = null;
};

//editar cliente
const editClient = (client: ClientViewModel) => {
  isEditing.value = true;
  selectedClientId.value = client.id;

  selectedClientData.value = {
    name: client.name,
    email: client.email,
    whatsapp: client.whatsapp,
    avisarPorEmail: client.avisarPorEmail,
    avisarPorWhatsapp: client.avisarPorWhatsapp,
    observacao: client.observacao,
  };
  showForm.value = true;
};

//deletar cliente
const deleteClient = async (id: number) => {
  try {
    await deleteClientById(id);
    clients.value = clients.value.filter((c) => c.id !== id);
  } catch (error) {
    console.error('Erro ao deletar cliente', error);
  }
};
</script>

<style scoped>
.rounded-borders {
  border-radius: 8px;
}
</style>
