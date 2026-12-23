# Sublytic

Sublytic est une application Laravel de gestion et d’analyse des abonnements SaaS. Elle centralise les clients, les plans, les abonnements, les indicateurs financiers et une API REST protégée par Laravel Sanctum.

## Fonctionnalités

- Authentification, inscription, profil et déconnexion.
- Page d’accueil avec présentation des fonctionnalités et accès au compte.
- Interface responsive pour l’authentification et le tableau de bord.
- Logo Sublytic et photo de profil personnalisable.
- Photos de profil avec validation du format et de la taille.
- Indicateurs du tableau de bord : MRR, abonnés actifs, résiliations et nouvelles inscriptions.
- Graphique Chart.js du MRR, de l’ARR et de l’activité mensuelle.
- Activité récente, derniers abonnements et classement des offres par revenu actif.
- Filtres combinés par plan et période.
- Export CSV UTF-8 avec BOM, compatible Excel et LibreOffice.
- API Sanctum pour les clients et les statistiques.

## Technologies

- Laravel 13 et PHP 8.3
- MySQL / SQLite pour les tests
- Blade, Tailwind CSS 4 et Alpine.js
- Chart.js et Laravel Sanctum
- PHPUnit

## Installation

```bash
git clone https://github.com/tahina2/saas-dashboard.git
cd saas-dashboard
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run dev
php artisan serve
```

Pour MySQL, configurez `.env` :

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=saas_dashboard
DB_USERNAME=root
DB_PASSWORD=
```

Les photos de profil sont stockées sur le disque public Laravel. `php artisan storage:link` rend les images téléversées accessibles dans l’interface.

## Dashboard

Le tableau de bord est disponible sur `/dashboard` après authentification. Les filtres combinables sont `?plan_id=1` et `?days=30`. L’export reprend les mêmes paramètres, par exemple :

```text
/subscriptions/export?plan_id=1&days=30
```

## API REST

L’API accepte et renvoie du JSON. Les routes de données sont protégées par Laravel Sanctum et attendent un jeton personnel dans l’en-tête `Authorization`.

### Créer un jeton de test

Il n’existe pas encore d’écran Sublytic pour créer ou gérer des jetons API. Pour un essai local, créez un jeton pour un utilisateur existant depuis la console Laravel :

```bash
php artisan tinker
```

Dans Tinker, exécutez :

```php
$user = App\Models\User::where('email', 'owner@example.com')->firstOrFail();
$token = $user->createToken('integration-test')->plainTextToken;
$token;
```

Remplacez l’adresse par celle de votre utilisateur. Copiez le jeton affiché : sa valeur complète n’est renvoyée qu’à sa création. Gardez-le secret, ne le mettez jamais dans Git ou dans le code JavaScript d’un navigateur. Pour révoquer les jetons de test portant ce nom :

```php
$user->tokens()->where('name', 'integration-test')->delete();
```

En production, la création et la révocation devront être proposées par une interface sécurisée réservée à l’utilisateur authentifié.

### Authentification et routes disponibles

En local, l’URL de base est `http://127.0.0.1:8000`. En production, utilisez votre domaine HTTPS. Envoyez le jeton en tant que Bearer token avec les en-têtes JSON :

```http
Authorization: Bearer <VOTRE_JETON>
Accept: application/json
Content-Type: application/json
```

Toutes les routes ci-dessous nécessitent une authentification `auth:sanctum`.

| Méthode | Endpoint | Fonction |
|---|---|---|
| GET | `/api/user` | Vérifie le jeton et renvoie l’utilisateur authentifié |
| GET | `/api/customers` | Liste paginée des clients (15 par page) |
| GET | `/api/customers/{id}` | Détails d’un client |
| POST | `/api/customers` | Création d’un client |
| PATCH/PUT | `/api/customers/{id}` | Modification d’un client |
| DELETE | `/api/customers/{id}` | Suppression d’un client |
| GET | `/api/stats` | Statistiques SaaS |

La création d’un client requiert `name` et `email` ; `company` est facultatif. L’adresse e-mail doit être unique. Une création réussie renvoie `201 Created`, une suppression réussie `204 No Content` et les erreurs de validation `422 Unprocessable Content`. Les réponses clients sont enveloppées dans `data` ; les listes contiennent aussi les liens et les informations de pagination.

Vérifier le jeton :

```bash
curl -i http://127.0.0.1:8000/api/user \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <VOTRE_JETON>"
```

Créer un client :

```bash
curl -i -X POST http://127.0.0.1:8000/api/customers \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <VOTRE_JETON>" \
  -H "Content-Type: application/json" \
  -d '{"name":"Client exemple","email":"client@example.com","company":"Société exemple"}'
```

- Succès : `201 Created`, avec le client créé en JSON.
- Si `name` ou `email` manque : `422 Unprocessable Content`, avec le détail des erreurs.

## Captures d'écran

### Page d'accueil

![Page d'accueil Sublytic](docs/screenshots/landing-page.png)

### Aperçu des indicateurs

![Aperçu de la performance et des revenus](docs/screenshots/performance-overview.png)

### Connexion

![Écran de connexion](docs/screenshots/login.png)

### Inscription

![Écran de création de compte](docs/screenshots/register.png)

### Tableau de bord

![Tableau de bord Sublytic](docs/screenshots/dashboard-interface.png)