<?php

class ActivityModel extends Bdd{

 public function __construct(){
  parent::__construct();
}

 public function getAllActivities(): array{
    $stmt = $this->co->prepare('SELECT * FROM activities');
    $stmt->execute();
    $activities =  $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $activities;
 }

public function getActivityById(int $id): array
{
    $stmt = $this->co->prepare('SELECT 
    a.id,
    a.nom,
    a.type_id,
    a.places_disponibles,
    a.description,
    a.datetime_debut,
    a.duree,
    t.id AS type_id_activite,
    t.nom AS nom_type_activite
FROM activities a
JOIN type_activite t ON a.type_id = t.id
WHERE a.id = :id
LIMIT 1;
');
    $stmt->execute(['id' => $id]);
    $activity =  $stmt->fetch(PDO::FETCH_ASSOC);
    return $activity;
}

 public function getPlacesLeft(int $id): int{
    $places = $this->co->prepare('SELECT places_disponibles FROM activities WHERE id = :id LIMIT 1');
    $poaces->setFetchMode (PDO::FETCH_CLASS, 'Places');
    $places->execute([
        'id' => $id
    ]);

    $result = $places->fetch() ?? 0;
 }

 public function updateActivity(int $id, array $data): void{
    $update = $this->co->prepare('UPDATE activities SET nom = :nom, description = :description, datetime_debut = :date, places_disponibles = :places_disponibles WHERE id = :id');
    $update->execute([
        'nom' => $data['nom'],
        'description' => $data['description'],
        'date' => $data['date'],
        'places_disponibles' => $data['places_disponibles'],
        'id' => $id
    ]);
 }

 public function deleteActivity(int $id): void{
    $delete = $this->co->prepare('DELETE FROM activities WHERE id = :id');
    $delete->execute([
        'id' => $id
    ]);
 }
}