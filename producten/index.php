<?php
require dirname(__DIR__) . '/inc/layout.php';
$c = content();
page_header($c['producten']['title'], 'producten/');
page_banner('Voor slagers, poeliers, groothandel en consumenten', $c['producten']['title']);
?>
  <section class="section">
    <div class="wrap">
      <p><?= e($c['producten']['intro']) ?></p>
      <ul class="tags">
        <?php foreach ($c['producten']['items'] as $p): ?><li><?= e($p) ?></li><?php endforeach; ?>
      </ul>
      <p class="lead-more">Wilt u bestellen of meer weten? <a href="<?= e(url('contact/')) ?>">Neem contact met ons op</a>. Particulieren zijn welkom in <a href="<?= e(url('de-winkel/')) ?>">onze winkel</a>.</p>
    </div>
  </section>
<?php page_footer();
