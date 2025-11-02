# 🎓 Clearvance - Student Clearance Management System

A modern, blockchain-enabled student clearance management system built with Angular 20+ that automates and simplifies the clearance process for students across multiple departments.

## ✨ Features

- **Role-Based Authentication** - 6 user roles with dedicated dashboards
- **Real-Time Notifications** - Instant updates on clearance status changes
- **Event-Driven Architecture** - Decoupled, scalable system design
- **Blockchain Integration** - Transparent, immutable audit trail (ready for Web3)
- **Responsive Design** - Modern UI that works on all devices
- **Type-Safe** - Full TypeScript support with comprehensive models

## 👥 User Roles

1. **Student** - Submit and track clearance requests
2. **Elites Organization** - Approve/reject organizational clearance
3. **CCS Week Adviser** - Handle adviser-level approvals
4. **Student Council** - Manage council-related clearance
5. **Program Coordinator** - Oversee academic clearance
6. **College Dean** - Final approval authority

## 🚀 Quick Start

### Prerequisites

- Node.js 18+ and npm
- Angular CLI 20+

### Installation

```bash
# Navigate to project directory
cd clearvance

# Install dependencies
npm install

# Start development server
npm start
```

Open your browser to `http://localhost:4200`

### Demo Accounts

Use these emails to test different roles (any password works):

- **student@test.com** - Student Dashboard
- **elites@test.com** - Elites Organization Dashboard
- **adviser@test.com** - Adviser Dashboard
- **council@test.com** - Student Council Dashboard
- **coordinator@test.com** - Coordinator Dashboard
- **dean@test.com** - Dean Dashboard

## 📁 Project Structure

```
clearvance/
├── src/app/
│   ├── core/                    # Core services & guards
│   │   ├── services/
│   │   │   ├── auth.service.ts
│   │   │   ├── api.service.ts
│   │   │   ├── clearance.service.ts
│   │   │   ├── notification.service.ts
│   │   │   ├── event-bus.service.ts
│   │   │   └── blockchain.service.ts
│   │   └── guards/
│   │       ├── auth.guard.ts
│   │       └── role.guard.ts
│   ├── shared/                  # Shared components
│   │   └── components/
│   │       ├── navbar/
│   │       └── notification-bell/
│   ├── features/                # Feature modules
│   │   ├── auth/
│   │   │   ├── login/
│   │   │   └── register/
│   │   ├── student/
│   │   │   └── dashboard/
│   │   ├── elites-org/
│   │   ├── adviser/
│   │   ├── student-council/
│   │   ├── coordinator/
│   │   └── dean/
│   ├── models/                  # TypeScript models
│   │   ├── user.model.ts
│   │   ├── clearance.model.ts
│   │   ├── notification.model.ts
│   │   ├── blockchain.model.ts
│   │   └── event.model.ts
│   └── app.routes.ts
└── environments/
    ├── environment.ts
    └── environment.prod.ts
```

## 🔧 Core Services

### AuthService
Handles authentication and user management:
```typescript
// Login
authService.login({ email, password })

// Get current user
authService.getCurrentUser()

// Check role
authService.hasRole(UserRole.STUDENT)
```

### ClearanceService
Manages clearance requests:
```typescript
// Get my clearances
clearanceService.getMyClearances()

// Submit clearance
clearanceService.submitClearance(data)

// Take action
clearanceService.takeClearanceAction(action)
```

### NotificationService
Real-time notification system:
```typescript
// Subscribe to notifications
notificationService.getNotifications()

// Listen to new notifications
notificationService.onNewNotification()
```

### EventBusService
Event-driven communication:
```typescript
// Emit event
eventBus.emit(EventType.CLEARANCE_APPROVED, data)

// Listen to event
eventBus.onEvent(EventType.CLEARANCE_APPROVED)
```

### BlockchainService
Blockchain logging (ready for Web3 integration):
```typescript
// Log clearance event
blockchainService.logClearanceEvent(log)

// Verify clearance
blockchainService.verifyClearance(id)
```

## 📋 What's Implemented

### ✅ Core Features
- [x] Project setup with Angular 20
- [x] Modular folder structure
- [x] TypeScript models and interfaces
- [x] Authentication service (with mock data)
- [x] API service for backend communication
- [x] Role-based routing and guards
- [x] Event-driven architecture
- [x] Notification system with real-time updates
- [x] Blockchain service (mock, ready for Web3)
- [x] Login page with demo accounts
- [x] Register page with role selection
- [x] Student dashboard with clearance tracking
- [x] Navbar with user menu
- [x] Notification bell component

