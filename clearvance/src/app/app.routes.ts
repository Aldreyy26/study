import { Routes } from '@angular/router';
import { authGuard } from './core/guards/auth.guard';
import { roleGuard } from './core/guards/role.guard';
import { UserRole } from './models/user.model';

export const routes: Routes = [
  {
    path: '',
    redirectTo: '/auth/login',
    pathMatch: 'full'
  },
  {
    path: 'auth',
    children: [
      {
        path: 'login',
        loadComponent: () =>
          import('./features/auth/login/login.component').then(m => m.LoginComponent)
      },
      {
        path: 'register',
        loadComponent: () =>
          import('./features/auth/register/register.component').then(m => m.RegisterComponent)
      },
      {
        path: '',
        redirectTo: 'login',
        pathMatch: 'full'
      }
    ]
  },
  {
    path: 'student',
    canActivate: [authGuard, roleGuard],
    data: { roles: [UserRole.STUDENT] },
    children: [
      {
        path: 'dashboard',
        loadComponent: () =>
          import('./features/student/dashboard/dashboard.component').then(m => m.DashboardComponent)
      },
      {
        path: '',
        redirectTo: 'dashboard',
        pathMatch: 'full'
      }
    ]
  },
  {
    path: 'elites-org',
    canActivate: [authGuard, roleGuard],
    data: { roles: [UserRole.ELITES_ORG] },
    children: [
      {
        path: 'dashboard',
        loadComponent: () =>
          import('./features/elites-org/dashboard/dashboard.component').then(m => m.DashboardComponent)
      },
      {
        path: '',
        redirectTo: 'dashboard',
        pathMatch: 'full'
      }
    ]
  },
  {
    path: 'adviser',
    canActivate: [authGuard, roleGuard],
    data: { roles: [UserRole.ADVISER] },
    children: [
      {
        path: 'dashboard',
        loadComponent: () =>
          import('./features/adviser/dashboard/dashboard.component').then(m => m.DashboardComponent)
      },
      {
        path: '',
        redirectTo: 'dashboard',
        pathMatch: 'full'
      }
    ]
  },
  {
    path: 'student-council',
    canActivate: [authGuard, roleGuard],
    data: { roles: [UserRole.STUDENT_COUNCIL] },
    children: [
      {
        path: 'dashboard',
        loadComponent: () =>
          import('./features/student-council/dashboard/dashboard.component').then(m => m.DashboardComponent)
      },
      {
        path: '',
        redirectTo: 'dashboard',
        pathMatch: 'full'
      }
    ]
  },
  {
    path: 'coordinator',
    canActivate: [authGuard, roleGuard],
    data: { roles: [UserRole.COORDINATOR] },
    children: [
      {
        path: 'dashboard',
        loadComponent: () =>
          import('./features/coordinator/dashboard/dashboard.component').then(m => m.DashboardComponent)
      },
      {
        path: '',
        redirectTo: 'dashboard',
        pathMatch: 'full'
      }
    ]
  },
  {
    path: 'dean',
    canActivate: [authGuard, roleGuard],
    data: { roles: [UserRole.DEAN] },
    children: [
      {
        path: 'dashboard',
        loadComponent: () =>
          import('./features/dean/dashboard/dashboard.component').then(m => m.DashboardComponent)
      },
      {
        path: '',
        redirectTo: 'dashboard',
        pathMatch: 'full'
      }
    ]
  },
  {
    path: '**',
    redirectTo: '/auth/login'
  }
];
