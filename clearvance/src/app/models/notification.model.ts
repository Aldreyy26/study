export enum NotificationType {
  CLEARANCE_APPROVED = 'CLEARANCE_APPROVED',
  CLEARANCE_REJECTED = 'CLEARANCE_REJECTED',
  CLEARANCE_PENDING = 'CLEARANCE_PENDING',
  CLEARANCE_SUBMITTED = 'CLEARANCE_SUBMITTED',
  CLEARANCE_COMPLETED = 'CLEARANCE_COMPLETED',
  SYSTEM_ALERT = 'SYSTEM_ALERT'
}

export interface Notification {
  id: string;
  userId: string;
  type: NotificationType;
  title: string;
  message: string;
  clearanceId?: string;
  clearanceType?: string;
  isRead: boolean;
  createdAt: Date;
  readAt?: Date;
  metadata?: Record<string, any>;
}

export interface NotificationPreferences {
  userId: string;
  emailNotifications: boolean;
  pushNotifications: boolean;
  smsNotifications: boolean;
  notifyOnApproval: boolean;
  notifyOnRejection: boolean;
  notifyOnSubmission: boolean;
}
