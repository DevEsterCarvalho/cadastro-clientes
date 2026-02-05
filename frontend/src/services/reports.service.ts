import api from './api';

import type { MonthlyClientReport } from '../types/Report';

export const getMonthlyReportByClient = (clientId: number, month: string) => {
  return api.get<MonthlyClientReport>(`/reports/client/${clientId}`, {
    params: { month },
  });
};
