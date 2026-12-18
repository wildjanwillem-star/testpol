<?php
require dirname(__DIR__) . '/inc/layout.php';
$c = content();
$s = $c['site'];
$ct = $c['contact'];
page_header('Contact', 'contact/');
page_banner('Contact', 'Kom langs of neem contact op');
?>
  <section class="section">
    <div class="wrap two-col">
      <div>
        <address>
          <strong><?= e($s['name']) ?></strong><br>
          <?= e($ct['adres']) ?><br>
          <?= e($ct['postcode_plaats']) ?><br><br>
          Tel: <a href="<?= e(tel_link($ct['telefoon'])) ?>"><?= e($ct['telefoon']) ?></a><br>
          E-mail: <a href="mailto:<?= e($ct['email']) ?>"><?= e($ct['email']) ?></a>
        </address>
        <div class="card">
          <h3>Openingstijden winkel</h3>
          <table class="hours">
            <?php foreach ($c['winkel']['openingstijden'] as $o): ?>
              <tr><th><?= e($o['dag']) ?></th><td><?= e($o['tijd']) ?></td></tr>
            <?php endforeach; ?>
          </table>
        </div>
        <p><a class="btn" href="<?= e($ct['maps_route']) ?>" target="_blank" rel="noopener">Plan uw route</a></p>
      </div>
      <iframe class="map" title="Kaart" loading="lazy" src="<?= e($ct['maps_embed']) ?>"></iframe>
    </div>
  </section>
<?php page_footer();
