# Journal d'usage de l'IA individuel

**Nom et prénom :** ANJARA Nomena Idealy
**Numéro étudiant :** ETU4074
**Binôme avec :** RATEFINJANAHARY Yves Nathan (ETU3973)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 12:00 | Claude, Sonnet 5.5 | Corriger ma classe `Validation::controler`. | Modifiée | `$adultes = 0` remplacé par `$adultes < 1` ; refus accumulés au lieu de `return` partout ; capacité en entiers avec `intdiv` | Jeux d'essai niveau 1 (Ylang 2/1, Vanille 2/4, 2/5, 0/1, 30 février) | `6fb4e53` |
| 2 | 12:30 | Claude, Sonnet 5.5 | Expliquer l'erreur 500 sur `POST /devis`. | Gardée | Namespace de `Validation` rendu cohérent avec le `use` du contrôleur | Test Ylang 2/1 : « capacité dépassée (3 places pour 2) » | `84f8772` |
| 3 | 14:10 | Claude, Sonnet 5.5 | Corriger ma méthode `prixNuit` . | Modifiée | Nom `prixNuit` ajouté, appel de `self::saison()`, arrondi `intdiv(... + 5000, 10000)` | Vanille : 180 000, 216 000, 324 000 | `08a79e4` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : 
2. Une chose comprise grâce à elle : R13 et R14
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : tous 

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
