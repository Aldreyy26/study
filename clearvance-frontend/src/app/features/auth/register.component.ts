import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { Router, RouterModule } from '@angular/router';
import { AuthService } from '../../core/services/auth.service';
import { NotificationService } from '../../core/services/notification.service';
import { RegisterData, UserRole } from '../../core/models/user.model';

@Component({
  selector: 'app-register',
  standalone: true,
  imports: [CommonModule, FormsModule, RouterModule],
  template: `
    <div class="auth-container">
      <div class="auth-card">
        <div class="auth-header">
          <h1>Clearvance</h1>
          <p>Create Your Account</p>
        </div>
        
        <form (ngSubmit)="onSubmit()" class="auth-form">
          <h2>Register</h2>
          
          <div class="form-row">
            <div class="form-group">
              <label for="firstName">First Name</label>
              <input
                type="text"
                id="firstName"
                name="firstName"
                [(ngModel)]="registerData.firstName"
                placeholder="First name"
                required
              />
            </div>

            <div class="form-group">
              <label for="lastName">Last Name</label>
              <input
                type="text"
                id="lastName"
                name="lastName"
                [(ngModel)]="registerData.lastName"
                placeholder="Last name"
                required
              />
            </div>
          </div>

          <div class="form-group">
            <label for="email">Email Address</label>
            <input
              type="email"
              id="email"
              name="email"
              [(ngModel)]="registerData.email"
              placeholder="Enter your email"
              required
            />
          </div>

          <div class="form-group">
            <label for="role">Role</label>
            <select
              id="role"
              name="role"
              [(ngModel)]="registerData.role"
              (change)="onRoleChange()"
              required
            >
              <option value="">Select your role</option>
              <option [value]="UserRole.STUDENT">Student</option>
              <option [value]="UserRole.ELITES_ORG">Elites Organization</option>
              <option [value]="UserRole.WEEK_ADVISER">CCS Week Adviser</option>
              <option [value]="UserRole.STUDENT_COUNCIL">Student Council</option>
              <option [value]="UserRole.PROGRAM_COORDINATOR">Program Coordinator</option>
              <option [value]="UserRole.COLLEGE_DEAN">College Dean</option>
            </select>
          </div>

          <div *ngIf="registerData.role === UserRole.STUDENT" class="student-fields">
            <div class="form-group">
              <label for="studentId">Student ID</label>
              <input
                type="text"
                id="studentId"
                name="studentId"
                [(ngModel)]="registerData.studentId"
                placeholder="Enter student ID"
              />
            </div>

            <div class="form-group">
              <label for="program">Program</label>
              <input
                type="text"
                id="program"
                name="program"
                [(ngModel)]="registerData.program"
                placeholder="e.g., BS Computer Science"
              />
            </div>

            <div class="form-group">
              <label for="yearLevel">Year Level</label>
              <select
                id="yearLevel"
                name="yearLevel"
                [(ngModel)]="registerData.yearLevel"
              >
                <option value="">Select year level</option>
                <option [value]="1">1st Year</option>
                <option [value]="2">2nd Year</option>
                <option [value]="3">3rd Year</option>
                <option [value]="4">4th Year</option>
              </select>
            </div>
          </div>

          <div *ngIf="registerData.role && registerData.role !== UserRole.STUDENT" class="form-group">
            <label for="department">Department</label>
            <input
              type="text"
              id="department"
              name="department"
              [(ngModel)]="registerData.department"
              placeholder="Enter department"
            />
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="password">Password</label>
              <input
                type="password"
                id="password"
                name="password"
                [(ngModel)]="registerData.password"
                placeholder="Create password"
                required
              />
            </div>

            <div class="form-group">
              <label for="confirmPassword">Confirm Password</label>
              <input
                type="password"
                id="confirmPassword"
                name="confirmPassword"
                [(ngModel)]="registerData.confirmPassword"
                placeholder="Confirm password"
                required
              />
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary" [disabled]="isLoading">
              {{ isLoading ? 'Creating Account...' : 'Register' }}
            </button>
          </div>

          <div class="form-footer">
            <p>Already have an account? <a routerLink="/auth/login">Login here</a></p>
          </div>
        </form>
      </div>
    </div>
  `,
  styles: [`
    .auth-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 20px;
    }

    .auth-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 600px;
      overflow: hidden;
      margin: 20px 0;
    }

    .auth-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 30px;
      text-align: center;
    }

    .auth-header h1 {
      margin: 0 0 10px 0;
      font-size: 32px;
      font-weight: 700;
    }

    .auth-header p {
      margin: 0;
      opacity: 0.9;
      font-size: 14px;
    }

    .auth-form {
      padding: 30px;
      max-height: 70vh;
      overflow-y: auto;
    }

    .auth-form h2 {
      margin: 0 0 25px 0;
      font-size: 24px;
      color: #333;
      text-align: center;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      color: #555;
      font-weight: 500;
      font-size: 14px;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 10px 12px;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      font-size: 14px;
      transition: border-color 0.3s;
      box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group select:focus {
      outline: none;
      border-color: #667eea;
    }

    .student-fields {
      background: #f8f9fa;
      padding: 20px;
      border-radius: 8px;
      margin: 15px 0;
    }

    .form-actions {
      margin-top: 25px;
    }

    .btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
    }

    .btn-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }

    .btn-primary:hover:not(:disabled) {
      transform: translateY(-2px);
      box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    }

    .btn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    .form-footer {
      margin-top: 20px;
      text-align: center;
      font-size: 14px;
      color: #666;
    }

    .form-footer a {
      color: #667eea;
      text-decoration: none;
      font-weight: 600;
    }

    .form-footer a:hover {
      text-decoration: underline;
    }

    @media (max-width: 600px) {
      .form-row {
        grid-template-columns: 1fr;
      }
    }
  `]
})
export class RegisterComponent {
  UserRole = UserRole;
  
