# SoloTrade - Plateforme SaaS de Gestion de Stock & Boutique en Ligne

![Laravel](https://img.shields.io/badge/Laravel-12-red)
![Vue.js](https://img.shields.io/badge/Vue.js-3-green)
![PHP](https://img.shields.io/badge/PHP-8.4-blue)
![License](https://img.shields.io/badge/License-MIT-yellow)

Une plateforme SaaS moderne et complète pour la gestion de stock multitenant avec boutiques en ligne pour les fournisseurs et revendeurs.

## 🚀 Fonctionnalités Principales

### 🏢 Multitenancy
- Architecture multitenant avec sous-domaines isolés
- Chaque fournisseur dispose de son propre espace et base de données logique
- Support des domaines personnalisés
- Gestion des plans (Free, Starter, Professional, Enterprise)

### 📦 Gestion de Stock Avancée
- Suivi en temps réel des niveaux de stock
- Support multi-entrepôts et emplacements
- Gestion par lots (FIFO/LIFO) et numéros de série
- Alertes automatiques de stock faible
- Mouvements de stock détaillés (entrées, sorties, transferts, ajustements)
- Réservation automatique lors des commandes

### 🛒 Commandes B2B
- Workflow complet (Brouillon → Préparé → Expédié → Livré)
- Gestion des statuts de paiement
- Génération automatique de factures
- Tracking de livraison
- Support des retours et remboursements
- Historique complet des commandes

### 💰 Finances & Comptabilité
- Journal des transactions (revenus et dépenses)
- Génération de factures PDF
- Rapprochement automatique des paiements
- Intégrations: Stripe, PayPal, Paystack, Flutterwave
- Rapports de cashflow et balance
- Export comptable (CSV/Excel)

### 🎨 Templates Personnalisables
- Système de templates pour pages publiques des fournisseurs
- Support Tailwind CSS et Bootstrap
- Shortcodes dynamiques (`{{store.name}}`, `{{store.logo}}`, etc.)
- Prévisualisation en temps réel
- Éditeur de templates pour super-admin
- Mapping de champs personnalisé

### 🌍 Multilingue (i18n)
- Support complet français, anglais, espagnol
- Fichiers de traduction JSON
- Interface utilisateur multilingue
- Emails transactionnels traduits
- Sélection de langue par tenant

### 🔐 Authentification & Sécurité
- Laravel Sanctum pour l'API
- Support 2FA (TOTP)
- Gestion des rôles et permissions (RBAC)
- Tokens d'API sécurisés
- Logs d'activité complets

### 📊 Analytics & Rapports
- Dashboard avec KPIs en temps réel
- Graphiques de ventes et revenus
- Analyse des produits les plus vendus
- Rapports d'inventaire
- Export PDF et CSV

### 🔗 API REST & Webhooks
- API complète documentée
- Webhooks pour événements (order.created, stock.low, etc.)
- Authentification OAuth2
- Rate limiting
- Logs de webhooks

### 📥 Import / Export
- Import CSV/Excel pour produits, clients, stock
- Export de données en masse
- Templates d'import
- Validation et rapport d'erreurs

## 📋 Prérequis

- PHP 8.4+
- Composer 2.8+
- Node.js 18+ & NPM
- MySQL 8.0+ ou MariaDB 10.5+
- Redis (pour cache et queues)

### Pour XAMPP (Windows/Mac/Linux)

1. **PHP 8.4** installé avec extensions:
   - `php-mysql`, `php-xml`, `php-mbstring`, `php-curl`
   - `php-zip`, `php-bcmath`, `php-intl`, `php-gd`
   - `php-redis`

2. **MySQL/MariaDB** via XAMPP

3. **Redis** (optionnel mais recommandé)

## 🛠️ Installation

### 1. Cloner le repository

```bash
git clone https://github.com/Yotokod/solotrade.git
cd solotrade/backend
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Installer les dépendances Node.js

```bash
npm install
```

### 4. Configuration de l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

Modifiez `.env` avec vos paramètres:

```env
APP_NAME=SoloTrade
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=solotrade
DB_USERNAME=root
DB_PASSWORD=

# Redis (optionnel)
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null

# Stripe
STRIPE_KEY=your_stripe_key
STRIPE_SECRET=your_stripe_secret
STRIPE_WEBHOOK_SECRET=your_webhook_secret

# Paystack (pour l'Afrique)
PAYSTACK_PUBLIC_KEY=your_paystack_public_key
PAYSTACK_SECRET_KEY=your_paystack_secret_key

# Twilio (SMS)
TWILIO_SID=your_twilio_sid
TWILIO_AUTH_TOKEN=your_twilio_token
TWILIO_FROM=your_phone_number

# Pusher (notifications temps réel)
PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=eu
```

### 5. Créer la base de données

Dans MySQL:

```sql
CREATE DATABASE solotrade CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Exécuter les migrations

```bash
php artisan migrate
```

### 7. Seed les données (optionnel)

```bash
php artisan db:seed
```

### 8. Publier les assets

```bash
php artisan storage:link
php artisan vendor:publish --tag=public
```

### 9. Compiler les assets frontend

**Développement:**
```bash
npm run dev
```

**Production:**
```bash
npm run build
```

### 10. Lancer le serveur

**Avec PHP built-in server:**
```bash
php artisan serve
```

**Avec XAMPP:**
- Placez le projet dans `htdocs/solotrade`
- Accédez via `http://localhost/solotrade/backend/public`

**Avec Laravel Sail (Docker - recommandé pour production):**
```bash
./vendor/bin/sail up
```

## 🏗️ Architecture

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/          # Contrôleurs API REST
│   │   ├── Middleware/       # Middleware (tenancy, auth, etc.)
│   │   └── Requests/         # Form requests
│   ├── Models/               # Modèles Eloquent
│   ├── Services/             # Logique métier
│   └── Providers/
├── config/
│   ├── tenancy.php          # Configuration multitenancy
│   ├── permission.php       # Configuration RBAC
│   └── sanctum.php          # Configuration API
├── database/
│   ├── migrations/          # Migrations centrales
│   │   └── tenant/         # Migrations par tenant
│   ├── seeders/
│   └── factories/
├── resources/
│   ├── js/
│   │   ├── pages/          # Pages Vue.js
│   │   ├── components/     # Composants réutilisables
│   │   ├── router/         # Vue Router
│   │   └── stores/         # Pinia stores
│   ├── css/
│   ├── views/              # Vues Blade (SPA loader)
│   └── lang/               # Fichiers de traduction JSON
├── routes/
│   ├── api.php             # Routes API
│   ├── web.php             # Routes web
│   └── tenant.php          # Routes spécifiques aux tenants
├── storage/
│   ├── app/
│   │   └── tenants/        # Fichiers par tenant
│   └── logs/
└── tests/
```

## 📚 Documentation API

L'API REST est disponible sous `/api/v1`.

### Authentification

Toutes les requêtes authentifiées nécessitent un token Bearer:

```http
Authorization: Bearer {token}
```

### Endpoints principaux

#### Authentification
- `POST /api/v1/auth/register` - Inscription
- `POST /api/v1/auth/login` - Connexion
- `POST /api/v1/auth/logout` - Déconnexion
- `GET /api/v1/auth/user` - Utilisateur connecté

#### Produits
- `GET /api/v1/products` - Liste des produits
- `POST /api/v1/products` - Créer un produit
- `GET /api/v1/products/{id}` - Détails d'un produit
- `PUT /api/v1/products/{id}` - Mettre à jour
- `DELETE /api/v1/products/{id}` - Supprimer

#### Commandes
- `GET /api/v1/orders` - Liste des commandes
- `POST /api/v1/orders` - Créer une commande
- `GET /api/v1/orders/{id}` - Détails
- `POST /api/v1/orders/{id}/confirm` - Confirmer
- `POST /api/v1/orders/{id}/ship` - Expédier

#### Stock
- `GET /api/v1/stock/levels` - Niveaux de stock
- `POST /api/v1/stock/adjust` - Ajuster le stock
- `POST /api/v1/stock/transfer` - Transférer
- `GET /api/v1/stock/alerts` - Alertes stock faible

#### Finances
- `GET /api/v1/transactions` - Transactions
- `GET /api/v1/invoices` - Factures
- `GET /api/v1/payments` - Paiements

Pour la documentation complète, consultez `/docs/api`.

## 🧪 Tests

```bash
# Tests unitaires
php artisan test

# Tests avec couverture
php artisan test --coverage

# Tests spécifiques
php artisan test --filter ProductTest
```

## 🐳 Docker

Le projet inclut une configuration Docker complète:

```bash
# Démarrer avec Sail
./vendor/bin/sail up -d

# Arrêter
./vendor/bin/sail down

# Commandes Artisan
./vendor/bin/sail artisan migrate

# Commandes Composer
./vendor/bin/sail composer install

# Commandes NPM
./vendor/bin/sail npm run dev
```

### docker-compose.yml

Services inclus:
- **Laravel** (PHP 8.4)
- **MySQL** 8.0
- **Redis** 7
- **Mailhog** (test emails)
- **Node** (build assets)

## 🔄 Workflows Git

### Branches principales
- `main` - Production
- `develop` - Développement
- `feature/*` - Nouvelles fonctionnalités
- `bugfix/*` - Corrections

### Commits

Utilisez des commits conventionnels:

```
feat: ajouter gestion des lots
fix: corriger calcul de stock
docs: mettre à jour README
style: formater code
refactor: restructurer services
test: ajouter tests produits
chore: mise à jour dépendances
```

## 📦 Déploiement

### Production avec Laravel Forge

1. Connectez votre serveur à Forge
2. Configurez les variables d'environnement
3. Configurez les déploiements automatiques depuis GitHub
4. Activez le SSL (Let's Encrypt)
5. Configurez les workers pour les queues

### Production manuelle

```bash
# Sur le serveur
git pull origin main
composer install --optimize-autoloader --no-dev
npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart
```

### Variables d'environnement production

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Base de données production
DB_CONNECTION=mysql
DB_HOST=your_db_host
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_secure_password

# Cache & Sessions
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
```

## 🤝 Contribution

Les contributions sont les bienvenues ! Suivez ces étapes:

1. Fork le projet
2. Créez une branche (`git checkout -b feature/AmazingFeature`)
3. Commit vos changements (`git commit -m 'feat: add amazing feature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

## 👥 Équipe

- **Développeur Principal** - [Yotokod](https://github.com/Yotokod)

## 📞 Support

- **Email**: support@solotrade.com
- **Documentation**: https://docs.solotrade.com
- **Issues**: https://github.com/Yotokod/solotrade/issues

## 🎯 Roadmap

- [x] MVP avec multitenancy
- [x] Gestion de stock avancée
- [x] Système de commandes B2B
- [x] Finances & facturation
- [x] Templates personnalisables
- [x] Multilingue
- [ ] Application mobile (React Native)
- [ ] Intégrations marketplaces (Amazon, eBay)
- [ ] Intelligence artificielle pour prévisions de stock
- [ ] Analytics avancés avec ML
- [ ] WhatsApp Business integration
- [ ] Application POS (Point of Sale)

## 📸 Captures d'écran

### Dashboard
![Dashboard](docs/images/dashboard.png)

### Gestion des produits
![Products](docs/images/products.png)

### Commandes
![Orders](docs/images/orders.png)

---

**Développé avec ❤️ en utilisant Laravel & Vue.js**
