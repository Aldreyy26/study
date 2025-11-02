export enum ClearanceStatus {
  PENDING = 'pending',
  APPROVED = 'approved',
  REJECTED = 'rejected',
  IN_REVIEW = 'in_review'
}

export enum ClearanceType {
  ELITES_ORG = 'elites_org',
  WEEK_ADVISER = 'week_adviser',
  STUDENT_COUNCIL = 'student_council',
  PROGRAM_COORDINATOR = 'program_coordinator',
  COLLEGE_DEAN = 'college_dean'
}

export interface ClearanceRequest {
  id: number;
  studentId: number;
  studentName: string;
  studentEmail: string;
  program: string;
  yearLevel: number;
  semester: string;
  academicYear: string;
  status: ClearanceStatus;
  clearanceItems: ClearanceItem[];
  submittedAt: Date;
  completedAt?: Date;
  blockchainHash?: string;
}

export interface ClearanceItem {
  id: number;
  clearanceRequestId: number;
  type: ClearanceType;
  status: ClearanceStatus;
  reviewedBy?: string;
  reviewedAt?: Date;
  remarks?: string;
  blockchainTxHash?: string;
}

export interface ClearanceEvent {
  id: number;
  clearanceRequestId: number;
  clearanceItemId: number;
  eventType: 'submitted' | 'approved' | 'rejected' | 'reviewed';
  performedBy: string;
  performedAt: Date;
  remarks?: string;
  blockchainTxHash?: string;
}

export interface ClearanceStats {
  total: number;
  pending: number;
  approved: number;
  rejected: number;
  inReview: number;
}
