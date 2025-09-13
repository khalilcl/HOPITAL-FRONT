import { Component } from '@angular/core';
import {Router, RouterLink} from '@angular/router';
import { MatInputModule } from '@angular/material/input';
import { MatButtonModule } from '@angular/material/button';
import { MatFormFieldModule } from '@angular/material/form-field';
import { CustomizerSettingsService } from '../../customizer-settings/customizer-settings.service';
import {FormBuilder, FormGroup, ReactiveFormsModule, Validators} from '@angular/forms';
import {IndexService} from '../../index-service';

@Component({
    selector: 'app-sign-in',
    imports: [MatButtonModule, MatFormFieldModule, MatInputModule, ReactiveFormsModule, RouterLink],
    templateUrl: './sign-in.component.html',
    standalone: true,
    styleUrl: './sign-in.component.scss'
})
export class SignInComponent {

    // Password Hide
    hide = true;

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
        if (sessionStorage.getItem('token')) {
            this.router.navigate(['/dashboard']);
        }

        this.formulaire = this.fb.group({
            email: ['', [Validators.required]],
            password: ['', Validators.required]
        });
    }


    onSubmit() {
        if (this.formulaire.valid) {
            console.log('Formulaire envoyé ✅', this.formulaire.value);

            let postData = this.formulaire.getRawValue();
            this.error = '';
            this.sending = "Connexion en cours ...";
            this.success = "";
            this.indexService.postDatas(IndexService.urlLogin, postData).subscribe((response) => {
                let data = response.body;
                console.log(response.status);
                if (response.status === 200) {
                    sessionStorage.setItem('token', data.api_token)
                    sessionStorage.setItem('id_user', data.user.id)
                    sessionStorage.setItem('full_name', data.user.full_name)
                    sessionStorage.setItem('email', data.user.email)
                    sessionStorage.setItem('role', data.user.role)
                    this.router.navigate(['/dashboard']);
                } else {
                    this.sending = data.message;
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
