<?php
/**
 * Laboratory workspace.
 *   lab.php?exp=laws-of-reflection             guided experiment
 *   lab.php?area=optics&mode=independent       independent lab for one Physics area
 *   ...&run=12  or  ...&local=abc               reopen saved work (server / this browser)
 */
require __DIR__ . '/includes/bootstrap.php';

$expSlug = get_slug('exp');
$areaSlug = get_slug('area');
$mode = ($_GET['mode'] ?? '') === 'independent' ? 'independent' : 'guided';

$experiment = null;
if ($expSlug !== '') {
    $experiment = find_experiment($expSlug);
    if (!$experiment) {
        not_found('That experiment does not exist.');
    }
    $areaSlug = $experiment['area'];
    $mode = 'guided';
}
$area = find_area($areaSlug);
if (!$area) {
    not_found('Choose an experiment or a Physics area to open the laboratory.');
}

// Only labs that have been built can be opened; others show an honest message.
$ready = $mode === 'guided' ? (bool) $experiment['lab_ready'] : (bool) $area['independent_ready'];
if (!$ready) {
    page_header('Laboratory in development');
    ?>
    <main id="main" class="container section narrow">
      <p class="eyebrow"><?= e($area['name']) ?></p>
      <h1>This laboratory is still being built</h1>
      <p class="lead">The <?= e($mode === 'guided' ? $experiment['title'] : $area['name'] . ' independent') ?> lab is part of the next build stage. Its introduction and tutorial are ready to read.</p>
      <div class="cluster">
        <?php if ($experiment): ?><a class="btn btn-primary" href="experiment.php?slug=<?= e($experiment['slug']) ?>">Read the introduction</a><?php endif; ?>
        <a class="btn" href="lab.php?exp=laws-of-reflection">Open the Laws of Reflection lab</a>
      </div>
    </main>
    <?php
    page_footer();
    exit;
}

$runId = isset($_GET['run']) && ctype_digit((string) $_GET['run']) ? (int) $_GET['run'] : null;
$localId = isset($_GET['local']) && preg_match('/^[a-z0-9]{6,40}$/', (string) $_GET['local']) ? (string) $_GET['local'] : null;

$user = current_user();
$config = [
    'mode'        => $mode,
    'area'        => $area['slug'],
    'areaName'    => $area['name'],
    'experiment'  => $experiment ? [
        'slug' => $experiment['slug'], 'title' => $experiment['title'], 'fullTitle' => $experiment['full_title'],
        'aim' => $experiment['aim'], 'theory' => $experiment['theory'], 'assumptions' => $experiment['assumptions'],
        'procedure' => $experiment['procedure'], 'formulae' => $experiment['formulae'],
    ] : null,
    'loggedIn'    => (bool) $user,
    'userName'    => $user['name'] ?? null,
    'dbAvailable' => db_available(),
    'runId'       => $runId,
    'localId'     => $localId,
];

