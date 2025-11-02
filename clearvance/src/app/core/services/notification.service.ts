import { Injectable } from '@angular/core';
import { BehaviorSubject, Observable, Subject } from 'rxjs';
import { Notification, NotificationType } from '../../models/notification.model';
import { EventBusService } from './event-bus.service';
import { EventType } from '../../models/event.model';

@Injectable({
  providedIn: 'root'
})
export class NotificationService {
  private notifications$ = new BehaviorSubject<Notification[]>([]);
  private unreadCount$ = new BehaviorSubject<number>(0);
  private newNotification$ = new Subject<Notification>();

  constructor(private eventBus: EventBusService) {
    this.setupEventListeners();
  }

  /**
   * Setup event listeners for clearance events
   */
  private setupEventListeners(): void {
    // Listen to clearance approved events
    this.eventBus.onEvent(EventType.CLEARANCE_APPROVED).subscribe(event => {
      this.createNotification({
        type: NotificationType.CLEARANCE_APPROVED,
        title: 'Clearance Approved',
        message: `Your ${event.data.clearanceType} clearance has been approved!`,
        clearanceId: event.data.clearanceId,
        clearanceType: event.data.clearanceType
      });
    });

    // Listen to clearance rejected events
    this.eventBus.onEvent(EventType.CLEARANCE_REJECTED).subscribe(event => {
      this.createNotification({
        type: NotificationType.CLEARANCE_REJECTED,
        title: 'Clearance Rejected',
        message: `Your ${event.data.clearanceType} clearance has been rejected. ${event.data.comments || ''}`,
        clearanceId: event.data.clearanceId,
        clearanceType: event.data.clearanceType
      });
    });

    // Listen to clearance submitted events
    this.eventBus.onEvent(EventType.CLEARANCE_SUBMITTED).subscribe(event => {
      this.createNotification({
        type: NotificationType.CLEARANCE_SUBMITTED,
        title: 'Clearance Submitted',
        message: 'Your clearance request has been submitted for review.',
        clearanceId: event.data.clearanceId
      });
    });

    // Listen to clearance completed events
    this.eventBus.onEvent(EventType.CLEARANCE_COMPLETED).subscribe(event => {
      this.createNotification({
        type: NotificationType.CLEARANCE_COMPLETED,
        title: 'Clearance Complete',
        message: 'Congratulations! Your clearance process is complete.',
        clearanceId: event.data.clearanceId
      });
    });
  }

  /**
   * Create a new notification
   */
  private createNotification(data: {
    type: NotificationType;
    title: string;
    message: string;
    clearanceId?: string;
    clearanceType?: string;
    userId?: string;
  }): void {
    const notification: Notification = {
      id: this.generateId(),
      userId: data.userId || 'current-user', // Should be replaced with actual user ID
      type: data.type,
      title: data.title,
      message: data.message,
      clearanceId: data.clearanceId,
      clearanceType: data.clearanceType,
      isRead: false,
      createdAt: new Date()
    };

    const currentNotifications = this.notifications$.value;
    this.notifications$.next([notification, ...currentNotifications]);
    this.updateUnreadCount();

    // Emit new notification
    this.newNotification$.next(notification);

    // Emit event
    this.eventBus.emit(EventType.NOTIFICATION_SENT, notification);

    console.log('🔔 New notification:', notification);

    // Show browser notification if permission granted
    this.showBrowserNotification(notification);
  }

  /**
   * Get all notifications
   */
  getNotifications(): Observable<Notification[]> {
    return this.notifications$.asObservable();
  }

  /**
   * Get unread count
   */
  getUnreadCount(): Observable<number> {
    return this.unreadCount$.asObservable();
  }

  /**
   * Get new notification stream
   */
  onNewNotification(): Observable<Notification> {
    return this.newNotification$.asObservable();
  }

  /**
   * Mark notification as read
   */
  markAsRead(notificationId: string): void {
    const notifications = this.notifications$.value;
    const notification = notifications.find(n => n.id === notificationId);

    if (notification && !notification.isRead) {
      notification.isRead = true;
      notification.readAt = new Date();
      this.notifications$.next([...notifications]);
      this.updateUnreadCount();

      this.eventBus.emit(EventType.NOTIFICATION_READ, notification);
    }
  }

  /**
   * Mark all as read
   */
  markAllAsRead(): void {
    const notifications = this.notifications$.value.map(n => ({
      ...n,
      isRead: true,
      readAt: n.readAt || new Date()
    }));

    this.notifications$.next(notifications);
    this.updateUnreadCount();
  }

  /**
   * Delete notification
   */
  deleteNotification(notificationId: string): void {
    const notifications = this.notifications$.value.filter(n => n.id !== notificationId);
    this.notifications$.next(notifications);
    this.updateUnreadCount();
  }

  /**
   * Clear all notifications
   */
  clearAll(): void {
    this.notifications$.next([]);
    this.updateUnreadCount();
  }

  /**
   * Manually add notification (for testing or system alerts)
   */
  addNotification(
    type: NotificationType,
    title: string,
    message: string,
    metadata?: any
  ): void {
    this.createNotification({
      type,
      title,
      message,
      ...metadata
    });
  }

  /**
   * Update unread count
   */
  private updateUnreadCount(): void {
    const unreadCount = this.notifications$.value.filter(n => !n.isRead).length;
    this.unreadCount$.next(unreadCount);
  }

  /**
   * Show browser notification
   */
  private showBrowserNotification(notification: Notification): void {
    if ('Notification' in window && Notification.permission === 'granted') {
      new Notification(notification.title, {
        body: notification.message,
        icon: '/favicon.ico',
        tag: notification.id
      });
    }
  }

  /**
   * Request notification permission
   */
  async requestPermission(): Promise<NotificationPermission> {
    if ('Notification' in window) {
      return await Notification.requestPermission();
    }
    return 'denied';
  }

  /**
   * Generate unique ID
   */
  private generateId(): string {
    return `notif-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;
  }
}
