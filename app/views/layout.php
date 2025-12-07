<!DOCTYPE html>
<html lang="fr">

<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/public/style.css">
 <title><?= $title ?? 'Mon titre par défaut' ?></title>
</head>

<body>
 <header>
<?php  $isAdmin = isset($_SESSION['user']) && $_SESSION['user'] == 0;
?>

<nav class="menu">
    <ul>
        <?php if ($isAdmin): ?>
            <li><a href="/activity">Activités</a></li>
            <li><a href="/reservation/list">Réservations</a></li>
            <li><a href="/user/">Utilisateurs</a></li>
            <li><a href="/user/logout">Déconnexion</a></li>
        
        <?php elseif (isset($_SESSION['user'])): ?>
            <li><a href="/activity">Activités</a></li>
            <li><a href="/reservation">Mes réservations</a></li>
            <li><a href="/user/logout">Déconnexion</a></li>

        <?php else: ?>
            <li><a href="/user/login">Connexion</a></li>
            <li><a href="/user/register">Créer un compte</a></li>
        <?php endif; ?>
    </ul>
</nav>

 </header>

 <main>
  <?= $content ?? '<p>Aucun contenu à afficher</p>' ?>
 </main>

</html>