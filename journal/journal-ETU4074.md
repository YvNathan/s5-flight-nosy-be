# Journal de bord individuel

**Nom et prénom :** ANJARA Nomena Idealy
**Numéro étudiant :** ETU4074
**Binôme avec :** RATEFINJANAHARY Yves Nathan (ETU3973)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 |  18/12 12h07 | 1 | validation de demande (R1,R3,R4) | `6fb4e53` | php -l |   |
| 1 | 18/12 12h 49 | 1 | Contrôleur et route POST /devis (R1, R3, R4, R2) | `84f8772`  | Ylang 2/1 :  Refus : capacité dépassée (3 places pour 2).  | Correction du namespace de Validation (500 réglé) |
| 2 | 18/12 14h06 | 2 | Saison d'une nuit(R5) | `2bb3ad6` |9 nuits de test : 100, 120, 150, 150, 120, 100, 150, 150, 100 | |
| 3 | 18/12 14h17 | 2 | Prix d'une nuit et sejour minimale(R6,R7) | `08a79e4` | Vanille 4 fév : 180 000 ; 5 fév : 216 000 ; 16 juil : 324 000(pour le prix nuit) et 24 à 27 déc : 5 ; 14 à 16 juil : 3 ; 20 à 23 déc : 3 ; 4 à 6 fév : 1 (pour le sejour minimale)     
| |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `fe751c0` | `estLibre` (`ReservationModel`): parenthèse fermante manquante après `(:ignorer IS NULL OR id != :ignorer)`, ce qui provoque une erreur SQL. Bornes `<` et `>` et statut `CONFIRMEE` corrects. | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |  `d14db18` |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |