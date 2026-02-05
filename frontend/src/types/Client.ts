export interface Client {
  id: number;
  name: string;
  email: string;
  notify_by_email: boolean;
  whatsapp: string | null;
  notify_by_whatsapp: boolean;
  observation: string | null;
  created_at: string;
  updated_at: string;
}
export interface ClientViewModel {
  id: number;
  name: string;
  email: string;
  whatsapp: string;
  avisarPorEmail: boolean;
  avisarPorWhatsapp: boolean;
  observacao: string;
}
export const mapClientFromApi = (client: Client): ClientViewModel => ({
  id: client.id,
  name: client.name,
  email: client.email,
  whatsapp: client.whatsapp ?? '',
  avisarPorEmail: client.notify_by_email,
  avisarPorWhatsapp: client.notify_by_whatsapp,
  observacao: client.observation ?? '',
});
