<h1 class="users-title">Utilisateurs</h1>

<div class="users-list">

<?php foreach ($users as $user): ?>
    <div class="user-card">
        <h3><?= htmlspecialchars($user['nom'] . " " . $user['prenom']) ?></h3>
        <p><?= htmlspecialchars($user['email']) ?></p>
    </div>
<?php endforeach; ?>

</div>
