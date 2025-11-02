import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { Router, RouterModule } from '@angular/router';
import { FormBuilder, FormGroup, Validators, ReactiveFormsModule } from '@angular/forms';
import { AuthService } from '../../../core/services/auth.service';
import { UserRole } from '../../../models/user.model';

@Component({
  selector: 'app-register',
  standalone: true,
  imports: [CommonModule, RouterModule, ReactiveFormsModule],
  templateUrl: './register.component.html',
  styleUrls: ['./register.component.scss']
})
export class RegisterComponent {
  registerForm: FormGroup;
  isLoading = false;
  errorMessage = '';
  roles = [
    { value: UserRole.STUDENT, label: 'Student' },
    { value: UserRole.ELITES_ORG, label: 'Elites Organization' },
    { value: UserRole.ADVISER, label: 'CCS Week Adviser' },
    { value: UserRole.STUDENT_COUNCIL, label: 'Student Council' },
    { value: UserRole.COORDINATOR, label: 'Program Coordinator' },
    { value: UserRole.DEAN, label: 'College Dean' }
  ];

  constructor(
    private fb: FormBuilder,
    private authService: AuthService,
    private router: Router
  ) {
    this.registerForm = this.fb.group({
      firstName: ['', [Validators.required, Validators.minLength(2)]],
      lastName: ['', [Validators.required, Validators.minLength(2)]],
      email: ['', [Validators.required, Validators.email]],
      password: ['', [Validators.required, Validators.minLength(6)]],
      confirmPassword: ['', [Validators.required]],
      role: [UserRole.STUDENT, [Validators.required]],
      studentId: [''],
      course: [''],
      yearLevel: [''],
      department: ['']
    });

    // Watch role changes to show/hide student-specific fields
    this.registerForm.get('role')?.valueChanges.subscribe(role => {
      this.updateFieldValidators(role);
    });
  }

  private updateFieldValidators(role: UserRole): void {
    const studentIdControl = this.registerForm.get('studentId');
    const courseControl = this.registerForm.get('course');
    const yearLevelControl = this.registerForm.get('yearLevel');

    if (role === UserRole.STUDENT) {
      studentIdControl?.setValidators([Validators.required]);
      courseControl?.setValidators([Validators.required]);
      yearLevelControl?.setValidators([Validators.required]);
    } else {
      studentIdControl?.clearValidators();
      courseControl?.clearValidators();
      yearLevelControl?.clearValidators();
    }

    studentIdControl?.updateValueAndValidity();
    courseControl?.updateValueAndValidity();
    yearLevelControl?.updateValueAndValidity();
  }

  onSubmit(): void {
    if (this.registerForm.invalid) {
      this.registerForm.markAllAsTouched();
      return;
    }

    const { confirmPassword, ...registerData } = this.registerForm.value;

    // Check if passwords match
    if (registerData.password !== confirmPassword) {
      this.errorMessage = 'Passwords do not match';
      return;
    }

    this.isLoading = true;
    this.errorMessage = '';

    this.authService.register(registerData).subscribe({
      next: (response) => {
        console.log('✅ Registration successful');
        // Navigate based on user role
        this.navigateToDashboard(response.user.role);
      },
      error: (error) => {
        console.error('❌ Registration failed:', error);
        this.errorMessage = error.message || 'Registration failed. Please try again.';
        this.isLoading = false;
      },
      complete: () => {
        this.isLoading = false;
      }
    });
  }

  private navigateToDashboard(role: UserRole): void {
    const dashboardRoutes: Record<UserRole, string> = {
      [UserRole.STUDENT]: '/student/dashboard',
      [UserRole.ELITES_ORG]: '/elites-org/dashboard',
      [UserRole.ADVISER]: '/adviser/dashboard',
      [UserRole.STUDENT_COUNCIL]: '/student-council/dashboard',
      [UserRole.COORDINATOR]: '/coordinator/dashboard',
      [UserRole.DEAN]: '/dean/dashboard'
    };

    const route = dashboardRoutes[role] || '/';
    this.router.navigate([route]);
  }

  isStudent(): boolean {
    return this.registerForm.get('role')?.value === UserRole.STUDENT;
  }

  getFieldError(fieldName: string): string {
    const field = this.registerForm.get(fieldName);

    if (field?.hasError('required')) {
      return `${this.getFieldLabel(fieldName)} is required`;
    }

    if (field?.hasError('email')) {
      return 'Please enter a valid email address';
    }

    if (field?.hasError('minlength')) {
      const minLength = field.errors?.['minlength'].requiredLength;
      return `${this.getFieldLabel(fieldName)} must be at least ${minLength} characters`;
    }

    return '';
  }

  private getFieldLabel(fieldName: string): string {
    const labels: Record<string, string> = {
      firstName: 'First name',
      lastName: 'Last name',
      email: 'Email',
      password: 'Password',
      confirmPassword: 'Confirm password',
      role: 'Role',
      studentId: 'Student ID',
      course: 'Course',
      yearLevel: 'Year level',
      department: 'Department'
    };

    return labels[fieldName] || fieldName;
  }

  isFieldInvalid(fieldName: string): boolean {
    const field = this.registerForm.get(fieldName);
    return !!(field && field.invalid && (field.dirty || field.touched));
  }
}
