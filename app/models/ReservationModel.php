<?php

class ReservationModel extends Bdd{

     public function __construct(){
        parent::__construct();
    }

    public function index(): array{
        $reservations = $this->co->prepare('SELECT 
    r.id,
    r.user_id,
    r.activite_id,
    r.date_reservation,
    r.etat,
    u.prenom,
    u.nom,
    a.nom AS activity_name
FROM reservations r
JOIN users u ON r.user_id = u.id
JOIN activities a ON r.activite_id = a.id
ORDER BY r.date_reservation DESC;');
        $reservations->setFetchMode(PDO::FETCH_ASSOC);
        $reservations->execute();
        return $reservations->fetchAll();
    }

   public function createReservation(int $userId, int $activityId): bool {
    $stmt = $this->co->prepare(
        'INSERT INTO reservations (user_id, activite_id, date_reservation) 
         VALUES (:user, :activity, NOW())'
    );
    $created = $stmt->execute([
        'user' => $userId,
        'activity' => $activityId
    ]);

    if (!$created) {
        return false;
    }

    $updatePlaces = $this->co->prepare(
        'UPDATE activities SET places_disponibles = places_disponibles - 1 
         WHERE id = :id AND places_disponibles > 0'
    );
    $updated = $updatePlaces->execute(['id' => $activityId]);

    return $created && $updated;
}



    public function getReservationsByUserId(int $userId) : array{
        $reservations = $this->co->prepare('SELECT 
            r.id,
            r.activite_id,
            r.date_reservation,
            r.etat,
            a.nom
        FROM reservations r
        JOIN activities a ON r.activite_id = a.id
        WHERE r.user_id = :user_id
        ORDER BY r.date_reservation DESC
    ');
        $reservations->setFetchMode(PDO::FETCH_ASSOC);
        $reservations->execute([
            'user_id' => $userId
        ]);
        return $reservations->fetchAll();
    }

public function cancelReservation(int $id): bool {
    $stmt = $this->co->prepare('SELECT activite_id FROM reservations WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reservation) {
        return false; 
    }

    $activityId = $reservation['activite_id'];

    $cancel = $this->co->prepare('UPDATE reservations SET etat = 0 WHERE id = :id');
    $canceled = $cancel->execute(['id' => $id]);

    $updatePlaces = $this->co->prepare('UPDATE activities SET places_disponibles = places_disponibles + 1 WHERE id = :id');
    $updated = $updatePlaces->execute(['id' => $activityId]);

    return $canceled && $updated;
}




   public function getReservationById(int $id) {
    $reservations = $this->co->prepare('SELECT 
        r.id,
        r.user_id,
        r.activite_id,
        r.date_reservation,
        r.etat,
        u.prenom,
        u.nom,
        a.nom AS activity_name,
        a.description as activity_description,
        a.datetime_debut as activity_date,
        a.duree as activity_duree
    FROM reservations r
    JOIN users u ON r.user_id = u.id
    JOIN activities a ON r.activite_id = a.id
    WHERE r.id = :id
    LIMIT 1;');

    $reservations->setFetchMode(PDO::FETCH_ASSOC);
    $reservations->execute([':id' => $id]);

    return $reservations->fetch();
}

public function cancelByActivity(int $activityId): bool
{
    $req = $this->co->prepare('UPDATE reservations SET etat = 0 WHERE activite_id = :activityId');
    return $req->execute([
        'activityId' => $activityId
    ]);
}


}