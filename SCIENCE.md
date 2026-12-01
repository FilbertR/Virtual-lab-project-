# Science models and assumptions

## Optics ray model (`assets/js/sims/optics.js`)

- Geometric optics: one narrow ray of a single colour travels in straight lines between surfaces.
- Positions are in millimetres on the drawing board; angles are in degrees from the **normal**.
- **Plane mirror:** reflection happens at the silvered surface, which stands on the pencil mirror line.
  The reflected direction is d − 2(d·n)n, so the angle of reflection equals the angle of incidence exactly.
  The glass in front of the silvering is treated as thin (no refraction through it). Light reaching the
  painted back of the mirror is absorbed.
- **Rectangular block** (glass n = 1.50, perspex n = 1.49): Snell's law n₁ sin θ₁ = n₂ sin θ₂ at each face.
  If sin θ₂ would exceed 1, the ray is totally internally reflected. Weak partial reflections are not drawn.
- A ray is followed for up to 24 surfaces, then until it leaves the bench.

## Laws of Reflection measurements (`assets/js/sims/reflection.js`)

- The model angles are exact. Readings shown and recorded are rounded to the protractor precision
  (1° by default, 0.5° optional), like reading a real protractor.
- "Realistic reading errors" adds a random error of up to ±0.6 of the precision before rounding, so
  students see scatter and use a line of best fit.
- Analysis: mean and largest |i − r|, and a least-squares line r = m·i + c. The law is reported as verified
  when every |i − r| ≤ 1.5° and the gradient is within 0.05 of 1, with at least three different angles.
- Hand-entered readings must be between 0° and 90°.

## Worked values used as tests

| Case | Expected | Model |
|---|---|---|
| Reflection, i = 20°, 45°, 70° | r = 20°, 45°, 70° | exact |
| Mirror turned 10° | reflected ray turns 20° | exact |
| Air → glass (1.50), i = 30° | r = 19.5° | 19.47° |
| Glass → air critical angle | 41.8° | TIR at 45°, none at 40° |
