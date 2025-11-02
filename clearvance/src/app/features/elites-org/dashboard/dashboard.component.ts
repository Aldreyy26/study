import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { NavbarComponent } from '../../../shared/components/navbar/navbar.component';

@Component({
  selector: 'app-dashboard',
  standalone: true,
  imports: [CommonModule, NavbarComponent],
  template: `
    <app-navbar></app-navbar>
    <div class="dashboard-container">
      <h1>Elites Organization Dashboard</h1>
      <p>Review and approve clearance requests for your organization.</p>
      <div class="coming-soon">
        <h2>🚧 Coming Soon</h2>
        <p>This dashboard is under development.</p>
      </div>
    </div>
  `,
  styles: [`
    .dashboard-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 32px 24px;
    }
    h1 {
      color: #333;
      margin-bottom: 8px;
    }
    .coming-soon {
      text-align: center;
      padding: 80px 20px;
      h2 { font-size: 48px; margin-bottom: 16px; }
      p { color: #666; font-size: 18px; }
    }
  `]
})
export class DashboardComponent {}
