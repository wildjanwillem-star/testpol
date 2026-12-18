<?php
require_once __DIR__ . '/functions.php';

function pages(): array
{
    $c = content();
    $p = [
        '' => 'Home',
        'over-ons/' => 'Over ons',
        'producten/' => 'Producten',
        'de-winkel/' => 'De winkel',
    ];
    if (!empty($c['actie']['actief'])) $p['actie/'] = 'Actie';
    $p['contact/'] = 'Contact';
    return $p;
}

function page_header(string $title, string $active, string $description = ''): void
{
    $c = content();
    $s = $c['site'];
    $ct = $c['contact'];
    $full = $active === '' ? $s['name'] . ' | ' . $s['tagline'] : $title . ' | ' . $s['name'];
    if ($description === '') {
        $description = $s['name'] . ': ruim 40 jaar kipervaring. Dagverse kipproducten voor slagers, marktpoeliers, groothandel en consumenten. Winkel aan de ' . $ct['adres'] . ' in Nijkerk.';
    }
    ?><!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($full) ?></title>
<meta name="description" content="<?= e($description) ?>">
<meta property="og:title" content="<?= e($full) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:image" content="<?= e(asset($s['logo'])) ?>">
<link rel="icon" href="<?= e(asset('assets/img/favicon.png')) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
</head>
<body>
<a class="skip" href="#inhoud">Naar inhoud</a>
<header class="topbar">
  <div class="wrap topbar-inner">
    <a class="brand" href="<?= e(url()) ?>"><img src="<?= e(asset($s['logo'])) ?>" alt=""><span><strong>Van de Pol</strong><small>Kipspecialiteiten</small></span></a>
    <button class="menu-toggle" aria-expanded="false" aria-controls="menu">Menu</button>
    <nav id="menu" class="menu">
      <?php foreach (pages() as $slug => $label): ?>
        <a href="<?= e(url($slug)) ?>"<?= $slug === $active ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <?php if (!empty($ct['facebook'])): ?><a href="<?= e($ct['facebook']) ?>" target="_blank" rel="noopener">Facebook</a><?php endif; ?>
    </nav>
  </div>
</header>
<main id="inhoud">
<?php
}

function page_banner(string $eyebrow, string $title): void
{
    $s = content()['site'];
    ?>
  <section class="banner"<?php if (!empty($s['hero_image'])): ?> style="--hero:url('<?= e(asset($s['hero_image'])) ?>')"<?php endif; ?>>
    <div class="wrap">
      <p class="eyebrow"><?= e($eyebrow) ?></p>
      <h1><?= e($title) ?></h1>
    </div>
  </section>
<?php
}

function page_footer(): void
{
    $c = content();
    $s = $c['site'];
    $ct = $c['contact'];
    ?>
</main>
<footer class="footer">
  <div class="wrap footer-cols">
    <div>
      <strong><?= e($s['name']) ?></strong><br>
      <?= e($ct['adres']) ?><br><?= e($ct['postcode_plaats']) ?><br>
      <a href="<?= e(tel_link($ct['telefoon'])) ?>"><?= e($ct['telefoon']) ?></a><br>
      <a href="mailto:<?= e($ct['email']) ?>"><?= e($ct['email']) ?></a>
    </div>
    <nav>
      <?php foreach (pages() as $slug => $label): ?><a href="<?= e(url($slug)) ?>"><?= e($label) ?></a><br><?php endforeach; ?>
    </nav>
    <div>
      <?php if (!empty($ct['facebook'])): ?><a href="<?= e($ct['facebook']) ?>" target="_blank" rel="noopener">Facebook</a><br><?php endif; ?>
      <?php if (!empty($ct['klant_login'])): ?><a href="<?= e($ct['klant_login']) ?>" target="_blank" rel="noopener">Inloggen klanten</a><?php endif; ?>
    </div>
  </div>
  <div class="wrap copy">&copy; <?= date('Y') ?> <?= e($s['name']) ?></div>
</footer>
<script>
document.querySelector('.menu-toggle').addEventListener('click', function () {
  var open = document.body.classList.toggle('menu-open');
  this.setAttribute('aria-expanded', open);
});
</script>
</body>
</html>
<?php
}

function usp_list(): void
{ ?>
      <ul class="usp">
        <li><strong>40+ jaar</strong><span>kipervaring</span></li>
        <li><strong>HACCP</strong><span>ambachtelijk verwerkt</span></li>
        <li><strong>Eigen koelwagens</strong><span>altijd vers geleverd</span></li>
        <li><strong>Halal</strong><span>op verzoek leverbaar</span></li>
      </ul>
<?php }
