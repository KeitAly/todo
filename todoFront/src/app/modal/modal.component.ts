import { Component, OnInit } from '@angular/core';
import { IonicModule } from '@ionic/angular';
import { CommonModule } from '@angular/common';
@Component({
  selector: 'app-modal',
  templateUrl: './modal.component.html',
  standalone: true,
  imports: [IonicModule, CommonModule],
  styleUrls: ['./modal.component.scss'],
})
export class ModalComponent  implements OnInit {

  constructor() { }

  ngOnInit() {}

}
