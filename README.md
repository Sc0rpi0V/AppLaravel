# ScorpWPCrea — plateforme de services WordPress (Laravel 12)

Application Laravel complète pour une activité de création de sites WordPress : site vitrine, blog, portfolio,
catalogue de formations payantes, devis PDF, espace client et back-office d'administration.

![Accueil](docs/screenshots/accueil.png)

## Fonctionnalités

**Site public**
- Pages vitrine (services, à propos, portfolio, blog, articles, contact).
- Catalogue de **14 formations** stocké en base, filtrable par catégorie.
- Formulaire de **devis** multi-critères qui calcule un tarif et génère un **PDF** (DomPDF).

**Espace client** (Laravel Breeze)
- Inscription, connexion, vérification d'e-mail, réinitialisation du mot de passe.
- Profil, adresse, téléphone, civilité, avatar.
- **Panier → commande → paiement** : les formations achetées apparaissent dans « Mes formations ».
- Informations de site et coordonnées bancaires enregistrées via une petite API JSON.
- Abonnement à la newsletter.

**Back-office** (`/admin`, rôle `admin`)
- Utilisateurs, messages de contact, formations avec nombre d'inscrits.
- Analytics : utilisateurs actifs, visiteurs uniques, pages les plus vues (middleware de suivi des visites).
- Reports : espace disque, mémoire et taille du stockage, avec graphiques Chart.js.

| Catalogue des formations | Mes formations (client) |
|---|---|
| ![Catalogue](docs/screenshots/catalogue-formations.png) | ![Mes formations](docs/screenshots/espace-client-formations.png) |

| Back-office : formations | Back-office : reports |
|---|---|
| ![Admin formations](docs/screenshots/admin-formations.png) | ![Admin reports](docs/screenshots/admin-reports.png) |

## Stack

| | |
|---|---|
| Back | PHP 8.2+ (testé en 8.5), Laravel 12, Eloquent, Sanctum, Socialite, DomPDF |
| Front | Blade, Tailwind CSS 3, Alpine.js, Chart.js, Vite 6 |
| Base de données | SQLite par défaut, MySQL/MariaDB supportés |
| Tests | PHPUnit 11 : 38 tests (auth, parcours d'achat, contrôle d'accès, rendu de toutes les pages) |

## Installation

Prérequis : PHP 8.2+, Composer, Node.js 22+.

```bash
git clone https://github.com/Sc0rpi0V/AppLaravel.git
cd AppLaravel

composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed

php artisan serve
```

Puis ouvrir <http://127.0.0.1:8000>. Pour MySQL, renseigner les variables `DB_*` dans `.env`.

### Comptes de démonstration

Créés par `php artisan migrate --seed` (mot de passe : `password`) :

| Compte | Accès |
|---|---|
| `admin@example.com` | back-office `/admin/dashboard` |
| `client@example.com` | espace client avec deux formations déjà achetées |

## Tests

```bash
php artisan test
```

Les tests tournent sur une base SQLite en mémoire et couvrent notamment :
- le parcours d'achat complet (panier, commande, paiement, déblocage de la formation) ;
- le prix toujours relu en base (un prix modifié dans le formulaire est ignoré) ;
- l'accès au back-office réservé aux admins, et l'impossibilité de s'attribuer le rôle admin ;
- l'isolation des données (un utilisateur ne voit ni ne supprime les données d'un autre) ;
- l'affichage sans erreur de chaque page, en visiteur, en client et en admin.

## Choix techniques

- **Paiement de démonstration** : aucun prestataire n'est appelé. Ni le numéro de carte complet ni le CVC ne sont
  enregistrés ; seuls le titulaire, la date d'expiration et les 4 derniers chiffres sont conservés.
  Le branchement d'un vrai prestataire (Stripe, Mollie…) se ferait dans `PaiementController`.
- **Formations en base** (`formations` + table pivot `user_formations`), alimentées par `FormationSeeder`.
- **Panier en session**, reconstruit à partir de la base : impossible de modifier le prix depuis le navigateur.
- Validation des **IBAN / BIC** par des règles dédiées (`app/Rules`).

## Structure

```
app/Http/Controllers   contrôleurs (vitrine, panier, paiement, admin…)
app/Http/Middleware    IsAdmin, TrackVisits
app/Models             Formations, Order, Paiement, Quote, Visit…
database/migrations    schéma complet
database/seeders       catalogue des formations + données de démonstration
resources/views        vues Blade (public, espace client, admin)
tests/Feature          tests fonctionnels
```

## Licence

MIT
