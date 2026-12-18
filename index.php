<?php
require __DIR__ . '/inc/functions.php';
$c = content();
$s = $c['site'];
$ct = $c['contact'];
?><!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($s['name']) ?> | <?= e($s['tagline']) ?></title>
<meta name="description" content="<?= e($s['name']) ?>: ruim 40 jaar kipervaring. Dagverse kipproducten voor slagers, marktpoeliers, groothandel en consumenten. Winkel aan de <?= e($ct['adres']) ?> in Nijkerk.">
<meta property="og:title" content="<?= e($s['name']) ?>">
<meta property="og:description" content="<?= e($s['tagline']) ?>">
<meta property="og:image" content="<?= e(asset($s['logo'])) ?>">
<link rel="icon" href="<?= e(asset('assets/img/favicon.png')) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
</head>
<body>
<a class="skip" href="#inhoud">Naar inhoud</a>

<header class="topbar">
  <div class="wrap topbar-inner">
    <a class="brand" href="#top"><img src="<?= e(asset($s['logo'])) ?>" alt=""><span><strong>Van de Pol</strong><small>Kipspecialiteiten</small></span></a>
    <button class="menu-toggle" aria-expanded="false" aria-controls="menu">Menu</button>
    <nav id="menu" class="menu">
      <a href="#over-ons">Over ons</a>
      <a href="#producten">Producten</a>
      <a href="#de-winkel">De winkel</a>
      <?php if (!empty($c['actie']['actief'])): ?><a href="#actie">Actie</a><?php endif; ?>
      <a href="#contact">Contact</a>
      <?php if (!empty($ct['facebook'])): ?><a href="<?= e($ct['facebook']) ?>" target="_blank" rel="noopener">Facebook</a><?php endif; ?>
    </nav>
  </div>
</header>

