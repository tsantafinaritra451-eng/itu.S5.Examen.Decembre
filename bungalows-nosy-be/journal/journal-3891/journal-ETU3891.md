# Journal de bord individuel

**Nom et prénom :** VOHITRINIAVO Tommy Armel
**Numéro étudiant :** ETU3891
**Binôme avec :** RAMAROMANANA Tsanta MAhery Finaritra Ramarofaritra (ETU4590)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N°  | Date et heure           | Niveau | Tâche réalisée                                                   | Hash du commit | Jeu d'essai vérifié                                                                    | Remarque                              |
| --- | ----------------------- | ------ | ---------------------------------------------------------------- | -------------- | -------------------------------------------------------------------------------------- | ------------------------------------- |
| 0   | *(exemple)* 18/12 10h50 | 1      | Contrôle de capacité (R3)                                        | `a1b2c3d`      | Vanille 2/5 : refus                                                                    | Oubli de l'arrondi supérieur, corrigé |
| 1   | 18/12 11:27             | 1      | Ajout de la validation des dates (R1)                            | `9ecf56d`      |                                                                                        |                                       |
| 2   | 18/12 11:34             | 1      | Ajout du contrôle de durée et d'adulte (R4)                      | `83b3ff6`      | Vanille 0/1 : un adulte : il faut au moins un adulte                                   |                                       |
| 3   | 18/12 11:38             | 1      | Ajout du contrôle de capacité (R3)                               | `a49e913`      | Vanille 2/5 : capacité : Capacite depasse : 5 places necessaires pour un bungalow de 4 |                                       |
| 4   | 18/12 11:43             | 1      | function erreurDemande                                           | `604ce35`      |                                                                                        |                                       |
| 5   | 18/12 12:51             | 2      | Ajout des saisons et du prix d'une nuit (R5, R6)                 | `96e0214`      | Vanille, 4 → 7 février 2027: exemple A : 3 nuits, 612000 : 612000                      |                                       |
| 6   | 18/12 12:58             | 2      | Ajout du séjour minimal (R7)                                     | `f98f5bd`      | saison du 2027-09-15 = 150                                                             |                                       |
| 7   | 18/12 13:07             | 2      | Branchement du devis dans POST /devis                            | `90a58b2`      |                                                                                        |                                       |
| 8   | 18/12 13:25             | 2      | Journal                                                          | `b20d3f1`      |                                                                                        |                                       |
| 9   | 18/12 15:25             | 3      | Ajout du calcul de la penalite de l'annulation (R13, R14)        | `a04fc25`      | Rakoto (Ylang, 10 → 14 janvier 2027 ) : Réservation n° 3 annulée (23 jours avant l'arrivée, pénalité 0 %). Pénalité : 0 Ar, remboursement : 137 000 Ar, reste dû : 0 Ar                                                  |                                       |
| 10  | 18/12 15:30             | 3      | Ajout de la suppression logique et de la route POST /annuler/@id | `73814ac`      |                                                                                        |                                       |




## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------ | ------------------- |
| 1      | `c1f9fcc` | La requête traite les réservations confirmées et les fermetures avec des bornes strictes, ce qui permet une arrivée le jour d'un départ. | Aucun correctif nécessaire repéré. |
| 2      | `e28559c` | À signaler : le calcul des 30 % de l'acompte utilise une division flottante, alors que le sujet demande des calculs entiers et un arrondi au millier supérieur. | Aucun commit de correction repéré. |
| 3      | `54ac89c` | La transaction commence par `BEGIN IMMEDIATE`; le devis, le contrôle de disponibilité et l'insertion sont dans la transaction, avec `ROLLBACK` en cas de refus ou d'exception. | Aucun correctif nécessaire repéré. |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash      |
| ------ | ------------- | --------- |
| 1      | `niveau-1`    | `a295811` |
| 2      | `niveau-2`    | `afe354a` |
| 3      | `niveau-3`    |           |
