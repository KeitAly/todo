import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { AuthService } from 'src/app/services/auth';
import { IonicModule } from '@ionic/angular';
import { RouterLink } from '@angular/router';
import { Toast } from 'src/app/services/toast';
import { Router } from '@angular/router';
@Component({
  selector: 'app-login',
  templateUrl: './login.page.html',
  styleUrls: ['./login.page.scss'],
  standalone: true,
  imports: [IonicModule, CommonModule, FormsModule, RouterLink]
})
export class LoginPage implements OnInit {

   constructor(private authService: AuthService,private toastService: Toast, private router: Router) {}

   email = '';
   password = '';
   loading = false;
    ngOnInit() {

  }

  onLogin() {
    this.loading = true;
    this.authService.login(this.email, this.password).subscribe({
      next: (res) => { this.loading = false;
        if(res.token)
       {
           console.log('Login successful', res);
        this.authService.setToken(res.token);
         this.router.navigate(['/home']);
       }else
       {
         this.toastService.show('oops', 2000, 'danger', 'top');
       }
      },
      error: (err) => {
         this.loading = false;

        if (err.status === 422) {

           let messages = "";
          for (const key in err.error.errors) {
              messages += err.error.errors[key]  ?? 'erreur de validation';


          }
          this.toastService.show(messages, 2000, 'danger', 'top');

        } else {

         this.toastService.show(err.error.message, 2000, 'danger', 'top');
        }
      }
    });
  }

}
