import { Injectable } from '@angular/core';
import { Subject } from 'rxjs';
export interface ToastOptions {
  message: string;
  duration?: number;
  color?: 'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'dark' | 'light';
  position?: 'top' | 'middle' | 'bottom';
}

@Injectable({
  providedIn: 'root'
})
export class Toast {
  private toastSubject = new Subject<ToastOptions>();
  toast$ = this.toastSubject.asObservable();

  show(message: string, duration: number = 2000, color: ToastOptions['color'] = 'dark', position: ToastOptions['position'] = 'bottom') {
    this.toastSubject.next({ message, duration, color, position });
  }
}
