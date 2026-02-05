import type { ClientViewModel, Client } from '../types/Client';

export const mapClientFromApi = (client: Client): ClientViewModel => ({
  id: client.id,
  name: client.name,
  email: client.email,
  whatsapp: client.whatsapp ?? '',
  avisarPorEmail: client.notify_by_email,
  avisarPorWhatsapp: client.notify_by_whatsapp,
  observacao: client.observation ?? '',
});
