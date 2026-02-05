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
