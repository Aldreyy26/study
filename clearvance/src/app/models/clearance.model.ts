export enum ClearanceStatus {
  PENDING = 'PENDING',
  APPROVED = 'APPROVED',
  REJECTED = 'REJECTED',
  UNDER_REVIEW = 'UNDER_REVIEW'
}

export enum ClearanceType {
  ELITES_ORG = 'ELITES_ORG',
  ADVISER = 'ADVISER',
  STUDENT_COUNCIL = 'STUDENT_COUNCIL',
  COORDINATOR = 'COORDINATOR',
  DEAN = 'DEAN'
}

export interface ClearanceItem {
  id: string;
  type: ClearanceType;
  status: ClearanceStatus;
  reviewedBy?: string;
  reviewerName?: string;
  reviewedAt?: Date;
  comments?: string;
  documentUrl?: string;
  blockchainTxHash?: string;
}

export interface ClearanceRequest {
  id: string;
  studentId: string;
  studentName: string;
  studentEmail: string;
  course: string;
  yearLevel: number;
  semester: string;
  academicYear: string;
  overallStatus: ClearanceStatus;
  clearanceItems: ClearanceItem[];
  submittedAt: Date;
  completedAt?: Date;
  createdAt: Date;
  updatedAt: Date;
}

export interface ClearanceAction {
  clearanceId: string;
  clearanceItemId: string;
  action: 'APPROVE' | 'REJECT' | 'REQUEST_REVISION';
  comments?: string;
  reviewerId: string;
}
