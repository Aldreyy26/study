import { Injectable } from '@angular/core';
import { Observable, of } from 'rxjs';
import { map, tap, switchMap } from 'rxjs/operators';
import { ApiService } from './api.service';
import { EventService } from './event.service';
import { BlockchainService } from './blockchain.service';
import { NotificationService } from './notification.service';
import { ClearanceRequest, ClearanceItem, ClearanceStatus, ClearanceType, ClearanceStats } from '../models/clearance.model';

@Injectable({
  providedIn: 'root'
})
export class ClearanceService {
  constructor(
    private apiService: ApiService,
    private eventService: EventService,
    private blockchainService: BlockchainService,
    private notificationService: NotificationService
  ) {
    this.setupEventListeners();
  }

  private setupEventListeners(): void {
    // Listen to clearance events and trigger blockchain logging
    this.eventService.on('clearance:submitted').subscribe(data => {
      this.logToBlockchain('clearance_submitted', data.clearanceId, 'system', data);
    });

    this.eventService.on('clearance:approved').subscribe(data => {
      this.logToBlockchain('clearance_approved', data.clearanceId, data.approvedBy, data);
      this.notificationService.success(
        'Clearance Approved',
        'Your clearance request has been approved!'
      );
    });

    this.eventService.on('clearance:rejected').subscribe(data => {
      this.logToBlockchain('clearance_rejected', data.clearanceId, data.rejectedBy, data);
      this.notificationService.error(
        'Clearance Rejected',
        `Your clearance request was rejected. Reason: ${data.reason}`
      );
    });
  }

  private logToBlockchain(eventType: any, clearanceId: number, performedBy: string, metadata: any): void {
    this.blockchainService.logClearanceEvent(
      eventType,
      clearanceId,
      performedBy,
      metadata
    ).subscribe({
      next: (log) => console.log('[Clearance] Blockchain log created:', log),
      error: (err) => console.error('[Clearance] Blockchain logging failed:', err)
    });
  }

  submitClearanceRequest(request: Partial<ClearanceRequest>): Observable<ClearanceRequest> {
    return this.apiService.post<ClearanceRequest>('clearance/submit', request).pipe(
      tap(response => {
        this.eventService.emitClearanceSubmitted(response.id, response.studentId);
      })
    );
  }

  getClearanceRequests(filters?: any): Observable<ClearanceRequest[]> {
    return this.apiService.get<ClearanceRequest[]>('clearance/requests', filters);
  }

  getClearanceRequestById(id: number): Observable<ClearanceRequest> {
    return this.apiService.get<ClearanceRequest>(`clearance/requests/${id}`);
  }

  updateClearanceItem(
    clearanceItemId: number,
    status: ClearanceStatus,
    remarks?: string,
    reviewedBy?: string
  ): Observable<ClearanceItem> {
    return this.apiService.put<ClearanceItem>(`clearance/items/${clearanceItemId}`, {
      status,
      remarks,
      reviewedBy
    }).pipe(
      tap(item => {
        if (status === ClearanceStatus.APPROVED) {
          this.eventService.emitClearanceApproved(item.clearanceRequestId, item.id, reviewedBy || 'Unknown');
        } else if (status === ClearanceStatus.REJECTED) {
          this.eventService.emitClearanceRejected(item.clearanceRequestId, item.id, reviewedBy || 'Unknown', remarks || '');
        }
      })
    );
  }

  approveClearanceItem(clearanceItemId: number, reviewedBy: string, remarks?: string): Observable<ClearanceItem> {
    return this.updateClearanceItem(clearanceItemId, ClearanceStatus.APPROVED, remarks, reviewedBy);
  }

  rejectClearanceItem(clearanceItemId: number, reviewedBy: string, remarks: string): Observable<ClearanceItem> {
    return this.updateClearanceItem(clearanceItemId, ClearanceStatus.REJECTED, remarks, reviewedBy);
  }

  getClearanceStats(type?: ClearanceType): Observable<ClearanceStats> {
    return this.apiService.get<ClearanceStats>('clearance/stats', { type });
  }

  getStudentClearanceStatus(studentId: number): Observable<ClearanceRequest> {
    return this.apiService.get<ClearanceRequest>(`clearance/student/${studentId}`);
  }

  getClearanceHistory(clearanceRequestId: number): Observable<any[]> {
    return this.blockchainService.getClearanceHistory(clearanceRequestId);
  }
}
