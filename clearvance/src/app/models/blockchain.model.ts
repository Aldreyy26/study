export interface BlockchainTransaction {
  id: string;
  transactionHash: string;
  blockNumber?: number;
  clearanceId: string;
  eventType: 'CLEARANCE_CREATED' | 'CLEARANCE_APPROVED' | 'CLEARANCE_REJECTED' | 'CLEARANCE_UPDATED';
  timestamp: Date;
  data: Record<string, any>;
  status: 'PENDING' | 'CONFIRMED' | 'FAILED';
}

export interface BlockchainLog {
  clearanceId: string;
  studentId: string;
  action: string;
  performedBy: string;
  timestamp: Date;
  previousStatus?: string;
  newStatus: string;
  comments?: string;
  ipAddress?: string;
  metadata?: Record<string, any>;
}

export interface SmartContractCall {
  contractAddress: string;
  method: string;
  params: any[];
  gasLimit?: number;
  value?: string;
}
