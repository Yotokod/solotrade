# Guide d'Installation - SoloTrade SaaS

Ce guide vous accompagne pas à pas pour installer SoloTrade sur votre machine locale avec XAMPP.

## 📋 Table des Matières

1. [Prérequis](#prérequis)
2. [Installation XAMPP](#installation-xampp)
3. [Configuration PHP](#configuration-php)
4. [Installation du Projet](#installation-du-projet)
5. [Configuration de la Base de Données](#configuration-de-la-base-de-données)
6. [Lancement de l'Application](#lancement-de-lapplication)
7. [Dépannage](#dépannage)

## 🔧 Prérequis

Avant de commencer, assurez-vous d'avoir :

- **XAMPP 8.2+** avec PHP 8.2 ou supérieur
- **Composer** (gestionnaire de dépendances PHP)
- **Node.js 18+** et **NPM**
- Au moins **2 GB** d'espace disque libre
- Connexion Internet pour télécharger les dépendances

## 📥 Installation XAMPP

### Windows

1. Téléchargez XAMPP depuis [https://www.apachefriends.org](https://www.apachefriends.org)
2. Exécutez l'installateur
3. Sélectionnez les composants :
   - ✅ Apache
   - ✅ MySQL
   - ✅ PHP
   - ✅ phpMyAdmin
4. Installez dans `C:\xampp`

### Mac / Linux

```bash
# Mac avec Homebrew
brew install --cask xampp

# Linux
chmod +x xampp-linux-x64-installer.run
sudo ./xampp-linux-x64-installer.run
```

## ⚙️ Configuration PHP

### 1. Activer les Extensions PHP

Ouvrez le fichier `php.ini` (dans XAMPP : `C:\xampp\php\php.ini`)

Décommentez (retirez le `;` devant) ces lignes :

```ini
extension=curl
extension=fileinfo
extension=gd
extension=intl
extension=mbstring
extension=exif
extension=mysqli
extension=openssl
extension=pdo_mysql
extension=zip
```

### 2. Augmenter les Limites

Modifiez ces valeurs dans `php.ini` :

```ini
max_execution_time = 300
max_input_time = 300
memory_limit = 512M
post_max_size = 128M
upload_max_filesize = 128M
```

### 3. Redémarrer Apache

Dans le XAMPP Control Panel, cliquez sur "Stop" puis "Start" pour Apache.

## 📦 Installation du Projet

### 1. Cloner le Repository

```bash
# Ouvrez un terminal dans le dossier htdocs de XAMPP
cd C:\xampp\htdocs    # Windows
# ou
cd /Applications/XAMPP/htdocs    # Mac
# ou
cd /opt/lampp/htdocs    # Linux

# Clonez le projet
git clone https://github.com/Yotokod/solotrade.git
cd solotrade/backend
```

### 2. Installer Composer (si non installé)

**Windows :**
Téléchargez et installez depuis [https://getcomposer.org/download/](https://getcomposer.org/download/)

**Mac :**
```bash
brew install composer
```

**Linux :**
```bash
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php
sudo mv composer.phar /usr/local/bin/composer
php -r "unlink('composer-setup.php');"
```

### 3. Installer les Dépendances PHP

```bash
cd C:\xampp\htdocs\solotrade\backend
composer install
```

⏱️ *Cette étape peut prendre 5-10 minutes*

### 4. Installer Node.js & NPM (si non installé)

Téléchargez depuis [https://nodejs.org](https://nodejs.org) (version LTS recommandée)

### 5. Installer les Dépendances JavaScript

```bash
npm install
```

⏱️ *Cette étape peut prendre 5-10 minutes*

## 🗄️ Configuration de la Base de Données

### 1. Démarrer MySQL

Dans le XAMPP Control Panel :
- Cliquez sur "Start" à côté de MySQL
- Attendez que le statut devienne vert

### 2. Créer la Base de Données

Ouvrez [http://localhost/phpmyadmin](http://localhost/phpmyadmin) dans votre navigateur

1. Cliquez sur l'onglet "SQL"
2. Copiez-collez cette commande :

```sql
CREATE DATABASE solotrade CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

3. Cliquez sur "Exécuter"

### 3. Configurer le Fichier .env

Le fichier `.env` a déjà été créé. Ouvrez-le et vérifiez ces lignes :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=solotrade
DB_USERNAME=root
DB_PASSWORD=
```

*Note : Par défaut, XAMPP n'a pas de mot de passe MySQL*

### 4. Générer la Clé d'Application

```bash
php artisan key:generate
```

### 5. Exécuter les Migrations

```bash
php artisan migrate
```

Vous devriez voir :
```
Migration table created successfully.
Migrating: 2025_10_01_000001_create_tenants_table
Migrated:  2025_10_01_000001_create_tenants_table (XX.XXms)
...
```

### 6. (Optionnel) Générer des Données de Test

```bash
php artisan db:seed
```

## 🚀 Lancement de l'Application

Vous avez **deux options** pour lancer l'application :

### Option 1 : Serveur PHP Intégré (Recommandé pour développement)

```bash
# Terminal 1 : Serveur Laravel
php artisan serve

# Terminal 2 : Compilation des assets (dans un nouveau terminal)
npm run dev
```

Accédez à : [http://localhost:8000](http://localhost:8000)

### Option 2 : Via Apache (XAMPP)

1. **Créer un VirtualHost** (optionnel mais recommandé)

Ouvrez `C:\xampp\apache\conf\extra\httpd-vhosts.conf` et ajoutez :

```apache
<VirtualHost *:80>
    ServerName solotrade.local
    DocumentRoot "C:/xampp/htdocs/solotrade/backend/public"
    
    <Directory "C:/xampp/htdocs/solotrade/backend/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

2. **Modifier le fichier hosts**

Windows : `C:\Windows\System32\drivers\etc\hosts`
Mac/Linux : `/etc/hosts`

Ajoutez cette ligne :
```
127.0.0.1    solotrade.local
```

3. **Redémarrer Apache** dans XAMPP Control Panel

4. **Compiler les Assets**

```bash
npm run build
```

Accédez à : [http://solotrade.local](http://solotrade.local)

**OU** directement via : [http://localhost/solotrade/backend/public](http://localhost/solotrade/backend/public)

## 🎉 Premiers Pas

### Créer un Compte

1. Accédez à la page d'inscription
2. Remplissez le formulaire :
   - Nom : Votre nom
   - Email : votre@email.com
   - Mot de passe : minimum 8 caractères
3. Cliquez sur "Créer mon compte"

Vous serez automatiquement connecté et redirigé vers le dashboard !

### Explorer les Fonctionnalités

- 📦 **Produits** : Gérez votre catalogue
- 🛒 **Commandes** : Suivez vos ventes
- 📊 **Stock** : Surveillez vos inventaires
- 🏢 **Entrepôts** : Gérez vos emplacements
- 💰 **Finances** : Consultez vos revenus
- ⚙️ **Paramètres** : Configurez votre compte

## 🔧 Dépannage

### Erreur : "Class 'PDO' not found"

**Solution :** Activez l'extension PDO dans `php.ini`

```ini
extension=pdo_mysql
```

Redémarrez Apache.

### Erreur : "vendor/autoload.php not found"

**Solution :** Exécutez `composer install` dans le dossier `backend/`

### Page blanche / Erreur 500

**Solution :**

1. Activez le mode debug dans `.env` :
```env
APP_DEBUG=true
```

2. Vérifiez les permissions :

Windows (PowerShell en admin) :
```powershell
icacls "C:\xampp\htdocs\solotrade\backend\storage" /grant Everyone:F /t
icacls "C:\xampp\htdocs\solotrade\backend\bootstrap\cache" /grant Everyone:F /t
```

Mac/Linux :
```bash
chmod -R 775 storage bootstrap/cache
```

### Erreur : "npm command not found"

**Solution :** Installez Node.js depuis [https://nodejs.org](https://nodejs.org)

### MySQL ne démarre pas

**Solutions :**

1. Vérifiez qu'aucun autre service n'utilise le port 3306
2. Dans XAMPP, cliquez sur "Config" → "my.ini" et changez le port si nécessaire :
```ini
port=3307
```

3. Mettez à jour `.env` :
```env
DB_PORT=3307
```

### Les styles CSS ne s'affichent pas

**Solution :**

Avec `php artisan serve` :
```bash
npm run dev
```

Avec Apache :
```bash
npm run build
```

## 📞 Besoin d'Aide ?

- 📧 Email : support@solotrade.com
- 🐛 Issues GitHub : [https://github.com/Yotokod/solotrade/issues](https://github.com/Yotokod/solotrade/issues)
- 📖 Documentation : [README.md](README.md)

## 🎓 Ressources Utiles

- [Documentation Laravel](https://laravel.com/docs)
- [Documentation Vue.js](https://vuejs.org/)
- [Documentation XAMPP](https://www.apachefriends.org/docs/)
- [Tutoriels PHP](https://www.php.net/manual/fr/)

---

**✨ Bon développement avec SoloTrade !**
