

<form action="/user/register" method="post" class="form-auth">
    <h2>Créer un compte</h2>
    
    <label for="prenom">Prénom</label>
    <input type="text" id="prenom" name="prenom" required>

    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="motdepasse">Mot de passe</label>
    <input type="password" id="motdepasse" name="motdepasse" required>

    <button type="submit">S'inscrire</button>

    <p class="form-footer">
        Déjà un compte ?
        <a href="/user/login" class="form-link">Se connecter</a>
    </p>
</form>



<?php if (!empty($error)) : ?>
    <p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

