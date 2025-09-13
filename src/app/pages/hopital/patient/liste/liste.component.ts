import {Component, ViewChild} from '@angular/core';
import {CustomizerSettingsService} from '../../../../customizer-settings/customizer-settings.service';
import {IndexService} from '../../../../index-service';
import {MatPaginator, MatPaginatorModule} from '@angular/material/paginator';
import {NgFor} from '@angular/common';
import {MatCardModule} from '@angular/material/card';
import {MatButtonModule} from '@angular/material/button';
import {MatMenuModule} from '@angular/material/menu';
import {MatTableModule} from '@angular/material/table';
import {RouterLink} from '@angular/router';
import {FormsModule, ReactiveFormsModule} from '@angular/forms';

@Component({
    selector: 'app-liste-patient',
    imports: [NgFor,MatCardModule, MatButtonModule, MatMenuModule, MatTableModule, MatPaginatorModule, RouterLink, FormsModule, ReactiveFormsModule],
    templateUrl: './liste.component.html',
    styleUrl: './liste.component.scss'
})
export class ListePatientComponent {
    protected listData: any;
    protected total: any;
    protected notif: string = "";
    protected loader: string = "";

    constructor(
        public themeService: CustomizerSettingsService,
        private indexService: IndexService
    ) {}

    ngOnInit() {
        this.getList();
    }

    @ViewChild(MatPaginator) paginator!: MatPaginator;

    private getList() {
        this.indexService.listDatas(IndexService.urlListePatients).subscribe(
            (data) => {
                if (data) {
                    this.listData = data.patients;
                    //this.total = data.total;

                    console.log(this.listData)

                    this.notif = "";
                    this.loader = "";
                }
            },
            (error) => {
                this.notif = "";
                this.loader = "Erreur de chargement.";
                console.log(error);
            }
        );//END QUERY
    }
}
