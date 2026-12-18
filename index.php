<?php
require __DIR__ . '/inc/layout.php';
$c = content();
$s = $c['site'];
$ct = $c['contact'];
$eerste = preg_split("/\n\s*\n/", trim($c['over_ons']['text']))[0];
page_header('Home', '');
?>
  <section class="hero"<?php if (!empty($s['hero_image'])): ?> style="--hero:url('<?= e(asset($s['hero_image'])) ?>')"<?php endif; ?>>
    <div class="wrap hero-inner">
      <p class="eyebrow"><?= e($s['name']) ?></p>
      <h1><?= e($s['tagline']) ?></h1>
      <div class="hero-cta">
        <a class="btn" href="<?= e(url('de-winkel/')) ?>">Bekijk onze prijzen</a>
        <a class="btn btn-ghost" href="<?= e(tel_link($ct['telefoon'])) ?>">Bel <?= e($ct['telefoon']) ?></a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap two-col">
      <div>
        <p class="eyebrow">Over ons</p>
        <h2><?= e($c['over_ons']['title']) ?></h2>
        <?= paragraphs($eerste) ?>
        <a class="btn" href="<?= e(url('over-ons/')) ?>">Lees meer over ons</a>
      </div>
      <?php usp_list(); ?>
    </div>
  </section>

  <section class="section section-alt">
    <div class="wrap">
      <div class="tiles">
        <a class="tile" href="<?= e(url('producten/')) ?>">
          <?php if (!empty($c['over_ons']['image'])): ?><img src="<?= e(asset($c['over_ons']['image'])) ?>" alt="" loading="lazy"><?php endif; ?>
          <span><strong><?= e($c['producten']['title']) ?></strong>Voor slagers, poeliers en groothandel</span>
        </a>
        <a class="tile" href="<?= e(url('de-winkel/')) ?>">
          <?php if (!empty($c['winkel']['image'])): ?><img src="<?= e(asset($c['winkel']['image'])) ?>" alt="" loading="lazy"><?php endif; ?>
          <span><strong><?= e($c['winkel']['title']) ?></strong>Openingstijden en prijzen</span>
        </a>
        <a class="tile" href="<?= e(url('contact/')) ?>">
          <?php if (!empty($s['hero_image'])): ?><img src="<?= e(asset($s['hero_image'])) ?>" alt="" loading="lazy"><?php endif; ?>
          <span><strong>Contact</strong><?= e($ct['adres']) ?>, <?= e($ct['postcode_plaats']) ?></span>
        </a>
      </div>
    </div>
  </section>

  <?php if (!empty($c['actie']['actief'])): ?>
  <section class="section actie">
    <div class="wrap">
      <p class="eyebrow">Actie</p>
      <h2><?= e($c['actie']['title']) ?></h2>
      <?= paragraphs($c['actie']['text']) ?>
      <a class="btn" href="<?= e(url('actie/')) ?>">Bekijk de actie</a>
    </div>
  </section>
  <?php endif; ?>
<?php page_footer();
