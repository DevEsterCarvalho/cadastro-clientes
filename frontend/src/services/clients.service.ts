import api from './api';

import type { Client } from '../types/Client';

export const getClients = () => {
  return api.get<Client[]>('/clients');
};

export const createClient = (data: Pick<Client, 'name' | 'email'>) => {
  return api.post<Client>('/clients', data);
};

export const updateClient = (id: number, data: Partial<Pick<Client, 'name' | 'email'>>) => {
  return api.put<Client>(`/clients/${id}`, data);
};

export const deleteClientById = (id: number) => api.delete(`/clients/${id}`);
