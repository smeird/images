<?php
$cover = $plates['rosette nebula'] ?? (reset($plates) ?: null);
$plate = static function (array $record, bool $hero = false): void { ?>
  <a class="fn-plate" href="/image.php?id=<?= rawurlencode($record['id']) ?>">
    <img src="/media.php?type=thumb&amp;file=<?= rawurlencode($record['thumb']) ?>" alt="" <?= $hero ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
    <span><?= htmlspecialchars($record['title']) ?> ↗</span>
  </a>
<?php }; ?>
<header class="fn-cover" id="notes">
  <?php if ($cover) $plate($cover, true); ?>
  <div>
    <p class="fn-label">Night Sky Atlas &nbsp; / &nbsp; The imaging guide</p>
    <h1>Field <em>notes.</em></h1>
    <p>From the first star at dusk to the faintest trace of dust. A practical guide to photographing the deep sky.</p>
    <a class="fn-start" href="#setup">Start reading &nbsp; ↓</a>
  </div>
</header>
<nav class="fn-index" aria-label="Field notes chapters">
  <a href="#setup"><b>01</b> Setup</a>
  <a href="#plan"><b>02</b> Planning</a>
  <a href="#capture"><b>03</b> Capture</a>
  <a href="#process"><b>04</b> Processing</a>
  <a href="#tools">Tools &amp; links ↘</a>
</nav>
<div class="fn-journal">
<section class="fn-entry" id="setup">
  <?php if (isset($plates['moon'])) $plate($plates['moon']); ?>
  <div>
    <p class="fn-label">01 &nbsp; / &nbsp; Before dusk</p>
    <h2>Set the rig</h2>
    <p>Follow the cables from the camera down to the mount. A loop that hangs freely now can pull tight as the telescope turns. Test the full sweep while you can still see it.</p>
    <p>Balance both axes with the camera, filter wheel and cables in place. Polar align, focus on a star, then check focus again as the temperature drops.</p>
    <details>
      <summary>Inside the imaging train</summary>
      <ol class="fn-train"><li>EQ6-R Pro mount</li><li>Esprit 120 telescope</li><li>Flattener</li><li>ZWO filter wheel · Hα / OIII / SII</li><li>ASI2600MM camera</li></ol>
      <p>The guide camera runs alongside this setup and sends tracking corrections to the mount.</p>
    </details>
    <details>
      <summary>Setup checklist</summary>
  <ol>
    <li><strong>Tripod and mount leveling:</strong> Set up the tripod on stable ground, spread legs fully, and level the mount base before adding payload. Good mechanical alignment here reduces later correction load.</li>
    <li><strong>Balance both axes:</strong> With the Esprit 120 + camera + filter wheel installed, balance RA and DEC carefully in the exact imaging configuration (all cables attached). Slight east-heavy RA bias can help some mounts maintain gear mesh.</li>
    <li><strong>Cable management:</strong> Route power/USB/dew-heater cables so the mount can slew meridian-to-horizon without snagging. Leave smooth service loops and test full-range slews in daylight.</li>
    <li><strong>Polar alignment:</strong> Use your preferred method (polar scope, software-assisted plate-solving, or dedicated polar-align routines). For long focal-length work, aim for polar error under 1-2 arcminutes, and ideally below 1 arcminute when practical.</li>
    <li><strong>Focus and thermal stability:</strong> Reach rough focus at dusk, then fine-focus once stars are visible. Recheck focus as temperature drops, especially on refractors where focus drift is common.</li>
  </ol>
    </details>

  </div>
</section>
<section class="fn-entry" id="plan">
  <?php if (isset($plates['andromeda galaxy'])) $plate($plates['andromeda galaxy']); ?>
  <div>
    <p class="fn-label">02 &nbsp; / &nbsp; Target selection</p>
    <h2>Frame the sky</h2>
    <p>Start with the edges of the picture. A galaxy’s faint outer arms can extend well beyond the bright core you see in a test exposure. Leave room for them.</p>
    <p>Check when your target climbs highest. Save the rotation and centre of the frame so you can return to the same patch of sky on another clear night.</p>
    <p class="fn-links"><a href="https://ob.smeird.com/">Observatory conditions ↗</a> <a href="https://astrotools.smeird.com/">Astrotools ↗</a></p>
    <details>
      <summary>Planning checklist</summary>
  <ol>
    <li><strong>Choose target by altitude and season:</strong> Prioritize objects that culminate high to reduce atmospheric distortion and improve signal quality.</li>
    <li><strong>Frame planning:</strong> Use a field-of-view calculator with your Esprit 120 + ASI2600MM combination to preview object scale and orientation before session start.</li>
    <li><strong>Moon and sky condition strategy:</strong> Shoot narrowband (Ha/OIII/SII) in bright Moon phases and reserve broadband or RGB-heavy work for darker windows.</li>
    <li><strong>Exposure strategy:</strong> Plan total integration first (for example 6-20+ hours depending on target), then divide into subexposures suitable for your sky brightness, guiding quality, and mount behavior.</li>
    <li><strong>Sequence planning:</strong> Prepare a capture sequence that includes autofocus triggers, dithering cadence, filter changes, meridian flip handling, and calibration frames.</li>
  </ol>
    </details>

  </div>
