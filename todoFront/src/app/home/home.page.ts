import { Component } from '@angular/core';
import { IonicModule } from '@ionic/angular';

import { addIcons } from 'ionicons';
import { library, playCircle, radio, layersOutline,buildOutline,notificationsOutline} from 'ionicons/icons';
@Component({
  selector: 'app-home',
  templateUrl: 'home.page.html',
  styleUrls: ['home.page.scss'],
  imports: [IonicModule],
})
export class HomePage {
    constructor() {    addIcons({ library, playCircle, radio, layersOutline, buildOutline,notificationsOutline });}
    isAfter14h = false;
    isAfter12h30 = false
    mots_bienvenue = "Bonjour"
    ngOnInit() {
        const now = new Date(); // heure actuelle

      // Comparer avec 14h00
       this.isAfter14h = now.getHours() > 14 || (now.getHours() === 14 && now.getMinutes() > 0);

      // Comparer avec 12h30
      this.isAfter12h30 = now.getHours() > 12 || (now.getHours() === 12 && now.getMinutes() >= 30);

       if (this.isAfter14h) {
        this.mots_bienvenue ='Bonsoir'
       }else{
        this.mots_bienvenue ='Bonjour'
       }
       console.log(this.mots_bienvenue)
    }
}
