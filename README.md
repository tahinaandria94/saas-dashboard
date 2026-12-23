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

`/api/stats` accepte ces filtres facultatifs :

- `/api/stats`
- `/api/stats?plan_id=1`
- `/api/stats?days=30`
- `/api/stats?plan_id=1&days=30`

### Connexion à Shopify ou à un autre service

L’API actuelle permet à un programme externe d’appeler Sublytic avec un jeton Sanctum. Elle ne connecte pas encore Sublytic à Shopify et ne fournit pas de flux OAuth, de synchronisation automatique ou de réception de webhooks Shopify.

Une intégration native à la manière d’une application Shopify nécessite un flux distinct : l’utilisateur autorise l’application sur la plateforme, le service échange le code d’autorisation contre un jeton du fournisseur et le conserve de manière sécurisée, puis synchronise les données au moyen de l’API du fournisseur et, si nécessaire, de webhooks vérifiés. Les autres plateformes ont leurs propres mécanismes d’autorisation et leurs propres API. Il faudra développer ces étapes et définir la correspondance avec les clients, plans et abonnements Sublytic.

> **Limite importante avant toute intégration réelle :** les clients et les statistiques ne sont actuellement pas isolés par utilisateur, compte ou boutique. Un jeton Sanctum valide peut donc accéder aux données globales de cette installation, et non à un espace dédié à une boutique. Cette API convient aux essais dans un environnement de développement avec des données de test ; ne l’exposez pas à plusieurs clients ou boutiques en production avant d’ajouter l’isolation des données, des permissions adaptées, la gestion sécurisée des jetons et les protections propres aux webhooks.

## Aperçus de l’interface

### Page d’accueil

![Page d’accueil Sublytic](docs/screenshots/landing-page.png)

### Aperçu des indicateurs

![Aperçu de la performance sur la page d’accueil](docs/screenshots/performance-overview.png)

### Connexion

![Écran de connexion](docs/screenshots/login.png)

### Inscription

![Écran de création de compte](docs/screenshots/register.png)

### Tableau de bord

![Tableau de bord Sublytic](docs/screenshots/dashboard-interface.png)

## Tests

```bash
php artisan test --compact
npm run build
vendor/bin/pint --dirty --format agent
```

## Git

Les fonctionnalités sont livrées sous forme de commits fonctionnels distincts. Le fichier `.env`, les dépendances locales et les artefacts temporaires doivent rester hors du dépôt.
