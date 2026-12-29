# Profil utilisateur

Statut : cadrage

## Contexte et objectif

Les utilisateurs peuvent se connecter (voir `auth.md`), mais pas se déconnecter ni modifier leur compte : dans le menu utilisateur, sous le menu principal, « Profil » et « Déconnexion » sont désactivés.

L'objectif est d'activer ces deux entrées et d'ajouter une page où chaque utilisateur modifie son propre compte.

## Périmètre

### Inclus

- La déconnexion depuis le menu utilisateur.
- Une page de profil, `/profile`, ouverte à tout utilisateur connecté quel que soit son rôle, avec deux formulaires indépendants :
  - « Informations » : prénom, nom et adresse email ;
  - « Mot de passe » : nouveau mot de passe et confirmation.
- La mise à jour de `docs/archi.md` si une règle change.

### Exclu

- La gestion des comptes des autres utilisateurs par un administrateur : liste, création, modification, suppression.
- La modification de son propre rôle, qui n'est pas affiché sur la page.
- La suppression de son compte et la photo de profil.
- La demande du mot de passe actuel, l'email d'information et la confirmation de la nouvelle adresse (voir « Décisions et écarts »).
- La conservation de « Rester connecté » après un changement de mot de passe : la session en cours continue, mais il faudra se reconnecter à son expiration.

## Critères d'acceptation

### Menu et déconnexion

- **CA1** : étant donné un utilisateur connecté, quand il ouvre le menu utilisateur, alors « Profil » mène à la page de profil et « Déconnexion » le déconnecte.
- **CA2** : étant donné un utilisateur connecté, y compris avec « Rester connecté », quand il se déconnecte, alors il arrive sur la page de connexion, et ouvrir une page de l'application le renvoie vers la connexion.
- **CA3** : étant donné un utilisateur connecté sur deux appareils, quand il se déconnecte de l'un, alors l'autre reste connecté, y compris grâce à « Rester connecté ».

### Informations

- **CA4** : étant donné un utilisateur connecté, quand il ouvre son profil, alors le premier formulaire contient son prénom, son nom et son email actuels.
- **CA5** : étant donné des valeurs valides, quand il enregistre, alors elles sont modifiées, un message de succès s'affiche et le nom est à jour dans le menu.
- **CA6** : étant donné une nouvelle adresse email, quand il enregistre, alors elle sert aussitôt à se connecter, quelle que soit la casse saisie, et l'ancienne ne fonctionne plus.
- **CA7** : étant donné un champ vide ou trop long, ou un email mal formé, quand il enregistre, alors rien ne change et l'erreur s'affiche en français sous le champ concerné.
- **CA8** : étant donné l'email d'un autre compte, quelle que soit la casse, quand il enregistre, alors rien ne change et une erreur indique que l'adresse est déjà utilisée. Garder sa propre adresse ne provoque pas d'erreur.

### Mot de passe

- **CA9** : étant donné un nouveau mot de passe valide et sa confirmation, quand il enregistre, alors le mot de passe est changé, un message de succès s'affiche, les champs sont vidés et il reste connecté.
- **CA10** : étant donné un mot de passe vide ou trop faible, ou une confirmation différente, quand il enregistre, alors le mot de passe ne change pas et l'erreur s'affiche en français.
- **CA11** : étant donné un utilisateur connecté sur un autre appareil, y compris avec « Rester connecté », quand il change son mot de passe, alors cet autre appareil est déconnecté à sa prochaine requête.

### Droits et sécurité

- **CA12** : étant donné un visiteur, quand il ouvre le profil ou envoie l'un des formulaires, alors il est renvoyé vers la connexion et rien ne change.
- **CA13** : étant donné un utilisateur connecté, quand il envoie des données supplémentaires (identifiant d'un autre compte, rôle), alors elles sont ignorées : il ne modifie que son propre compte, jamais son rôle.
- **CA14** : étant donné un lien de mot de passe perdu encore valable, quand l'utilisateur change son email ou son mot de passe depuis son profil, alors ce lien ne fonctionne plus.

## Plan

À rédiger après validation du périmètre.

## Décisions et écarts

- L'email change immédiatement, sans confirmation ni message à l'ancienne adresse, et aucun changement ne demande le mot de passe actuel : choix de l'utilisateur au cadrage. Conséquence acceptée : une session laissée ouverte suffit à prendre le contrôle du compte.
- Le profil révèle qu'une adresse est déjà utilisée (CA8). La règle « ne jamais révéler si un compte existe » vise les pages ouvertes aux visiteurs ; ici, sans message, l'utilisateur ne comprendrait pas le refus.

## Livraison
