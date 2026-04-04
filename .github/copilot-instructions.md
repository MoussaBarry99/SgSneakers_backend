<!-- Copilot instructions for contributors and AI agents -->
# Instructions pour les agents AI / Copilot

Ce dépôt est une application Laravel (PHP 8.2, Laravel 12). Ces instructions donnent le contexte pratique pour être immédiatement productif.

- **Contexte global**: application monolithique Laravel avec API et vues Blade. Les modèles principaux se trouvent dans `app/Models/`, les contrôleurs dans `app/Http/Controllers/` (API versionnée sous `Api/V1`), et les routes web dans `routes/`.

- **Commandes utiles** (exemples réels depuis `composer.json`):
  - Installation et setup: `composer run setup` (exécute `composer install`, copie `.env.example`, génère la clé, lance les migrations, puis `npm install && npm run build`). Voir [composer.json](composer.json#L1-L60).
  - Dev: `composer run dev` lance `php artisan serve`, queue listener, `php artisan pail` et `npm run dev` en parallèle.
  - Tests: `composer test` exécute `php artisan test`. Les tests se trouvent dans `tests/`.

- **Conventions observées**:
  - PSR-4 autoload: namespace `App\` -> `app/`. (voir `composer.json`).
  - API controllers versionnés sous `app/Http/Controllers/Api/V1`.
  - Migrations dans `database/migrations/` suivent la convention Laravel.
  - Outils de dev: `laravel/pint` (format), `pestphp/pest` (tests), `laravel/pail` (logs/diagnostic en dev).

- **Points d'intégration importants**:
  - Frontend: `npm` + Vite (`vite.config.js`) — builds déclenchés par les scripts composer.
  - Queue: le script `dev` lance `php artisan queue:listen` — attention aux jobs longue durée.
  - DB: migration automatique dans `post-create-project-cmd` et `setup`; le projet crée aussi `database/database.sqlite` si nécessaire.

- **Fichiers à consulter en priorité**:
  - [routes/web.php](routes/web.php#L1-L40) — routes web; contient des exemples et quelques erreurs typographiques à corriger (voir Exemples).
  - [composer.json](composer.json#L1-L160) — scripts et dépendances.
  - [app/Models](app/Models) — modèle de données.
  - [app/Http/Controllers](app/Http/Controllers) — controllers, y compris `Api/V1`.

- **Erreurs / pièges observés (exemples concrets)**:
  - [routes/web.php](routes/web.php#L1-L40) utilise `Route::pos` (probable typo) et référence `AuthController::class` sans import correct. Les modifications typiques attendues par un agent :
    - remplacer `Route::pos` par `Route::post`;
    - corriger les imports de contrôleurs (`use App\Http\Controllers\AuthController;` ou chemin `Api\V1\AuthController` selon l'implémentation).

- **Comment formuler des changements PR-friendly**:
  - Petites PRs ciblées (1 fonctionnalité/bugfix par PR).
  - Inclure une commande de test reproduisant le problème (ex: `composer test` ou une route PHPUnit/Pest spécifique).
  - Respecter `pint` (formattage) avant commit.

- **Exemples rapides pour l'agent**:
  - Corriger une route: ouvrir [routes/web.php](routes/web.php#L1-L40), remplacer `Route::pos` par `Route::post` et ajouter le `use` approprié.
  - Ajouter une API: créer `app/Http/Controllers/Api/V1/MyController.php`, lier la route dans `routes/api.php` (ou `routes/web.php` si nécessaire) et ajouter un test dans `tests/Feature`.

Si une partie du comportement n'est pas déductible des fichiers (ex: accès à des services externes, credentials), demandez des précisions dans la PR description. Merci — proposez des itérations si quelque chose n'est pas clair.
