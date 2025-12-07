<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <h1>Mes réservations</h1>

<?php if (!empty($reservations)):  ?>
    <?php foreach ($reservations as $reservation): ?>
        <div class="item">
            <p>
                <a href="/reservation/show/<?=$reservation['id']?>">
                    <?= htmlspecialchars($reservation['nom']) ?>
                </a>
            </p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="item-empty">Aucune réservation trouvée.</p>
<?php endif; ?>



</body>
</html>