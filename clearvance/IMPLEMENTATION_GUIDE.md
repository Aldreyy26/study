# Clearvance - Student Clearance Management System
## Complete Implementation Guide

## Table of Contents
1. [Project Overview](#project-overview)
2. [Architecture](#architecture)
3. [Features Implemented](#features-implemented)
4. [Project Structure](#project-structure)
5. [Getting Started](#getting-started)
6. [Core Services](#core-services)
7. [Authentication System](#authentication-system)
8. [Event-Driven Architecture](#event-driven-architecture)
9. [Blockchain Integration](#blockchain-integration)
10. [Notification System](#notification-system)
11. [Creating Dashboards](#creating-dashboards)
12. [API Integration](#api-integration)
13. [Next Steps](#next-steps)

---

## Project Overview

**Clearvance** is a modern, blockchain-enabled student clearance management system built with Angular 20+. It automates and simplifies the clearance process for students across multiple departments in a college or university.

### Key Features:
- **Role-Based Authentication** - 6 different user roles with dedicated dashboards
- **Real-Time Notifications** - Instant updates when clearance status changes
- **Event-Driven Architecture** - Decoupled, scalable system design
- **Blockchain Integration** - Transparent, immutable audit trail
- **Responsive Design** - Modern UI that works on all devices
- **Type-Safe** - Full TypeScript support with models and interfaces

### User Roles:
1. **Student** - Submit and track clearance requests
2. **Elites Organization** - Approve/reject organizational clearance
3. **CCS Week Adviser** - Handle adviser-level approvals
4. **Student Council** - Manage council-related clearance
5. **Program Coordinator** - Oversee academic clearance
6. **College Dean** - Final approval authority

---

## Architecture

```
clearvance/
├── src/
│   ├── app/
│   │   ├── core/                    # Core services, guards, interceptors
│   │   │   ├── services/
│   │   │   │   ├── auth.service.ts
│   │   │   │   ├── api.service.ts
│   │   │   │   ├── event-bus.service.ts
│   │   │   │   ├── notification.service.ts
│   │   │   │   ├── blockchain.service.ts
│   │   │   │   └── clearance.service.ts
│   │   │   └── guards/
│   │   │       ├── auth.guard.ts
│   │   │       └── role.guard.ts
│   │   ├── shared/                  # Shared components, directives, pipes
│   │   │   └── components/
│   │   │       ├── navbar/
│   │   │       └── notification-bell/
│   │   ├── features/                # Feature modules (dashboards)
│   │   │   ├── auth/
│   │   │   │   ├── login/
│   │   │   │   └── register/
│   │   │   ├── student/
│   │   │   ├── elites-org/
│   │   │   ├── adviser/
│   │   │   ├── student-council/
│   │   │   ├── coordinator/
│   │   │   └── dean/
│   │   ├── models/                  # TypeScript interfaces and types
│   │   │   ├── user.model.ts
│   │   │   ├── clearance.model.ts
│   │   │   ├── notification.model.ts
│   │   │   ├── blockchain.model.ts
│   │   │   └── event.model.ts
│   │   └── app.routes.ts
│   └── environments/
│       ├── environment.ts
│       └── environment.prod.ts
```

---

## Features Implemented

### ✅ Completed Features:

1. **Project Setup**
   - Angular 20 project initialized
   - Modular folder structure
   - TypeScript strict mode enabled

2. **Models & Interfaces**
   - User model with roles
   - Clearance request model
   - Notification model
   - Blockchain transaction model
   - Event model

3. **Core Services**
   - **AuthService** - Authentication and user management
   - **ApiService** - HTTP client wrapper
   - **EventBusService** - Event-driven communication
   - **NotificationService** - Real-time notifications
   - **BlockchainService** - Blockchain logging (mock implementation)
   - **ClearanceService** - Clearance request management

4. **Guards**
   - **authGuard** - Protect routes from unauthorized access
   - **roleGuard** - Role-based access control

5. **Shared Components**
   - **NotificationBellComponent** - Real-time notification bell
   - **NavbarComponent** - Application navbar with user menu

6. **Authentication Module**
   - **LoginComponent** - User login with demo accounts
   - Register component structure (needs implementation)

7. **Routing Configuration**
   - Role-based routing
   - Lazy-loaded feature modules
   - Guard protection on all routes

8. **Environment Configuration**
   - Development environment
   - Production environment with blockchain enabled

### 📋 To Be Implemented:

1. **Dashboard Components** (templates provided below)
   - Student Dashboard
   - Elites Organization Dashboard
   - Adviser Dashboard
   - Student Council Dashboard
   - Coordinator Dashboard
   - Dean Dashboard

2. **Additional Features**
   - Register page
   - Profile page
   - Settings page
   - Clearance details view
   - File upload functionality
   - Search and filter functionality

---

## Getting Started

### Prerequisites:
- Node.js 18+ and npm
- Angular CLI 20+

### Installation:

```bash
# Navigate to the project directory
cd clearvance

# Install dependencies
npm install

# Start development server
npm start

# Or use ng serve
ng serve
```

The application will be available at `http://localhost:4200`

### Demo Accounts:

Use these email addresses to test different roles (any password works):

- **student@test.com** - Student Dashboard
- **elites@test.com** - Elites Organization Dashboard
- **adviser@test.com** - Adviser Dashboard
- **council@test.com** - Student Council Dashboard
- **coordinator@test.com** - Coordinator Dashboard
- **dean@test.com** - Dean Dashboard

---

## Core Services

### 1. AuthService (`src/app/core/services/auth.service.ts`)

Handles all authentication-related operations:

```typescript
// Login
authService.login({ email, password }).subscribe(response => {
  console.log('User logged in:', response.user);
});

// Get current user
const user = authService.getCurrentUser();

// Check if authenticated
if (authService.isAuthenticated()) {
  // User is logged in
}

// Check role
if (authService.hasRole(UserRole.STUDENT)) {
  // User is a student
}

// Logout
authService.logout();
```

### 2. ClearanceService (`src/app/core/services/clearance.service.ts`)

Manages clearance requests:

```typescript
// Get my clearances
clearanceService.getMyClearances().subscribe(clearances => {
  console.log('My clearances:', clearances);
});

// Submit clearance
clearanceService.submitClearance(data).subscribe(clearance => {
  console.log('Clearance submitted:', clearance);
});

// Take action (approve/reject)
clearanceService.takeClearanceAction({
  clearanceId: 'CLR-2024-001',
  clearanceItemId: 'item-1',
  action: 'APPROVE',
  comments: 'All requirements met',
  reviewerId: 'user-123'
}).subscribe(updatedClearance => {
  console.log('Action taken:', updatedClearance);
});
```

### 3. NotificationService (`src/app/core/services/notification.service.ts`)

Real-time notification system:

```typescript
// Subscribe to notifications
notificationService.getNotifications().subscribe(notifications => {
  console.log('Notifications:', notifications);
});

// Get unread count
notificationService.getUnreadCount().subscribe(count => {
  console.log('Unread:', count);
});

// Mark as read
notificationService.markAsRead(notificationId);

// Listen to new notifications
notificationService.onNewNotification().subscribe(notification => {
  console.log('New notification:', notification);
});
```

### 4. EventBusService (`src/app/core/services/event-bus.service.ts`)

Event-driven communication:

```typescript
// Emit an event
eventBus.emit(EventType.CLEARANCE_APPROVED, {
  clearanceId: 'CLR-2024-001',
  studentId: 'student-123'
});

// Listen to specific event
eventBus.onEvent(EventType.CLEARANCE_APPROVED).subscribe(event => {
  console.log('Clearance approved:', event.data);
});

// Listen to multiple events
eventBus.onEvents([
  EventType.CLEARANCE_APPROVED,
  EventType.CLEARANCE_REJECTED
]).subscribe(event => {
  console.log('Clearance event:', event);
});
```

### 5. BlockchainService (`src/app/core/services/blockchain.service.ts`)

Blockchain logging (currently mocked, ready for Web3 integration):

```typescript
// Log clearance event
blockchainService.logClearanceEvent({
  clearanceId: 'CLR-2024-001',
  studentId: 'student-123',
  action: 'APPROVE',
  performedBy: 'reviewer-456',
  newStatus: 'APPROVED'
}).subscribe(transaction => {
  console.log('Blockchain TX:', transaction.transactionHash);
});

// Verify clearance
blockchainService.verifyClearance('CLR-2024-001').subscribe(logs => {
  console.log('Audit trail:', logs);
});
```

---

## Event-Driven Architecture

The system uses an event bus for decoupled communication between components:

### Available Events:

```typescript
enum EventType {
  // Clearance Events
  CLEARANCE_SUBMITTED,
  CLEARANCE_APPROVED,
  CLEARANCE_REJECTED,
  CLEARANCE_UPDATED,
  CLEARANCE_COMPLETED,

  // User Events
  USER_LOGGED_IN,
  USER_LOGGED_OUT,
  USER_REGISTERED,

  // Notification Events
  NOTIFICATION_SENT,
  NOTIFICATION_READ,

  // Blockchain Events
  BLOCKCHAIN_TRANSACTION_CREATED,
  BLOCKCHAIN_TRANSACTION_CONFIRMED,

  // System Events
  SYSTEM_ERROR,
  SYSTEM_WARNING
}
```

### Example Event Flow:

1. User approves a clearance item
2. `ClearanceService` emits `CLEARANCE_APPROVED` event
3. `NotificationService` listens and creates a notification
4. `BlockchainService` listens and logs to blockchain
5. Student receives real-time notification

---

## Blockchain Integration

### Current Implementation:

The blockchain service is currently mocked but structured for easy integration with Web3.js or Ethers.js:

```typescript
// Ready for integration points:
- connectWallet(): Connect user's Web3 wallet
- deployContract(): Deploy smart contract
- writeToBlockchain(): Write transaction to blockchain
- readFromBlockchain(): Read blockchain data
```

### Integration Steps (Future):

1. Install Web3 library:
   ```bash
   npm install web3 ethers
   ```

2. Update `BlockchainService` to use real Web3 calls

3. Deploy smart contract to testnet (Polygon Mumbai recommended)

4. Update `environment.ts` with contract address

---

## Notification System

### Features:
- Real-time in-app notifications
- Browser push notifications
- Unread count badge
- Mark as read/unread
- Auto-triggered by clearance events
- Sound alerts (optional)

### Component Usage:

```html
<!-- Add to any component -->
<app-notification-bell></app-notification-bell>
```

---

## Creating Dashboards

### Example: Student Dashboard

Create the component:

```bash
# Create dashboard folder
mkdir -p src/app/features/student/dashboard
```

**dashboard.component.ts:**

```typescript
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { Router } from '@angular/router';
import { ClearanceService } from '../../../core/services/clearance.service';
import { ClearanceRequest, ClearanceStatus } from '../../../models/clearance.model';
import { NavbarComponent } from '../../../shared/components/navbar/navbar.component';

@Component({
  selector: 'app-dashboard',
  standalone: true,
  imports: [CommonModule, NavbarComponent],
  templateUrl: './dashboard.component.html',
  styleUrls: ['./dashboard.component.scss']
})
export class DashboardComponent implements OnInit {
  clearances: ClearanceRequest[] = [];
  isLoading = true;

  constructor(
    private clearanceService: ClearanceService,
    private router: Router
  ) {}

  ngOnInit(): void {
    this.loadClearances();
  }

  loadClearances(): void {
    this.clearanceService.getMyClearances().subscribe({
      next: (clearances) => {
        this.clearances = clearances;
        this.isLoading = false;
      },
      error: (error) => {
        console.error('Error loading clearances:', error);
        this.isLoading = false;
      }
    });
  }

  getStatusClass(status: ClearanceStatus): string {
    const classes: Record<ClearanceStatus, string> = {
      [ClearanceStatus.PENDING]: 'status-pending',
      [ClearanceStatus.APPROVED]: 'status-approved',
      [ClearanceStatus.REJECTED]: 'status-rejected',
      [ClearanceStatus.UNDER_REVIEW]: 'status-review'
    };
    return classes[status];
  }

  getProgress(clearance: ClearanceRequest): number {
    const total = clearance.clearanceItems.length;
    const approved = clearance.clearanceItems.filter(
      item => item.status === ClearanceStatus.APPROVED
    ).length;
    return (approved / total) * 100;
  }

  viewDetails(clearanceId: string): void {
    this.router.navigate(['/student/clearance', clearanceId]);
  }
}
```

**dashboard.component.html:**

```html
<app-navbar></app-navbar>

<div class="dashboard-container">
  <div class="dashboard-header">
    <h1>My Clearance Progress</h1>
    <p>Track your clearance status across all departments</p>
  </div>

  <div class="loading" *ngIf="isLoading">
    Loading your clearances...
  </div>

  <div class="clearances-grid" *ngIf="!isLoading">
    <div *ngFor="let clearance of clearances" class="clearance-card">
      <div class="card-header">
        <h3>{{ clearance.semester }} - {{ clearance.academicYear }}</h3>
        <span class="status-badge" [ngClass]="getStatusClass(clearance.overallStatus)">
          {{ clearance.overallStatus }}
        </span>
      </div>

      <div class="progress-bar">
        <div class="progress-fill" [style.width.%]="getProgress(clearance)"></div>
      </div>
      <p class="progress-text">{{ getProgress(clearance) | number:'1.0-0' }}% Complete</p>

      <div class="clearance-items">
        <div *ngFor="let item of clearance.clearanceItems" class="clearance-item">
          <span class="item-name">{{ item.type }}</span>
          <span class="item-status" [ngClass]="getStatusClass(item.status)">
            {{ item.status }}
          </span>
        </div>
      </div>

      <button class="btn-view-details" (click)="viewDetails(clearance.id)">
        View Details
      </button>
    </div>
  </div>

  <div class="no-clearances" *ngIf="!isLoading && clearances.length === 0">
    <p>You don't have any clearance requests yet.</p>
    <button class="btn-primary" (click)="router.navigate(['/student/submit'])">
      Submit Clearance Request
    </button>
  </div>
</div>
```

### Example: Reviewer Dashboard (Elites Org, Adviser, etc.)

These dashboards are similar but show pending clearances for review:

```typescript
ngOnInit(): void {
  // Load pending clearances for this reviewer type
  this.clearanceService.getPendingClearances(ClearanceType.ELITES_ORG)
    .subscribe(clearances => {
      this.pendingClearances = clearances;
    });
}

approveClearance(clearanceId: string, itemId: string): void {
  this.clearanceService.takeClearanceAction({
    clearanceId,
    clearanceItemId: itemId,
    action: 'APPROVE',
    reviewerId: this.currentUser.id
  }).subscribe(() => {
    alert('Clearance approved!');
    this.loadClearances();
  });
}
```

---

## API Integration

### Current Status:
Services are using **mock data** for demonstration. All API calls are commented with `// TODO:` markers.

### Integration Steps:

1. **Update environment files** with your PHP backend URL:
   ```typescript
   // src/environments/environment.ts
   export const environment = {
     production: false,
     apiUrl: 'http://localhost/clearvance-api', // Update this
   };
   ```

2. **Uncomment API calls** in services:
   ```typescript
   // Before (mock):
   return of(mockData).pipe(delay(500));

   // After (real API):
   return this.apiService.get<ClearanceRequest[]>('/clearance/my');
   ```

3. **Create PHP endpoints** that match the expected routes:
   - `POST /auth/login`
   - `POST /auth/register`
   - `GET /clearance/my`
   - `GET /clearance/pending/:type`
   - `POST /clearance/submit`
   - `PUT /clearance/action`

4. **Update models** if your PHP API returns different structure

---

## Next Steps

### Immediate Tasks:

1. **Create Register Component**
   - Similar to Login component
   - Include role selection
   - Form validation

2. **Implement All Dashboards**
   - Use Student Dashboard as template
   - Customize for each role
   - Add role-specific features

3. **Create Clearance Details View**
   - Show full clearance information
   - Display blockchain audit trail
   - Allow document upload

4. **Add Global Styles**
   - Create consistent theme
   - Add utility classes
   - Implement responsive breakpoints

5. **Connect to PHP Backend**
   - Replace mock data with API calls
   - Test all endpoints
   - Handle errors gracefully

### Future Enhancements:

- **Real blockchain integration** with Web3.js
- **WebSocket notifications** for real-time updates
- **Email notifications**
- **PDF export** of clearance certificate
- **Analytics dashboard** for administrators
- **Batch approval** functionality
- **Comment system** for clearance items
- **File attachment support**
- **Mobile app** (using Ionic/Capacitor)

---

## File Structure Summary

```
Created Files:
✅ Models (5 files)
✅ Core Services (6 files)
✅ Guards (2 files)
✅ Environment configs (2 files)
✅ Shared Components (3 components)
✅ Auth Module (Login component)
✅ Routing configuration
✅ App configuration updates

To Create:
📝 Register component
📝 6 Dashboard components
📝 Clearance details view
📝 Profile and settings pages
📝 Global styles
```

---

## Testing the Application

### Step 1: Run the Application
```bash
ng serve
```

### Step 2: Test Login
- Navigate to `http://localhost:4200`
- Use `student@test.com` with any password
- Should redirect to Student Dashboard

### Step 3: Test Notifications
- Open browser console
- Notifications should auto-appear (triggered by events)
- Click notification bell to view

### Step 4: Test Role-Based Access
- Try accessing `/dean/dashboard` while logged in as student
- Should redirect to unauthorized page

---

## Support & Documentation

For questions or issues:
1. Check this implementation guide
2. Review inline code comments
3. Check Angular documentation: https://angular.dev
4. Review service implementations for usage examples

---

**Built with ❤️ using Angular 20, TypeScript, and modern web technologies**

---

## Quick Command Reference

```bash
# Development
npm start                    # Start dev server
ng serve                     # Alternative start command
ng build                     # Build for production
ng test                      # Run unit tests

# Generate components
ng generate component features/student/dashboard
ng g c features/elites-org/dashboard --skip-tests

# Generate services
ng generate service core/services/your-service
ng g s core/services/your-service

# Generate guards
ng generate guard core/guards/your-guard
```

---

End of Implementation Guide
