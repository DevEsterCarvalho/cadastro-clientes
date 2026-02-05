export type DemandStatus =
  | 'Backlog'
  | 'Autorização'
  | 'Fila'
  | 'Em desenvolvimento'
  | 'Teste'
  | 'Deploy'
  | 'Concluído';

export interface Demand {
  id: number;
  client_id: number;
  title: string;
  priority: string;
  sector: string;
  responsible: string;
  tester: string;
  detailed_description: string;
  attachments: string | null;
  charged: boolean;
  estimated_time: number;
  spent_time: number;
  status: DemandStatus;
  returned: boolean;
  created_at: string;
  updated_at: string;
}
