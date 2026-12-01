# Virtual Physics Lab: Stage 1 plan

## 1. Rendering approach: coherent 2.5D SVG, not Three.js

**Decision:** Every laboratory is drawn as a single, coherent SVG scene with one fixed light
direction (top-left), soft contact shadows, subtle paper and laminate textures and apparatus
drawn *for that scene*. No apparatus is a pasted flat image.

**Why:**
- The SHS optics practicals (reflection, Snell, pin method) are carried out *on a drawing board
  seen from above*. A top-down plan view is the real working view, so the 2.5D look is honest, not a
  compromise. Mechanics and Heat (Stage 4) will use a front elevation of a bench, the view a student
  has standing at the stand or beaker.
- SVG keeps rays, protractor ticks and scales razor-sharp at any zoom, which matters for reading
  angles to 1°. Three.js would make precise angle reading harder and adds a large dependency the four
  of us must explain in the viva.
- Every SVG part can be a focusable, labelled element, which the accessibility requirements (AC-SR-01,
  AC-KB-02/03) need.

**Camera:** the workbench supports real zoom (scroll / pinch / buttons) and pan (drag empty bench)
with limits and a Recenter button. This changes the actual view of the vector scene; nothing is a fake
"view" button.

## 2. Architecture (PHP 8 + MySQL, XAMPP)

```
physics-lab/
  index.php, area.php, experiments.php, experiment.php, tutorial.php, lab.php, my-work.php
  login.php, register.php, logout.php
  includes/   config, db (PDO), auth/session/CSRF, layout header/footer, helpers
  data/       experiments.php (single source of truth for areas + 8 experiments' content)
  api/        JSON endpoints: runs (save/list/get/delete), notebook
  assets/css/ tokens.css (design system), base.css, site.css, lab.css
  assets/js/core/      shared helpers: storage, a11y announcer, format/rounding
  assets/js/sims/      pure physics models (no DOM): optics ray tracer, reflection model
  assets/js/apparatus/ apparatus definitions + SVG renderers (optics set)
  assets/js/lab/       workspace shell: workbench camera, storage drawer, inspector,
                       instructions, notebook, results + graph, Nova, settings
  database/schema.sql
```

Science and visuals are separated: `sims/*.js` contain only maths and can be unit-tested
(`tests/` runs the worked values from the experiment documentation).

## 3. Database (5 tables)

- `users` (id, name, email, password_hash, created_at)
- `experiments` (id, slug, area, title), seeded with the 8 experiments
- `saved_runs` (id, user_id, experiment_id, title, mode, setup_json, results_json, timestamps)
- `readings` (id, run_id, row_no, values_json): one row per recorded reading
- `notebook_entries` (id, user_id, experiment_id, run_id NULL, body, timestamps)

Guests: everything is saved in the browser (localStorage) and the interface says so.
Signed-in students: work is also saved to MySQL via the JSON API (prepared statements, CSRF token,
`password_hash`, session regeneration on login).

## 4. First testable version (this build)

- Stage 2: design system, site shell, homepage, four area pages, catalogue, 8 experiment
  introduction pages and 8 tutorials.
- Stage 3: complete **Laws of Reflection** laboratory: workbench and drawing board, storage
  cabinet (search, categories, add/return), ray box and laser, plane mirrors, protractor, ruler,
  optical pins, live ray tracing (multiple mirrors), angle measurement (auto or manual reading),
  guided steps, notebook, results table, graph of r against i, CSV export, Nova (predefined
  responses), describe-setup, keyboard control, autosave.
- Optics Independent Lab (same workspace, free bench, optics apparatus only).
- Accounts, My Work page, saving runs.

## 5. Limitations and difficult parts

- Mechanics, Heat and Electricity labs are Stage 4. Their pages are complete, and the lab buttons
  say clearly that the lab is still being built rather than pretending.
- Nova is rule-based. It reads the live experiment state but is not an AI service, and says so.
- No Figma link was provided, so the visual direction comes from the brief and the reference photos
  pinkra shared (warm wood bench, clean light lab, dark optics room).
- The pin method is supported with pins that show when they lie on a ray. Full parallax viewing is
  not simulated.
