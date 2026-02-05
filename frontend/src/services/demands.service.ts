import api from './api';

import type { Demand, DemandStatus } from '../types/Demand';

export const getDemands = () => {
  return api.get<Demand[]>('/demands');
};

export const createDemand = (
  data: Omit<
    Demand,
    | 'id'
    | 'attachments'
    | 'charged'
    | 'spent_time'
    | 'status'
    | 'returned'
    | 'created_at'
    | 'updated_at'
  >,
) => {
  return api.post<Demand>('/demands', data);
};

export const updateDemand = (id: number, data: Partial<Demand>) => {
  return api.patch<Demand>(`/demands/${id}`, data);
};

export const updateDemandStatus = (id: number, status: DemandStatus) => {
  return api.patch<Demand>(`/demands/${id}/status`, { status });
};

export const deleteDemandById = (id: number) => {
  return api.delete<void>(`/demands/${id}`);
};
