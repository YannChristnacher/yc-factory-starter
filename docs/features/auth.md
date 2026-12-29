# Authentification

Statut : cadrage

## Contexte et objectif

Les utilisateurs et leurs rôles existent (voir `user-roles.md`), mais personne ne peut se connecter et toutes les pages sont publiques.

L'objectif est de permettre la connexion par email et mot de passe, avec « Rester connecté » et mot de passe perdu, puis de réserver l'application aux utilisateurs connectés. Tout ce qui concerne l'utilisateur est regroupé dans un module `Auth`.

## Périmètre

### Inclus

- La connexion par email et mot de passe, avec limitation des tentatives.
- « Rester connecté » pendant 30 jours.
- Le mot de passe perdu : demande d'un lien par email, puis choix d'un nouveau mot de passe.
- La protection de toutes les pages, sauf celles sous `/auth/`.
- Les vues correspondantes, dans le layout d'authentification.
- Un module `Auth`, back et front, qui reçoit aussi l'existant : modèle `User`, rôles, `UserService`, commande `user:create-admin` et leurs tests.
- Dix utilisateurs de test créés par un seeder et la factory, en plus des comptes `user@example.com` et `admin@example.com`.
- La traduction française des messages de connexion, de réinitialisation et de l'email.
- La suppression de la page de démonstration `/auth/example`.
- L'adaptation du module d'exemple, désormais réservé aux utilisateurs connectés.
- Les règles correspondantes dans `docs/archi.md`.

### Exclu

- La déconnexion : le bouton du menu utilisateur reste désactivé.
- L'inscription, la vérification de l'email, la double authentification et la connexion par un service tiers.
- Le profil et le changement de mot de passe par un utilisateur connecté.
- La restriction de pages selon le rôle.

## Critères d'acceptation

### Connexion

- **CA1** : étant donné un visiteur, quand il ouvre `/auth/login`, alors un formulaire demande l'email et le mot de passe, avec une case « Rester connecté » décochée et un lien « Mot de passe oublié ».
- **CA2** : étant donné des identifiants valides, quelle que soit la casse de l'email, quand le visiteur se connecte, alors il arrive sur l'accueil et l'identifiant de session est renouvelé.
- **CA3** : étant donné un email inconnu ou un mot de passe faux, quand le visiteur se connecte, alors il reste visiteur et voit la même erreur dans les deux cas.
- **CA4** : étant donné un champ vide ou un email mal formé, quand le visiteur envoie le formulaire, alors l'erreur s'affiche en français sous le champ concerné.
- **CA5** : étant donné cinq échecs en une minute pour un même email et une même adresse IP, quand le visiteur réessaie, même avec le bon mot de passe, alors la connexion est refusée et le message indique le temps d'attente. Une connexion réussie remet le compteur à zéro.

### Rester connecté

- **CA6** : étant donné une connexion avec la case cochée, quand la session a expiré, alors l'utilisateur est toujours connecté, pendant 30 jours.
- **CA7** : étant donné une connexion sans la case, quand la session a expiré, alors l'utilisateur doit se reconnecter.

### Mot de passe perdu

- **CA8** : étant donné l'email d'un compte, quand le visiteur demande un lien, alors il reçoit un email en français avec un lien valable 60 minutes.
- **CA9** : étant donné un email inconnu, ou une demande déjà faite dans la minute, quand le visiteur demande un lien, alors aucun email ne part et le message affiché est le même qu'en cas de succès, pour ne pas révéler les comptes existants.
- **CA10** : étant donné un lien valide, quand le visiteur choisit un nouveau mot de passe et le confirme, alors le mot de passe est changé et il est renvoyé à la connexion avec un message de succès.
- **CA11** : étant donné un lien expiré, déjà utilisé ou falsifié, quand le visiteur envoie le formulaire, alors le mot de passe ne change pas et une erreur en français s'affiche.
- **CA12** : étant donné un mot de passe trop faible ou une confirmation différente, quand le visiteur envoie le formulaire, alors une erreur s'affiche et le lien reste utilisable.
- **CA13** : étant donné un utilisateur connecté sur un autre appareil, y compris avec « Rester connecté », quand son mot de passe est réinitialisé, alors cet appareil est déconnecté à sa prochaine requête.

### Accès

- **CA14** : étant donné un visiteur, quand il ouvre une page hors de `/auth/`, alors il est renvoyé vers la connexion, puis vers la page demandée une fois connecté.
- **CA15** : étant donné une nouvelle route ajoutée hors de `/auth/`, quand rien n'est déclaré, alors elle est protégée. Restent publiques les seules routes techniques de Laravel : `/up` et les fichiers à URL signée.
- **CA16** : étant donné un utilisateur connecté, quand il ouvre une page sous `/auth/`, alors il est renvoyé vers l'accueil.
- **CA17** : étant donné une session expirée, quand l'utilisateur fait une action dans l'application, alors il est renvoyé vers la connexion, sans page d'erreur.

### Données de test et existant

- **CA18** : étant donné un environnement hors production, quand le seeder est lancé, même deux fois, alors il existe dix utilisateurs de test en plus des deux comptes par rôle, tous avec le mot de passe `password` ; aucun n'est créé en production.
- **CA19** : étant donné le déplacement dans `Auth`, quand l'application est utilisée, alors les rôles, `user:create-admin` et le nom affiché dans le menu fonctionnent comme avant.
- **CA20** : étant donné `/auth/example`, quand un visiteur l'ouvre, alors la page n'existe plus.

## Plan

À établir après validation du cadrage.

## Décisions et écarts

- `Core` ne doit pas dépendre d'un module : `Auth` partage lui-même l'utilisateur connecté avec les pages, à la place du middleware Inertia de `Core`.
- Les emails partent directement, sans file : aucun worker ne tourne dans Docker.
- Spatie enregistre le nom de la classe `User` avec chaque rôle attribué. Après son déplacement, les rôles déjà en base ne sont plus reconnus : un `migrate:fresh --seed` est nécessaire.

## Livraison
