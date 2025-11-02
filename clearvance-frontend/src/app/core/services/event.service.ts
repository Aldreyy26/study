import { Injectable } from '@angular/core';
import { Subject, Observable } from 'rxjs';
import { filter, map } from 'rxjs/operators';

export interface AppEvent {
  type: string;
  payload: any;
  timestamp: Date;
}

@Injectable({
  providedIn: 'root'
})
export class EventService {
  private eventSubject = new Subject<AppEvent>();
  public events$ = this.eventSubject.asObservable();

  constructor() {}

  emit(type: string, payload?: any): void {
    const event: AppEvent = {
      type,
      payload,
      timestamp: new Date()
    };
    this.eventSubject.next(event);
    console.log(`[Event Emitted] ${type}`, payload);
  }

  on(eventType: string): Observable<any> {
    return this.events$.pipe(
      filter(event => event.type === eventType),
      map(event => event.payload)
    );
  }

  onMultiple(eventTypes: string[]): Observable<AppEvent> {
    return this.events$.pipe(
      filter(event => eventTypes.includes(event.type))
    );
  }

  // Clearance-specific events
  emitClearanceSubmitted(clearanceId: number, studentId: number): void {
    this.emit('clearance:submitted', { clearanceId, studentId });
  }

  emitClearanceApproved(clearanceId: number, clearanceItemId: number, approvedBy: string): void {
    this.emit('clearance:approved', { clearanceId, clearanceItemId, approvedBy });
  }

  emitClearanceRejected(clearanceId: number, clearanceItemId: number, rejectedBy: string, reason: string): void {
    this.emit('clearance:rejected', { clearanceId, clearanceItemId, rejectedBy, reason });
  }

  emitClearanceReviewed(clearanceId: number, clearanceItemId: number, reviewedBy: string): void {
    this.emit('clearance:reviewed', { clearanceId, clearanceItemId, reviewedBy });
  }

  emitClearanceCompleted(clearanceId: number, studentId: number): void {
    this.emit('clearance:completed', { clearanceId, studentId });
  }

  // User events
  emitUserLoggedIn(userId: number, role: string): void {
    this.emit('user:logged_in', { userId, role });
  }

  emitUserLoggedOut(userId: number): void {
    this.emit('user:logged_out', { userId });
  }

  // Notification events
  emitNotificationReceived(notificationId: string, type: string): void {
    this.emit('notification:received', { notificationId, type });
  }

  // Blockchain events
  emitBlockchainTransactionCreated(txHash: string, eventType: string): void {
    this.emit('blockchain:transaction_created', { txHash, eventType });
  }

  emitBlockchainTransactionConfirmed(txHash: string, blockNumber: number): void {
    this.emit('blockchain:transaction_confirmed', { txHash, blockNumber });
  }

  emitBlockchainTransactionFailed(txHash: string, error: string): void {
    this.emit('blockchain:transaction_failed', { txHash, error });
  }
}
