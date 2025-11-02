export enum EventType {
  // Clearance Events
  CLEARANCE_SUBMITTED = 'CLEARANCE_SUBMITTED',
  CLEARANCE_APPROVED = 'CLEARANCE_APPROVED',
  CLEARANCE_REJECTED = 'CLEARANCE_REJECTED',
  CLEARANCE_UPDATED = 'CLEARANCE_UPDATED',
  CLEARANCE_COMPLETED = 'CLEARANCE_COMPLETED',

  // User Events
  USER_LOGGED_IN = 'USER_LOGGED_IN',
  USER_LOGGED_OUT = 'USER_LOGGED_OUT',
  USER_REGISTERED = 'USER_REGISTERED',

  // Notification Events
  NOTIFICATION_SENT = 'NOTIFICATION_SENT',
  NOTIFICATION_READ = 'NOTIFICATION_READ',

  // Blockchain Events
  BLOCKCHAIN_TRANSACTION_CREATED = 'BLOCKCHAIN_TRANSACTION_CREATED',
  BLOCKCHAIN_TRANSACTION_CONFIRMED = 'BLOCKCHAIN_TRANSACTION_CONFIRMED',

  // System Events
  SYSTEM_ERROR = 'SYSTEM_ERROR',
  SYSTEM_WARNING = 'SYSTEM_WARNING'
}

export interface AppEvent<T = any> {
  type: EventType;
  timestamp: Date;
  data: T;
  userId?: string;
  metadata?: Record<string, any>;
}

export interface ClearanceEventData {
  clearanceId: string;
  studentId: string;
  clearanceType?: string;
  status?: string;
  reviewerId?: string;
  comments?: string;
}
