import type { Demand } from './Demand';

export interface MonthlyClientReport {
  client_id: number;
  month: string;
  demands: Demand[];
  total_estimated_time: number;
  total_spent_time: number;
}
