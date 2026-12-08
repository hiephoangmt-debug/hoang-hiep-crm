<?php
get_header();
while (have_posts()) :
    the_post();
    $id = get_the_ID();
    $cat = ds_primary_cat();
    $summary = get_post_meta($id, 'ds_summary', true);
    $facts = get_post_meta($id, 'ds_facts', true);
    $faq = get_post_meta($id, 'ds_faq', true);
    ?>
<article>
  <header class="article-hero">
    <?php echo ds_img(ds_post_image_key(), get_the_title(), '100vw', ['loading' => 'eager', 'fetchpriority' => 'high']); // phpcs:ignore ?>
    <div class="wrap article-hero__inner">
      <?php if ($cat) : ?><a class="kicker" href="<?php echo esc_url(get_term_link($cat)); ?>"><?php echo esc_html($cat->name); ?></a><?php endif; ?>
      <h1><?php the_title(); ?></h1>
      <p class="dek"><?php echo esc_html(get_the_excerpt()); ?></p>
      <div class="article-meta">
        <span><?php echo esc_html(ds_text('updated')); ?> <time datetime="<?php echo esc_attr(get_the_modified_date('c')); ?>"><?php echo esc_html(get_the_modified_date(ds_date_format())); ?></time></span>
        <span><?php echo (int) ds_reading_time(get_the_content()); ?> <?php echo esc_html(ds_text('min_read')); ?></span>
      </div>
    </div>
  </header>

  <?php if (is_array($facts) && $facts) : ?>
  <div class="facts-bar">
    <div class="wrap facts-bar__inner">
      <?php foreach ($facts as $f) : ?>
        <div class="facts-bar__item"><?php echo ds_icon($f[0]); // phpcs:ignore ?><div><small><?php echo esc_html(ds_text($f[1])); ?></small><b><?php echo esc_html($f[2]); ?></b></div></div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <div class="section article-body">
    <div class="narrow">
      <?php if (is_array($summary) && $summary) : ?>
        <aside class="glance">
          <span class="kicker"><?php echo esc_html(ds_text('at_a_glance')); ?></span>
          <ul><?php foreach ($summary as $s) : ?><li><?php echo esc_html($s); ?></li><?php endforeach; ?></ul>
        </aside>
      <?php endif; ?>

      <div class="prose"><?php the_content(); ?></div>

      <?php if (is_array($faq) && $faq) : ?>
        <section class="faq">
          <h2><?php echo esc_html(ds_text('faq_title')); ?></h2>
          <?php foreach ($faq as $i => $f) : ?>
            <details<?php echo $i === 0 ? ' open' : ''; ?>><summary><?php echo esc_html($f['q']); ?></summary><p><?php echo esc_html($f['a']); ?></p></details>
          <?php endforeach; ?>
        </section>
      <?php endif; ?>

      <?php if (in_array(get_post_meta($id, 'ds_key', true), ['wheretostay', 'costs', 'family'], true)) : ?>
        <div class="partner-areas"><span class="kicker"><?php echo esc_html(ds_sec_t('pt_area')); ?> · hiephoangmt.com</span>
          <?php foreach (['sontra', 'river', 'nonnuoc', 'hoian'] as $a) : ?><a href="<?php echo esc_url(ds_partner_area_url($a)); ?>" target="_blank" rel="noopener"><?php echo esc_html(ds_stay_t('a_' . $a)); ?> ↗</a><?php endforeach; ?>
        </div>
        <?php ds_partner_box(); ?>
      <?php endif; ?>
      <p class="byline"><?php echo esc_html(ds_text('by_editors')); ?></p>

      <aside class="stay-cta">
        <div>
          <span class="kicker"><?php echo esc_html(ds_text('stay_kicker')); ?></span>
          <h3><?php echo esc_html(ds_text('stay_title')); ?></h3>
          <p><?php echo esc_html(ds_text('stay_body')); ?></p>
        </div>
        <a class="btn btn--light" href="<?php echo esc_url(ds_home() . '#reserve'); ?>"><?php echo esc_html(ds_text('reserve')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
      </aside>
    </div>
  </div>
</article>

<?php
    $related = get_posts([
        'post_type' => 'post',
        'posts_per_page' => 3,
        'post__not_in' => [$id],
        'category__in' => $cat ? [$cat->term_id] : [],
        'lang' => ds_lang(),
        'no_found_rows' => true,
    ]);
    if (count($related) < 3) {
        $related = array_merge($related, get_posts(['post_type' => 'post', 'posts_per_page' => 3 - count($related), 'post__not_in' => array_merge([$id], wp_list_pluck($related, 'ID')), 'lang' => ds_lang(), 'no_found_rows' => true]));
    }
    if ($related) : ?>
<section class="section section--ivory">
  <div class="wrap">
    <div class="section-head"><div><span class="kicker"><?php echo esc_html(ds_text('journal_kicker')); ?></span><h2><?php echo esc_html(ds_text('related')); ?></h2></div></div>
    <div class="journal"><?php foreach ($related as $p) {
        ds_card($p);
    } ?></div>
  </div>
</section>
<?php endif;
endwhile;
get_footer();
