import type { DemandStatus } from './Demand';
import type { DemandPriority } from './Demand';

export interface DemandFormData {
  clienteId: number;
  titulo: string;
  prioridade: DemandPriority;
  setor: string;
  responsavel: string;
  quemDeveTestar: string;
  descricaoDetalhada: string;
  anexos: string;
  cobradaDoCliente: boolean;
  tempoEstimado: number;
  tempoGasto: number;
  status: DemandStatus;
  flagRetornou: boolean;
  feedback?: string;
}
