# Hospital API v2 (PHP)

API REST en PHP minimal (PDO) — fonctionnalités complètes :
- Inscription / Connexion (token Bearer)
- Rôles : patient, doctor, admin
- Création de médecins (admin)
- Gestion des plages horaires (schedules) par médecin/admin
- Prise de rendez-vous par patient
- Validation / confirmation par médecin/admin
- Annulation par patient/doctor/admin

## Installation rapide
1. Importez `sql/schema.sql` dans votre base MySQL/MariaDB.
2. Configurez `src/config.php` (identifiants DB) ou utilisez variables d'environnement.
3. Placez le dossier dans votre serveur web (Apache / Nginx) ; `public` est le webroot.
4. Pour tests rapides : `php -S localhost:8000 -t public` depuis le dossier du projet.

## Auth
- `POST /api/register` -> email,password,full_name (role patient by default)
- `POST /api/login` -> email,password -> returns api_token
- Use header `Authorization: Bearer <api_token>` for protected routes.

## Endpoints principaux
See `public/index.php` for all routes and expected payloads.
