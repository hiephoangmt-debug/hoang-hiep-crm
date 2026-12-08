<?php
/**
 * Phú Quốc hub: everything about the island in one place, with live weather, rate and time,
 * the latest news and the next events.
 */
get_header();
$by = function ($key, $n) {
    $t = ds_cat_term($key);
    return $t ? get_posts(['post_type' => 'post', 'posts_per_page' => $n, 'cat' => $t->term_id, 'lang' => ds_lang(), 'no_found_rows' => true]) : [];
};
[$upcoming] = ds_events_split();
$news = $by('news', 3);
?>
<section class="hero hero--short">
  <div class="hero__media"><?php echo ds_img('sunset', ds_sec_t('m_dn'), '100vw', ['loading' => 'eager', 'fetchpriority' => 'high']); // phpcs:ignore ?></div>
  <div class="wrap hero__inner">
    <div class="hero__meta"><span class="kicker"><?php echo esc_html(ds_sec_t('dc_kicker')); ?></span><i></i></div>
    <h1 class="display display--md"><?php echo wp_kses(ds_sec_t('dc_title'), ['em' => []]); ?></h1>
    <p class="hero__sub"><?php echo esc_html(ds_sec_t('dc_intro')); ?></p>
  </div>
</section>

<section class="now">
  <div class="wrap now__grid" id="dsNow" data-lang="<?php echo esc_attr(ds_lang()); ?>">
    <span class="kicker"><?php echo esc_html(ds_sec_t('dc_now')); ?></span>
    <div class="now__item"><small><?php echo esc_html(ds_sec_t('dc_local')); ?></small><b data-now="time">—</b></div>
    <div class="now__item"><small><?php echo esc_html(ds_sec_t('dc_weather')); ?></small><b data-now="weather">—</b></div>
    <div class="now__item"><small><?php echo esc_html(ds_sec_t('dc_rate')); ?></small><b>1 US$ ≈ <?php echo esc_html(number_format((int) get_option('ds_usd_rate', 26000), 0, ',', '.')); ?> ₫</b></div>
    <a class="link-arrow" href="<?php echo esc_url(ds_article_link('weather')); ?>"><?php echo esc_html(ds_text('seasons_kicker')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="tiles">
      <?php $n = 0; foreach (['culture' => ['dinhcau', ds_sec_t('dc_culture')], 'food' => ['seafood', ds_text('nav_food')], 'places' => ['grandworld', ds_text('nav_places')], 'plan' => ['kembeach', ds_sec_t('m_tips')]] as $key => $t) : $n++; ?>
        <a class="tile reveal" href="<?php echo esc_url(ds_cat_link($key)); ?>">
          <?php echo ds_img($t[0], $t[1], '(max-width: 560px) 100vw, (max-width: 1000px) 50vw, 25vw'); // phpcs:ignore ?>
          <div class="tile__body"><span class="tile__n">0<?php echo (int) $n; ?></span><h3><?php echo esc_html($t[1]); ?></h3></div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php foreach (['culture' => ds_sec_t('dc_culture'), 'food' => ds_text('nav_food'), 'places' => ds_text('nav_places')] as $key => $label) :
    $posts = $by($key, 3);
    if (!$posts) {
        continue;
    } ?>
<section class="section section--tight">
  <div class="wrap">
    <div class="section-head reveal"><div><h2><?php echo esc_html($label); ?></h2></div><a class="link-arrow" href="<?php echo esc_url(ds_cat_link($key)); ?>"><?php echo esc_html(ds_sec_t('see_all')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a></div>
    <div class="journal"><?php foreach ($posts as $p) {
        ds_card($p);
    } ?></div>
  </div>
</section>
<?php endforeach; ?>

<section class="section section--ivory">
  <div class="wrap map-section">
    <div class="map-section__text reveal">
      <span class="kicker"><?php echo esc_html(ds_sec_t('dc_trips')); ?></span>
      <h2><?php ds_e('map_title'); ?></h2>
      <p class="lede"><?php echo esc_html(ds_text('map_sub')); ?></p>
      <p class="trip-links">
        <a class="btn btn--dark" href="<?php echo esc_url(ds_article_link('duongdong')); ?>"><?php echo esc_html(ds_sec_t('c_hoian')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
        <a class="btn btn--dark" href="<?php echo esc_url(ds_article_link('south')); ?>"><?php echo esc_html(ds_sec_t('c_hue')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
      </p>
    </div>
    <div class="reveal"><?php echo ds_map_svg(); // phpcs:ignore ?></div>
  </div>
</section>

<section class="section">
  <div class="wrap news-events">
    <div>
      <div class="section-head"><div><span class="kicker"><?php echo esc_html(ds_sec_t('m_news')); ?></span><h2><?php echo esc_html(ds_sec_t('news_title')); ?></h2></div><a class="link-arrow" href="<?php echo esc_url(ds_cat_link('news')); ?>"><?php echo esc_html(ds_sec_t('see_all')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a></div>
      <?php foreach ($news as $p) : ?>
        <a class="news-row" href="<?php echo esc_url(get_permalink($p)); ?>"><time><?php echo esc_html(get_the_date(ds_date_format(), $p)); ?></time><b><?php echo esc_html(get_the_title($p)); ?></b></a>
      <?php endforeach; ?>
      <?php ds_press_list(6); ?>
    </div>
    <div>
      <div class="section-head"><div><span class="kicker"><?php echo esc_html(ds_sec_t('ev_kicker')); ?></span><h2><?php echo esc_html(ds_sec_t('ev_upcoming')); ?></h2></div><a class="link-arrow" href="<?php echo esc_url(ds_route_url('events')); ?>"><?php echo esc_html(ds_sec_t('see_all')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a></div>
      <div class="ev-list ev-list--compact"><?php foreach (array_slice($upcoming, 0, 5) as [$p, $d]) {
          ds_event_item($p, $d, true);
      } ?></div>
    </div>
  </div>
</section>

<section class="section section--tight">
  <div class="wrap"><?php ds_partner_box(); ?></div>
</section>

<?php get_template_part('parts/concierge'); ?>
<?php get_footer();
