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

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
