# SaaS Dashboard

Tableau de bord SaaS développé avec Laravel : gestion de clients, visualisation des abonnements et API REST sécurisée par token.

## Fonctionnalités

- Authentification (inscription, connexion, réinitialisation du mot de passe, profil)
- Indicateurs clés : abonnés actifs, revenu mensuel, taux de résiliation
- Filtres par plan et par période, avec bouton de réinitialisation
- Graphique des nouveaux abonnements par mois (Chart.js)
- Liste des derniers abonnements (client et plan : Gratuit, Pro, Business)
- API REST pour gérer les clients, protégée par un token Bearer

## Technologies

- Laravel 13.45
- PHP 8.3
- MySQL
- Tailwind CSS, Vite, Chart.js

## Installation

1. Crée une base de données MySQL nommée `saas_dashboard` (avec Laragon : HeidiSQL ou phpMyAdmin).
2. Lance les commandes suivantes :

```bash
git clone https://github.com/tahina2/saas-dashboard.git
cd saas-dashboard
composer install
npm install
cp .env.example .env
php artisan key:generate
```

3. Dans le fichier `.env`, règle la connexion à la base :

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=saas_dashboard
DB_USERNAME=root
DB_PASSWORD=
```

4. Crée les tables, remplis-les de données de démonstration et démarre le site :

```bash
php artisan migrate --seed
npm run dev
php artisan serve
```

## Utilisation de l'API

Créer un client (`POST /api/customers`) :

```bash
curl -i -X POST http://127.0.0.1:8000/api/customers \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer VOTRE_TOKEN" \
  -d '{"name": "Test Client", "email": "test@exemple.com", "company": "Ma société"}'
```

- Succès : `201 Created`, avec le client créé en JSON.
- Si `name` ou `email` manque : `422 Unprocessable Content`, avec le détail des erreurs.

## Captures d'écran

![Dashboard](docs/screenshots/dashboard.png) 