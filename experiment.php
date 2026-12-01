<?php
require __DIR__ . '/includes/bootstrap.php';

$x = find_experiment(get_slug('slug'));
if (!$x) {
    not_found('That experiment does not exist.');
}
$area = find_area($x['area']);
page_header($x['title'], ['active' => 'experiments', 'description' => $x['summary']]);
?>
<main id="main" data-area="<?= e($x['area']) ?>">
  <section class="exp-hero">
    <div class="container">
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ol><li><a href="index.php">Home</a></li><li><a href="area.php?slug=<?= e($area['slug']) ?>"><?= e($area['name']) ?></a></li><li><span aria-current="page"><?= e($x['title']) ?></span></li></ol>
      </nav>
      <div class="exp-hero-grid">
        <div>
          <p class="eyebrow area-label"><?= e($area['name']) ?> · Experiment</p>
          <h1><?= e($x['full_title']) ?></h1>
          <p class="lead"><?= e($x['summary']) ?></p>
          <div class="exp-facts">
            <span class="chip"><?= e($x['level']) ?></span>
            <span class="chip">Difficulty: <?= e($x['difficulty']) ?></span>
            <span class="chip">About <?= e($x['duration']) ?></span>
          </div>
        </div>
        <div class="exp-start">
          <?php if ($x['lab_ready']): ?>
            <a class="btn btn-primary btn-lg" href="lab.php?exp=<?= e($x['slug']) ?>">Begin experiment</a>
            <a class="btn" href="tutorial.php?slug=<?= e($x['slug']) ?>">Read the tutorial first</a>
            <p class="muted">No account needed.</p>
          <?php else: ?>
            <p class="lab-soon"><strong>Laboratory in development.</strong> This experiment's bench is being built in the next stage. You can read the full introduction and tutorial now.</p>
            <a class="btn" href="tutorial.php?slug=<?= e($x['slug']) ?>">Read the tutorial</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <div class="container exp-body">
    <nav class="toc" aria-label="On this page">
      <p>On this page</p>
      <ol>
        <li><a href="#aim">Aim</a></li>
        <li><a href="#apparatus">Apparatus</a></li>
        <li><a href="#theory">Theory</a></li>
        <li><a href="#formulae">Formulae</a></li>
        <li><a href="#variables">Variables</a></li>
        <li><a href="#procedure">Procedure</a></li>
        <li><a href="#safety">Safety</a></li>
      </ol>
    </nav>
    <div>
      <section class="doc-section" id="aim" aria-labelledby="h-aim">
        <h2 id="h-aim">Aim</h2>
        <p class="aim-box"><?= e($x['aim']) ?></p>
      </section>

      <section class="doc-section" id="apparatus" aria-labelledby="h-app">
        <h2 id="h-app">Apparatus</h2>
        <ul class="apparatus-grid">
          <?php foreach ($x['apparatus'] as $ap): ?>
            <li>
              <?php if (!empty($ap['icon'])): ?><span class="app-thumb"><?= apparatus_icon($ap['icon']) ?></span><?php else: ?><span class="app-bullet" aria-hidden="true"></span><?php endif; ?>
              <div><strong><?= e($ap['name']) ?></strong><span><?= e($ap['note']) ?></span></div>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section class="doc-section" id="theory" aria-labelledby="h-theory">
        <h2 id="h-theory">Theory</h2>
        <p><?= e($x['theory']) ?></p>
        <h3>Assumptions</h3>
        <ul><?php foreach ($x['assumptions'] as $a): ?><li><?= e($a) ?></li><?php endforeach; ?></ul>
      </section>

      <section class="doc-section" id="formulae" aria-labelledby="h-form">
        <h2 id="h-form">Formulae</h2>
        <div class="formula-list">
          <?php foreach ($x['formulae'] as $f): ?>
            <div class="formula-card">
              <span class="formula" aria-label="<?= e($f['say']) ?>"><?= e($f['expr']) ?></span>
              <p><?= e($f['meaning']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="doc-section" id="variables" aria-labelledby="h-var">
        <h2 id="h-var">Variables</h2>
        <div class="table-wrap">
          <table class="data">
            <caption class="visually-hidden">Variables investigated in this experiment</caption>
            <thead><tr><th scope="col">Variable</th><th scope="col">Type</th><th scope="col">Symbol and unit</th><th scope="col">Range</th></tr></thead>
            <tbody>
              <?php foreach ($x['variables'] as $v): ?>
                <tr><th scope="row"><?= e($v['name']) ?></th><td><?= e($v['kind']) ?></td><td><?= e($v['symbol']) ?></td><td><?= e($v['range']) ?></td></tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>

      <section class="doc-section" id="procedure" aria-labelledby="h-proc">
        <h2 id="h-proc">Procedure</h2>
        <ol class="procedure"><?php foreach ($x['procedure'] as $p): ?><li><span><?= e($p) ?></span></li><?php endforeach; ?></ol>
      </section>

      <section class="doc-section safety" id="safety" aria-labelledby="h-safe">
        <h2 id="h-safe">
          <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l10 18H2z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M12 10v5M12 18v.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          Safety
        </h2>
        <ul><?php foreach ($x['safety'] as $s): ?><li><?= e($s) ?></li><?php endforeach; ?></ul>
      </section>

      <?php if ($x['lab_ready']): ?>
      <div class="cta-band">
        <div><h2>Ready to begin?</h2><p>The apparatus is already set out on the bench for you. You can still move and change everything.</p></div>
        <a class="btn btn-primary btn-lg" href="lab.php?exp=<?= e($x['slug']) ?>">Begin experiment</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</main>
<?php page_footer();
