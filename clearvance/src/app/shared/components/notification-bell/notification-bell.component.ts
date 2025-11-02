import { Component, OnInit, OnDestroy } from '@angular/core';
import { CommonModule } from '@angular/common';
import { Router } from '@angular/router';
import { Subject, takeUntil } from 'rxjs';
import { NotificationService } from '../../../core/services/notification.service';
import { Notification, NotificationType } from '../../../models/notification.model';

@Component({
  selector: 'app-notification-bell',
  standalone: true,
  imports: [CommonModule],
  templateUrl: './notification-bell.component.html',
  styleUrls: ['./notification-bell.component.scss']
})
export class NotificationBellComponent implements OnInit, OnDestroy {
  notifications: Notification[] = [];
  unreadCount = 0;
  showDropdown = false;
  private destroy$ = new Subject<void>();

  constructor(
    private notificationService: NotificationService,
    private router: Router
  ) {}

  ngOnInit(): void {
    // Subscribe to notifications
    this.notificationService
      .getNotifications()
      .pipe(takeUntil(this.destroy$))
      .subscribe(notifications => {
        this.notifications = notifications.slice(0, 5); // Show only latest 5
      });

    // Subscribe to unread count
    this.notificationService
      .getUnreadCount()
      .pipe(takeUntil(this.destroy$))
      .subscribe(count => {
        this.unreadCount = count;
      });

    // Subscribe to new notifications
    this.notificationService
      .onNewNotification()
      .pipe(takeUntil(this.destroy$))
      .subscribe(notification => {
        this.playNotificationSound();
        this.showBriefAlert(notification);
      });

    // Request notification permission
    this.notificationService.requestPermission();
  }

  ngOnDestroy(): void {
    this.destroy$.next();
    this.destroy$.complete();
  }

  toggleDropdown(): void {
    this.showDropdown = !this.showDropdown;
  }

  markAsRead(notification: Notification): void {
    this.notificationService.markAsRead(notification.id);

    if (notification.clearanceId) {
      this.router.navigate(['/student/clearance', notification.clearanceId]);
      this.showDropdown = false;
    }
  }

  markAllAsRead(): void {
    this.notificationService.markAllAsRead();
  }

  deleteNotification(notification: Notification, event: Event): void {
    event.stopPropagation();
    this.notificationService.deleteNotification(notification.id);
  }

  getNotificationIcon(type: NotificationType): string {
    switch (type) {
      case NotificationType.CLEARANCE_APPROVED:
        return '✅';
      case NotificationType.CLEARANCE_REJECTED:
        return '❌';
      case NotificationType.CLEARANCE_PENDING:
        return '⏳';
      case NotificationType.CLEARANCE_SUBMITTED:
        return '📤';
      case NotificationType.CLEARANCE_COMPLETED:
        return '🎉';
      case NotificationType.SYSTEM_ALERT:
        return '⚠️';
      default:
        return '🔔';
    }
  }

  getNotificationClass(type: NotificationType): string {
    switch (type) {
      case NotificationType.CLEARANCE_APPROVED:
        return 'notification-success';
      case NotificationType.CLEARANCE_REJECTED:
        return 'notification-danger';
      case NotificationType.CLEARANCE_PENDING:
        return 'notification-warning';
      case NotificationType.CLEARANCE_COMPLETED:
        return 'notification-success';
      case NotificationType.SYSTEM_ALERT:
        return 'notification-warning';
      default:
        return 'notification-info';
    }
  }

  getTimeAgo(date: Date): string {
    const seconds = Math.floor((new Date().getTime() - new Date(date).getTime()) / 1000);

    if (seconds < 60) return 'Just now';
    if (seconds < 3600) return `${Math.floor(seconds / 60)}m ago`;
    if (seconds < 86400) return `${Math.floor(seconds / 3600)}h ago`;
    return `${Math.floor(seconds / 86400)}d ago`;
  }

  private playNotificationSound(): void {
    try {
      const audio = new Audio('assets/sounds/notification.mp3');
      audio.volume = 0.3;
      audio.play().catch(() => {
        // Ignore if sound fails to play
      });
    } catch (error) {
      // Ignore sound errors
    }
  }

  private showBriefAlert(notification: Notification): void {
    // Could implement a toast notification here
    console.log('New notification:', notification);
  }
}
