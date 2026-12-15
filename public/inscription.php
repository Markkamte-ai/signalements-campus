<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
require dirname(__DIR__) . '/app/bootstrap.php';
if (current_user_id()) redirect('mes-signalements.php');
$authController->register();
$pageTitle = 'Créer un compte';
require dirname(__DIR__) . '/views/header.php';
?>
<section class="auth-card">
  <h1>Créer un compte</h1>
  <p class="muted">Inscrivez-vous pour signaler un problème sur le campus.</p>
  <form method="post" action="inscription.php">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Prénom<input name="prenom" maxlength="100" required autocomplete="given-name"></label>
    <label>Adresse e-mail<input type="email" name="email" maxlength="190" required autocomplete="email"></label>
    <label>Mot de passe<input type="password" name="mot_de_passe" minlength="8" required autocomplete="new-password"></label>
    <label>Confirmer le mot de passe<input type="password" name="confirmation" minlength="8" required autocomplete="new-password"></label>
    <button class="button" type="submit">Créer mon compte</button>
  </form>
  <p class="switch">Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>
</section>
<?php require dirname(__DIR__) . '/views/footer.php'; ?>
