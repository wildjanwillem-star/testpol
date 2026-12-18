<?php
require dirname(__DIR__) . '/inc/layout.php';
$c = content();
page_header('Over ons', 'over-ons/');
page_banner('Over ons', $c['over_ons']['title']);
?>
  <section class="section">
    <div class="wrap two-col">
      <div><?= paragraphs($c['over_ons']['text']) ?></div>
      <div>
        <?php if (!empty($c['over_ons']['image'])): ?><img class="photo" src="<?= e(asset($c['over_ons']['image'])) ?>" alt=""><?php endif; ?>
        <?php usp_list(); ?>
      </div>
    </div>
  </section>
<?php page_footer();
