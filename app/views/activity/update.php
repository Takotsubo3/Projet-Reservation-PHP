<?php if (!empty($activity)): ?>
<div class="update-activity-card">
    <h2 class="update-activity-title">Modifier l'activité</h2>

    <form method="POST" action="/activity/update/<?= $activity['id'] ?>" class="update-activity-form">
        <label for="nom" class="update-activity-label">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($activity['nom']) ?>" class="update-activity-input" required>

        <label for="description" class="update-activity-label">Description</label>
        <textarea id="description" name="description" class="update-activity-textarea" required><?= htmlspecialchars($activity['description']) ?></textarea>

        <label for="date" class="update-activity-label">Date et heure</label>
        <input type="datetime-local" id="date" name="date" value="<?= date('Y-m-d\TH:i', strtotime($activity['datetime_debut'])) ?>" class="update-activity-input" required>

        <label for="places_disponibles" class="update-activity-label">Nombre de places</label>
        <input type="number" id="places_disponibles" name="places_disponibles" value="<?= htmlspecialchars($activity['places_disponibles']) ?>" class="update-activity-input" required>

        <button type="submit" class="btn-update-activity">Mettre à jour</button>
    </form>
</div>
<?php else: ?>
    <p class="activity-not-found">Aucune activité trouvée.</p>
<?php endif; ?>
