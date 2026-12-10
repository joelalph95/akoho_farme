# Guide de soutenance — où trouver chaque exigence

Le jour de la soutenance l'enseignant peut demander d'expliquer, modifier ou corriger n'importe quelle partie.
**Lisez chaque fichier de ce tableau jusqu'à pouvoir l'expliquer sans notes.**

| Exigence du cahier des charges | Fichier(s) à maîtriser |
|---|---|
| Authentification (connexion/déconnexion) | `AuthController`, `resources/views/auth/login.blade.php` |
| Rôles, Middleware, Policies | `Middleware/EnsureRole`, `Policies/*`, `bootstrap/app.php`, `routes/web.php` |
| **Isolation des données (SaaS)** | `Scopes/FarmScope`, `Models/Concerns/BelongsToFarm`, `Requests/FarmRequest` |
| Service Laravel | `Services/*` (StockService, VaccinationScheduleService, FlockService, MortalityService, FinanceService, DashboardService) |
| **Transaction** | `VaccinationScheduleService::perform`, `FlockService::open`, `StockService::entry` |
| **Concurrence** | `StockService::apply` → `lockForUpdate()` |
| Stock jamais négatif | `StockService::apply` + contrainte CHECK dans la migration `inputs` |
| Event + Listeners | `Events/*`, `Listeners/*` |
| Notification | `Notifications/*` (canaux `database` + `mail`) |
| Job / Queue | `Jobs/CheckVaccinationDeadlines`, `routes/console.php` |
| Cache + invalidation | `DashboardService::indicators`, `BelongsToFarm` (hooks saved/deleted) |
| API REST | `routes/api.php`, `Http/Controllers/Api/*`, `Http/Resources/*` |
| Validation / CSRF / XSS / mass assignment | `Http/Requests/*`, `@csrf` + `{{ }}` dans les vues, `$fillable` des modèles |
| Recherche, filtres, tri, pagination | `ActivityController::index`, `FlockController::index`, `VaccinationController::index` |
| Journalisation | `bootstrap/app.php`, `EnsureRole`, listeners, `CheckVaccinationDeadlines` |
| Tests | `tests/Feature/*` |
| Factories / Seeders | `database/factories/*`, `database/seeders/DatabaseSeeder` |
| **Module personnel** (mortalité + alerte) | `MortalityService`, `MortalityThresholdExceeded`, `NotifyManagersOfHighMortality` |
| **Contrainte métier** (âge → calendrier) | `VaccinationScheduleService` (échéance, tolérance de `EARLY_TOLERANCE_DAYS`) |

## Questions probables et pistes de réponse

**Suivre une requête de la route à la base** — Ex. « Enregistrer une vaccination » : `POST /vaccinations/{id}/perform` (routes/web.php) → middleware `auth` + `role` → liaison de modèle (le Global Scope filtre par ferme → 404 sinon) → `RecordVaccinationRequest` (autorisation `perform` + validation) → `VaccinationController::perform` → `VaccinationScheduleService::perform` (transaction) → UPDATE/INSERT → événement `VaccinationDone` → redirection avec message.

**Expliquer la transaction** — Dans `perform`, la consommation du vaccin (mouvement + baisse de stock) et le passage de la vaccination à « réalisée » sont validés ensemble. Si le stock est insuffisant, l'exception annule tout : test `test_failed_stock_consumption_rolls_back_the_vaccination`.

**Expliquer la concurrence** — Deux utilisateurs prennent les derniers sacs en même temps. `lockForUpdate()` (SELECT … FOR UPDATE) verrouille la ligne de l'intrant : la 2ᵉ transaction attend le commit de la 1ʳᵉ, relit le stock à jour, et échoue si c'est insuffisant. Limite : le verrou n'a d'effet réel qu'avec MySQL/InnoDB (SQLite l'ignore dans les tests).

**Pourquoi `farm_id` n'est pas dans `$fillable` ?** — Pour qu'un formulaire ou un appel API ne puisse jamais rattacher une donnée à une autre ferme (mass assignment). Il est posé par le trait `BelongsToFarm` ou explicitement par les Services.

**Pourquoi 404 et pas 403 pour la donnée d'une autre ferme ?** — Le Global Scope rend la ligne invisible : on ne révèle même pas son existence. La Policy reste en 2ᵉ ligne de défense (test dédié).

**Pourquoi un Job pour les retards ?** — Le contrôle porte sur toutes les fermes, sans utilisateur connecté, et envoie des notifications : traitement différé et planifié (`Schedule::job`).

**Cache** — Clé `dashboard:farm:{id}` (10 min). Invalidée dès qu'un modèle de la ferme est créé/modifié/supprimé (hooks du trait). Seuls les indicateurs agrégés sont cachés, pas les listes.

## Exercices pour vous approprier le code (et personnaliser le projet)
1. Changer le seuil « à venir » de 7 à 5 jours (`Vaccination::UPCOMING_DAYS`) et observer le tableau de bord.
2. Ajouter une règle : refuser une vaccination si la bande a moins de N sujets vivants.
3. Remplacer les noms, quantités et scénarios du seeder par les vôtres (**exigé : données propres à chaque étudiant**).
4. Ajouter un champ « lot du vaccin » (migration, modèle, formulaire, test).
5. Écrire un test de concurrence réel avec deux processus sur MySQL.

> Faites des **commits réguliers** pendant que vous modifiez/ajoutez des choses : l'historique Git montre votre progression.
