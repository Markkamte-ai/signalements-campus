<?php
require dirname(__DIR__) . '/app/bootstrap.php';
if (current_user_id()) redirect('mes-signalements.php');
$authController->login();
$pageTitle = 'Connexion';
require dirname(__DIR__) . '/views/header.php';
?>
<section class="auth-card">
  <h1>Connexion</h1>
  <p class="muted">Connectez-vous pour accéder à vos signalements.</p>
  <form method="post" action="connexion.php">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Adresse e-mail<input type="email" name="email" required autocomplete="email"></label>
    <label>Mot de passe<input type="password" name="mot_de_passe" required autocomplete="current-password"></label>
    <button class="button" type="submit">Se connecter</button>
  </form>
  <p class="switch">Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
</section>
<?php require dirname(__DIR__) . '/views/footer.php'; ?>
