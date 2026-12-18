<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Validation;
use Bungalows\Disponibilites;
use Bungalows\Devis;
use Bungalows\Annulation;


// À ajouter au niveau 3 : POST /reserver et POST /annuler/@id


Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn() => page());

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
Flight::route('POST /devis', function () {


    $saisie = demande();

    $resultat = Devis::devis(
        Base::ouvrir(),
        $saisie,
        jourDuFormulaire()
    );

    page([
        'saisie' => $saisie,
        'resultat' => $resultat,
        'message' => $resultat['erreurs'] === []
            ? ['type' => 'ok', 'texte' => 'Devis calculé.']
            : null,
    ]);
});


Flight::route('POST /reserver', function () {

    $db = Base::ouvrir();
    $transactionOuverte = false;

    $saisie = demande();
    $jour = jourDuFormulaire();

    try {

        $db->exec('BEGIN IMMEDIATE');
        $transactionOuverte = true;

        $resultat = Devis::devis($db, $saisie, $jour);

        if ($resultat['erreurs'] !== []) {

            $db->exec('ROLLBACK');
            $transactionOuverte = false;

            page([
                'saisie' => $saisie,
                'resultat' => $resultat,
                'message' => [
                    'type' => 'erreur',
                    'texte' => 'Réservation refusée.'
                ],
            ]);

            return;
        }
        // 4. Enregistrer la réservation
        $sql = "
            INSERT INTO reservation (
                id_bungalow,
                nom_client,
                email,
                arrivee,
                depart,
                adultes,
                enfants,
                statut,
                net,
                taxe,
                verse,
                cree_le
            ) VALUES (
                :id_bungalow,
                :nom_client,
                :email,
                :arrivee,
                :depart,
                :adultes,
                :enfants,
                'CONFIRMEE',
                :net,
                :taxe,
                :verse,
                :cree_le
            )
        ";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            ':id_bungalow' => $saisie['id_bungalow'],
            ':nom_client' => $saisie['nom_client'],
            ':email' => $saisie['email'],
            ':arrivee' => $saisie['arrivee'],
            ':depart' => $saisie['depart'],
            ':adultes' => $saisie['adultes'],
            ':enfants' => $saisie['enfants'],
            ':net' => $resultat['net'],
            ':taxe' => $resultat['taxe'],
            ':verse' => $resultat['verse'],
            ':cree_le' => $jour
        ]);

        $db->exec('COMMIT');
        $transactionOuverte = false;

        page([
            'saisie' => $saisie,
            'resultat' => $resultat,
            'message' => [
                'type' => 'ok',
                'texte' => 'Réservation enregistrée avec succès !'
            ],
        ]);

    } catch (\Throwable $e) {

        if ($transactionOuverte) {
            $db->exec('ROLLBACK');
        }

        page([
            'saisie' => $saisie,
            'resultat' => [
                'erreurs' => ['Une erreur est survenue lors de la réservation.'],
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ],
            'message' => [
                'type' => 'erreur',
                'texte' => 'Impossible d’enregistrer la réservation. Vérifie la disponibilité et réessaie.'
            ],
        ]);
    }
});

//   POST /reserver       enregistre la réservation

//   POST /annuler/@id    annule une réservation
Flight::route('POST /annuler/@id', function ($id) {
    $resultat = Annulation::annuler(Base::ouvrir(), (int) $id, jourDuFormulaire());
    page(['message' => $resultat['message']]);
});

Flight::start();
