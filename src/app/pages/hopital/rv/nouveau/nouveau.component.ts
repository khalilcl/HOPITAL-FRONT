import { Component } from '@angular/core';
import {FormBuilder, FormGroup, FormsModule, ReactiveFormsModule, Validators} from '@angular/forms';
import {IndexService} from '../../../../index-service';
import {Router, RouterLink} from '@angular/router';
import {MatCardModule} from '@angular/material/card';
import {MatInputModule} from '@angular/material/input';
import {MatFormFieldModule} from '@angular/material/form-field';
import {MatSelectModule} from '@angular/material/select';
import {MatButton} from '@angular/material/button';
import {NgFor} from '@angular/common';

@Component({
    selector: 'app-nouveau-rv',
    imports: [NgFor,RouterLink, MatCardModule, MatInputModule, MatFormFieldModule, MatSelectModule, ReactiveFormsModule, MatButton, FormsModule],
    templateUrl: './nouveau.component.html',
    styleUrl: './nouveau.component.scss'
})
export class NouveauRvComponent {

    joursAVenir: { value: string}[] = [];

    heures: any;

    formulaire: FormGroup;
    sending = '';
    loader = false;
    error: any = '';
    success: string = '';
    listData: any;

    constructor(
        protected fb: FormBuilder,
        protected indexService: IndexService,
        protected router: Router
    ) {
        this.formulaire = this.fb.group({
            medecin: ['', [Validators.required]],
            jour: ['', [Validators.required]],
            heure: ['', [Validators.required]],
        });
    }

    ngOnInit() {
        const aujourdHui = new Date();
        for (let i = 1; i <= 30; i++) {
            const d = new Date();
            d.setDate(aujourdHui.getDate() + i);

            // format YYYY-MM-DD
            const value = d.toISOString().split('T')[0];

            this.joursAVenir.push({ value });
        }

        this.heures = [];

        for (let i = 0; i <= 23; i++) {
            // format 2 chiffres (ex: 01:00, 09:00, 15:00)
            let value = i.toString().padStart(2, '0') + ':00';
            this.heures.push({ value });
        }
        console.log(this.heures)
        this.getListMedecin();

    }

    save() {
        if (this.formulaire.valid) {
            console.log('Formulaire envoyé ✅', this.formulaire.value);
            let postData = this.formulaire.getRawValue();
            this.loader = true;
            this.error = '';
            this.sending = "Traitement en cours ...";
            this.success = "";
            this.indexService.postDatas(IndexService.urlRv, postData).subscribe((response) => {
                let data = response.body;
                this.loader = false;
                if (response.status === 201) {
                    //this.indexService.setFlashNotif();// notif
                    this.success = "Operarion effectuee avec succes";
                    this.sending = "";
                    this.loader = true;
                    console.log(data);
                    this.router.navigate(['/dashboard/rv']);
                    //this.reloadCurrentRoute();
                } else {
                    this.sending = "";
                    this.success = "";
                    this.error = data.error;
                    console.log(data.error)
                }
            },(error) => {
                console.log(error.error.error);
                this.sending = "";
                this.success = "";
                this.error = error.error.error;
            })
        } else {
            console.log('Formulaire invalide ❌');
        }
    }


    private getListMedecin() {
        this.indexService.listDatas(IndexService.urlListeMedecins).subscribe(
            (data) => {
                if (data) {
                    this.listData = data.doctors;
                    //this.total = data.total;
                    console.log(this.listData)
                }
            },
            (error) => {
                console.log(error);
            }
        );//END QUERY
    }

}
