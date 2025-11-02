export enum UserRole {
  STUDENT = 'student',
  ELITES_ORG = 'elites_org',
  WEEK_ADVISER = 'week_adviser',
  STUDENT_COUNCIL = 'student_council',
  PROGRAM_COORDINATOR = 'program_coordinator',
  COLLEGE_DEAN = 'college_dean'
}

export interface User {
  id: number;
  email: string;
  firstName: string;
  lastName: string;
  role: UserRole;
  studentId?: string;
  department?: string;
  program?: string;
  yearLevel?: number;
  createdAt?: Date;
  updatedAt?: Date;
}

export interface AuthResponse {
  success: boolean;
  message: string;
  token?: string;
  user?: User;
}

export interface LoginCredentials {
  email: string;
  password: string;
}

export interface RegisterData {
  email: string;
  password: string;
  confirmPassword: string;
  firstName: string;
  lastName: string;
  role: UserRole;
  studentId?: string;
  department?: string;
  program?: string;
  yearLevel?: number;
}
