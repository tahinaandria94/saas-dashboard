# Sublytic

Sublytic est une application Laravel de gestion et d’analyse des abonnements SaaS. Elle centralise les clients, les plans, les abonnements, les indicateurs financiers et une API REST protégée par Laravel Sanctum.

## Fonctionnalités

- Authentification, inscription, profil et déconnexion.
- Page d’accueil Sublytic avec présentation des fonctionnalités et accès direct au compte.
- Écrans d’authentification responsives et cohérents avec l’identité Sublytic.
- Tableau de bord responsive avec MRR, abonnés actifs, résiliations et nouvelles inscriptions.
- Graphique Chart.js du MRR, de l’ARR et de l’activité mensuelle.
- Activité récente, derniers abonnements et classement des offres par revenu actif.
- Filtres combinés par plan et période.
- Liste des dix abonnements les plus récents.
- Export CSV UTF-8 avec BOM, compatible Excel et LibreOffice.
- API Sanctum pour les clients et les statistiques.
- Agent Copilot personnalisé dans `.github/agents/saas-dashboard.agent.md`.

## Technologies

- Laravel 13
- PHP 8.3
- MySQL / SQLite pour les tests
- Blade, Tailwind CSS 4 et Alpine.js
- Chart.js
- Laravel Sanctum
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

## Dashboard

Le tableau de bord est disponible sur `/dashboard` après authentification.

Les filtres peuvent être appliqués avec :

- `?plan_id=1`
- `?days=30`
- `?plan_id=1&days=30`

L’export reprend les mêmes filtres :

```text
/subscriptions/export?plan_id=1&days=30
```

## API REST

Toutes les routes API ci-dessous utilisent `auth:sanctum`.

| Méthode | Endpoint | Fonction |
|---|---|---|
| GET | `/api/customers` | Liste paginée des clients |
| GET | `/api/customers/{id}` | Détails d’un client |
| POST | `/api/customers` | Création d’un client |
| PATCH/PUT | `/api/customers/{id}` | Modification d’un client |
| DELETE | `/api/customers/{id}` | Suppression d’un client |
| GET | `/api/stats` | Statistiques SaaS |

Ajoutez le jeton dans l’en-tête Bearer :

```bash
curl -i http://127.0.0.1:8000/api/customers \
  -H "Accept: application/json" \
  -H "Authorization: Bearer VOTRE_TOKEN"
```

Exemple de création :

```bash
curl -i -X POST http://127.0.0.1:8000/api/customers \
  -H "Accept: application/json" \
  -H "Authorization: Bearer VOTRE_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test Client","email":"test@example.com","company":"Société Test"}'
```

Filtres de `/api/stats` :

- `/api/stats`
- `/api/stats?plan_id=1`
- `/api/stats?days=30`
- `/api/stats?plan_id=1&days=30`

## Tests

```bash
php artisan test --compact
npm run build
vendor/bin/pint --dirty --format agent
```

## Capture du dashboard

![Dashboard](docs/screenshots/dashboard.png)

## Git

Les fonctionnalités sont livrées sous forme de commits fonctionnels distincts. Le fichier `.env`, les dépendances locales et les artefacts temporaires doivent rester hors du dépôt.
