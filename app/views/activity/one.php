
    <h1 style="text-align: center;">Activités disponibles</h1>
  <div class="activity-card">
    <h3><?= htmlspecialchars($activity['nom']) ?></h3>
    <p><?= htmlspecialchars($activity['description']) ?></p>

    <?php if ($activity['places_disponibles'] == 0){ ?>
        <span class="status status-full">Complet</span>
    <?php } else { ?>
        <span class="status status-available">Places disponibles : <?= htmlspecialchars($activity['places_disponibles']) ?></span>
    <?php }  ?>

    <p>Date et heure : <?= date('d/m/Y H:i', strtotime($activity['datetime_debut'])) ?></p>
    <p>Durée : <?= htmlspecialchars($activity['duree']) ?></p>
    <p>Type : <?= htmlspecialchars($activity['nom_type_activite']) ?></p>

    <?php if ($activity['places_disponibles'] > 0) {?>
        <form method="POST" action="/reservation/create/<?= $activity['id'] ?>">
            <button type="submit" class="btn-reserve">Réserver</button>
        </form>
    <?php } else { ?>
        <button class="btn-reserve disabled" disabled>Complet</button>
    <?php } ?>

    <?php if ($_SESSION['user'] == 0): ?>
    <div class="admin-buttons">
        <a href="/activity/update/<?= $activity['id'] ?>" class="btn-edit">Modifier</a>
        <a href="/activity/delete/<?= $activity['id'] ?>" class="btn-delete">Supprimer</a>
    </div>
<?php endif; ?>

</div>
