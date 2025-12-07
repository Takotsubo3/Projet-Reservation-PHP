
<?php if (!empty($error)) : ?>
    <p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="/user/login" class="form-auth">
    <h2>Connexion</h2>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="motdepasse">Mot de passe</label>
    <input type="password" id="motdepasse" name="motdepasse" required>

    <button type="submit">Se connecter</button>

    <p class="form-footer">
        Pas encore de compte ?
        <a href="/user/register" class="form-link">Créer un compte</a>
    </p>
</form>



