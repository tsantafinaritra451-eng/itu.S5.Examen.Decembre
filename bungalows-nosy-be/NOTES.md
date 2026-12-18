# Notes du binôme

**Binôme :** VOHITRINIAVO Tommy Armel et RAMAROMANANA Tsanta Mahery Finaritra Ramarofaritra
**Groupe / classe :** p18  Groupe A

## Répartition du travail

| Niveau | Personne A  | Personne B     |
| ------ | ----------- | -------------- |
| 1      | R1, R3 , R4 | R2             |
| 2      | R5, R6, R7  | R8,R10,R11,R12 |
| 3      | R13, R14    | R9,R15         |

## Architecture choisie

- `Acompte` : calcule l’acompte à verser selon le montant net et le délai avant l’arrivée.
- `Annulation` : vérifie une demande d’annulation, calcule la pénalité et met à jour la réservation.
- `Base` : ouvre la base SQLite de l’application ou une base en mémoire.
- `CalculRemise` : choisit la remise applicable et calcule le montant remisé et le net.
- `Dates` : valide, compare, décale et énumère les dates des nuits d’un séjour.
- `Devis` : contrôle la demande et construit le devis détaillé du séjour.
- `Disponibilites` : vérifie en base les réservations et fermetures qui chevauchent le séjour.
- `Fidelite` : calcule la remise de fidélité à partir des séjours terminés du client.
- `Remise` : détermine le pourcentage de remise selon la durée du séjour.
- `Tarif` : calcule les tarifs par nuit selon la saison et le jour de la semaine, et le séjour minimal.
- `Taxe` : calcule la taxe de séjour sur les adultes et les sept premières nuits au plus.
- `Validation` : contrôle la validité des dates, la durée, le nombre d’adultes et la capacité du bungalow.
- `Reservation` : insère une réservation confirmée dans la base, avec transaction et verrouillage.

## Cas limites repérés (au moins 5)

| N°  | Exigence | Cas limite | Décision prise | Comment vérifié |
| --- | -------- | ---------- | -------------- | --------------- |
| 1   |          |            |                |                 |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison      | Haute saison           |
| --------------------- | ---------------------- | ---------------------- |
| Palier 1              | 14 jours ou plus : 0 % | 28 jours ou plus : 0 % |
| Palier 2              | 7 à 13 jours : 30 %    | 14 à 27 jours : 30 %   |
| Palier 3              | 1 à 6 jours : 70 %     | 7 à 13 jours : 70 %    |
| Palier 4              | 0 jour : 100 %          | 0 à 6 jours : 100 %    |
## Réponses aux questions

1. Deux séjours se chevauchent si l’arrivée de chacun est avant le départ de l’autre : `arrivee1 < depart2` et `arrivee2 < depart1`. Si l’une de ces conditions est fausse, les séjours n’ont aucune nuit en commun.
2. Une arrivée le jour du départ précédent est permise parce que le jour du départ n’est pas une nuit du séjour. Par exemple, un client quitte le bungalow le 14 au matin et le suivant y arrive le 14 après le ménage : leurs séjours ne partagent aucune nuit.
3. Dans l’exemple C, la remise de fidélité est applicable, mais elle ne se cumule pas avec celle de longue durée : on retient la plus élevée, soit 10 %. Dans l’exemple E, le séjour comprend une nuit de haute saison ; la règle R9 rend alors la remise de fidélité inapplicable, même si le client est fidèle.
4. La taxe est plafonnée aux sept premières nuits : `2 000 Ar × 2 adultes × 7 nuits = 28 000 Ar`. Les sept nuits suivantes ne génèrent pas de taxe supplémentaire.
5. Les seuils de pénalité sont doublés si la nuit d’arrivée est en haute saison. Pour une arrivée le 14 juillet, 13 jours avant correspond au palier 7 à 13 jours, donc 30 %. Pour une arrivée le 15 juillet, qui est en haute saison, 13 jours correspond au palier 7 à 13 jours de la grille doublée, donc 70 %.
6. Un `DELETE` supprimerait l’historique de la réservation. La gérante perdrait notamment les informations sur le client et le séjour réservé, ainsi que les montants versés et les détails financiers de l’annulation (pénalité et remboursement). Le statut `ANNULEE` conserve ces informations tout en libérant le bungalow.
7. Sans verrou, les deux clients peuvent vérifier avant qu’aucun n’insère :

   ```text
   Client A : vérifie → disponible
   Client B : vérifie → disponible
   Client A : insère la réservation
   Client B : insère la même réservation
   ```

   `BEGIN IMMEDIATE` prend le verrou d’écriture avant la vérification. Le second client doit attendre la fin de la première transaction ; après son `COMMIT`, il refait le contrôle, voit la réservation confirmée et est refusé.
**Question bonus.** Le déclencheur ajoute une protection au niveau de la base et refuse une insertion qui créerait un chevauchement, y compris si elle vient d’un autre programme. Il ne remplace pas `BEGIN IMMEDIATE` : celui-ci verrouille avant le contrôle applicatif et garantit que la vérification et l’enregistrement appartiennent à la même transaction. Le déclencheur est une défense complémentaire.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