</section>
<section class="fn-entry" id="capture">
  <?php if (isset($plates['veil nebula'])) $plate($plates['veil nebula']); ?>
  <div>
    <p class="fn-label">03 &nbsp; / &nbsp; After dark</p>
    <h2>Collect the light</h2>
    <p>Zoom in on the stars in your first exposure. Are they round at the corners as well as the centre? Check again after the first few frames, before committing hours to the sequence.</p>
    <p>Compare the guiding error with your image scale. If the stars look good, resist chasing every spike on the graph. A persistent trail is a reason to check wind, balance and cable drag.</p>

    <details>
      <summary>Capture checklist</summary>
  <ol>
    <li><strong>Plate-solve and center:</strong> Slew, solve, center, and rotate framing to match your plan.</li>
    <li><strong>Guiding setup and expected accuracy:</strong>
      <ul>
        <li><strong>Excellent:</strong> ~0.3"-0.6" total RMS (rare, premium seeing/mechanics).</li>
        <li><strong>Very good:</strong> ~0.6"-0.9" total RMS (commonly enough for small stars at moderate focal lengths).</li>
        <li><strong>Usable:</strong> ~0.9"-1.4" total RMS (often acceptable depending on image scale and seeing).</li>
        <li><strong>Troubleshooting zone:</strong> &gt;1.4" RMS sustained; inspect balance, cable drag, backlash, aggressiveness, exposure time, and wind shake.</li>
      </ul>
      Accuracy targets should be interpreted relative to your image scale (arcsec/pixel). As a rule of thumb, keeping RMS around or below your image scale typically yields cleaner star profiles.
    </li>
    <li><strong>Dither between frames:</strong> Dither every 1-3 subframes to suppress fixed-pattern noise and walking noise in stacked integrations.</li>
    <li><strong>Monitor data quality live:</strong> Watch FWHM/HFR trends, star eccentricity, histogram placement, and cloud/smoke intrusion. Abort poor subs early to protect total integration efficiency.</li>
    <li><strong>Capture calibration data:</strong> Acquire darks, flats, and dark-flats/bias according to your camera workflow. Keep flats matched to optical train state (focus, rotation, filter, reducer spacing).</li>
  </ol>
    </details>

  </div>
</section>
<section class="fn-entry" id="process">
  <?php if (isset($plates['iris nebula'])) $plate($plates['iris nebula']); ?>
  <div>
    <p class="fn-label">04 &nbsp; / &nbsp; At the desk</p>
    <h2>Bring out the dust</h2>
    <p>The hardest part of a dark nebula is deciding where the background ends and the dust begins. Push the black point too far and the faintest part of the picture disappears.</p>
    <p>Calibrate and stack the frames, remove gradients and balance the colour. Stretch in small steps. Keep a copy from each stage so you can see exactly when a bright star lost its colour.</p>

    <details>
      <summary>Processing checklist</summary>
  <ol>
    <li><strong>Pre-processing and calibration:</strong> Calibrate lights with dark/flat data, perform registration, quality-weighted integration, and rejection of poor frames.</li>
    <li><strong>Background and gradient correction:</strong> Remove vignetting remnants and sky gradients before aggressive stretching.</li>
    <li><strong>Linear-stage noise management:</strong> Apply careful denoise while preserving structure (especially in faint nebula dust).</li>
    <li><strong>Channel combination:</strong> For your Ha/OIII/SII workflow, combine channels (SHO, HOO, or custom blends), then neutralize stars/background before non-linear stretch.</li>
    <li><strong>Non-linear stretch and contrast shaping:</strong> Stretch gradually to preserve dynamic range and avoid clipping bright cores.</li>
    <li><strong>Star control and color refinement:</strong> Use star reduction or star-separate workflows only as needed; maintain natural star sizes and color variety.</li>
    <li><strong>Final polish:</strong> Micro-contrast, saturation tuning, local structure enhancement, crop/rotation cleanup, and export master + web-ready versions.</li>
  </ol>
    </details>
    <details>
      <summary>Before you publish</summary>
  <ul>
    <li>Stars are round across most of the field (no strong tilt or corner elongation).</li>
    <li>Background is neutral/smooth without blotchy chroma noise.</li>
    <li>No clipped black point and no blown-out bright cores unless intentionally styled.</li>
    <li>Metadata is complete (target, date, exposure totals, telescope, mount, camera, filters, processing notes).</li>
  </ul>
    </details>
  </div>
