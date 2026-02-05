export interface ClientFormData {
  name: string;
  email: string;
  whatsapp: string;
  avisarPorEmail: boolean;
  avisarPorWhatsapp: boolean;
  observacao?: string | null;
}