  registerData: RegisterData = {
    email: '',
    password: '',
    confirmPassword: '',
    firstName: '',
    lastName: '',
    role: '' as UserRole
  };
  
  isLoading = false;

  constructor(
    private authService: AuthService,
    private router: Router,
    private notificationService: NotificationService
  ) {}

  onRoleChange(): void {
    if (this.registerData.role !== UserRole.STUDENT) {
      delete this.registerData.studentId;
      delete this.registerData.program;
      delete this.registerData.yearLevel;
    } else {
      delete this.registerData.department;
    }
  }

  onSubmit(): void {
    if (!this.validateForm()) {
      return;
    }

    this.isLoading = true;
    this.authService.register(this.registerData).subscribe({
      next: (response) => {
        this.isLoading = false;
        if (response.success) {
          this.notificationService.success('Registration Successful', 'Your account has been created!');
          const dashboardRoute = this.authService.getDashboardRoute();
          this.router.navigate([dashboardRoute]);
        } else {
          this.notificationService.error('Registration Failed', response.message);
        }
      },
      error: (error) => {
        this.isLoading = false;
        this.notificationService.error('Registration Error', error.message || 'An error occurred');
      }
    });
  }

  private validateForm(): boolean {
    if (!this.registerData.firstName || !this.registerData.lastName) {
      this.notificationService.warning('Validation Error', 'Please enter your full name');
      return false;
    }

    if (!this.registerData.email) {
      this.notificationService.warning('Validation Error', 'Please enter your email');
      return false;
    }

    if (!this.registerData.role) {
      this.notificationService.warning('Validation Error', 'Please select your role');
      return false;
    }

    if (!this.registerData.password || !this.registerData.confirmPassword) {
      this.notificationService.warning('Validation Error', 'Please enter and confirm your password');
      return false;
    }

    if (this.registerData.password !== this.registerData.confirmPassword) {
      this.notificationService.warning('Validation Error', 'Passwords do not match');
      return false;
    }

    if (this.registerData.password.length < 6) {
      this.notificationService.warning('Validation Error', 'Password must be at least 6 characters');
      return false;
    }

    return true;
  }
}