$title = $experiment ? $experiment['title'] : $area['name'] . ' independent lab';
$backHref = 'area.php?slug=' . $area['slug'];
page_header($title, ['no_header' => true, 'body_class' => 'lab-body', 'styles' => ['assets/css/lab.css']]);
?>
<div class="lab" id="lab" data-area="<?= e($area['slug']) ?>">
  <nav class="skip-links-lab" aria-label="Skip links">
    <a href="#bench">Skip to the workbench</a>
    <a href="#inspector">Skip to controls</a>
    <a href="#hud">Skip to readings</a>
  </nav>

  <header class="lab-topbar">
    <a class="lab-back" href="<?= e($backHref) ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 6l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
      <span><?= e($area['name']) ?></span>
    </a>
    <div class="lab-title">
      <span class="kicker"><?= $mode === 'guided' ? 'Guided experiment' : 'Independent lab' ?></span>
      <h1 id="lab-title"><?= e($title) ?></h1>
    </div>
    <div class="lab-top-actions">
      <span class="timer" id="timer" hidden aria-live="off"></span>
      <span class="save-status" id="save-status" aria-live="polite"></span>
      <button class="lbtn hide-narrow" type="button" id="btn-describe">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        Describe setup
      </button>
      <button class="lbtn" type="button" id="btn-save">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h11l3 3v13H5z M8 4v5h7V4 M8 20v-6h8v6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
        <span>Save</span>
      </button>
      <button class="lbtn lbtn-icon" type="button" id="btn-reset" aria-label="Reset experiment" title="Reset experiment">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12a8 8 0 1 0 2.4-5.7M4 4v5h5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
    </div>
  </header>

  <div class="lab-stage" id="stage">
    <div class="bench-wrap">
      <svg id="bench" tabindex="-1" role="application" aria-roledescription="workbench" aria-label="Workbench. Apparatus on the bench can be reached with the Tab key." aria-describedby="bench-help"></svg>
      <p id="bench-help" class="visually-hidden">Select apparatus with Tab. Move it with the arrow keys, hold Shift for larger steps. Turn it with the square bracket keys. Press Delete to return it to storage. Press Escape to deselect.</p>
    </div>

    <?php if ($mode === 'guided'): ?>
    <section class="float-card guide" id="guide" aria-labelledby="guide-title">
      <div class="guide-head">
        <h2 id="guide-title">Procedure</h2>
        <button class="lbtn lbtn-icon" type="button" id="guide-toggle" aria-expanded="true" aria-controls="guide-body" aria-label="Hide procedure">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 15l6-6 6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
      </div>
      <div class="guide-body" id="guide-body"></div>
    </section>
    <?php endif; ?>

    <section class="float-card hud" id="hud" aria-label="Readings" tabindex="-1"></section>

    <section class="float-card inspector" id="inspector" aria-label="Selected apparatus controls" tabindex="-1" hidden></section>

    <div class="float-card camera" role="group" aria-label="View">
      <button class="lbtn lbtn-icon" type="button" id="zoom-in" aria-label="Zoom in" title="Zoom in"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
      <div class="zoom-level" id="zoom-level" aria-live="polite">100%</div>
      <button class="lbtn lbtn-icon" type="button" id="zoom-out" aria-label="Zoom out" title="Zoom out"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
      <button class="lbtn lbtn-icon" type="button" id="zoom-fit" aria-label="Recentre the view" title="Recentre the view"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="12" r="2.5" fill="currentColor"/></svg></button>
    </div>

    <!-- Storage cabinet -->
    <aside class="storage" id="storage" aria-labelledby="storage-title" tabindex="-1">
      <div class="panel-head">
        <div><h2 id="storage-title">Apparatus cabinet</h2><p><?= e($area['name']) ?> apparatus only</p></div>
        <button class="lbtn lbtn-icon" type="button" data-close="storage" aria-label="Close cabinet"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
      </div>
      <div class="storage-search">
        <label class="visually-hidden" for="storage-q">Search apparatus</label>
        <input type="search" id="storage-q" placeholder="Search apparatus, e.g. mirror" autocomplete="off">
      </div>
      <div class="cat-chips" id="storage-cats" role="group" aria-label="Filter by category"></div>
      <p class="visually-hidden" id="storage-count" aria-live="polite"></p>
      <div class="shelf" id="shelf"></div>
    </aside>

    <!-- Side panel: one section visible at a time -->
    <aside class="side-panel" id="side-panel" aria-label="Lab tools" tabindex="-1">
      <section id="panel-notebook" aria-labelledby="nb-title" hidden>
        <div class="panel-head">
          <div><h2 id="nb-title">Notebook</h2><p id="nb-saved">Saved automatically</p></div>
          <button class="lbtn lbtn-icon" type="button" data-close="panel" aria-label="Close notebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
        </div>
        <div class="panel-body">
          <div class="panel-tools">
            <button class="lbtn" type="button" id="nb-insert-reading">Insert current reading</button>
            <button class="lbtn" type="button" id="nb-insert-results">Insert results</button>
            <button class="lbtn" type="button" id="nb-insert-heading">Add observation</button>
          </div>
          <label class="visually-hidden" for="notebook">Laboratory notebook</label>
          <textarea id="notebook" class="notebook-paper" spellcheck="true" placeholder="Write your observations, readings and conclusion here."></textarea>
        </div>
      </section>

      <section id="panel-results" aria-labelledby="res-title" hidden>
        <div class="panel-head">
          <div><h2 id="res-title">Results</h2><p id="res-sub">Readings, graph and analysis</p></div>
          <button class="lbtn lbtn-icon" type="button" data-close="panel" aria-label="Close results"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
        </div>
        <div class="panel-body" id="results-body"></div>
      </section>

      <section id="panel-nova" aria-labelledby="nova-title" hidden>
        <div class="panel-head" style="padding-bottom:0">
          <span></span>
          <button class="lbtn lbtn-icon" type="button" data-close="panel" aria-label="Close Nova"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
        </div>
        <div id="nova-root" style="display:flex;flex-direction:column;flex:1;min-height:0"></div>
      </section>

      <section id="panel-settings" aria-labelledby="set-title" hidden>
        <div class="panel-head">
          <div><h2 id="set-title">Lab settings</h2><p>Measurements, display and practice</p></div>
          <button class="lbtn lbtn-icon" type="button" data-close="panel" aria-label="Close settings"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
        </div>
        <div class="panel-body" id="settings-body"></div>
      </section>
    </aside>

    <nav class="dock" aria-label="Lab tools">
      <button class="lbtn" type="button" id="dock-storage" aria-controls="storage" aria-expanded="false">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M3 12h18M10 8h4M10 16h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        Apparatus
      </button>
      <button class="lbtn" type="button" data-panel="notebook" aria-controls="side-panel" aria-expanded="false">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h11a2 2 0 0 1 2 2v16H8a2 2 0 0 1-2-2z" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M9 8h7M9 12h7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        Notebook
      </button>
      <button class="lbtn record-btn" type="button" id="btn-record">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 8v8M8 12h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        Record
      </button>
      <button class="lbtn" type="button" data-panel="results" aria-controls="side-panel" aria-expanded="false">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V4M4 20h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="9" cy="14" r="1.6" fill="currentColor"/><circle cx="13" cy="10" r="1.6" fill="currentColor"/><circle cx="17" cy="7" r="1.6" fill="currentColor"/></svg>
        Results <span class="badge" id="results-badge" hidden>0</span>
      </button>
      <span class="dock-sep" aria-hidden="true"></span>
      <button class="lbtn" type="button" data-panel="nova" aria-controls="side-panel" aria-expanded="false">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="9" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M5 20c1-4 4-6 7-6s6 2 7 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        Ask Nova
      </button>
      <button class="lbtn" type="button" data-panel="settings" aria-controls="side-panel" aria-expanded="false">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1L7 17M17 7l2.1-2.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        Settings
      </button>
    </nav>

    <div class="toast-zone" id="toasts" aria-live="polite"></div>
  </div>

  <!-- Screen reader announcements -->
  <div class="visually-hidden" id="sr-polite" aria-live="polite" aria-atomic="true"></div>
  <div class="visually-hidden" id="sr-assertive" aria-live="assertive" aria-atomic="true"></div>

  <dialog class="lab-dialog" id="dlg-describe" aria-labelledby="dlg-describe-title">
    <div class="dlg-body"><h2 id="dlg-describe-title">Current setup</h2><div id="describe-text"></div></div>
    <div class="dlg-foot"><button class="lbtn lbtn-primary" type="button" data-dialog-close>Close</button></div>
  </dialog>

  <dialog class="lab-dialog" id="dlg-save" aria-labelledby="dlg-save-title">
    <form method="dialog" id="save-form">
      <div class="dlg-body">
        <h2 id="dlg-save-title">Save to My work</h2>
        <p id="save-where"></p>
        <div class="field"><label for="save-title">Name</label><input id="save-title" type="text" maxlength="120" required></div>
        <p class="form-error" id="save-error" role="alert"></p>
      </div>
      <div class="dlg-foot">
        <button class="lbtn" type="button" data-dialog-close>Cancel</button>
        <button class="lbtn lbtn-primary" type="submit" value="save">Save</button>
      </div>
    </form>
  </dialog>

  <dialog class="lab-dialog" id="dlg-confirm" aria-labelledby="dlg-confirm-title">
    <div class="dlg-body"><h2 id="dlg-confirm-title">Reset the experiment?</h2><p id="dlg-confirm-text">The bench returns to its starting setup. Your notebook is kept. You can undo straight after.</p></div>
    <div class="dlg-foot">
      <button class="lbtn" type="button" data-dialog-close>Cancel</button>
      <button class="lbtn lbtn-danger" type="button" id="confirm-ok">Reset</button>
    </div>
  </dialog>
</div>

<script type="application/json" id="lab-config"><?= json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<script src="assets/vendor/chart.umd.min.js"></script>
<?php page_footer(['no_footer' => true, 'modules' => ['assets/js/lab/app.js']]);
