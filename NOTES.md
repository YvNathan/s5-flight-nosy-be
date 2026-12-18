# Notes du binôme

**Binôme :** Nomena Idealy ANJARA (4074) et Yves Nathan RATEFINJANAHARY (3973) 
**Groupe / classe :**
A / P18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | 4074 | 3973 |
| 2 | 4074 | 3973 |
| 3 | 4074 | 3973 |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `src/Controllers/BungalowController.php` : lit le formulaire et transmet les données à la vue et gère les routes avec `index.php`.
- `src/Models/BungalowModel.php` : requêtes SQL sur la table `bungalow`
- `src/Models/ReservationModel.php` : requêtes SQL sur `reservation` et `fermeture` (liste, disponibilité `estLibre()`, séjours terminés, insertion, recherche et annulation logique) 
- `src/Services/Validation.php` : valide la demande (format/existence des dates, passé, durée ≤ 30 nuits et adultes ≥ 1, capacité)
- `src/Services/Tarif.php` : détermine la saison d'une nuit, son prix avec majoration week-end et le séjour minimal 
- `src/Services/Devis.php` : calcule les remises longue durée/fidélité non cumulables, la taxe de séjour, l'acompte et calcule le devis complet
- `src/Services/ReservationService.php` : re-valide, recalcule le devis et enregistre la réservation dans une transaction `BEGIN IMMEDIATE`
- `src/Services/Annulation.php` : calcule le pourcentage de pénalité selon la saison de la nuit d'arrivée, le montant de la pénalité, le remboursement et le reste dû

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus | 28 ou plus | 0% |
| 7 à 13 | 14 à 27 | 30% |
| 2 à 6 | 4 à 13 | 70 % |
| 0 ou 1 , ou arrivée depassée | 0 à 3  , ou arrivée depassée | 100 % | 

## Réponses aux questions

1. Deux périodes ne se chevauchent pas si l'un finit avant l'autre ou au moment l'autre période commence. Notons `[d1, f1]` et `[d2, f2]` les deux segments de période. La condition qui permet de vérifier un chevauchement entl pére les deux périodes est : `d1 < f2 ET f1 > d2` 
2. La disponibilité doit accepter une arrivée le jour d'un départ, car la nuit du jour de départ n'est pas comptée : deux séjours se chevauchent seulement s'ils ont au moins une nuit en commun.

Exemple de la vie réelle : le client A réserve le bungalow Ylang du 16 au 19 janvier. Il occupe les nuits du 16, 17 et 18. Le 19 au matin, il libère le bungalow. Le client B arrive le 19 janvier dans l'après-midi, après le ménage, et réserve du 19 au 21. Les nuits de A (16, 17, 18) et celles de B (19, 20) sont différentes : il n'y a aucun chevauchement, donc la réservation de B est acceptée. Si on la refusait, le bungalow resterait vide la nuit du 19 alors qu'il est libre, et la gérante perdrait de l'argent.

3. **Non cumulable (R10, exemple C)** : les deux remises s'appliquent (8 % fidélité et 10 % longue durée), mais on ne les additionne pas et on garde la plus forte (10 %). **Non applicable (R9, exemple E)** : dès qu'au moins une nuit est en haute saison, la remise fidélité est supprimée (0 %), même s'il n'y a aucune autre remise.

4. Taxe de 28 000 Ar pour 14 nuits (exemple F) :
Selon la règle R11, la taxe de séjour (2 000 Ar par adulte et par nuit) n'est comptée que sur les 7 premières nuits maximum. Pour 2 adultes sur 14 nuits, on plafonne donc à 7 nuits : 2 000 × 2 × min(14, 7) = 2 000 × 2 × 7 = 28 000 Ar.

5. Les pourcentages de pénalité sont les mêmes dans les deux saisons (0, 30, 70, 100 %) ; ce sont les **seuils en jours** qui sont doublés quand la **nuit d'arrivée** est de haute saison (R14). Le 14 juillet est de saison moyenne : les seuils restent 14 / 7 / 2 jours, et 13 jours avant l'arrivée tombe dans le palier « 7 à 13 jours », soit 30 %. Le 15 juillet est de haute saison : les seuils deviennent 28 / 14 / 4 jours, et 13 jours tombe dans le palier « 4 à 13 jours », soit 70 %. Le même délai de 13 jours est donc plus tardif en haute saison, car la gérante ne peut pas revendre le bungalow.

6. Supprimer la ligne effacerait toute trace de l'annulation, alors que la gérante en a besoin. Deux informations seraient perdues :

- **La pénalité et le remboursement** (`penalite`, `remboursement`) : la gérante ne saurait plus combien le client a payé ou doit encore (reste dû), ni ce qui lui a été rendu, ce qui l'empêche de prouver ses comptes en cas de litige.
- **La date d'annulation** (`annulee_le`) : sans elle, impossible de vérifier que la pénalité a été calculée avec le bon palier (R13, R14), ni de savoir si le client a annulé à temps.

Avec l'annulation logique (statut `ANNULEE`), la ligne reste, et la réservation ne bloque plus le bungalow (la disponibilité ne compte que les `CONFIRMEE`). On garde donc l'historique sans perdre de place pour de nouveaux clients.

7. **Séquence produisant une double réservation (sans verrou) :**
```
t1 : Client 1 vérifie estLibre() -> OUI
t2 : Client 2 vérifie estLibre() -> OUI (Client 1 n'a pas encore inséré)
t3 : Client 1 fait INSERT -> succès
t4 : Client 2 fait INSERT -> succès (double réservation !)
```
`BEGIN IMMEDIATE` met un verrou d'écriture dès le début de la transaction : tant que Client 1 n'a pas terminé (COMMIT ou ROLLBACK), Client 2 ne peut pas démarrer sa propre transaction BEGIN IMMEDIATE ; quand il passe ensuite, la réservation de Client 1 est déjà visible et estLibre() refuse.

**Question Bonus B** : Non, ce déclencheur ne rend pas le `BEGIN IMMEDIATE` inutile mais ils sont complémentaires. Le `BEGIN IMMEDIATE` protège le traitement côté application car il empêche plusieurs clients d'effectuer les vérifications de validation et calculs en même temps. Sans lui, le second client irait jusqu'au bout du processus d'insertion avant de recevoir un échec brusque au moment de l'écriture en base. Le `déclencheur-sql` est un dernier filet de protection, car il agit vraiment côté serveur au niveau de la base de données. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
