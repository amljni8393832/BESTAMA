# BESTAMA — Guide d'installation corrigé

## Ce qui a été corrigé dans ce ZIP

1. **.env** — Suppression du `DB_CONNECTION` dupliqué (sqlite + pgsql en même temps)
2. **bootstrap/app.php** — Suppression du middleware Inertia/React `HandleAppearance` incompatible avec Blade
3. **Tous les templates Blade** — Convertis en mode clair (light mode) complet
4. **Cache Bootstrap** — Fichiers `services.php` et `packages.php` obsolètes supprimés
5. **node_modules** — Supprimés du ZIP (inutiles pour le backend)

---

## Installation rapide

### Prérequis
- PHP 8.3+
- Composer
- PostgreSQL (base: `dbBestama`, user: `postgres`, mdp: `BTSDAI`)

### Étapes

```bash
# 1. Extraire le ZIP dans C:\xampp\htdocs\bestama\
# (Remplacer tous les fichiers existants)

cd C:\xampp\htdocs\bestama

# 2. Installer les dépendances PHP (si pas encore fait)
composer install

# 3. Vider les caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# 4. Créer la base de données PostgreSQL
# Via pgAdmin OU en ligne de commande:
# psql -U postgres -c "CREATE DATABASE dbBestama;"

# 5. Migrer et seeder
php artisan migrate
php artisan db:seed

# 6. Lancer
php artisan serve
```

### Accès

| Page | URL |
|------|-----|
| Admin login | http://localhost:8000/login |
| Dashboard | http://localhost:8000/admin |
| Test formulaire | http://localhost:8000/reclamation/BUS-001 |

### Identifiants admin
- Email: `admin@bestama.ma`
- Mot de passe: `password`

---

## Configuration Gmail SMTP

Dans `.env`, remplacer:
```env
MAIL_USERNAME=votre_email@gmail.com
MAIL_PASSWORD=votre_mot_de_passe_application
MAIL_FROM_ADDRESS=votre_email@gmail.com
```

Pour générer un mot de passe d'application Gmail:
1. Compte Google → Sécurité → Validation en 2 étapes (activer)
2. Sécurité → Mots de passe des applications
3. Générer pour "Mail" → copier le code à 16 caractères

---

## Structure des routes

```
GET  /reclamation/{code}         → Formulaire public
POST /reclamation/{code}         → Soumettre réclamation
GET  /reclamation/success/{ref}  → Page succès
GET  /login                      → Connexion admin
GET  /admin/                     → Tableau de bord
GET  /admin/complaints           → Liste réclamations
GET  /admin/complaints/{id}      → Détail/Modifier
GET  /admin/vehicles             → Véhicules
GET  /admin/vehicles/create      → Nouveau véhicule
GET  /admin/vehicles/{id}/print-qr → QR imprimable
GET  /admin/statistics           → Graphiques
```
