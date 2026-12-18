# Journal IA : ETU4658


- **Nom et prénom** : RAKOTOVAO Joyce Ritchy Armel
- **Numéro d'étudiant** : ETU4658

## Usages de l'IA

Une ligne par demande.

# Journal d'utilisation de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | Définition d'un « jeu d'essai » | **Gardée** : définition simple, utilisée pour construire le tableau de tests de R1 | Relue et comparée au cours |6f139a9 |
| 2 | 2026-12-18 | Claude | Contrôles R1 seulement : nom 1 à 40 caractères, couverts entier de 1 à 50, menu existant | **Gardée** : la regex `/^[0-9]+$/` refuse bien `abc` et `12,5`, et les requêtes sont préparées (pas d'injection SQL) | Jeu d'essai : nom vide, 40 et 41 caractères ; couverts `50`, `51`, `0`, `abc`, `12,5` ; menu inconnu | 6f139a9|
| 3| 2026-12-18 | Claude | Erreur 500 sur R4 | **Modifiée** : variables `$debut`, `$fin` et `$couverts` non définies dans `valider()` et constante `CAPACITE` absente. Ajout de `const CAPACITE = 120;`, de `$debut`/`$fin` via `lireDate()` et de `$couverts = (int) $c` | Jeu d'essai R4 : 110 couverts déjà réservés le 2026-03-11, 10 demandés → accepté, 11 → refusé ; réservation annulée non comptée |c9bbac2 |

| 4 | 2026-12-18 | Claude | Erreur 500 sur R4 | **Modifiée** : variables `$debut`, `$fin` et `$couverts` non définies dans `valider()` et constante `CAPACITE` absente. Ajout de `const CAPACITE = 120;`, de `$debut`/`$fin` via `lireDate()` et de `$couverts = (int) $c` | Jeu d'essai R4 : 110 couverts déjà réservés le 2026-03-11, 10 demandés → accepté, 11 → refusé ; réservation annulée non comptée | |
| 5 | 2026-12-18 | Claude | Calcul du montant : R5 (majoration express 10 %), R6 (remise grand groupe 10 %), R7 (arrondi à la centaine supérieure), puis erreur 500 sur le menu zébu | **Modifiée** : ma première version en flottants (`* 1.10`, `* 0.90`) donnait un nombre à virgule, que `intdiv()` refusait (500). Remplacée par un calcul en entiers (`intdiv($montant, 10)`), avec `prix` en `int` et `creer()` qui renvoie `int`. Ordre gardé : base, majoration, remise, arrondi | Zébu à 4 500, 21 couverts du 2026-03-04 au 2026-03-08, date du jour 2026-03-02 : 472 500 → 519 750 → 467 775 → **467 800 Ar** ; réservation du Collège Andohalo (240 repas) : 648 000 Ar ; seuil de R6 : 100 repas avec remise, 98 sans | |
## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
- Une partie de mon code que je sais expliquer sans l'aide de l'IA :
