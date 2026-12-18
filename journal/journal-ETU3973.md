# Journal de bord individuel

**Nom et prénom :** RATEFINJANAHARY Yves Nathan
**Numéro étudiant :** ETU3973
**Binôme avec :** ANJARA Nomena Idealy (ETU4074)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | 18/12 12h09 | 1 | Disponibilité (R2) + restructuration index | `7e9ac3a` | Vanille : résultats attendus ok | Possibilité d'ignorer une réservation non implémenté, corrigé (`fe751c0`) |
| 1 | 18/12 13:45 | 2 | Nb séjours terminés (R9) | `9a70cae` | A à H | |
| 2 | 18/12 14:08 | 2 | Calcul des remises (R8 à R10) | `7333f9f` | A à H | |
| 3 | 18/12 14:22 | 2 | Calcul de la taxe et des acomptes (R11 et R12) | `795d7e5` | A à H | |
| 4 | 18/12 14:49 | 2 | Calcul devis (R5 à R12) | `5a2754f` | A à H | |
| 5 | 18/12 15:25 | 3 | Insertion en base (R9, R15) | `ebc868a` |  | |
| 6 | 18/12 15:35 | 3 | Reservation sûre métier (R9, R15) | `f7b4bb9` |  | |
| 7 | 18/12 15:50 | 3 | Reservation sûre route et controller (R9, R15) | `a8241a5` | Nouvelles insertions : ok | |
| 8 | 18/12 15:56 | 3 | Concurrence (R15) | `d2a7799` | Execution de concurrence.php : ok | |
| 9 | 18/12 16:20 | Bonus | Bonus B : déclencheur sql | `bb79832` | Execution de bonus-declencheur.php : ok | |


## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | 84f8772 | Mauvais namespaces sur Validation.php et dans le BungalowController.php | dae2ee4 |
| 1 | 6fb4e53 | Aucun controle de validation pour la date du jour et enfants < 0 | 2b6a509 |
| 2 | 2bb3ad6 | Proposition d'une fonction estHauteSaison | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | `f041dbc` |
| 3 | `niveau-3` | `535fc85` |
