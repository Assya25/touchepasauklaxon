<?php

require_once __DIR__ . '/../../config/database.php';

class Trajet
{
    public static function all()
    {
        $pdo = getPDO();

        $stmt = $pdo->query('SELECT * FROM trajets ORDER BY date_depart ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id)
    {
        $pdo = getPDO();

        $stmt = $pdo->prepare('SELECT * FROM trajets WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update($id, $ville_depart, $ville_arrivee, $date_depart, $places)
    {
        $pdo = getPDO();

        $stmt = $pdo->prepare('
            UPDATE trajets
            SET ville_depart = ?, ville_arrivee = ?, date_depart = ?, places = ?
            WHERE id = ?
        ');

        return $stmt->execute([
            $ville_depart,
            $ville_arrivee,
            $date_depart,
            $places,
            $id
        ]);
    }

    public static function delete($id)
    {
        $pdo = getPDO();

        $stmt = $pdo->prepare('DELETE FROM trajets WHERE id = ?');
        return $stmt->execute([$id]);
    }
}