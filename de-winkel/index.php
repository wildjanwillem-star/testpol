<?php
require dirname(__DIR__) . '/inc/layout.php';
$c = content();
page_header($c['winkel']['title'], 'de-winkel/');
page_banner($c['winkel']['title'], $c['winkel']['subtitle']);
?>
  <section class="section">
    <div class="wrap">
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

      <h2 id="prijzen" class="price-title"><?= e($c['prijzen']['title']) ?></h2>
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
<?php page_footer();
