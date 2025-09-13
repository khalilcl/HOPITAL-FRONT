import { Component } from '@angular/core';
import {FormBuilder, FormGroup, FormsModule, ReactiveFormsModule, Validators} from '@angular/forms';
import {IndexService} from '../../../../index-service';
import {Router, RouterLink} from '@angular/router';
import {MatCardModule} from '@angular/material/card';
import {MatInputModule} from '@angular/material/input';
import {MatFormFieldModule} from '@angular/material/form-field';
import {MatSelectModule} from '@angular/material/select';
import {MatButton} from '@angular/material/button';

@Component({
    selector: 'app-nouveau-patient',
    imports: [RouterLink, MatCardModule, MatInputModule, MatFormFieldModule, MatSelectModule, ReactiveFormsModule, MatButton, FormsModule],
    templateUrl: './nouveau.component.html',
    styleUrl: './nouveau.component.scss'
})
export class NouveauPatientComponent {


    formulaire: FormGroup;
    sending = '';
    loader = false;
    error: any = '';
    success: string = '';

    constructor(
        protected fb: FormBuilder,
        protected indexService: IndexService,
        protected router: Router
    ) {
        this.formulaire = this.fb.group({
            email: ['', [Validators.email, Validators.required]],
            password: ['', [Validators.required]],
            prenom: ['', [Validators.required]],
            nom: ['', [Validators.required]],
            phone: '',
            specialite: ['', [Validators.required]]
        });
    }

    save() {
        if (this.formulaire.valid) {
            console.log('Formulaire envoyé ✅', this.formulaire.value);
            let postData = this.formulaire.getRawValue();
            this.loader = true;
            this.error = '';
            this.sending = "Traitement en cours ...";
            this.success = "";
            this.indexService.postDatas(IndexService.urlAjoutMedecins, postData).subscribe((response) => {
                let data = response.body;
                this.loader = false;
                if (response.status === 201) {
                    //this.indexService.setFlashNotif();// notif
                    this.success = "Operarion effectuee avec succes";
                    this.sending = "";
                    this.loader = true;
                    console.log(data);
                    this.router.navigate(['/dashboard/medecin']);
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
}
