import { HttpInterceptorFn } from '@angular/common/http';


export const interceptInterceptor: HttpInterceptorFn = (req, next) => {

    let token = sessionStorage.getItem('token');
    let isLoggedIn = token?true:false;
    if (isLoggedIn) {

        req=req.clone({ headers: req.headers.set('Authorization', 'Bearer ' + token)
                .set('Accept', '*/*')
        })
    }

    return next(req);
};
