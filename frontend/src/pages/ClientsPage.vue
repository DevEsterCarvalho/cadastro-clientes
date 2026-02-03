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
          <div class="text-h6">Novo Cliente</div>
        </q-card-section>

        <q-card-section>
          <ClientForm @submit="handleCreateClient" />
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cancelar" color="primary" v-close-popup />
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
import { ref } from 'vue';
import ClientForm from '../components/clients/ClientForm.vue';
import type { ClientFormData } from '../components/clients/ClientForm.vue';

interface Client extends ClientFormData {
  id: number;
}

const showForm = ref(false);
//mock de clientes para teste de layout
const clients = ref<Client[]>([
  {
    id: 1,
    name: 'Maria Silva',
    email: 'maria@email.com',
    whatsapp: '2222222222',
    avisarPorEmail: true,
    avisarPorWhatsapp: false,
    observacao: 'Cliente antiga',
  },
  {
    id: 2,
    name: 'João Santos',
    email: 'joao@email.com',
    whatsapp: '1111111111',
    avisarPorEmail: false,
    avisarPorWhatsapp: true,
    observacao: '',
  },
]);

//criando novo cliente TO DO: guardar esse cliente no banco
const handleCreateClient = (data: ClientFormData) => {
  clients.value.push({ id: Date.now(), ...data });
  showForm.value = false;
};

//editar cliente (teste de layout, TO DO: funcionalidade de deletar)
const editClient = (client: Client) => {
  console.log('Editar cliente:', client);
};

//deletar cliente (teste de layout, TO DO: funcionalidade de deletar)
const deleteClient = (id: number) => {
  clients.value = clients.value.filter((c) => c.id !== id);
};
</script>

<style scoped>
.rounded-borders {
  border-radius: 8px;
}
</style>
