import { Injectable } from '@angular/core';
import { Observable, of, from } from 'rxjs';
import { delay, map, catchError } from 'rxjs/operators';
import { BlockchainTransaction, BlockchainLog, SmartContractCall } from '../models/blockchain.model';
import { EventService } from './event.service';

@Injectable({
  providedIn: 'root'
})
export class BlockchainService {
  private mockBlockchainEnabled = true;
  private transactionHistory: BlockchainLog[] = [];

  constructor(private eventService: EventService) {
    this.loadTransactionHistory();
  }

  private loadTransactionHistory(): void {
    const stored = localStorage.getItem('blockchain_logs');
    if (stored) {
      this.transactionHistory = JSON.parse(stored);
    }
  }

  private saveTransactionHistory(): void {
    localStorage.setItem('blockchain_logs', JSON.stringify(this.transactionHistory));
  }

  /**
   * Log a clearance event to the blockchain
   * In production, this would interact with a real smart contract
   */
  logClearanceEvent(
    eventType: 'clearance_submitted' | 'clearance_approved' | 'clearance_rejected' | 'clearance_reviewed',
    clearanceRequestId: number,
    performedBy: string,
    metadata: any,
    clearanceItemId?: number
  ): Observable<BlockchainLog> {
    console.log('[Blockchain] Logging event:', eventType, metadata);

    // Simulate blockchain transaction
    const txHash = this.generateTransactionHash();
    const blockNumber = this.generateBlockNumber();

    const log: BlockchainLog = {
      id: this.generateId(),
      eventType,
      clearanceRequestId,
      clearanceItemId,
      performedBy,
      timestamp: new Date(),
      txHash,
      blockNumber,
      verified: false,
      metadata
    };

    // Simulate network delay
    return of(log).pipe(
      delay(1500),
      map(log => {
        log.verified = true;
        this.transactionHistory.push(log);
        this.saveTransactionHistory();
        
        // Emit blockchain events
        this.eventService.emitBlockchainTransactionCreated(txHash, eventType);
        this.eventService.emitBlockchainTransactionConfirmed(txHash, blockNumber);
        
        return log;
      }),
      catchError(error => {
        console.error('[Blockchain] Transaction failed:', error);
        this.eventService.emitBlockchainTransactionFailed(txHash, error.message);
        throw error;
      })
    );
  }

  /**
   * Verify a blockchain transaction
   */
  verifyTransaction(txHash: string): Observable<boolean> {
    console.log('[Blockchain] Verifying transaction:', txHash);
    
    return of(true).pipe(
      delay(500),
      map(() => {
        const log = this.transactionHistory.find(l => l.txHash === txHash);
        return log ? log.verified : false;
      })
    );
  }

  /**
   * Get transaction history for a clearance request
   */
  getClearanceHistory(clearanceRequestId: number): Observable<BlockchainLog[]> {
    return of(
      this.transactionHistory.filter(log => log.clearanceRequestId === clearanceRequestId)
    );
  }

  /**
   * Get all blockchain logs
   */
  getAllLogs(): Observable<BlockchainLog[]> {
    return of(this.transactionHistory);
  }

  /**
   * Call a smart contract method (placeholder for future implementation)
   */
  callSmartContract(call: SmartContractCall): Observable<any> {
    console.log('[Blockchain] Smart contract call:', call);
    
    // Simulate smart contract interaction
    return of({
      success: true,
      txHash: this.generateTransactionHash(),
      result: 'Contract method executed successfully'
    }).pipe(delay(1000));
  }

  /**
   * Get blockchain statistics
   */
  getBlockchainStats(): Observable<any> {
    return of({
      totalTransactions: this.transactionHistory.length,
      verifiedTransactions: this.transactionHistory.filter(l => l.verified).length,
      pendingTransactions: this.transactionHistory.filter(l => !l.verified).length,
      lastBlockNumber: this.transactionHistory.length > 0 
        ? Math.max(...this.transactionHistory.map(l => l.blockNumber || 0))
        : 0
    });
  }

  /**
   * Generate a mock transaction hash
   */
  private generateTransactionHash(): string {
    return '0x' + Array.from({ length: 64 }, () => 
      Math.floor(Math.random() * 16).toString(16)
    ).join('');
  }

  /**
   * Generate a mock block number
   */
  private generateBlockNumber(): number {
    return Math.floor(Math.random() * 1000000) + 1000000;
  }

  /**
   * Generate a unique ID
   */
  private generateId(): string {
    return `blockchain_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
  }

  /**
   * Clear all blockchain logs (for testing purposes)
   */
  clearLogs(): void {
    this.transactionHistory = [];
    localStorage.removeItem('blockchain_logs');
  }
}
