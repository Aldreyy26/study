import { Component, OnInit, OnDestroy } from '@angular/core';
import { CommonModule } from '@angular/common';
import { Router } from '@angular/router';
import { Subject, takeUntil } from 'rxjs';
import { ClearanceService } from '../../../core/services/clearance.service';
import { AuthService } from '../../../core/services/auth.service';
import { ClearanceRequest, ClearanceStatus, ClearanceType } from '../../../models/clearance.model';
import { NavbarComponent } from '../../../shared/components/navbar/navbar.component';

@Component({
  selector: 'app-dashboard',
  standalone: true,
  imports: [CommonModule, NavbarComponent],
  templateUrl: './dashboard.component.html',
  styleUrls: ['./dashboard.component.scss']
})
export class DashboardComponent implements OnInit, OnDestroy {
  clearances: ClearanceRequest[] = [];
  isLoading = true;
  studentName = '';
  private destroy$ = new Subject<void>();

  constructor(
    private clearanceService: ClearanceService,
    private authService: AuthService,
    private router: Router
  ) {}

  ngOnInit(): void {
    const user = this.authService.getCurrentUser();
    this.studentName = user ? `${user.firstName} ${user.lastName}` : 'Student';

    this.loadClearances();
  }

  ngOnDestroy(): void {
    this.destroy$.next();
    this.destroy$.complete();
  }

  loadClearances(): void {
    this.clearanceService
      .getMyClearances()
      .pipe(takeUntil(this.destroy$))
      .subscribe({
        next: (clearances) => {
          this.clearances = clearances;
          this.isLoading = false;
        },
        error: (error) => {
          console.error('Error loading clearances:', error);
          this.isLoading = false;
        }
      });
  }

  getStatusClass(status: ClearanceStatus): string {
    const classes: Record<ClearanceStatus, string> = {
      [ClearanceStatus.PENDING]: 'status-pending',
      [ClearanceStatus.APPROVED]: 'status-approved',
      [ClearanceStatus.REJECTED]: 'status-rejected',
      [ClearanceStatus.UNDER_REVIEW]: 'status-review'
    };
    return classes[status];
  }

  getStatusIcon(status: ClearanceStatus): string {
    const icons: Record<ClearanceStatus, string> = {
      [ClearanceStatus.PENDING]: '⏳',
      [ClearanceStatus.APPROVED]: '✅',
      [ClearanceStatus.REJECTED]: '❌',
      [ClearanceStatus.UNDER_REVIEW]: '👁️'
    };
    return icons[status];
  }

  getProgress(clearance: ClearanceRequest): number {
    const total = clearance.clearanceItems.length;
    const approved = clearance.clearanceItems.filter(
      (item) => item.status === ClearanceStatus.APPROVED
    ).length;
    return Math.round((approved / total) * 100);
  }

  getTypeDisplayName(type: ClearanceType): string {
    const names: Record<ClearanceType, string> = {
      [ClearanceType.ELITES_ORG]: 'Elites Organization',
      [ClearanceType.ADVISER]: 'CCS Week Adviser',
      [ClearanceType.STUDENT_COUNCIL]: 'Student Council',
      [ClearanceType.COORDINATOR]: 'Program Coordinator',
      [ClearanceType.DEAN]: 'College Dean'
    };
    return names[type];
  }

  viewDetails(clearanceId: string): void {
    this.router.navigate(['/student/clearance', clearanceId]);
  }

  submitNewClearance(): void {
    // Navigate to submit clearance page (to be implemented)
    alert('Submit clearance feature coming soon!');
  }
}
