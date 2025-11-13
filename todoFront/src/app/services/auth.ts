import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable({
  providedIn: 'root'   // <-- très important
})
export class AuthService {
  private apiUrl = 'http://127.0.0.1:8000/api';
  private accessToken: string | null = null;

  constructor(private http: HttpClient) {}

  login(email: string, password: string): Observable<any> {
    return this.http.post(`${this.apiUrl}/login`, { email, password });
  }

  register(email: string, password: string ,name: string,password_confirmation: string ): Observable<any> {
    return this.http.post(`${this.apiUrl}/register`, { email, password, name, password_confirmation, role: "user" });
  }

    setToken(token: string): void {
    this.accessToken = token;
  }

  getToken(): string | null {
    return this.accessToken;
  }

  clearToken(): void {
    this.accessToken = null;
  }

  isAuthenticated(): boolean {
    return !!this.accessToken;
  }
}
