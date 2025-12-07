<?php
require_once 'C:\xampp\htdocs\MVC\app\models\ActivityModel.php';
// echo 'path: ' . __DIR__ .  '../models/ActiviteModel.php';

class  ActivityController {
    use Render;

    public function index():void{
        $activityModel = new ActivityModel();
        $activities = $activityModel->getAllActivities();

        $data = [
            'title' => 'Liste des activités',
            'activities' => $activities
        ];

        $this->renderView('activity/index', $data);
    }

   public function show(int $id): void {
 
    $activityModel = new ActivityModel();
    $activity = $activityModel->getActivityById($id);

    if (!$activity) {
        die('Activity not found');
    }

    $data = [
        'title' => 'Détails de l\'activité',
        'activity' => $activity
    ];

    $this->renderView('activity/one', $data);
}

    public function update(int $id): void {
    $activityModel = new ActivityModel();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'nom' => trim($_POST['nom']),
            'description' => trim($_POST['description']),
            'date' => $_POST['date'],
            'places_disponibles' => intval($_POST['places_disponibles']),
        ];

        $activityModel->updateActivity($id, $data);

        header('Location: /activity/show/' . $id);
        exit();
    } else {
        $activity = $activityModel->getActivityById($id);

        $this->renderView('activity/update', [
            'title' => 'Modifier l\'activité',
            'activity' => $activity
        ]);
    }
}


public function delete(int $id): void
{
    $activityModel = new ActivityModel();
    $reservationModel = new ReservationModel();

    $reservationModel->cancelByActivity($id);

    $activityModel->deleteActivity($id);

    header('Location: /activity');
    exit();
}

}