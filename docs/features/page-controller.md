# Page controller

Statut : cadrage

## Contexte et objectif

Rien n'impose aujourd'hui les données envoyées à une page Inertia. Chaque page écrit son titre en dur dans son `.vue`, parfois deux fois (`<Head>` et `<h1>`).

L'objectif est de fournir un controller parent dont héritent les controllers qui affichent une page. Il oblige à donner un titre, accepte un sous-titre et des props libres. Côté front, un composable donne accès au titre et au sous-titre sans que la page sache où ils se trouvent.

## Périmètre

### Inclus

- Un controller parent `PageController` dans `Core`.
- Un format unique envoyé au front : `{ page: { title, subtitle }, ...props libres }`.
- Un composable typé dans le module front `core`, qui lit ces données.
- La migration des deux pages existantes, `Welcome` et l'exemple `Tasks`. Leurs titres passent dans le back.
- Un test d'architecture qui interdit de rendre une page sans passer par le parent.
- La règle dans `docs/archi.md`.

### Exclu

- L'affichage automatique par le layout (onglet, `h1`, sous-titre) : chaque page place elle-même ces éléments.
- Les autres métadonnées : fil d'Ariane, description SEO, actions d'en-tête.
- Les pages d'erreur (404, 500), qui ne passent pas par Inertia aujourd'hui.
- Le typage automatique des props libres entre PHP et TypeScript : chaque page garde ses types dans `Types/`.

## Critères d'acceptation

- **CA1** : étant donné un controller qui hérite du parent, quand il affiche une page avec un titre, un sous-titre et des props libres, alors la page reçoit `page.title`, `page.subtitle` et ses props libres à la racine.
- **CA2** : étant donné une page affichée sans sous-titre, quand le front la reçoit, alors `page.subtitle` est présent et vaut `null`.
- **CA3** : étant donné un controller qui affiche une page sans titre, quand les vérifications back sont lancées, alors elles échouent. Un titre vide ou composé d'espaces lève une erreur explicite à l'exécution.
- **CA4** : étant donné des props libres contenant la clé réservée `page`, quand la page est affichée, alors une erreur explicite est levée au lieu d'écraser le titre. Une prop libre nommée `title` reste permise.
- **CA5** : étant donné une page quelconque, quand elle utilise le composable, alors elle obtient le titre et le sous-titre typés, sans déclarer de prop, et les valeurs suivent la navigation d'une page à l'autre.
- **CA6** : étant donné un rechargement partiel Inertia limité à une prop libre, quand la réponse arrive, alors le titre et le sous-titre restent disponibles.
- **CA7** : étant donné du code applicatif ou une route qui rend une page Inertia sans passer par le parent, quand les tests back sont lancés, alors ils échouent.
- **CA8** : étant donné les pages `/` et `/example/tasks`, quand elles sont affichées, alors elles gardent leur contenu, leurs droits et leur comportement actuels (dont la 404 de l'exemple en production), et leurs titres viennent du back.

## Plan

À compléter après validation du cadrage.

## Décisions et écarts

- Clé `page` réservée plutôt que `title` à la racine : une page peut avoir sa propre prop `title`, et garde son `defineProps` pour les props libres.
- Composable seul dans un premier temps, sans affichage par le layout (choix de l'utilisateur).
- Une classe parente n'empêche pas d'appeler `Inertia::render()` directement : l'obligation repose sur un test d'architecture.
- Branche créée depuis `main` local : le dépôt n'a pas de distant, la mise à jour n'a pas pu être vérifiée.

## Livraison
