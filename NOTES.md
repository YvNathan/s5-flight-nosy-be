# Notes du binôme

**Binôme :** Nomena Idealy ANJARA (4074) et Yves Nathan RATEFINJANAHARY (3973) 
**Groupe / classe :**
A / P18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | 4074 | 3973 |
| 2 | 4074 | 3973 |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)


| N° | Exigence | Cas | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R4 | Séjour de 30 puis 31 nuits | 30 accepté, 31 refusé (`> 30`) | 10 fév à 12 mars accepté ; à 13 mars refusé |
| 2 | R2 | Arrivée le jour d'un départ | Accepté (bornes strictes) | Ylang 16 à 18 janvier : libre |
| 3 | R3 | 2 adultes + 5 enfants, Vanille | Refusé (2 + 3 = 5 > 4) | Refus capacité affiché |
| 4 | R5 | Nuits du 14 et du 15 juillet | 120 puis 150 | Test en ligne de commande |
| 5 | R7 | 14 à 16 juillet | Refusé : minimum 3 nuits (nuit du 15 en haute saison) | `sejourMinimal` renvoie 3 |
## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Deux périodes ne se chevauchent pas si l'un finit avant l'autre ou au moment l'autre période commence. Notons `[d1, f1]` et `[d2, f2]` les deux segments de période. La condition qui permet de vérifier un chevauchement entl pére les deux périodes est : `d1 < f2 ET d2 > f1` 
2. La disponibilité doit accepter une arrivée le jour d'un départ, car la nuit du jour de départ n'est pas comptée : deux séjours se chevauchent seulement s'ils ont au moins une nuit en commun.

Exemple de la vie réelle : le client A réserve le bungalow Ylang du 16 au 19 janvier. Il occupe les nuits du 16, 17 et 18. Le 19 au matin, il libère le bungalow. Le client B arrive le 19 janvier dans l'après-midi, après le ménage, et réserve du 19 au 21. Les nuits de A (16, 17, 18) et celles de B (19, 20) sont différentes : il n'y a aucun chevauchement, donc la réservation de B est acceptée. Si on la refusait, le bungalow resterait vide la nuit du 19 alors qu'il est libre, et la gérante perdrait de l'argent.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
