<h1 class="reservations-title">Reservations</h1>

<?php if (!empty($reservations)): ?>
<div class="reservations-list">

    <?php foreach ($reservations as $reservation): ?>
    <div class="reservation-item">

        <h3 class="reservation-user">
            <?= htmlspecialchars($reservation['prenom'] . ' ' . $reservation['nom']) ?>
        </h3>

        <p class="reservation-activity">
            Activité : <?= htmlspecialchars($reservation['activity_name']) ?>
        </p>

        <p class="reservation-date">
            Date : <?= date('d/m/Y H:i', strtotime($reservation['date_reservation'])) ?>
        </p>

        <p class="reservation-status">
            Statut :
            <span class="<?= $reservation['etat'] ? 'status-confirmed' : 'status-cancelled' ?>">
                <?= $reservation['etat'] ? 'Confirmée' : 'Annulée' ?>
            </span>
        </p>

        <a class="reservation-details-btn" href="/reservation/show/<?= $reservation['id'] ?>">Voir détails</a>

    </div>
    <?php endforeach; ?>

</div>

<?php else: ?>
<p class="empty-message">Aucune réservation trouvée.</p>
<?php endif; ?>
