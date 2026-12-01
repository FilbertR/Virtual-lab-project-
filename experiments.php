<?php
require __DIR__ . '/includes/bootstrap.php';

$areas = all_areas();
$areaNames = array_column($areas, 'name', 'slug');
page_header('Experiments', ['active' => 'experiments']);
?>
<main id="main">
  <section class="page-hero">
    <div class="container">
      <p class="eyebrow">Experiments</p>
      <h1>WASSCE practicals, ready on the bench.</h1>
      <p class="lead">Each experiment has an introduction with its aim, apparatus, theory and procedure, followed by a guided laboratory.</p>
    </div>
  </section>
  <div class="container section">
    <div class="filter-bar" role="group" aria-label="Filter by Physics area">
      <button class="btn btn-sm" type="button" data-filter="all" aria-pressed="true">All areas</button>
      <?php foreach ($areas as $a): ?>
        <button class="btn btn-sm" type="button" data-filter="<?= e($a['slug']) ?>" aria-pressed="false"><?= e($a['name']) ?></button>
      <?php endforeach; ?>
    </div>
    <p class="visually-hidden" id="filter-status" aria-live="polite"></p>
    <div class="catalogue">
      <?php foreach (all_experiments() as $x): ?>
        <article class="cat-card" data-area="<?= e($x['area']) ?>">
          <p class="cat-area"><?= e($areaNames[$x['area']] ?? '') ?></p>
          <h2><a href="experiment.php?slug=<?= e($x['slug']) ?>" style="color:inherit;text-decoration:none"><?= e($x['full_title']) ?></a></h2>
          <p class="formula" aria-label="Key relationship: <?= e($x['formulae'][0]['say']) ?>"><?= e($x['formulae'][0]['expr']) ?></p>
          <p><?= e($x['summary']) ?></p>
          <div class="cluster" style="margin-bottom:var(--s4)">
            <span class="chip"><?= e($x['level']) ?></span>
            <span class="chip"><?= e($x['duration']) ?></span>
            <?php if ($x['lab_ready']): ?><span class="chip chip-ready"><span class="dot"></span>Lab ready</span><?php else: ?><span class="chip chip-soon">Lab in development</span><?php endif; ?>
          </div>
          <div class="cluster">
            <a class="btn btn-sm <?= $x['lab_ready'] ? 'btn-primary' : '' ?>" href="experiment.php?slug=<?= e($x['slug']) ?>">View experiment<span class="visually-hidden">: <?= e($x['title']) ?></span></a>
            <a class="btn btn-sm btn-quiet" href="tutorial.php?slug=<?= e($x['slug']) ?>">Tutorial<span class="visually-hidden">: <?= e($x['title']) ?></span></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<script>
(function () {
  var buttons = document.querySelectorAll('[data-filter]');
  var cards = document.querySelectorAll('.cat-card');
  var status = document.getElementById('filter-status');
  buttons.forEach(function (b) {
    b.addEventListener('click', function () {
      var f = b.getAttribute('data-filter'), shown = 0;
      buttons.forEach(function (o) { o.setAttribute('aria-pressed', o === b ? 'true' : 'false'); });
      cards.forEach(function (c) {
        var show = f === 'all' || c.getAttribute('data-area') === f;
        c.hidden = !show; if (show) shown++;
      });
      status.textContent = shown + ' experiments shown';
    });
  });
})();
</script>
<?php page_footer();