<main id="inhoud">
  <section id="top" class="hero"<?php if (!empty($s['hero_image'])): ?> style="--hero:url('<?= e(asset($s['hero_image'])) ?>')"<?php endif; ?>>
    <div class="wrap hero-inner">
      <p class="eyebrow"><?= e($s['name']) ?></p>
      <h1><?= e($s['tagline']) ?></h1>
      <div class="hero-cta">
        <a class="btn" href="#de-winkel">Bekijk onze prijzen</a>
        <a class="btn btn-ghost" href="<?= e(tel_link($ct['telefoon'])) ?>">Bel <?= e($ct['telefoon']) ?></a>
      </div>
    </div>
  </section>

  <section id="over-ons" class="section">
    <div class="wrap two-col">
      <div>
        <p class="eyebrow">Over ons</p>
        <h2><?= e($c['over_ons']['title']) ?></h2>
        <?= paragraphs($c['over_ons']['text']) ?>
      </div>
      <div>
      <?php if (!empty($c['over_ons']['image'])): ?><img class="photo" src="<?= e(asset($c['over_ons']['image'])) ?>" alt="" loading="lazy"><?php endif; ?>
      <ul class="usp">
        <li><strong>40+ jaar</strong><span>kipervaring</span></li>
        <li><strong>HACCP</strong><span>ambachtelijk verwerkt</span></li>
        <li><strong>Eigen koelwagens</strong><span>altijd vers geleverd</span></li>
        <li><strong>Halal</strong><span>op verzoek leverbaar</span></li>
      </ul>
      </div>
    </div>
  </section>

  <section id="producten" class="section section-alt">
    <div class="wrap">
      <p class="eyebrow">Voor slagers, poeliers, groothandel en consumenten</p>
      <h2><?= e($c['producten']['title']) ?></h2>
      <p><?= e($c['producten']['intro']) ?></p>
      <ul class="tags">
        <?php foreach ($c['producten']['items'] as $p): ?><li><?= e($p) ?></li><?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section id="de-winkel" class="section">
    <div class="wrap">
      <p class="eyebrow"><?= e($c['winkel']['title']) ?></p>
      <h2><?= e($c['winkel']['subtitle']) ?></h2>
      <div class="two-col">
        <div><?= paragraphs($c['winkel']['text']) ?>
          <?php if (!empty($c['winkel']['image'])): ?><img class="photo" src="<?= e(asset($c['winkel']['image'])) ?>" alt="" loading="lazy"><?php endif; ?>
        </div>
        <div class="card">
          <h3>Openingstijden</h3>
          <table class="hours">
            <?php foreach ($c['winkel']['openingstijden'] as $o): ?>
              <tr><th><?= e($o['dag']) ?></th><td><?= e($o['tijd']) ?></td></tr>
            <?php endforeach; ?>
          </table>
        </div>
      </div>

      <h3 class="price-title"><?= e($c['prijzen']['title']) ?></h3>
      <div class="prices">
        <?php foreach ($c['prijzen']['items'] as $p): ?>
          <div class="price-row">
            <span class="pname"><?= e($p['naam']) ?></span>
            <span class="dots" aria-hidden="true"></span>
            <span class="pprice"><?= e(prijs($p['prijs'])) ?> <small><?= e($p['eenheid']) ?></small></span>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (!empty($c['prijzen']['note'])): ?><p class="note"><?= e($c['prijzen']['note']) ?></p><?php endif; ?>
    </div>
  </section>

  <?php if (!empty($c['actie']['actief'])): ?>
  <section id="actie" class="section actie">
    <div class="wrap two-col">
      <div>
        <p class="eyebrow">Actie</p>
        <h2><?= e($c['actie']['title']) ?></h2>
        <?= paragraphs($c['actie']['text']) ?>
        <?php if (!empty($ct['facebook'])): ?><a class="btn" href="<?= e($ct['facebook']) ?>" target="_blank" rel="noopener">Volg ons op Facebook</a><?php endif; ?>
      </div>
      <?php if (!empty($c['actie']['image'])): ?><img class="actie-img" src="<?= e(asset($c['actie']['image'])) ?>" alt=""><?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <section id="contact" class="section section-alt">
    <div class="wrap two-col">
      <div>
        <p class="eyebrow">Contact</p>
        <h2>Kom langs of neem contact op</h2>
        <address>
          <strong><?= e($s['name']) ?></strong><br>
          <?= e($ct['adres']) ?><br>
          <?= e($ct['postcode_plaats']) ?><br><br>
          Tel: <a href="<?= e(tel_link($ct['telefoon'])) ?>"><?= e($ct['telefoon']) ?></a><br>
          E-mail: <a href="mailto:<?= e($ct['email']) ?>"><?= e($ct['email']) ?></a>
        </address>
        <a class="btn" href="<?= e($ct['maps_route']) ?>" target="_blank" rel="noopener">Plan uw route</a>
      </div>
      <iframe class="map" title="Kaart" loading="lazy" src="<?= e($ct['maps_embed']) ?>"></iframe>
    </div>
  </section>
</main>

<footer class="footer">
  <div class="wrap footer-inner">
    <span>&copy; <?= date('Y') ?> <?= e($s['name']) ?> &middot; <?= e($ct['adres']) ?>, <?= e($ct['postcode_plaats']) ?> &middot; <?= e($ct['telefoon']) ?></span>
    <?php if (!empty($ct['klant_login'])): ?><a href="<?= e($ct['klant_login']) ?>" target="_blank" rel="noopener">Inloggen klanten</a><?php endif; ?>
  </div>
</footer>

<script>
document.querySelector('.menu-toggle').addEventListener('click', function () {
  var open = document.body.classList.toggle('menu-open');
  this.setAttribute('aria-expanded', open);
});
document.querySelectorAll('.menu a').forEach(function (a) {
  a.addEventListener('click', function () { document.body.classList.remove('menu-open'); });
});
</script>
</body>
</html>
