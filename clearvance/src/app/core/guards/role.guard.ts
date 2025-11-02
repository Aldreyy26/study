import { inject } from '@angular/core';
import { Router, CanActivateFn, ActivatedRouteSnapshot } from '@angular/router';
import { AuthService } from '../services/auth.service';
import { UserRole } from '../../models/user.model';

export const roleGuard: CanActivateFn = (route: ActivatedRouteSnapshot) => {
  const authService = inject(AuthService);
  const router = inject(Router);

  const allowedRoles = route.data['roles'] as UserRole[];

  if (!authService.isAuthenticated()) {
    router.navigate(['/auth/login']);
    return false;
  }

  if (allowedRoles && allowedRoles.length > 0) {
    if (authService.hasAnyRole(allowedRoles)) {
      return true;
    } else {
      // User doesn't have required role, redirect to unauthorized page
      router.navigate(['/unauthorized']);
      return false;
    }
  }

  return true;
};
