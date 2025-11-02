import { Injectable } from '@angular/core';
import { Subject, Observable, filter, map } from 'rxjs';
import { AppEvent, EventType } from '../../models/event.model';

@Injectable({
  providedIn: 'root'
})
export class EventBusService {
  private eventSubject = new Subject<AppEvent>();

  constructor() {}

  /**
   * Emit an event to the event bus
   */
  emit<T>(type: EventType, data: T, metadata?: Record<string, any>): void {
    const event: AppEvent<T> = {
      type,
      timestamp: new Date(),
      data,
      metadata
    };

    console.log('📡 Event emitted:', event);
    this.eventSubject.next(event);
  }

  /**
   * Listen to all events
   */
  on(): Observable<AppEvent> {
    return this.eventSubject.asObservable();
  }

  /**
   * Listen to specific event type
   */
  onEvent<T>(eventType: EventType): Observable<AppEvent<T>> {
    return this.eventSubject.asObservable().pipe(
      filter(event => event.type === eventType),
      map(event => event as AppEvent<T>)
    );
  }

  /**
   * Listen to multiple event types
   */
  onEvents<T>(eventTypes: EventType[]): Observable<AppEvent<T>> {
    return this.eventSubject.asObservable().pipe(
      filter(event => eventTypes.includes(event.type)),
      map(event => event as AppEvent<T>)
    );
  }
}
