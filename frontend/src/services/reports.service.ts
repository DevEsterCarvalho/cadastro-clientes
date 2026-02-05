import api from './api';
import type { Demand } from '../types/Demand';

export const getMonthlyReport = (clientId: number, month: string) => {
  return api.get<Demand[]>(`/reports/client/${clientId}`, {
    params: { month },
  });
};
