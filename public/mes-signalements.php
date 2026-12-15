<?php
require dirname(__DIR__) . '/app/bootstrap.php';
require_auth();
$reports = $reportController->mine();
$pageTitle = 'Mes signalements';
require dirname(__DIR__) . '/views/header.php';
?>
<section class="page-heading">
  <div><div class="eyebrow">ESPACE ÉTUDIANT</div><h1>Mes signalements</h1><p class="muted">Retrouvez ici les problèmes que vous avez déclarés.</p></div>
  <a class="button" href="signaler.php">+ Nouveau signalement</a>
</section>

<?php if (!$reports): ?>
  <div class="empty-state"><div class="empty-icon">◎</div><h2>Aucun signalement pour le moment</h2><p class="muted">Lorsque vous signalerez un problème, il apparaîtra ici.</p><a href="signaler.php">Créer mon premier signalement</a></div>
<?php else: ?>
  <div class="report-grid">
    <?php foreach ($reports as $report): ?>
      <article class="report-card">
        <img class="report-image" src="uploads/thumbs/<?= e($report['photo']) ?>" alt="Photo du signalement : <?= e($report['titre']) ?>">
        <div class="report-content">
          <div class="report-top"><span class="status"><?= e($report['statut']) ?></span><span class="date"><?= e(date('d/m/Y à H:i', strtotime($report['cree_le']))) ?></span></div>
          <h2><?= e($report['titre']) ?></h2>
          <p class="report-meta"><?= e($report['lieu']) ?> · <?= e($report['categorie']) ?></p>
          <p><?= nl2br(e($report['description'])) ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php require dirname(__DIR__) . '/views/footer.php'; ?>
