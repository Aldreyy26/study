import { Injectable } from '@angular/core';
import { Observable, of, delay, map } from 'rxjs';
import {
  ClearanceRequest,
  ClearanceItem,
  ClearanceStatus,
  ClearanceType,
  ClearanceAction
} from '../../models/clearance.model';
import { ApiService } from './api.service';
import { EventBusService } from './event-bus.service';
import { BlockchainService } from './blockchain.service';
import { EventType } from '../../models/event.model';
import { AuthService } from './auth.service';

@Injectable({
  providedIn: 'root'
})
export class ClearanceService {
  private mockClearanceRequests: ClearanceRequest[] = [];

  constructor(
    private apiService: ApiService,
    private eventBus: EventBusService,
    private blockchainService: BlockchainService,
    private authService: AuthService
  ) {
    this.initializeMockData();
  }

  /**
   * Initialize mock data for demo
   */
  private initializeMockData(): void {
    // Create a sample clearance request for demo
    const mockRequest: ClearanceRequest = {
      id: 'CLR-2024-001',
      studentId: '2024-00001',
      studentName: 'John Doe',
      studentEmail: 'student@example.com',
      course: 'BS Computer Science',
      yearLevel: 4,
      semester: '2nd Semester',
      academicYear: '2023-2024',
      overallStatus: ClearanceStatus.PENDING,
      clearanceItems: [
        {
          id: 'item-1',
          type: ClearanceType.ELITES_ORG,
          status: ClearanceStatus.PENDING
        },
        {
          id: 'item-2',
          type: ClearanceType.ADVISER,
          status: ClearanceStatus.PENDING
        },
        {
          id: 'item-3',
          type: ClearanceType.STUDENT_COUNCIL,
          status: ClearanceStatus.PENDING
        },
        {
          id: 'item-4',
          type: ClearanceType.COORDINATOR,
          status: ClearanceStatus.PENDING
        },
        {
          id: 'item-5',
          type: ClearanceType.DEAN,
          status: ClearanceStatus.PENDING
        }
      ],
      submittedAt: new Date(),
      createdAt: new Date(),
      updatedAt: new Date()
    };

    this.mockClearanceRequests.push(mockRequest);
  }

  /**
   * Get clearance request by ID
   * TODO: Replace with actual API call
   */
  getClearanceById(id: string): Observable<ClearanceRequest | undefined> {
    // return this.apiService.get<ClearanceRequest>(`/clearance/${id}`);
    const clearance = this.mockClearanceRequests.find(c => c.id === id);
    return of(clearance).pipe(delay(500));
  }

  /**
   * Get all clearance requests for current user
   * TODO: Replace with actual API call
   */
  getMyClearances(): Observable<ClearanceRequest[]> {
    // return this.apiService.get<ClearanceRequest[]>('/clearance/my');
    return of(this.mockClearanceRequests).pipe(delay(500));
  }

  /**
   * Get clearance requests pending review (for reviewers)
   * TODO: Replace with actual API call
   */
  getPendingClearances(clearanceType: ClearanceType): Observable<ClearanceRequest[]> {
    // return this.apiService.get<ClearanceRequest[]>(`/clearance/pending/${clearanceType}`);
    const pending = this.mockClearanceRequests.filter(request =>
      request.clearanceItems.some(
        item => item.type === clearanceType && item.status === ClearanceStatus.PENDING
      )
    );
    return of(pending).pipe(delay(500));
  }

  /**
   * Submit new clearance request
   */
  submitClearance(data: Partial<ClearanceRequest>): Observable<ClearanceRequest> {
    console.log('📤 Submitting clearance:', data);

    const newClearance: ClearanceRequest = {
      id: this.generateClearanceId(),
      studentId: data.studentId || '',
      studentName: data.studentName || '',
      studentEmail: data.studentEmail || '',
      course: data.course || '',
      yearLevel: data.yearLevel || 0,
      semester: data.semester || '',
      academicYear: data.academicYear || '',
      overallStatus: ClearanceStatus.PENDING,
      clearanceItems: this.createClearanceItems(),
      submittedAt: new Date(),
      createdAt: new Date(),
      updatedAt: new Date()
    };

    this.mockClearanceRequests.push(newClearance);

    // Log to blockchain
    this.blockchainService.logClearanceEvent({
      clearanceId: newClearance.id,
      studentId: newClearance.studentId,
      action: 'CREATE',
      performedBy: newClearance.studentId,
      newStatus: ClearanceStatus.PENDING
    }).subscribe();

    // Emit event
    this.eventBus.emit(EventType.CLEARANCE_SUBMITTED, {
      clearanceId: newClearance.id,
      studentId: newClearance.studentId
    });

    return of(newClearance).pipe(delay(1000));
  }

