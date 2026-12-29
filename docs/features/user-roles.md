# Utilisateurs et rôles

Statut : cadrage

## Contexte et objectif

Première étape de l'authentification. Le modèle `User` est celui de Laravel, avec un seul champ `name`, et aucun rôle n'existe.

L'objectif est de disposer d'un utilisateur complet (prénom, nom, email, mot de passe haché) et de deux rôles, `user` et `admin`, gérés par `spatie/laravel-permission` v8. La connexion fera l'objet d'une autre feature.

## Périmètre

### Inclus

- Le remplacement de `name` par un prénom et un nom, dans la migration `users` existante.
- L'installation de `spatie/laravel-permission` et de ses tables.
- Les rôles `user` (« Utilisateur ») et `admin` (« Administrateur »), créés par migration.
- Un service pour créer un utilisateur et changer son rôle, avec un seul rôle par utilisateur.
- Une commande artisan interactive pour créer un admin, utilisable en production.
- Deux comptes de développement, un par rôle, créés par le seeder.
- L'envoi au front des seules données utiles de l'utilisateur : aujourd'hui, le modèle brut est transmis.
- Les règles correspondantes dans `docs/archi.md`.

### Exclu

- Connexion, déconnexion, inscription, mot de passe oublié, vérification de l'email.
- Gestion des permissions : les tables du package existent, mais restent inutilisées.
- Pages de profil et d'administration des utilisateurs.
- Restriction de pages ou d'items du menu selon le rôle : aucune page n'en a besoin pour l'instant.
- Promotion d'un compte existant par la commande, et protection du dernier admin.

## Critères d'acceptation

### Utilisateur

- **CA1** : étant donné un prénom, un nom, un email et un mot de passe, quand l'utilisateur est créé, alors ces données sont enregistrées et le mot de passe est haché, jamais stocké en clair.
- **CA2** : étant donné un utilisateur « Marie » « Curie », quand son nom complet est demandé, alors il vaut « Marie Curie ».
- **CA3** : étant donné un email contenant des majuscules, quand l'utilisateur est créé, alors l'email est enregistré en minuscules.
- **CA4** : étant donné un email déjà utilisé, quelle que soit sa casse, quand un second utilisateur est créé avec cet email, alors la création est refusée.

### Rôles

- **CA5** : étant donné une base neuve, quand les migrations sont exécutées, alors les rôles `user` et `admin` existent, et eux seuls, sans lancer de seeder.
- **CA6** : étant donné une création sans rôle précisé, quand l'utilisateur est créé par le service, alors il a le rôle `user`.
- **CA7** : étant donné une création avec le rôle `admin`, quand l'utilisateur est créé par le service, alors il a uniquement le rôle `admin`.
- **CA8** : étant donné un utilisateur ayant un rôle, quand le service lui en attribue un autre, alors le nouveau remplace l'ancien.
- **CA9** : étant donné un échec d'attribution du rôle, quand l'utilisateur est créé par le service, alors aucun utilisateur sans rôle ne reste en base.

### Commande de création d'un admin

- **CA10** : étant donné des réponses valides, quand la commande est exécutée, alors un utilisateur `admin` est créé et un message de succès en français s'affiche.
- **CA11** : étant donné un champ vide, un email invalide ou déjà utilisé, un mot de passe trop faible ou une confirmation différente, quand la commande est exécutée, alors une erreur en français s'affiche et rien n'est créé.
- **CA12** : étant donné la saisie du mot de passe, quand la commande est exécutée, alors il est masqué et ne peut pas être passé en argument, pour ne pas rester dans l'historique du terminal.

### Données de développement et front

- **CA13** : étant donné un environnement hors production, quand le seeder est lancé, même deux fois, alors il existe un compte de test `user` et un compte de test `admin`.
- **CA14** : étant donné la production, quand le seeder est lancé, alors aucun compte de test n'est créé.
- **CA15** : étant donné un utilisateur connecté, quand une page est affichée, alors le menu utilisateur montre son nom complet, et le front ne reçoit ni son email, ni son mot de passe, ni ses autres attributs.
- **CA16** : étant donné un visiteur non connecté, quand une page est affichée, alors elle fonctionne et le menu utilisateur affiche « Mon compte ».

## Plan

À établir après validation du cadrage.

## Décisions et écarts

- `User` reste dans le module `Core`, conformément à `docs/archi.md`.
- La migration `users` est modifiée plutôt que complétée : un `migrate:fresh` est nécessaire et efface la base locale.
- Les identifiants sont en anglais (`user`, `admin`), les libellés en français.
- Un seul rôle par utilisateur : Spatie autorise le cumul, la règle est donc portée par le service. Un appel direct à `assignRole()` la contournerait.
- Les rôles sont créés par migration, et non par seeder comme dans la documentation de Spatie, pour être toujours présents en production et dans les tests.

## Livraison
