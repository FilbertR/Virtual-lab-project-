# Virtual Physics Lab

An interactive virtual laboratory for SHS Physics students in Ghana. It is built with PHP 8, MySQL,
HTML, CSS and JavaScript, with Chart.js for graphs. It runs on XAMPP.

## What works in this build (Stages 1 to 3)

| Area | Status |
|---|---|
| Homepage, four area pages, experiment catalogue, 8 experiment introductions, 8 tutorials | Done |
| **Laws of Reflection guided lab** | Done: bench, cabinet, ray box, laser, mirrors, protractor, ruler, pins, live rays, angles, 6-step procedure, notebook, results table, graph, CSV export, Nova, settings, timed practice |
| **Waves and Optics independent lab** | Done: same bench, all optics apparatus, multiple mirrors, glass block with Snell's law and total internal reflection |
| Accounts (register, log in, log out), saving runs, My work page | Done |
| Mechanics, Heat and Electricity labs; Snell's law and apparent depth guided labs | Stage 4. Their pages are complete and their lab buttons say "in development" |

## Run it with XAMPP

1. Copy the `physics-lab` folder into `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (Mac).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open **phpMyAdmin** at <http://localhost/phpmyadmin>, click **Import**, choose
   `physics-lab/database/schema.sql`, then click **Go**. This creates the `physics_lab` database with
   its 5 tables and the 8 experiments.
4. Open <http://localhost/physics-lab/>.

The database settings in `includes/config.php` match a fresh XAMPP install (user `root`, no password).
If your MySQL has a password, create `includes/config.local.php` containing:

```php
<?php
define('DB_PASS', 'your-password');
```

The site still works without the database: guests can use every lab, and their work is saved in the browser.
Only accounts need MySQL.

## Project structure

```
index.php, area.php, experiments.php, experiment.php, tutorials.php, tutorial.php,
independent.php, lab.php, my-work.php, login.php, register.php, logout.php   pages
includes/      config, PDO database, sessions/auth/CSRF, layout, helpers, icons
api/runs.php   JSON API for saving, listing, opening and deleting saved runs
data/          areas.json and experiments.json: all page content, in one place
database/      schema.sql
assets/css/    tokens.css (design system), base.css, site.css, lab.css
assets/js/sims/        physics only, no drawing: vec.js, optics.js (ray tracer), reflection.js
assets/js/apparatus/   apparatus definitions and drawings (optics.js)
assets/js/lab/         workspace: app.js (controller), bench.js (SVG bench and camera),
                       panels.js (cabinet, controls, readings, procedure), records.js (notebook,
                       results, graph, save), nova.js, settings.js, experiments/*.js
tests/science.test.mjs unit tests of the physics against the worked values
docs/          PLAN.md (Stage 1 plan), SCIENCE.md (models and assumptions)
```

## Tests

With Node.js installed: `node tests/science.test.mjs` (12 tests: reflection, the 2α rule, the absorbing back
of the mirror, Snell's law worked values, the critical angle, rounding, validation, line of best fit).

## Using the lab

- **Mouse or touch:** drag apparatus to move it; drag the round handle above a selected item to turn it;
  scroll or pinch to zoom; drag empty bench to pan; use the recentre button to reset the view.
- **Keyboard:** Tab to an item, arrow keys move it (Shift for 1 cm steps), `[` and `]` turn it, Delete
  returns it to the cabinet, Enter jumps to its controls, Escape deselects and closes drawers.
  Bench shortcuts (can be turned off): R records, A opens the cabinet, + and − zoom, 0 recentres.
- **Describe setup** gives a text description of the bench for screen reader users.

## Security notes

Passwords are hashed with `password_hash()`. Every query uses PDO prepared statements. Sessions are
regenerated on log in and use HttpOnly SameSite cookies. Every request that changes data needs a CSRF token,
and logging out works by POST only. Database credentials stay in PHP and are never sent to the browser.

## Known limitations

- Nova uses prepared answers plus the live bench state. It is not connected to an AI service, and it says so.
- The pin method marks pins that lie on a ray. It does not simulate looking along the pins (parallax).
- No Figma link was provided, so the visual direction follows the written brief and the team's reference photos.
