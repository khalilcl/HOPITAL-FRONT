import { Component } from '@angular/core';
import {Router, RouterLink} from '@angular/router';
import { MatInputModule } from '@angular/material/input';
import { MatButtonModule } from '@angular/material/button';
import { MatFormFieldModule } from '@angular/material/form-field';
import { CustomizerSettingsService } from '../../customizer-settings/customizer-settings.service';
import {FormBuilder, FormGroup, ReactiveFormsModule, Validators} from '@angular/forms';
import {IndexService} from '../../index-service';

@Component({
    selector: 'app-sign-up',
    imports: [RouterLink,MatButtonModule, MatFormFieldModule, MatInputModule, ReactiveFormsModule],
    templateUrl: './sign-up.component.html',
    styleUrl: './sign-up.component.scss'
})
export class SignUpComponent {

    formulaire: FormGroup;
    sending = '';
    error: any = '';
    success: string = '';

    constructor(
        private fb: FormBuilder,
        public themeService: CustomizerSettingsService,
        private indexService: IndexService,
        private router : Router
    ) {
        this.formulaire = this.fb.group({
            email: ['', [Validators.email, Validators.required]],
            password: ['', [Validators.required]],
            prenom: ['', [Validators.required]],
            nom: ['', [Validators.required]],
            phone: ''
        });
    }


    onSubmit() {
        if (this.formulaire.valid) {
            console.log('Formulaire envoyé ✅', this.formulaire.value);
            let postData = this.formulaire.getRawValue();
            this.error = '';
            this.sending = "Traitement en cours ...";
            this.success = "";
            this.indexService.postDatas(IndexService.urlRegisterPatient, postData).subscribe((response) => {
                let data = response.body;
                if (response.status === 201) {
                    //this.indexService.setFlashNotif();// notif
                    this.success = "Operarion effectuee avec succes";
                    this.sending = "";
                    //this.router.navigate(['/dashboard/medecin']);
                } else {
                    this.sending = "";
                    this.success = "";
                    this.error = data.error;
                }
            },(error) => {
                this.sending = "";
                this.success = "";
                this.error = error.error.error;
            })
        } else {
            console.log('Formulaire invalide ❌');
        }
    }
}