</section>
<section class="fn-tools" id="tools">
  <p class="fn-label">Reference desk</p>
  <h2>Tools &amp; links</h2>
  <p>Choose a subject to browse. External resources open in a new tab.</p>
  <details><summary>Software manuals and calculators</summary>
  <p>
    <a href="https://openphdguiding.org/" target="_blank" rel="noopener noreferrer">PHD2 Guiding</a> ·
    <a href="https://nighttime-imaging.eu/docs/master/site/" target="_blank" rel="noopener noreferrer">N.I.N.A.</a> ·
    <a href="https://siril.readthedocs.io/en/stable/" target="_blank" rel="noopener noreferrer">Siril</a> ·
    <a href="https://pixinsight.com/doc/docs/" target="_blank" rel="noopener noreferrer">PixInsight</a> ·
    <a href="https://astronomy.tools/calculators/field_of_view/" target="_blank" rel="noopener noreferrer">Astronomy Tools FOV Calculator</a> ·
    <a href="https://clearoutside.com/" target="_blank" rel="noopener noreferrer">Clear Outside</a> ·
    <a href="https://www.meteoblue.com/en/weather/outdoorsports/seeing" target="_blank" rel="noopener noreferrer">Meteoblue Seeing</a>
  </p>
  <ul>
    <li><a href="https://nighttime-imaging.eu/docs/master/site/" target="_blank" rel="noreferrer noopener">N.I.N.A. Documentation (sequencing, autofocus, plate-solving)</a></li>
    <li><a href="https://openphdguiding.org/documentation/" target="_blank" rel="noreferrer noopener">PHD2 Guiding Documentation</a></li>
    <li><a href="https://siril.readthedocs.io/en/stable/" target="_blank" rel="noreferrer noopener">Siril Official Documentation</a></li>
    <li><a href="https://pixinsight.com/" target="_blank" rel="noreferrer noopener">PixInsight (official site + documentation entrypoint)</a></li>
    <li><a href="https://clarkvision.com/articles/astrophotography.image.processing.basics/" target="_blank" rel="noreferrer noopener">Astrophotography Image Processing Basics (Clarkvision)</a></li>
    <li><a href="https://www.astropy.org/" target="_blank" rel="noreferrer noopener">Astropy Project (advanced scientific tooling and references)</a></li>
  </ul>
  </details>
