import { Injectable } from '@angular/core';
import {Observable} from 'rxjs';
import {HttpClient, HttpHeaders} from '@angular/common/http';
import {Router} from '@angular/router';
import { environment } from './../environments/environment';

@Injectable({
  providedIn: 'root'
})
export class IndexService {
    static url = environment.apiHost;
    static api = "api/";

    static urlLogin = IndexService.url + IndexService.api + "login";
    static urlListePatients = IndexService.url + IndexService.api + "patients";
    static urlListeMedecins = IndexService.url + IndexService.api + "doctors";
    static urlAjoutMedecins = IndexService.url + IndexService.api + "doctors";
    static urlListeAdmins = IndexService.url + IndexService.api + "admins";
    static urlAjoutAdmins = IndexService.url + IndexService.api + "admins";
    static urlRegisterPatient = IndexService.url + IndexService.api + "register";
    static urlRv = IndexService.url + IndexService.api + "appointments";

    headers: any;
    constructor(public router: Router, private http : HttpClient) {

        this.headers = new HttpHeaders({
            'Content-Type': 'multipart/form-data; boundary=------some-random-characters',
            'Accept': '*'
        });
    }


    setFlashNotif(message = "") {
        if (message == "") {
            sessionStorage.setItem('notif', 'Opération effectuée avec succès.');
        } else {
            sessionStorage.setItem('notif', message);
        }
    }

    resetFlashNotif() {
        sessionStorage.removeItem('notif');
    }


    postDatas(url:any, datas:any=null): Observable<any> {
        return this.http.post(url, datas, {observe: 'response'});//END QUERY
    }

    listDatas(url:any, dataParams = {}): Observable<any> {
        return this.http.get(url, { headers: this.headers, params: dataParams});//END QUERY
    }

    delete(url:any): Observable<any> {
        return this.http.delete(url, { headers: this.headers, observe: 'response' });//END QUERY
    }
}
