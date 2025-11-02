import { Injectable } from '@angular/core';
import { Router } from '@angular/router';
import { BehaviorSubject, Observable, of, delay, throwError } from 'rxjs';
import { map, catchError, tap } from 'rxjs/operators';
import {
  User,
  UserRole,
  AuthResponse,
  LoginCredentials,
  RegisterData
} from '../../models/user.model';
import { ApiService } from './api.service';
import { EventBusService } from './event-bus.service';
import { EventType } from '../../models/event.model';

@Injectable({
  providedIn: 'root'
})
export class AuthService {
  private currentUserSubject = new BehaviorSubject<User | null>(null);
  public currentUser$ = this.currentUserSubject.asObservable();

  private isAuthenticatedSubject = new BehaviorSubject<boolean>(false);
  public isAuthenticated$ = this.isAuthenticatedSubject.asObservable();

  constructor(
    private apiService: ApiService,
    private router: Router,
    private eventBus: EventBusService
  ) {
    this.loadUserFromStorage();
  }

  /**
   * Load user from localStorage on app initialization
   */
  private loadUserFromStorage(): void {
    const userJson = localStorage.getItem('current_user');
    const token = localStorage.getItem('auth_token');

    if (userJson && token) {
      try {
        const user: User = JSON.parse(userJson);
        this.currentUserSubject.next(user);
        this.isAuthenticatedSubject.next(true);
      } catch (error) {
        console.error('Error parsing stored user:', error);
        this.logout();
      }
    }
  }

  /**
   * Login with credentials
   * TODO: Replace mock implementation with actual API call
   */
  login(credentials: LoginCredentials): Observable<AuthResponse> {
    // Mock implementation - replace with actual API call
    // return this.apiService.post<AuthResponse>('/auth/login', credentials);

    console.log('🔐 Login attempt:', credentials.email);

    // Mock user data for demo
    return of({
      user: this.createMockUser(credentials.email),
      token: 'mock-jwt-token-' + Date.now(),
      refreshToken: 'mock-refresh-token-' + Date.now()
    }).pipe(
      delay(1000),
      tap(response => {
        this.setSession(response);
        this.eventBus.emit(EventType.USER_LOGGED_IN, response.user);
      }),
      catchError(error => {
        console.error('Login error:', error);
        return throwError(() => new Error('Login failed'));
      })
    );
  }

  /**
   * Register new user
   * TODO: Replace mock implementation with actual API call
   */
  register(data: RegisterData): Observable<AuthResponse> {
    // Mock implementation - replace with actual API call
    // return this.apiService.post<AuthResponse>('/auth/register', data);

    console.log('📝 Register attempt:', data.email);

    return of({
      user: {
        id: this.generateId(),
        email: data.email,
        firstName: data.firstName,
        lastName: data.lastName,
        role: data.role,
        studentId: data.studentId,
        department: data.department,
        yearLevel: data.yearLevel,
        course: data.course,
        createdAt: new Date(),
        updatedAt: new Date()
      },
      token: 'mock-jwt-token-' + Date.now(),
      refreshToken: 'mock-refresh-token-' + Date.now()
    }).pipe(
      delay(1000),
      tap(response => {
        this.setSession(response);
        this.eventBus.emit(EventType.USER_REGISTERED, response.user);
      }),
      catchError(error => {
        console.error('Registration error:', error);
        return throwError(() => new Error('Registration failed'));
      })
    );
  }

  /**
   * Logout current user
   */
  logout(): void {
    const user = this.currentUserSubject.value;

    localStorage.removeItem('auth_token');
    localStorage.removeItem('refresh_token');
    localStorage.removeItem('current_user');

    this.currentUserSubject.next(null);
    this.isAuthenticatedSubject.next(false);

    if (user) {
      this.eventBus.emit(EventType.USER_LOGGED_OUT, user);
    }

    this.router.navigate(['/auth/login']);
  }

  /**
   * Get current user
   */
  getCurrentUser(): User | null {
    return this.currentUserSubject.value;
  }

  /**
   * Check if user is authenticated
   */
  isAuthenticated(): boolean {
    return this.isAuthenticatedSubject.value;
  }

  /**
   * Check if user has specific role
   */
  hasRole(role: UserRole): boolean {
    const user = this.currentUserSubject.value;
    return user?.role === role;
  }

  /**
   * Check if user has any of the specified roles
   */
  hasAnyRole(roles: UserRole[]): boolean {
    const user = this.currentUserSubject.value;
    return user ? roles.includes(user.role) : false;
  }

  /**
   * Refresh authentication token
   * TODO: Implement actual token refresh logic
   */
  refreshToken(): Observable<AuthResponse> {
    const refreshToken = localStorage.getItem('refresh_token');

    if (!refreshToken) {
      return throwError(() => new Error('No refresh token available'));
    }

    // TODO: Implement actual API call
    // return this.apiService.post<AuthResponse>('/auth/refresh', { refreshToken });

    return of({
      user: this.currentUserSubject.value!,
      token: 'new-mock-jwt-token-' + Date.now(),
      refreshToken: 'new-mock-refresh-token-' + Date.now()
    }).pipe(
      delay(500),
      tap(response => this.setSession(response))
    );
  }

  /**
   * Set authentication session
   */
  private setSession(authResponse: AuthResponse): void {
    localStorage.setItem('auth_token', authResponse.token);
    if (authResponse.refreshToken) {
      localStorage.setItem('refresh_token', authResponse.refreshToken);
    }
    localStorage.setItem('current_user', JSON.stringify(authResponse.user));

    this.currentUserSubject.next(authResponse.user);
    this.isAuthenticatedSubject.next(true);
  }

  /**
   * Create mock user for demo purposes
   */
  private createMockUser(email: string): User {
    let role: UserRole = UserRole.STUDENT;

    if (email.includes('elites')) role = UserRole.ELITES_ORG;
    else if (email.includes('adviser')) role = UserRole.ADVISER;
    else if (email.includes('council')) role = UserRole.STUDENT_COUNCIL;
    else if (email.includes('coordinator')) role = UserRole.COORDINATOR;
    else if (email.includes('dean')) role = UserRole.DEAN;

    return {
      id: this.generateId(),
      email,
      firstName: 'Demo',
      lastName: 'User',
      role,
      studentId: role === UserRole.STUDENT ? '2024-00001' : undefined,
      department: 'College of Computer Studies',
      yearLevel: role === UserRole.STUDENT ? 4 : undefined,
      course: role === UserRole.STUDENT ? 'BS Computer Science' : undefined,
      createdAt: new Date(),
      updatedAt: new Date()
    };
  }

  /**
   * Generate unique ID
   */
  private generateId(): string {
    return `user-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;
  }
}
