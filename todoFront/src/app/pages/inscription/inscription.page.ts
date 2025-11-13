import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { IonContent, IonHeader, IonTitle, IonToolbar } from '@ionic/angular/standalone';
import { AuthService } from 'src/app/services/auth';
import { IonicModule } from '@ionic/angular';
import { RouterLink } from '@angular/router';
import { Router } from '@angular/router';
import { Toast } from 'src/app/services/toast';

@Component({
  selector: 'app-inscription',
  templateUrl: './inscription.page.html',
  styleUrls: ['./inscription.page.scss'],
  standalone: true,
 imports: [IonicModule, CommonModule, FormsModule,RouterLink]
})
export class InscriptionPage implements OnInit {

   email = '';
   password = '';
   confirmPassword = '';
   name = '';
   loading = false;
  constructor(private authService: AuthService,private toastService: Toast, private router: Router) { }

  ngOnInit() {
  }
  onRegister() {
    this.loading=true
    this.authService.register(this.email, this.password, this.name, this.confirmPassword).subscribe({
      next: (res) => {
        this.loading = false;
        this.toastService.show('Inscription réussie', 1000, 'success', 'top')
          setTimeout(() => {
        this.router.navigate(['/login']); // adapte la route selon ton app
      }, 1000);
      }  ,
      error: (err) => {
        this.loading = false;
        if (err.status === 422) {
          let messages = "";
          for (const key in err.error.errors) {
            messages += err.error.errors[key] ?? 'erreur de validation';
            messages += '\n';
          }
          this.toastService.show(messages, 2000, 'danger', 'top');
        } else {
          this.toastService.show('Erreur lors de l\'inscription', 2000, 'danger', 'top');
        }
      }
    });
  }


}
