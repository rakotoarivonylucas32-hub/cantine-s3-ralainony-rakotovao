<?php

class Reservation
{

 const CAPACITE = 120;
    public function __construct(private PDO $pdo) {}

    public function tous(): array
    {
        return $this->pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll();
    }

    /** Premier message d'erreur, ou null si valide */
    public function valider(array $d): ?string
    {
        // R1 : nom de 1 à 40 caractères
        $lng = mb_strlen(trim($d['client'] ?? ''));
        if ($lng < 1 || $lng > 40) {
            return 'R1 : le nom du client doit faire de 1 à 40 caractères.';
        }

        // R1 : couverts entier de 1 à 50
        $c = trim($d['couverts'] ?? '');
        if (!preg_match('/^[0-9]+$/', $c) || (int) $c < 1 || (int) $c > 50) {
            return 'R1 : le nombre de couverts doit etre un entier entre 1 et 50.';
        }

        // R1 : menu existant
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = ?');
        $stmt->execute([trim($d['menu'] ?? '')]);
        if ($stmt->fetchColumn() == 0) {
            return 'R1 : menu inconnu.';
        }

        // R2 : dates
        $erreur = $this->verifierDates(trim($d['date_debut'] ?? ''), trim($d['date_fin'] ?? ''));
        if ($erreur !== null) {
            return $erreur;
        }
                // R3 : delai de preparation
        $erreur = $this->verifierDelai(trim($d['date_debut'] ?? ''), trim($d['date_jour'] ?? ''));
        if ($erreur !== null) {
            return $erreur;
        }
        
        
        
        
        $debut    = $this->lireDate(trim($d['date_debut']));   
        $fin      = $this->lireDate(trim($d['date_fin']));
        $couverts = (int) $c;
//R4
        $stmt = $this->pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= ?
               AND date_fin >= ?"
        );

        for ($j = clone $debut; $j <= $fin; $j->modify('+1 day')) {
            $jour = $j->format('Y-m-d');
            $stmt->execute([$jour, $jour]);

            if ((int) $stmt->fetchColumn() + $couverts > self::CAPACITE) {
                return "R4 : capacité de " . self::CAPACITE . " couverts dépassée le $jour.";
            }
        }

        return null;
    }

    public function creer(array $d, string $dateJour): int
{
    $menu     = trim($d['menu']);
    $couverts = (int) trim($d['couverts']);
    $debut    = $this->lireDate(trim($d['date_debut']));
    $fin      = $this->lireDate(trim($d['date_fin']));

    $montant = $this->calculerMontant($menu, $couverts, $debut, $fin, $dateJour);

    $stmt = $this->pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, statut, date_reservation, montant)
         VALUES (?, ?, ?, ?, ?, 'confirmee', ?, ?)"
    );
    $stmt->execute([
        trim($d['client']),
        $menu,
        $couverts,
        $debut->format('Y-m-d'),
        $fin->format('Y-m-d'),
        $dateJour,
        $montant,
    ]);

    return $montant;
}


    /** Retourne un DateTime si le texte est une vraie date AAAA-MM-JJ, sinon null. */
    private function lireDate(string $texte): ?DateTime
    {
        $d = DateTime::createFromFormat('!Y-m-d', $texte);
        return ($d !== false && $d->format('Y-m-d') === $texte) ? $d : null;
    }

    /** R2 : dates qui existent, fin pas avant debut, 5 jours au plus. */
    private function verifierDates(string $debut, string $fin): ?string
    {
        $d = $this->lireDate($debut);
        $f = $this->lireDate($fin);

        if ($d === null || $f === null) {
            return 'R2 : les dates doivent etre au format AAAA-MM-JJ et exister.';
        }
        if ($f < $d) {
            return 'R2 : la date de fin ne peut pas etre avant la date de debut.';
        }
        $jours = (int) $d->diff($f)->format('%a') + 1;   // premier et dernier jour compris
        if ($jours > 5) {
            return "R2 : la duree est de 5 jours au maximum ($jours jours demandes).";
        }
        return null;
    }
        // ============ R3 : delai de preparation ============

    /** R3 : le premier jour tombe au moins 2 jours après la date du jour. */
    private function verifierDelai(string $debut, string $dateJour): ?string
    {
        $d = $this->lireDate($debut);
        $j = $this->lireDate($dateJour);

        if ($j === null) {
            return 'R3 : la date du jour doit etre au format AAAA-MM-JJ et exister.';
        }
        if ($d === null) {
            return 'R3 : la date de debut est invalide.';
        }
        $ecart = (int) $j->diff($d)->format('%r%a');   // negatif si le debut est avant la date du jour
        if ($ecart < 2) {
            return "R3 : la reservation doit commencer au moins 2 jours après la date du jour (ecart actuel : $ecart jour(s)).";
        }
        return null;
    }    // ============ R8 : annulation avec remboursement ============
    //return boolean + message
    public function annuler(string $id, string $dateJour): array
    {
        $j = $this->lireDate(trim($dateJour));
        if ($j === null) {
            return [false, 'R8 : la date du jour doit etre au format AAAA-MM-JJ et exister.'];
        }

        // numéro inconnu (non numérique ou absent de la table)
        $stmt = $this->pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => preg_match('/^[0-9]+$/', $id) ? (int) $id : -1]);
        $r = $stmt->fetch();
        if ($r === false) {
            return [false, "R8 : la reservation n° $id n'existe pas."];
        }

        // déjà annulée
        if ($r['statut'] === 'annulee') {
            return [false, "R8 : la reservation n° $id est deja annulee."];
        }

        // écart entre la date du jour et le premier jour (négatif si déjà commencée)
        $debut = $this->lireDate($r['date_debut']);
        $ecart = (int) $j->diff($debut)->format('%r%a');
        if ($ecart < 0) {
            return [false, "R8 : la reservation n° $id a deja commence, annulation impossible."];
        }

        $pourcent = $ecart >= 7 ? 100 : ($ecart >= 3 ? 50 : 0);
        $remboursement = intdiv((int) $r['montant'] * $pourcent, 100);   // entiers seulement

        $stmt = $this->pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :d, remboursement = :r
             WHERE id = :id"
        );
        $stmt->execute([':d' => trim($dateJour), ':r' => $remboursement, ':id' => (int) $r['id']]);

        return [true, "Reservation n° $id annulee. Remboursement : $remboursement Ar ($pourcent %)."];
    }

    public function calculerMontant(string $menu, int $couverts, DateTime $debut, DateTime $fin, string $dateJour): int
    {
        $stmt = $this->pdo->prepare('SELECT prix FROM menus WHERE code = ?');
        $stmt->execute([$menu]);
        $prix = (int) $stmt->fetchColumn();

        $jours   = $debut->diff($fin)->days + 1;
        $repas   = $couverts * $jours;
        $montant = $repas * $prix;                       // base

        // R5 : majoration express de 10 % si l'écart est de 2 à 4 jours
        $ecart = (new DateTime($dateJour))->diff($debut)->days;
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant, 10);
        }

        // R6 : remise grand groupe de 10 % si repas >= 100
        if ($repas >= 100) {
            $montant -= intdiv($montant, 10);
        }

        // R7 : arrondi à la centaine supérieure
        return intdiv($montant + 99, 100) * 100;
    }
}
