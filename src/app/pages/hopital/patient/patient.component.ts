import {Component, ViewChild} from '@angular/core';
import {CustomizerSettingsService} from '../../../customizer-settings/customizer-settings.service';
import {IndexService} from '../../../index-service';
import {MatTableDataSource, MatTableModule} from '@angular/material/table';
import {MatPaginator, MatPaginatorModule} from '@angular/material/paginator';
import {NgFor} from '@angular/common';
import {MatCardModule} from '@angular/material/card';
import {MatButtonModule} from '@angular/material/button';
import {MatMenuModule} from '@angular/material/menu';
import {RouterLink, RouterOutlet} from '@angular/router';
import {FormsModule, ReactiveFormsModule} from '@angular/forms';

@Component({
    selector: 'app-patient',
    imports: [RouterOutlet],
    templateUrl: './patient.component.html',
    styleUrl: './patient.component.scss'
})
export class Patient {
}
