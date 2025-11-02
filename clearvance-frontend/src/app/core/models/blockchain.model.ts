export interface BlockchainTransaction {
  txHash: string;
  blockNumber: number;
  timestamp: Date;
  from: string;
  to: string;
  data: any;
  gasUsed?: number;
  status: 'pending' | 'confirmed' | 'failed';
}

export interface BlockchainLog {
  id: string;
  eventType: 'clearance_submitted' | 'clearance_approved' | 'clearance_rejected' | 'clearance_reviewed';
  clearanceRequestId: number;
  clearanceItemId?: number;
  performedBy: string;
  timestamp: Date;
  txHash: string;
  blockNumber?: number;
  verified: boolean;
  metadata: any;
}

export interface SmartContractCall {
  contractAddress: string;
  method: string;
  params: any[];
  gasLimit?: number;
}
