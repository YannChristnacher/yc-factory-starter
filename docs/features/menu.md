# Menu

Statut : cadrage

## Contexte et objectif

L'application vise une interface de type « dashboard », mais n'a pas encore de navigation : `AppLayout` affiche seulement la page.

L'objectif est d'ajouter un menu latéral gauche. Le back définit les items et décide lesquels sont visibles ; le front les affiche, sur ordinateur comme sur mobile.

## Périmètre

### Inclus

- Un seul fichier de définition pour toute l'application, avec une logique découpée en classes (item, définition, préparation pour le front).
- Un item : titre, icône, route, flag d'affichage et sous-éléments facultatifs, sur deux niveaux.
- Un flag booléen évalué à chaque requête, lié le plus souvent à un droit, mais pas seulement.
- L'item actif, calculé dans le back.
- Un menu sur toute la hauteur, présent sur toutes les pages :
  - en-tête : logo (`public/imgs/logo.svg`) et nom de l'application ;
  - centre : les items ;
  - pied : bouton de l'utilisateur, avec « Profil » et « Déconnexion ».
- Un mode réduit aux icônes sur ordinateur, mémorisé, et un panneau coulissant sur mobile.
- Les items des deux pages existantes : « Accueil » et « Tâches ».
- Un jeu d'icônes installé dans le projet.
- La règle dans `docs/archi.md`.

### Exclu

- Les pages de connexion et de profil, et la déconnexion : les deux entrées du pied sont affichées, mais désactivées.
- Les layouts multiples, dont un layout sans menu.
- Le déplacement du titre et du fil d'Ariane dans le layout.
- La protection des pages : masquer un item ne remplace pas les contrôles de la route.
- Les liens externes, les badges et les routes avec paramètre obligatoire.
- La mise en surbrillance d'un item depuis une page absente du menu (page de détail, par exemple).

## Critères d'acceptation

### Définition et envoi

- **CA1** : étant donné le menu défini, quand une page est affichée, alors elle reçoit les items dans l'ordre de la définition, avec titre, icône, lien et sous-éléments, sans que son controller s'en occupe.
- **CA2** : étant donné un item dont le flag est faux, quand une page est affichée, alors ni l'item ni ses sous-éléments ne sont envoyés au front.
- **CA3** : étant donné un flag lié à un droit, quand deux utilisateurs aux droits différents affichent la même page, alors chacun reçoit le menu correspondant à ses droits.
- **CA4** : étant donné un parent sans route dont tous les sous-éléments sont masqués, quand une page est affichée, alors le parent n'est pas envoyé.
- **CA5** : étant donné la page d'exemple, quand l'application est en production, alors « Tâches » est absent du menu ; hors production, il est présent.
- **CA6** : étant donné une page présente dans le menu, quand elle est affichée, alors son item est le seul actif à son niveau, et son parent éventuel est signalé comme actif. « Accueil » n'est actif que sur l'accueil.

### Erreurs de définition

- **CA7** : étant donné un item invalide (titre vide, icône absente au premier niveau, ni route ni sous-élément, plus de deux niveaux), quand le menu est construit, alors une erreur explicite est levée.
- **CA8** : étant donné un item visible dont la route n'existe pas, quand une page est affichée, alors une erreur est levée hors production ; en production, l'erreur est journalisée, l'item est retiré et la page fonctionne.

### Affichage

- **CA9** : étant donné un écran d'ordinateur, quand une page est affichée, alors le menu occupe toute la hauteur à gauche, avec le logo et le nom de l'application en en-tête ; si les items dépassent, seule leur zone défile.
- **CA10** : étant donné le menu déplié, quand l'utilisateur le réduit, alors seuls le logo et les icônes restent visibles, le titre d'un item apparaît au survol, et les sous-éléments restent accessibles.
- **CA11** : étant donné un menu réduit, quand l'utilisateur change de page ou recharge, alors le menu reste réduit.
- **CA12** : étant donné un écran de mobile, quand une page est affichée, alors le menu est masqué ; un bouton l'ouvre dans un panneau, qui se ferme après la navigation.
- **CA13** : étant donné un item avec une route, quand l'utilisateur clique dessus, alors la page change sans rechargement complet.
- **CA14** : étant donné un parent avec des sous-éléments, quand une page de ce groupe est affichée, alors le groupe est déplié ; s'il n'a pas de route, un clic l'ouvre ou le ferme.
- **CA15** : étant donné le bouton du pied, quand l'utilisateur l'ouvre, alors « Profil » et « Déconnexion » sont visibles, mais désactivés. Le bouton affiche le nom de l'utilisateur connecté, ou « Mon compte » sans connexion.

### Existant

- **CA16** : étant donné les pages `/` et `/example/tasks`, quand elles sont affichées, alors leur contenu, leurs droits, leur titre et leur fil d'Ariane restent inchangés.

## Plan

À définir après validation du périmètre.

## Décisions et écarts

- Un seul fichier de définition, contrairement au fil d'Ariane : l'ordre et les regroupements entre modules se lisent au même endroit (choix de l'utilisateur).
- Menu sur toutes les pages en attendant les layouts, prévus plus tard (choix de l'utilisateur).
- Item actif calculé dans le back : Nuxt UI compare le début de l'URL, donc « Accueil » (`/`) serait toujours actif.
- Deux niveaux au maximum : le mode réduit de Nuxt UI n'affiche qu'un niveau de sous-éléments.

## Livraison
