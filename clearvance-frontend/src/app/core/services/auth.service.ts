import { Injectable } from '@angular/core';
import { BehaviorSubject, Observable, of } from 'rxjs';
import { map, tap, catchError } from 'rxjs/operators';
import { Router } from '@angular/router';
import { ApiService } from './api.service';
import { User, UserRole, LoginCredentials, RegisterData, AuthResponse } from '../models/user.model';

@Injectable({
  providedIn: 'root'
})
export class AuthService {
  private currentUserSubject: BehaviorSubject<User | null>;
  public currentUser$: Observable<User | null>;
  private isAuthenticatedSubject: BehaviorSubject<boolean>;
  public isAuthenticated$: Observable<boolean>;

  constructor(
    private apiService: ApiService,
    private router: Router
  ) {
    const storedUser = localStorage.getItem('current_user');
    this.currentUserSubject = new BehaviorSubject<User | null>(
      storedUser ? JSON.parse(storedUser) : null
    );
    this.currentUser$ = this.currentUserSubject.asObservable();
    
    this.isAuthenticatedSubject = new BehaviorSubject<boolean>(!!storedUser);
    this.isAuthenticated$ = this.isAuthenticatedSubject.asObservable();
  }

  public get currentUserValue(): User | null {
    return this.currentUserSubject.value;
  }

  public get isAuthenticated(): boolean {
    return this.isAuthenticatedSubject.value;
  }

  login(credentials: LoginCredentials): Observable<AuthResponse> {
    return this.apiService.post<AuthResponse>('auth/login', credentials).pipe(
      tap(response => {
        if (response.success && response.token && response.user) {
          this.setSession(response.token, response.user);
        }
      }),
      catchError(error => {
        console.error('Login error:', error);
        return of({ success: false, message: error.message });
      })
    );
  }

  register(data: RegisterData): Observable<AuthResponse> {
    return this.apiService.post<AuthResponse>('auth/register', data).pipe(
      tap(response => {
        if (response.success && response.token && response.user) {
          this.setSession(response.token, response.user);
        }
      }),
      catchError(error => {
        console.error('Registration error:', error);
        return of({ success: false, message: error.message });
      })
    );
  }

  logout(): void {
    localStorage.removeItem('auth_token');
    localStorage.removeItem('current_user');
    this.currentUserSubject.next(null);
    this.isAuthenticatedSubject.next(false);
    this.router.navigate(['/auth/login']);
  }

  private setSession(token: string, user: User): void {
    localStorage.setItem('auth_token', token);
    localStorage.setItem('current_user', JSON.stringify(user));
    this.currentUserSubject.next(user);
    this.isAuthenticatedSubject.next(true);
  }

  hasRole(role: UserRole): boolean {
    const user = this.currentUserValue;
    return user ? user.role === role : false;
  }

  hasAnyRole(roles: UserRole[]): boolean {
    const user = this.currentUserValue;
    return user ? roles.includes(user.role) : false;
  }

  getDashboardRoute(): string {
    const user = this.currentUserValue;
    if (!user) return '/auth/login';

    switch (user.role) {
      case UserRole.STUDENT:
        return '/student/dashboard';
      case UserRole.ELITES_ORG:
        return '/elites-org/dashboard';
      case UserRole.WEEK_ADVISER:
        return '/week-adviser/dashboard';
      case UserRole.STUDENT_COUNCIL:
        return '/student-council/dashboard';
      case UserRole.PROGRAM_COORDINATOR:
        return '/program-coordinator/dashboard';
      case UserRole.COLLEGE_DEAN:
        return '/college-dean/dashboard';
      default:
        return '/auth/login';
    }
  }

  refreshToken(): Observable<AuthResponse> {
    return this.apiService.post<AuthResponse>('auth/refresh', {}).pipe(
      tap(response => {
        if (response.success && response.token) {
          localStorage.setItem('auth_token', response.token);
        }
      })
    );
  }
}
