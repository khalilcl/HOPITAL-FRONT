import { Component } from '@angular/core';
import {Router, RouterLink} from '@angular/router';
import { MatInputModule } from '@angular/material/input';
import { MatButtonModule } from '@angular/material/button';
import { MatFormFieldModule } from '@angular/material/form-field';
import { CustomizerSettingsService } from '../../customizer-settings/customizer-settings.service';

@Component({
    selector: 'app-logout',
    imports: [],
    templateUrl: './logout.component.html',
    standalone: true,
    styleUrl: './logout.component.scss'
})
export class LogoutComponent {

    // Password Hide
    hide = true;

    constructor(
        public themeService: CustomizerSettingsService,
        private router: Router
    ) {

        sessionStorage.removeItem('token')
        this.router.navigate(['/'])
    }

}