### 📝 To Be Implemented
- [ ] Reviewer dashboards (Elites, Adviser, Council, Coordinator, Dean)
- [ ] Clearance details view
- [ ] File upload functionality
- [ ] Profile and settings pages
- [ ] Search and filter functionality
- [ ] Analytics dashboard
- [ ] Email notifications
- [ ] PDF certificate generation

## 🔗 Backend Integration

Currently using mock data. To connect to your PHP backend:

1. **Update environment configuration:**
```typescript
// src/environments/environment.ts
export const environment = {
  apiUrl: 'http://localhost/clearvance-api', // Your PHP backend URL
};
```

2. **Uncomment API calls in services:**
```typescript
// Replace mock implementation
return of(mockData).pipe(delay(500));

// With actual API call
return this.apiService.get<ClearanceRequest[]>('/clearance/my');
```

3. **Create matching PHP endpoints:**
- `POST /auth/login`
- `POST /auth/register`
- `GET /clearance/my`
- `GET /clearance/pending/:type`
- `POST /clearance/submit`
- `PUT /clearance/action`

## 🔐 Event System

The system uses an event bus for decoupled communication:

```typescript
// Available events
EventType.CLEARANCE_SUBMITTED
EventType.CLEARANCE_APPROVED
EventType.CLEARANCE_REJECTED
EventType.USER_LOGGED_IN
EventType.NOTIFICATION_SENT
EventType.BLOCKCHAIN_TRANSACTION_CONFIRMED
```

### Event Flow Example:
1. User approves clearance → `ClearanceService` emits event
2. `NotificationService` listens → creates notification
3. `BlockchainService` listens → logs to blockchain
4. Student receives real-time notification

## 🔗 Blockchain Integration

Currently mocked but structured for easy Web3 integration:

```bash
# Install Web3 library
npm install web3 ethers

# Update BlockchainService with real Web3 calls
# Deploy smart contract to testnet (Polygon Mumbai)
# Update environment.ts with contract address
```

Integration placeholders are marked with `// TODO:` in the code.

## 🎨 Creating New Dashboards

Example template for reviewer dashboards:

```typescript
@Component({
  selector: 'app-dashboard',
  standalone: true,
  imports: [CommonModule, NavbarComponent],
  templateUrl: './dashboard.component.html',
  styleUrls: ['./dashboard.component.scss']
})
export class DashboardComponent implements OnInit {
  pendingClearances: ClearanceRequest[] = [];

  ngOnInit(): void {
    this.clearanceService
      .getPendingClearances(ClearanceType.ELITES_ORG)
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
      // Refresh list
      this.loadClearances();
    });
  }
}
```

## 📚 Documentation

See `IMPLEMENTATION_GUIDE.md` for comprehensive documentation including:
- Detailed architecture overview
- Service usage examples
- Step-by-step dashboard creation
- API integration guide
- Blockchain integration steps
- Event system documentation

## 🛠️ Development Commands

```bash
# Start dev server
npm start
ng serve

# Build for production
ng build

# Run tests
ng test

# Generate component
ng generate component features/your-module/your-component
ng g c features/your-module/your-component --skip-tests

# Generate service
ng generate service core/services/your-service
```

## 🌟 Key Features Explained

### Real-Time Notifications
- Automatic notifications on status changes
- Browser push notifications support
- Unread count badge
- Sound alerts (optional)

### Event-Driven Architecture
- Decoupled components
- Easy to extend
- Better testability
- Scalable design

### Blockchain Ready
- Immutable audit trail
- Transparent approval history
- Ready for Web3 integration
- Smart contract placeholders

### Role-Based Access
- 6 distinct user roles
- Protected routes
- Role-specific features
- Secure authentication

## 📝 License

This project is created for educational purposes as part of the Clearvance Management System.

## 🤝 Contributing

1. Create feature branch
2. Make changes
3. Test thoroughly
4. Submit pull request

## 📧 Support

For questions or issues, please refer to the implementation guide or check inline code documentation.

---

**Built with ❤️ using Angular 20, TypeScript, and modern web technologies**
