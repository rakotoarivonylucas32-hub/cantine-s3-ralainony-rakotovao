<?php

class Reservation
{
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
            return 'R1 : le nombre de couverts doit être un entier entre 1 et 50.';
        }

        // R1 : menu existant
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = ?');
        $stmt->execute([trim($d['menu'] ?? '')]);
        if ($stmt->fetchColumn() == 0) {
            return 'R1 : menu inconnu.';
        }

        return null;
    }

    public function creer(array $d, string $dateJour): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, statut, date_reservation, montant)
             VALUES (?, ?, ?, ?, ?, 'confirmee', ?, 0)"
        );
        $stmt->execute([
            trim($d['client']),
            trim($d['menu']),
            (int) trim($d['couverts']),
            trim($d['date_debut'] ?? ''),
            trim($d['date_fin'] ?? ''),
            $dateJour,
        ]);
    }
}