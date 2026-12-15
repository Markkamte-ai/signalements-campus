<?php $success = flash('success'); $error = flash('error'); ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'Signalements du campus') ?> · Campus</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">C</span><span>Campus<span class="brand-light"> / Signalements</span></span></a>
  <nav>
    <?php if (current_user_id()): ?>
      <a href="mes-signalements.php">Mes signalements</a>
      <a href="signaler.php">Signaler</a>
      <form class="logout-form" method="post" action="deconnexion.php">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <button type="submit" class="nav-logout">Déconnexion</button>
      </form>
    <?php else: ?>
      <a href="connexion.php">Connexion</a><a class="nav-cta" href="inscription.php">Créer un compte</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
  <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
