
<body>
<div class="page-center">
    <div class="reservation-card">

        <h3><?= htmlspecialchars($reservation['activity_name']) ?></h3>
        <p><?= htmlspecialchars($reservation['activity_description'] )?></p>
        <p><?= htmlspecialchars($reservation['prenom'] . ' ' . $reservation['nom']) ?></p>
        <p>Date et heure : <?= htmlspecialchars($reservation['activity_date'] )?></p>

        <?php if($reservation['activity_duree'] == "00:00:00"){ ?>
            <p>Durée : Non définie</p>
       <?php }else{ ?>
            <p>Durée : <?= htmlspecialchars($reservation['activity_duree'] )?></p> <?php
        }?>


        <p>Reservée le : <?= htmlspecialchars(date('d/m/Y H:i', strtotime($reservation['date_reservation']))) ?></p>


        <p>
            Statut :
            <?php if ($reservation['etat'] == 1): ?>
                <span class="status status-ok">Confirmée</span>
            <?php else: ?>
                <span class="status status-cancel">Annulée</span>
            <?php endif; ?>
        </p>

        <?php if ($reservation['etat'] == 1): ?>
            <a href="/reservation/cancel/<?= $reservation['id'] ?>" class="btn-cancel">Annuler</a>
        <?php endif; ?>
    </div>
</div>


