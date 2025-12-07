<?php

class ReservationController{
    use Render;

    public function index(): void{ // list->get all reservation for admin -> change function name to list and add index to get resrvationby user id
        $reservationModel = new ReservationModel();
        $userId = $_SESSION['user'] ?? null;

        if ($userId === null) {
            header('Location: /login');
            exit();
        }

        $reservations = $reservationModel->getReservationsByUserId($userId);
        // $reservations = $reservationModel->index();

        $data = [
            'title' => 'Mes Réservations',
            'reservations' => $reservations
        ];

        $this->renderView('reservation/index', $data);
    }

    public function create(int $activityId): void{  //update places left --
        $reservationModel = new ReservationModel();
        $userId = $_SESSION['user'];

        $created = $reservationModel->createReservation($userId, $activityId);

        if ($created) {
            header('Location: /reservation');
            exit();
        } else {
            $data = [
                'title' => 'Erreur de Réservation',
                'message' => 'Une erreur est survenue lors de la création de la réservation.'
            ];
            $this->renderView('reservation/error', $data);
        }
    }

    public function show(int $id) {
        $reservationModel = new ReservationModel();
        $reservation = $reservationModel->getReservationById($id);

        $data = [
            'title' => 'Détails de la Réservation',
            'reservation' => $reservation
        ];

        $this->renderView('reservation/one', $data);
    }

    public function cancel(int $id): void{ //update places left ++
        $reservationModel = new ReservationModel();
        $canceled = $reservationModel->cancelReservation($id);

        if ($canceled) {
            header('Location: /reservation');
            exit();
        } else {
            $data = [
                'title' => 'Erreur d\'Annulation',
                'message' => 'Une erreur est survenue lors de l\'annulation de la réservation.'
            ];
            $this->renderView('reservation/error', $data);
        }
    }

      public function list(): void{ // list->get all reservation for admin -> change function name to list and add index to get resrvationby user id
        $reservationModel = new ReservationModel();

        // $reservations = $reservationModel->getReservationsByUserId($userId);
        $reservations = $reservationModel->index();

        $data = [
            'title' => 'Réservations',
            'reservations' => $reservations
        ];

        $this->renderView('reservation/list', $data);
    }
}