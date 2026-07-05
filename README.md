# Mxd Market - Site E-commerce

**Bien-être • Beauté • Performance**

Mxd Market est une boutique en ligne spécialisée dans la vente de produits de bien-être et de beauté au Sénégal. Ce projet est un site e-commerce complet développé en PHP pur avec MySQL.

---

## Fonctionnalités

### Front-office (Client)
- Page d'accueil avec slider, produits vedettes, catégories
- Catalogue/boutique avec filtres par catégorie et pagination
- Page détail produit avec images, description, produits similaires
- Panier d'achat (sessions PHP)
- Checkout avec choix de paiement (Wave ou Orange Money)
- Inscription et connexion client
- Espace client (profil, historique commandes)
- Pages À propos et Contact
- Design responsive (mobile-first)

### Back-office (Administration)
- Dashboard avec statistiques (ventes, commandes, clients)
- Gestion des produits (CRUD avec upload d'images)
- Gestion des catégories
- Gestion des commandes (voir détails, changer statut)
- Gestion des clients

### Paiements
- Intégration Wave (API)
- Intégration Orange Money (API)
- Pages de callback/confirmation
- Mode démonstration inclus (simulation de paiement)

### Sécurité
- Requêtes préparées PDO (anti-injection SQL)
- Hashage bcrypt des mots de passe
- Protection CSRF sur tous les formulaires
- Validation et nettoyage des entrées
- Headers de sécurité (.htaccess)

---

## Prérequis

- **XAMPP** (recommandé) ou **WAMP** ou tout serveur local avec :
  - PHP 7.4 ou supérieur (PHP 8.x recommandé)
  - MySQL 5.7 ou supérieur (ou MariaDB 10.x)
  - Apache avec mod_rewrite activé
- Un navigateur web moderne

---

## Installation pas à pas

### Étape 1 : Installer XAMPP (si pas déjà fait)

1. Téléchargez XAMPP depuis [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Installez-le sur votre ordinateur
3. Lancez le **XAMPP Control Panel**
4. Démarrez **Apache** et **MySQL** (cliquez sur "Start" pour chacun)

### Étape 2 : Copier les fichiers du projet

1. Décompressez le fichier `mxd_market.zip`
2. Copiez le dossier `mxd_market` dans le répertoire `htdocs` de XAMPP :
   - **Windows** : `C:\xampp\htdocs\`
   - **macOS** : `/Applications/XAMPP/htdocs/`
   - **Linux** : `/opt/lampp/htdocs/`

   Le chemin final doit être : `htdocs/mxd_market/`

### Étape 3 : Créer la base de données

1. Ouvrez votre navigateur et allez sur : **http://localhost/phpmyadmin**
2. Cliquez sur l'onglet **"SQL"** en haut
3. Copiez-collez le contenu du fichier `database.sql` (situé à la racine du projet)
4. Cliquez sur **"Exécuter"**

**Alternative :** Vous pouvez aussi :
1. Dans phpMyAdmin, cliquez sur **"Nouveau"** dans la colonne de gauche
2. Créez une base nommée `mxd_market` (encodage : utf8mb4_unicode_ci)
3. Sélectionnez la base `mxd_market`
4. Allez dans l'onglet **"Importer"**
5. Choisissez le fichier `database.sql` et cliquez sur **"Exécuter"**

### Étape 4 : Configurer la connexion à la base de données

Ouvrez le fichier `includes/config.php` et vérifiez les paramètres de connexion :

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mxd_market');
define('DB_USER', 'root');        // Utilisateur par défaut de XAMPP
define('DB_PASS', '');            // Mot de passe vide par défaut sur XAMPP
```

> **Note :** Sur XAMPP, l'utilisateur par défaut est `root` avec un mot de passe vide. Si vous avez configuré un mot de passe, modifiez `DB_PASS` en conséquence.

> **Pour WAMP :** L'utilisateur par défaut est aussi `root` avec un mot de passe vide.

### Étape 5 : Configurer l'URL du site

Dans le même fichier `includes/config.php`, vérifiez l'URL :

```php
define('SITE_URL', 'http://localhost/mxd_market');
```

Si vous avez placé le projet dans un sous-dossier différent, ajustez cette URL.

### Étape 6 : Vérifier les permissions (Linux/macOS uniquement)

```bash
chmod -R 755 /opt/lampp/htdocs/mxd_market/
chmod -R 777 /opt/lampp/htdocs/mxd_market/assets/uploads/
```

Sur Windows, cette étape n'est pas nécessaire.

### Étape 7 : Accéder au site

Ouvrez votre navigateur et allez sur :

- **Site public** : http://localhost/mxd_market/
- **Administration** : http://localhost/mxd_market/admin/

---

## Comptes de démonstration

### Administrateur
- **Email :** admin@mxdmarket.com
- **Mot de passe :** password

### Client
- **Email :** fatou@example.com
- **Mot de passe :** password

> **Note :** Les mots de passe de démonstration sont `password` (hash bcrypt standard de Laravel pour faciliter les tests). En production, changez immédiatement ces mots de passe.

---

## Configuration des paiements

### Wave

1. Créez un compte marchand sur [Wave Business](https://www.wave.com/business/)
2. Obtenez vos clés API depuis le dashboard Wave
3. Dans `includes/config.php`, remplacez :

```php
define('WAVE_API_KEY', 'VOTRE_CLE_API_WAVE');
define('WAVE_API_SECRET', 'VOTRE_SECRET_API_WAVE');
```

4. Configurez l'URL de callback dans votre dashboard Wave :
   `https://votredomaine.com/payments/wave_callback.php`

### Orange Money

1. Inscrivez-vous sur [Orange Developer](https://developer.orange.com/)
2. Créez une application et activez l'API Orange Money Web Payment
3. Dans `includes/config.php`, remplacez :

```php
define('OM_API_KEY', 'VOTRE_CLE_API_ORANGE_MONEY');
define('OM_API_SECRET', 'VOTRE_SECRET_API_ORANGE_MONEY');
define('OM_MERCHANT_KEY', 'VOTRE_MERCHANT_KEY_ORANGE_MONEY');
```

4. Configurez les URLs de notification dans votre dashboard Orange Developer

> **Mode démonstration :** Par défaut, les paiements fonctionnent en mode simulation. Les boutons "Simuler paiement réussi" permettent de tester le flux complet sans clés API réelles.

---

## Structure du projet

```
mxd_market/
├── admin/                    # Panel d'administration
│   ├── includes/
│   │   ├── admin_header.php
│   │   └── admin_footer.php
│   ├── index.php            # Dashboard
│   ├── products.php         # Liste des produits
│   ├── product_form.php     # Formulaire produit
│   ├── categories.php       # Gestion catégories
│   ├── orders.php           # Liste des commandes
│   ├── order_detail.php     # Détail commande
│   └── customers.php        # Liste des clients
├── assets/
│   ├── css/
│   │   ├── style.css        # CSS front-office
│   │   └── admin.css        # CSS back-office
│   ├── js/
│   │   ├── main.js          # JS front-office
│   │   └── admin.js         # JS back-office
│   ├── images/
│   │   ├── logo.jpg         # Logo Mxd Market
│   │   └── placeholder.svg  # Image par défaut
│   └── uploads/             # Images uploadées (produits)
├── includes/
│   ├── config.php           # Configuration (BDD, API, constantes)
│   ├── functions.php        # Fonctions utilitaires
│   ├── header.php           # Header commun
│   └── footer.php           # Footer commun
├── pages/
│   ├── shop.php             # Catalogue/boutique
│   ├── product.php          # Détail produit
│   ├── cart.php             # Panier
│   ├── checkout.php         # Page de commande
│   ├── about.php            # À propos
│   ├── contact.php          # Contact
│   ├── login.php            # Connexion
│   ├── register.php         # Inscription
│   ├── account.php          # Espace client
│   ├── orders.php           # Commandes client
│   └── logout.php           # Déconnexion
├── payments/
│   ├── wave_pay.php         # Initiation paiement Wave
│   ├── wave_return.php      # Retour succès Wave
│   ├── wave_cancel.php      # Annulation Wave
│   ├── wave_callback.php    # Webhook Wave
│   ├── om_pay.php           # Initiation paiement Orange Money
│   ├── om_return.php        # Retour succès OM
│   ├── om_cancel.php        # Annulation OM
│   └── om_callback.php      # Webhook OM
├── .htaccess                # Configuration Apache
├── database.sql             # Script SQL d'initialisation
├── index.php                # Page d'accueil
└── README.md                # Ce fichier
```

---

## Personnalisation

### Modifier les informations du site
Éditez `includes/config.php` pour changer :
- Nom, slogan, email, téléphone, adresse
- Frais de livraison et seuil de livraison gratuite
- URL du site

### Modifier les couleurs
Éditez `assets/css/style.css` et modifiez les variables CSS :
```css
:root {
    --gold: #C5A028;
    --black: #000000;
    /* ... */
}
```

### Ajouter des produits
1. Connectez-vous en tant qu'admin
2. Allez dans Administration > Produits > Ajouter un produit
3. Remplissez le formulaire et uploadez les images

---

## Mise en production

Pour déployer le site sur un serveur en ligne :

1. Uploadez tous les fichiers sur votre hébergement web via FTP
2. Créez la base de données MySQL sur votre hébergement
3. Importez le fichier `database.sql`
4. Modifiez `includes/config.php` avec les identifiants de votre serveur
5. Changez `SITE_URL` par votre nom de domaine
6. Configurez les clés API Wave et Orange Money
7. Changez les mots de passe des comptes admin
8. Vérifiez que le dossier `assets/uploads/` est accessible en écriture

---

## Dépannage

| Problème | Solution |
|----------|----------|
| Page blanche | Vérifiez que Apache et MySQL sont démarrés dans XAMPP |
| Erreur de connexion BDD | Vérifiez les identifiants dans `config.php` |
| Images non affichées | Vérifiez les permissions du dossier `assets/uploads/` |
| Erreur 404 | Vérifiez que le dossier est bien dans `htdocs/mxd_market/` |
| mod_rewrite non activé | Dans XAMPP, éditez `httpd.conf` et décommentez `LoadModule rewrite_module` |

---

## Technologies utilisées

- **PHP** (sans framework) - Backend
- **MySQL** - Base de données
- **HTML5 / CSS3** - Structure et style
- **JavaScript** (Vanilla) - Interactions
- **Font Awesome** - Icônes
- **Google Fonts** (Playfair Display, Poppins) - Typographie

---

## Licence

Ce projet est la propriété de Mxd Market. Tous droits réservés.

---

*Développé avec soin pour Mxd Market - Sénégal*
