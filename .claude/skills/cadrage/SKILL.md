---
name: cadrage
description: Cadre un projet avec l'utilisateur (questions, règles métier, périmètre) et écrit docs/projet.md, la liste ordonnée des features à lancer avec /feature.
argument-hint: '[idée du projet]'
disable-model-invocation: true
---

# Cadrer un projet

Demande : $ARGUMENTS

À lancer après `/init-project` et avant la première `/feature`, puis chaque fois que le projet change de direction. Ce skill prépare le travail : il n'écrit aucun code.

- Branche : `feat/cadrage-projet`
- Résultat : `docs/projet.md`
- Règles de code : `docs/archi.md`

## Règles permanentes

- L'utilisateur décide. Ne pas ajouter une fonctionnalité qu'il n'a pas demandée : la proposer, et la ranger dans « Hors périmètre » s'il la refuse.
- Ne pas présenter une supposition comme une décision : la faire confirmer, ou la noter dans « À trancher au cadrage » de la feature concernée.
- Ne pas créer de fichier dans `docs/features/` : `/feature` les écrit, et croirait à une reprise s'ils existaient.
- Ne jamais pusher ni créer de pull request : l'utilisateur relit et pushe.
- Ne jamais embarquer, écraser ou mettre de côté des modifications déjà présentes sans accord.

## 0. Démarrer ou reprendre

1. Regarder `git status` et la branche courante. S'il y a des modifications non commitées, demander quoi en faire.
2. Si le skill `/init-project` existe encore, le projet n'est pas initialisé : proposer de le lancer d'abord.
3. Si `docs/projet.md` existe, il s'agit d'une mise à jour : le lire, ne questionner que sur ce qui change et garder les features déjà livrées.
4. Lire `README.md`, `docs/modules.md`, `docs/modele-donnees.md` et `docs/features/` : ne pas demander ce que le projet dit déjà, ni prévoir ce que le socle fournit.

## 1. Questionner

Procéder par tours de 5 à 9 questions numérotées, des plus structurantes aux détails. Donner une recommandation et sa raison pour chacune, pour que l'utilisateur puisse répondre « ok ». Dire lesquelles comptent le plus.

**Premier tour : le besoin.** Si la demande est vide, commencer par demander l'idée en quelques phrases.

- Quel problème concret, pour qui, et comment est-il réglé aujourd'hui ?
- Pourquoi l'application ferait-elle mieux qu'un tableur ? Quel est le principal risque d'échec ?
- Combien d'utilisateurs et de données, et sur quels appareils ?
- Quels sont les objets du métier, et à qui appartiennent-ils ?
- Qu'est-ce qui est exclu ?

**Tours suivants : les règles.** Ne poser que les questions utiles au projet.

- Données : champs obligatoires et facultatifs, listes communes et qui les gère, fichiers.
- États : lesquels, qui les change, et ce que chaque changement entraîne.
- Droits : qui voit, crée, modifie et supprime quoi, admin compris.
- Suppressions : ce que deviennent les données liées, surtout celles qui appartiennent à quelqu'un d'autre.
- Affichage : page d'accueil, listes en tableau ou en cards, téléphone ou ordinateur.
- Jeux de données : démonstration pour le développement, et données nécessaires en production.

Après chaque réponse :

- reformuler en quelques lignes ce qui est retenu ;
- signaler une contradiction ou une conséquence probablement non voulue, avec un exemple concret ;
- proposer la version la plus simple qui répond au besoin.

S'arrêter quand les réponses restantes ne changeraient ni le périmètre, ni les données, ni l'ordre des features. Deux ou trois tours suffisent en général.

## 2. Proposer

1. Vérifier dans le code les points dont dépend le découpage (extensions PHP, limites d'un service commun, effets d'une suppression…).
2. Découper en features :
    - chacune apporte un résultat visible et tient dans une seule `/feature` ;
    - chacune ne dépend que des précédentes ;
    - la première version utile arrive le plus tôt possible.
3. Présenter le périmètre, les exclusions, les règles métier, les droits et les features dans l'ordre.

**VALIDATION** : attendre l'accord. Intégrer les remarques et présenter de nouveau ce qui a changé.

## 3. Écrire

1. Créer la branche depuis la branche principale (main) à jour. Si la mise à jour est impossible (pas de dépôt distant, divergence), le signaler. Si la branche existe déjà, demander s'il faut la reprendre.
2. Écrire `docs/projet.md` à partir du modèle ci-dessous. Retirer les sections sans objet.
3. `README.md` : ajouter `projet.md` en tête du tableau « Documentation » s'il n'y est pas.
4. `docs/archi.md` : seulement pour une nouvelle règle de code, valable pour toutes les features et acceptée par l'utilisateur.

## 4. Terminer

1. Relire `docs/projet.md` : chaque décision de l'utilisateur y figure, et rien d'autre n'est présenté comme décidé.
2. Lancer `make check-format`.
3. Commiter : `docs: define the project scope and roadmap`.
4. Résumer : ce qui a été écrit, les écarts avec ce qui a été validé, et les points restant à trancher. Rappeler de fusionner la branche dans `main`, car `/feature` en part, puis donner la première commande à lancer.

## Modèle de `docs/projet.md`

````markdown
# Projet

Ce document dit quoi construire, et dans quel ordre. Il sert de point de départ à chaque `/feature`. Les règles de code sont dans [archi.md](archi.md).

## Vision

Le problème, pour qui, et ce qui rend l'application utile.

## Vocabulaire

| Terme | Dans le code | Sens |
| ----- | ------------ | ---- |

## Règles métier

Une sous-section par objet : champs, états, suppressions.

### Droits

| Action | Utilisateur | Admin |
| ------ | ----------- | ----- |

## Affichage

## Jeux de données

## Données cibles

Tables et colonnes pressenties, à préciser dans chaque feature. Les tables réelles sont dans [modele-donnees.md](modele-donnees.md).

## Features

À développer dans l'ordre. Fusionner une feature dans `main` avant de lancer la suivante.

| #   | Feature | Résultat | Livrée |
| --- | ------- | -------- | ------ |
| 1   | `nom`   | …        | [ ]    |

### 1. Nom

```text
/feature nom Description en une phrase, voir docs/projet.md
```

- **Inclus** : …
- **À vérifier au minimum** : succès, erreurs et droits
- **À trancher au cadrage** : …
- **Attention** : points techniques repérés

## Hors périmètre

## Plus tard
````
