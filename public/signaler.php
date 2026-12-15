<?php
require dirname(__DIR__) . '/app/bootstrap.php';
require_auth();
$reportController->create();
$pageTitle = 'Nouveau signalement';
require dirname(__DIR__) . '/views/header.php';
?>
<section class="form-card">
  <div class="eyebrow">CAMPUS · SIGNALEMENT</div>
  <h1>Signaler un problème</h1>
  <p class="muted">Décrivez le problème et ajoutez une photo pour aider le service technique.</p>
  <form method="post" action="signaler.php" enctype="multipart/form-data">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Titre<input name="titre" maxlength="150" required placeholder="Ex. Prise électrique cassée"></label>
    <div class="two-cols">
      <label>Lieu<select name="lieu" required><option value="">Choisir un lieu</option>
        <?php foreach (App\Controllers\ReportController::LOCATIONS as $location): ?>
          <option value="<?= e($location) ?>"><?= e($location) ?></option>
        <?php endforeach; ?>
      </select></label>
      <label>Catégorie<select name="categorie" required><option value="">Choisir une catégorie</option>
        <?php foreach (App\Controllers\ReportController::CATEGORIES as $category): ?>
          <option value="<?= e($category) ?>"><?= e($category) ?></option>
        <?php endforeach; ?>
      </select></label>
    </div>
    <label>Description<textarea name="description" rows="5" maxlength="5000" required placeholder="Expliquez ce qui s'est passé..."></textarea></label>
    <label>Photo (JPEG ou PNG, 2 Mo maximum)<input type="file" name="photo" accept="image/jpeg,image/png" required></label>
    <p class="hint">La photo sera vérifiée côté serveur et une miniature sera créée automatiquement.</p>
    <button class="button" type="submit">Envoyer le signalement</button>
  </form>
</section>
<?php require dirname(__DIR__) . '/views/footer.php'; ?>
