import { Component, OnInit } from '@angular/core';
import { IonApp, IonRouterOutlet } from '@ionic/angular/standalone';
import { Toast } from './services/toast';
import { ToastController } from '@ionic/angular';

@Component({
  selector: 'app-root',
  templateUrl: 'app.component.html',
  imports: [IonApp, IonRouterOutlet],
})
export class AppComponent implements OnInit {

  constructor(
    private toastService: Toast,
    private toastController: ToastController
  ) {}

  ngOnInit() {
    this.toastService.toast$.subscribe(async (options) => {
      const toast = await this.toastController.create({
        message: options.message,
        duration: options.duration ?? 2000,
        color: options.color ?? 'dark',
        position: options.position ?? 'bottom'
      });
      await toast.present();
    });
  }
}
