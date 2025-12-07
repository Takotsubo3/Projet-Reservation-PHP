
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activités</title>
</head>
<body>
    <h1>Activités disponibles</h1>
<?php foreach ($activities as $activity):  ?>
    <div class="item">
        <p><a href="/activity/show/<?=$activity['id']?>"><?=htmlspecialchars($activity['nom']) ?> - <?= htmlspecialchars($activity['datetime_debut'])?></a></p>
    </div>
<?php endforeach; ?>


</body>
</html>