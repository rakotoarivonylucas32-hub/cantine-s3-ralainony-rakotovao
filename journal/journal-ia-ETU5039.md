# Journal IA : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RALINONY Ny Sariaka Mathieu
- **Numéro d'étudiant** : ETU5039

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | Comment vérifier qu'une date existe vraiment (le `2026-02-30` doit être refusé) | Gardée : `createFromFormat('!Y-m-d')` puis comparaison de `format('Y-m-d')` avec le texte saisi. Sans cette comparaison, PHP corrige `2026-02-30` en `2026-03-02` et la date serait acceptée | N1-11, N1-12 : refusés avec « R2 : ... » | `xxxxxxx` |
| 2 | 2026-12-18 | Claude | Comment calculer la durée d'une réservation, premier et dernier jour compris | Gardée : `diff()` puis `+ 1`. Du 2026-04-27 au 2026-05-01, l'écart est 4, donc 5 jours | N1-13 (6 jours) refusé, N1-14 (5 jours) accepté | `xxxxxxx` |
| 3 | 2026-12-18 | Claude | Comment brancher R2 dans la classe `Reservation` de B, en respectant l'ordre des règles | Gardée : la méthode `verifierDates()` est appelée dans `valider()` après R1 et avant R3/R4, avec `trim()` sur les dates comme dans `creer()` | N1-10 à N1-14 dans le navigateur ; test de B sur mon R2 | `xxxxxxx` |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
- Une partie de mon code que je sais expliquer sans l'aide de l'IA :