<details><summary>General guides and tutorials</summary>
      <ul>
        <li>
          <a href="https://www.galactic-hunter.com/post/starting-astrophotography-a-complete-guide" target="_blank" rel="noopener noreferrer">Beginner Astrophotography: A Complete Guide</a>
          <span>Comprehensive beginner-to-intermediate guide covering gear, planning, light pollution, tracking and processing.</span>
        </li>
        <li>
          <a href="https://astrobackyard.com/resources" target="_blank" rel="noopener noreferrer">Astrophotography Resources (AstroBackyard)</a>
          <span>Curated list of software tools, apps and general resources to support imaging workflows.</span>
        </li>
        <li>
          <a href="https://www.reddit.com/r/AskAstrophotography/comments/e609qd/astrophotography_guide_for_beginners" target="_blank" rel="noopener noreferrer">Astrophotography Guide for Beginners (Reddit)</a>
          <span>Community-driven advice oriented around deep sky imaging fundamentals.</span>
        </li>
      </ul></details>
      <details><summary>Forums and community sites</summary>
      <ul>
        <li>
          <a href="https://www.cloudynights.com/" target="_blank" rel="noopener noreferrer">Cloudy Nights</a>
          <span>One of the most comprehensive online communities for techniques, equipment decisions, processing, and troubleshooting.</span>
        </li>
        <li>
          <a href="https://stargazerslounge.com/" target="_blank" rel="noopener noreferrer">Stargazers Lounge</a>
          <span>Active UK-centric community for practical help, shared experiences and inspiration.</span>
        </li>
      </ul></details>
      <details><summary>Planning and sky simulation tools</summary>
      <ul>
        <li>
          <a href="https://stellarium.org/" target="_blank" rel="noopener noreferrer">Stellarium</a>
          <span>Free open-source planetarium software for visualizing the sky, planning sessions, and identifying targets.</span>
        </li>
        <li>
          <a href="https://telescopius.com/" target="_blank" rel="noopener noreferrer">Telescopius</a>
          <span>Online planner with target lists, visibility charts, and search features tailored for astrophotography.</span>
        </li>
        <li>
          <a href="https://astronomy.tools/" target="_blank" rel="noopener noreferrer">Astronomy-Tools.com</a>
          <span>Calculators for field of view planning and telescope/camera match-ups.</span>
        </li>
      </ul></details>
      <details><summary>Software for capture, processing and analysis</summary>
      <ul>
        <li>
          <a href="https://edu.kde.org/kstars/" target="_blank" rel="noopener noreferrer">KStars</a>
          <span>Free planetarium and capture suite with autofocus, guiding, and sequence management via Ekos.</span>
        </li>
        <li>
          <a href="https://www.siril.org/" target="_blank" rel="noopener noreferrer">Siril</a>
          <span>Cross-platform astrophotography processing suite for calibration, alignment, stacking and enhancement.</span>
        </li>
        <li>
          <a href="http://www.astronomie.be/registax" target="_blank" rel="noopener noreferrer">RegiStax</a>
          <span>Freeware stacking and processing software widely used for planetary imaging.</span>
        </li>
      </ul></details>
      <details><summary>Planning and auxiliary tools</summary>
      <ul>
        <li>
          <a href="https://www.cloudynights.com/forums/topic/872107-deep-sky-planning-software/" target="_blank" rel="noopener noreferrer">DeepSkyPlanner</a>
          <span>Community-referenced software for creating multi-target observation lists and session plans.</span>
        </li>
        <li>
          <a href="https://www.lightpollutionmap.info/" target="_blank" rel="noopener noreferrer">Light Pollution Map</a>
          <span>Global satellite-based dark-sky maps for selecting imaging locations.</span>
        </li>
        <li>
          <a href="http://astrometry.net/" target="_blank" rel="noopener noreferrer">Astrometry.net</a>
          <span>Free plate-solving service to identify celestial coordinates in your images.</span>
        </li>
      </ul></details>
      <details><summary>Image hosting and inspiration</summary>
      <ul>
        <li>
          <a href="https://www.astrobin.com/" target="_blank" rel="noopener noreferrer">AstroBin</a>
          <span>Dedicated astrophotography image platform with tagging, exposure metadata, and community feedback.</span>
        </li>
      </ul></details>
      <details><summary>Journal and broader astronomy coverage</summary>
      <ul>
        <li>
          <a href="https://skyandtelescope.org/" target="_blank" rel="noopener noreferrer">Sky &amp; Telescope</a>
          <span>Long-standing astronomy magazine with observing guides, gear reviews and imaging features.</span>
        </li>
      </ul></details>
      <details><summary>Apps and mobile tools</summary>
      <ul>
        <li>
          <a href="https://picastroapp.com/post/best-astrophotography-apps-for-use-in-astrophotography" target="_blank" rel="noopener noreferrer">Astrophotography Apps Guide (Picastro)</a>
          <span>Curated list of mobile tools useful for field planning, imaging, and reference.</span>
        </li>
      </ul></details>
      <details><summary>Supplementary resource index</summary>
      <ul>
        <li>
          <a href="https://3sistersastronomy.com/resources/astro-sites-2/" target="_blank" rel="noopener noreferrer">Astro Sites</a>
          <span>Comprehensive astronomy and astrophotography link directory assembled by enthusiasts.</span>
        </li>
      </ul></details>
  <details><summary>Photographs for comparison</summary>
    <p><a href="https://upload.wikimedia.org/wikipedia/commons/5/57/M31bobo.jpg" target="_blank" rel="noopener noreferrer">Andromeda on Wikimedia ↗</a> · Compare the framing around the satellite galaxies.</p>
    <p><a href="https://upload.wikimedia.org/wikipedia/commons/d/d3/Orion_Nebula_-_Hubble_2006_mosaic_18000.jpg" target="_blank" rel="noopener noreferrer">Hubble’s Orion Nebula ↗</a> · Look at the transition from the luminous core to the outer clouds.</p>
  </details>
</section>
<div class="fn-end"><a href="#notes">Back to top ↑</a><a href="/#gallery-start">Explore the archive →</a></div>
</div>
