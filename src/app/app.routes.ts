import { Routes } from '@angular/router';
import { DashboardComponent } from './dashboard/dashboard.component';
import { NotFoundComponent } from './not-found/not-found.component';
import {SignInComponent} from './authentication/sign-in/sign-in.component';
import {LogoutComponent} from './authentication/logout/logout.component';
import {AuthenticationComponent} from './authentication/authentication.component';
import {Medecin} from './pages/hopital/medecin/medecin.component';
import {NouveauComponent} from './pages/hopital/medecin/nouveau/nouveau.component';
import {ListeComponent} from './pages/hopital/medecin/liste/liste.component';
import {Patient} from './pages/hopital/patient/patient.component';
import {ListePatientComponent} from './pages/hopital/patient/liste/liste.component';
import {Users} from './pages/hopital/users/users.component';
import {ListeUsersComponent} from './pages/hopital/users/liste/liste.component';
import {NouveauUsersComponent} from './pages/hopital/users/nouveau/nouveau.component';
import {Rv} from './pages/hopital/rv/rv.component';
import {ListeRvComponent} from './pages/hopital/rv/liste/liste.component';
import {SignUpComponent} from './authentication/sign-up/sign-up.component';
import {NouveauRvComponent} from './pages/hopital/rv/nouveau/nouveau.component';

export const routes: Routes = [
    {
        path: 'dashboard',
        component: DashboardComponent,
        children: [
            {
                path: 'medecin',
                component: Medecin,
                children: [
                    {path: '', component: ListeComponent},
                    {path: 'nouveau', component: NouveauComponent}
                ]
            },
            {
                path: 'patient',
                component: Patient,
                children: [
                    {path: '', component: ListePatientComponent}
                ]
            },
            {
                path: 'admin',
                component: Users,
                children: [
                    {path: '', component: ListeUsersComponent},
                    {path: 'nouveau', component: NouveauUsersComponent}
                ]
            },
            {
                path: 'rv',
                component: Rv,
                children: [
                    {path: '', component: ListeRvComponent},
                    {path: 'nouveau', component: NouveauRvComponent}
                ]
            }
        ]
    },
    {
        path: 'authentication',
        component: AuthenticationComponent,
        children: [
            {path: '', component: SignInComponent},
            {path: 'logout', component: LogoutComponent},
            {path: 'register', component: SignUpComponent}
        ]
    },
    // Here add new pages component
    {path: '', component: SignInComponent},
    {path: '**', component: NotFoundComponent} // This line will remain down from the whole pages component list
];
