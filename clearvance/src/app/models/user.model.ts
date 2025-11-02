export enum UserRole {
  STUDENT = 'STUDENT',
  ELITES_ORG = 'ELITES_ORG',
  ADVISER = 'ADVISER',
  STUDENT_COUNCIL = 'STUDENT_COUNCIL',
  COORDINATOR = 'COORDINATOR',
  DEAN = 'DEAN'
}

export interface User {
  id: string;
  email: string;
  firstName: string;
  lastName: string;
  role: UserRole;
  studentId?: string;
  department?: string;
  yearLevel?: number;
  course?: string;
  createdAt: Date;
  updatedAt: Date;
}

export interface AuthResponse {
  user: User;
  token: string;
  refreshToken?: string;
}

export interface LoginCredentials {
  email: string;
  password: string;
}

export interface RegisterData {
  email: string;
  password: string;
  firstName: string;
  lastName: string;
  role: UserRole;
  studentId?: string;
  department?: string;
  yearLevel?: number;
  course?: string;
}
