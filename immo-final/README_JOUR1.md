# Immo Premium — Backend Laravel (Jour 1)

## Commandes à lancer dans ton terminal

```bash
# 1. Aller dans le dossier du projet
cd immobilier-backend

# 2. Installer Sanctum (si pas encore fait)
composer require laravel/sanctum

# 3. Publier la config Sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# 4. Vider le cache
php artisan config:clear

# 5. Créer les tables + données (20 biens, 3 users)
php artisan migrate:fresh --seed

# 6. Lancer le serveur
php artisan serve
```

## Tester que tout marche

Ouvre dans ton navigateur :
- http://localhost:8000/api/properties          → liste des 20 biens en JSON
- http://localhost:8000/api/properties/featured → biens mis en avant
- http://localhost:8000/api/properties/map      → coordonnées GPS
- http://localhost:8000/api/properties/1        → détail du bien #1
- http://localhost:8000/dashboard/agent         → tableau de bord Blade

## Tester le login avec Postman ou Thunder Client

POST http://localhost:8000/api/login
Content-Type: application/json
Body: { "email": "client@immo.com", "password": "password" }

## Comptes de test
| Email | Mot de passe | Rôle |
|---|---|---|
| admin@immo.com | password | admin |
| agent@immo.com | password | agent |
| client@immo.com | password | client |

## Fichiers ajoutés/modifiés dans ce projet

| Fichier | Nouveau/Modifié |
|---|---|
| app/Models/User.php | Modifié (+ HasApiTokens, rôles, relations) |
| app/Models/Agency.php | Nouveau |
| app/Models/Property.php | Nouveau |
| app/Models/PropertyImage.php | Nouveau |
| app/Models/Appointment.php | Nouveau |
| app/Models/Favorite.php | Nouveau |
| app/Http/Controllers/API/AuthController.php | Nouveau |
| app/Http/Controllers/API/PropertyController.php | Nouveau |
| app/Http/Controllers/DashboardController.php | Nouveau |
| database/migrations/2024_01_01_000001_create_agencies_table.php | Nouveau |
| database/migrations/2024_01_01_000002_create_users_table.php | Remplace l'ancien |
| database/migrations/2024_01_01_000003_create_properties_table.php | Nouveau |
| database/migrations/2024_01_01_000004_create_appointments_favorites_images_messages.php | Nouveau |
| database/migrations/2024_01_01_000005_create_personal_access_tokens_table.php | Nouveau |
| database/seeders/DatabaseSeeder.php | Remplacé (20 biens) |
| routes/api.php | Nouveau |
| routes/web.php | Modifié |
| bootstrap/app.php | Modifié (+ routes API + Sanctum) |
| resources/views/dashboard/agent.blade.php | Nouveau |
| .env | Modifié (APP_NAME + mail) |
| composer.json | Modifié (+ sanctum) |