  /**
   * Take action on clearance item (Approve/Reject)
   */
  takeClearanceAction(action: ClearanceAction): Observable<ClearanceRequest> {
    console.log('⚡ Taking clearance action:', action);

    const clearance = this.mockClearanceRequests.find(c => c.id === action.clearanceId);

    if (!clearance) {
      throw new Error('Clearance not found');
    }

    const item = clearance.clearanceItems.find(i => i.id === action.clearanceItemId);

    if (!item) {
      throw new Error('Clearance item not found');
    }

    const currentUser = this.authService.getCurrentUser();

    // Update item status
    item.status = action.action === 'APPROVE' ? ClearanceStatus.APPROVED : ClearanceStatus.REJECTED;
    item.reviewedBy = action.reviewerId;
    item.reviewerName = currentUser ? `${currentUser.firstName} ${currentUser.lastName}` : 'Unknown';
    item.reviewedAt = new Date();
    item.comments = action.comments;

    // Update overall status
    this.updateOverallStatus(clearance);

    clearance.updatedAt = new Date();

    // Log to blockchain
    this.blockchainService.logClearanceEvent({
      clearanceId: clearance.id,
      studentId: clearance.studentId,
      action: action.action,
      performedBy: action.reviewerId,
      previousStatus: ClearanceStatus.PENDING,
      newStatus: item.status,
      comments: action.comments
    }).subscribe(tx => {
      item.blockchainTxHash = tx.transactionHash;
    });

    // Emit appropriate event
    const eventType = action.action === 'APPROVE'
      ? EventType.CLEARANCE_APPROVED
      : EventType.CLEARANCE_REJECTED;

    this.eventBus.emit(eventType, {
      clearanceId: clearance.id,
      studentId: clearance.studentId,
      clearanceType: item.type,
      status: item.status,
      reviewerId: action.reviewerId,
      comments: action.comments
    });

    // Check if all items are processed
    if (clearance.overallStatus === ClearanceStatus.APPROVED) {
      clearance.completedAt = new Date();
      this.eventBus.emit(EventType.CLEARANCE_COMPLETED, {
        clearanceId: clearance.id,
        studentId: clearance.studentId
      });
    }

    return of(clearance).pipe(delay(1000));
  }

  /**
   * Get clearance statistics
   */
  getClearanceStats(): Observable<any> {
    const stats = {
      total: this.mockClearanceRequests.length,
      pending: this.mockClearanceRequests.filter(c => c.overallStatus === ClearanceStatus.PENDING).length,
      approved: this.mockClearanceRequests.filter(c => c.overallStatus === ClearanceStatus.APPROVED).length,
      rejected: this.mockClearanceRequests.filter(c => c.overallStatus === ClearanceStatus.REJECTED).length
    };

    return of(stats).pipe(delay(300));
  }

  /**
   * Update overall clearance status based on items
   */
  private updateOverallStatus(clearance: ClearanceRequest): void {
    const items = clearance.clearanceItems;

    if (items.every(item => item.status === ClearanceStatus.APPROVED)) {
      clearance.overallStatus = ClearanceStatus.APPROVED;
    } else if (items.some(item => item.status === ClearanceStatus.REJECTED)) {
      clearance.overallStatus = ClearanceStatus.REJECTED;
    } else if (items.some(item => item.status === ClearanceStatus.UNDER_REVIEW)) {
      clearance.overallStatus = ClearanceStatus.UNDER_REVIEW;
    } else {
      clearance.overallStatus = ClearanceStatus.PENDING;
    }

    this.eventBus.emit(EventType.CLEARANCE_UPDATED, {
      clearanceId: clearance.id,
      studentId: clearance.studentId,
      status: clearance.overallStatus
    });
  }

  /**
   * Create default clearance items
   */
  private createClearanceItems(): ClearanceItem[] {
    return [
      {
        id: this.generateId(),
        type: ClearanceType.ELITES_ORG,
        status: ClearanceStatus.PENDING
      },
      {
        id: this.generateId(),
        type: ClearanceType.ADVISER,
        status: ClearanceStatus.PENDING
      },
      {
        id: this.generateId(),
        type: ClearanceType.STUDENT_COUNCIL,
        status: ClearanceStatus.PENDING
      },
      {
        id: this.generateId(),
        type: ClearanceType.COORDINATOR,
        status: ClearanceStatus.PENDING
      },
      {
        id: this.generateId(),
        type: ClearanceType.DEAN,
        status: ClearanceStatus.PENDING
      }
    ];
  }

  /**
   * Generate clearance ID
   */
  private generateClearanceId(): string {
    const year = new Date().getFullYear();
    const number = String(this.mockClearanceRequests.length + 1).padStart(3, '0');
    return `CLR-${year}-${number}`;
  }

  /**
   * Generate unique ID
   */
  private generateId(): string {
    return `${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;
  }
}
