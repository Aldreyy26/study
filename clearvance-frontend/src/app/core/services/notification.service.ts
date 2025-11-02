import { Injectable } from '@angular/core';
import { BehaviorSubject, Observable, Subject } from 'rxjs';
import { Notification, NotificationType } from '../models/notification.model';

@Injectable({
  providedIn: 'root'
})
export class NotificationService {
  private notificationsSubject = new BehaviorSubject<Notification[]>([]);
  public notifications$ = this.notificationsSubject.asObservable();

  private toastSubject = new Subject<Notification>();
  public toast$ = this.toastSubject.asObservable();

  private unreadCountSubject = new BehaviorSubject<number>(0);
  public unreadCount$ = this.unreadCountSubject.asObservable();

  constructor() {
    this.loadNotifications();
  }

  private loadNotifications(): void {
    const stored = localStorage.getItem('notifications');
    if (stored) {
      const notifications = JSON.parse(stored);
      this.notificationsSubject.next(notifications);
      this.updateUnreadCount();
    }
  }

  private saveNotifications(): void {
    localStorage.setItem('notifications', JSON.stringify(this.notificationsSubject.value));
  }

  private updateUnreadCount(): void {
    const unread = this.notificationsSubject.value.filter(n => !n.read).length;
    this.unreadCountSubject.next(unread);
  }

  addNotification(
    type: NotificationType,
    title: string,
    message: string,
    actionUrl?: string,
    metadata?: any
  ): void {
    const notification: Notification = {
      id: this.generateId(),
      type,
      title,
      message,
      timestamp: new Date(),
      read: false,
      actionUrl,
      metadata
    };

    const notifications = [notification, ...this.notificationsSubject.value];
    this.notificationsSubject.next(notifications);
    this.saveNotifications();
    this.updateUnreadCount();
    
    // Also emit as toast for immediate display
    this.toastSubject.next(notification);
  }

  success(title: string, message: string, actionUrl?: string): void {
    this.addNotification(NotificationType.SUCCESS, title, message, actionUrl);
  }

  error(title: string, message: string, actionUrl?: string): void {
    this.addNotification(NotificationType.ERROR, title, message, actionUrl);
  }

  warning(title: string, message: string, actionUrl?: string): void {
    this.addNotification(NotificationType.WARNING, title, message, actionUrl);
  }

  info(title: string, message: string, actionUrl?: string): void {
    this.addNotification(NotificationType.INFO, title, message, actionUrl);
  }

  markAsRead(notificationId: string): void {
    const notifications = this.notificationsSubject.value.map(n =>
      n.id === notificationId ? { ...n, read: true } : n
    );
    this.notificationsSubject.next(notifications);
    this.saveNotifications();
    this.updateUnreadCount();
  }

  markAllAsRead(): void {
    const notifications = this.notificationsSubject.value.map(n => ({ ...n, read: true }));
    this.notificationsSubject.next(notifications);
    this.saveNotifications();
    this.updateUnreadCount();
  }

  deleteNotification(notificationId: string): void {
    const notifications = this.notificationsSubject.value.filter(n => n.id !== notificationId);
    this.notificationsSubject.next(notifications);
    this.saveNotifications();
    this.updateUnreadCount();
  }

  clearAll(): void {
    this.notificationsSubject.next([]);
    localStorage.removeItem('notifications');
    this.updateUnreadCount();
  }

  getNotifications(): Notification[] {
    return this.notificationsSubject.value;
  }

  getUnreadNotifications(): Notification[] {
    return this.notificationsSubject.value.filter(n => !n.read);
  }

  private generateId(): string {
    return `notif_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
  }

  // Real-time notification simulation (to be replaced with WebSocket/SSE)
  simulateRealTimeNotification(notification: Notification): void {
    const notifications = [notification, ...this.notificationsSubject.value];
    this.notificationsSubject.next(notifications);
    this.saveNotifications();
    this.updateUnreadCount();
    this.toastSubject.next(notification);
  }
}
