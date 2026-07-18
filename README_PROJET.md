# API Livres — Laravel

API REST de gestion d'une bibliothèque en ligne (CRUD `livres` + authentification Sanctum).

## Corrections et compléments apportés

- Suppression de la migration `livres` en double (conflit de création de table)
- Ajout de `database/factories/LivreFactory.php`
- `DatabaseSeeder` appelle désormais `Livre::factory(10)->create()`
- `LivreController::update()` implémenté (était vide)
- Ajout de `UpdateLivreRequest`
- `AuthController` renommé (`Authcontroller` → `AuthController`, convention PSR-4) et import `Auth` manquant corrigé
- `index()` du `LivreController` : recherche (`search`), filtres (`genre`, `disponible`), tri (`sort_by`, `order`) et pagination (`per_page`)
- Ajout des tests `tests/Feature/LivreApiTest.php` (5 cas selon l'exercice), SQLite en mémoire activé pour les tests
- Ajout d'un fichier `livres_api.http` et d'une collection Postman `Livres_API.postman_collection.json`

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configurer la base de données dans `.env` (MySQL par défaut) :

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_livres
DB_USERNAME=root
DB_PASSWORD=
```

Créer la base `laravel_livres` puis :

```bash
php artisan migrate
php artisan db:seed
```

## Lancer le serveur

```bash
php artisan serve
```

L'API est disponible sur `http://localhost:8000/api`.

## Vérifier les routes

```bash
php artisan route:list
```

## Lancer les tests

```bash
php artisan test
# ou uniquement les tests livres
php artisan test --filter=LivreApiTest
```

## Tester avec Postman

Importer `Livres_API.postman_collection.json` dans Postman (bouton **Import**).
Le token récupéré au login est automatiquement stocké dans la variable de collection `token` et réutilisé sur les requêtes suivantes.

Alternative : ouvrir `livres_api.http` avec l'extension **REST Client** (VS Code) ou l'importer dans Postman.

## Endpoints

| Méthode | URI | Auth | Action |
|---|---|---|---|
| POST | /api/register | non | Inscription |
| POST | /api/login | non | Connexion (retourne un token Sanctum) |
| POST | /api/logout | oui | Déconnexion |
| GET | /api/user | oui | Utilisateur connecté |
| GET | /api/livres | oui | Liste (recherche, filtres, tri, pagination) |
| POST | /api/livres | oui | Créer un livre |
| GET | /api/livres/{id} | oui | Afficher un livre |
| PUT/PATCH | /api/livres/{id} | oui | Modifier un livre |
| DELETE | /api/livres/{id} | oui | Supprimer un livre |

Toutes les routes protégées attendent l'en-tête `Authorization: Bearer {token}`.
