<?php
require __DIR__ . '/includes/bootstrap.php';
page_header('Independent lab', ['active' => 'independent']);
?>
<main id="main">
  <section class="page-hero">
    <div class="container">
      <p class="eyebrow">Independent lab</p>
      <h1>Your own bench. No fixed steps.</h1>
      <p class="lead">Pick a Physics area. Its cabinet holds only that area's apparatus, so you can explore freely, take readings and keep notes.</p>
    </div>
  </section>
  <div class="container section">
    <div class="area-grid">
      <?php foreach (all_areas() as $a): ?>
        <div class="area-card" data-area="<?= e($a['slug']) ?>">
          <div class="area-media"><img src="<?= e($a['image']) ?>" alt="" loading="lazy"><span class="area-symbol" aria-hidden="true"><?= e($a['symbol']) ?></span></div>
          <div class="area-body">
            <h2 style="font-size:var(--text-lg)"><?= e($a['name']) ?> lab</h2>
            <p><?= e(implode(', ', array_slice($a['apparatus'], 0, 5))) ?> and more.</p>
            <?php if ($a['independent_ready']): ?>
              <a class="btn btn-primary btn-sm" href="lab.php?area=<?= e($a['slug']) ?>&amp;mode=independent">Enter the lab<span class="visually-hidden">: <?= e($a['name']) ?></span></a>
            <?php else: ?>
              <span class="chip chip-soon" style="align-self:flex-start">In development</span>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php page_footer();
