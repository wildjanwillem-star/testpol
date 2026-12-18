<?php
require dirname(__DIR__) . '/inc/layout.php';
$c = content();
if (empty($c['actie']['actief'])) {
    header('Location: ' . url(), true, 302);
    exit;
}
$ct = $c['contact'];
page_header('Actie', 'actie/');
page_banner('Actie', $c['actie']['title']);
?>
  <section class="section">
    <div class="wrap two-col">
      <div>
        <?= paragraphs($c['actie']['text']) ?>
        <?php if (!empty($ct['facebook'])): ?><a class="btn" href="<?= e($ct['facebook']) ?>" target="_blank" rel="noopener">Volg ons op Facebook</a><?php endif; ?>
      </div>
      <?php if (!empty($c['actie']['image'])): ?><img class="actie-img" src="<?= e(asset($c['actie']['image'])) ?>" alt=""><?php endif; ?>
    </div>
  </section>
<?php page_footer();
