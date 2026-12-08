<?php
get_header();

$latest = get_posts(['post_type' => 'post', 'posts_per_page' => 7, 'lang' => ds_lang(), 'no_found_rows' => true]);
$feature_link = ds_article_link('hoian');
$tiles = [
    'culture' => ['lanterns', 'theme_culture', 'theme_culture_d'],
    'food' => ['miquang', 'theme_food', 'theme_food_d'],
    'places' => ['golden_clouds', 'theme_places', 'theme_places_d'],
    'plan' => ['sontra', 'theme_plan', 'theme_plan_d'],
];
$areas = [
    'beach' => 'mykhe',
    'river' => 'dragon_dawn',
    'sontra' => 'buddha_sea',
    'hoian' => 'hoian_night',
];
?>

<section class="hero">
  <div class="hero__media"><?php echo ds_img('hero', ds_text('hero_caption'), '100vw', ['loading' => 'eager', 'fetchpriority' => 'high']); // phpcs:ignore ?></div>
  <div class="wrap hero__inner">
    <div class="hero__meta"><span class="kicker"><?php echo esc_html(ds_text('hero_kicker')); ?></span><i></i></div>
    <h1 class="display"><?php ds_e('hero_title'); ?></h1>
    <p class="hero__sub"><?php echo esc_html(ds_text('hero_sub')); ?></p>
    <div class="hero__ctas">
      <a class="btn btn--solid" href="#discover"><?php echo esc_html(ds_text('hero_cta_explore')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
      <a class="btn btn--light" href="#reserve"><?php echo esc_html(ds_text('hero_cta_stay')); ?></a>
    </div>
  </div>
  <span class="hero__caption"><?php echo esc_html(ds_text('hero_caption')); ?></span>
</section>

<section class="section">
  <div class="wrap intro">
    <div class="reveal">
      <p class="intro__num"><?php echo esc_html(ds_text('intro_num')); ?></p>
      <h2><?php ds_e('intro_title'); ?></h2>
    </div>
    <div class="reveal">
      <p class="lede"><?php echo esc_html(ds_text('intro_body')); ?></p>
      <div class="intro__facts">
        <?php for ($i = 1; $i <= 3; $i++) : ?>
          <div class="fact"><b><?php echo esc_html(ds_text('fact' . $i . '_n')); ?></b><span><?php echo esc_html(ds_text('fact' . $i . '_t')); ?></span></div>
        <?php endfor; ?>
      </div>
    </div>
  </div>
</section>

<section class="section section--ivory" id="discover">
  <div class="wrap">
    <div class="section-head reveal">
      <div><span class="kicker"><?php echo esc_html(ds_text('themes_kicker')); ?></span><h2><?php ds_e('themes_title'); ?></h2></div>
    </div>
    <div class="tiles">
      <?php $n = 0; foreach ($tiles as $key => $t) : $n++; ?>
        <a class="tile reveal" href="<?php echo esc_url(ds_cat_link($key)); ?>">
          <?php echo ds_img($t[0], ds_text($t[1]), '(max-width: 560px) 100vw, (max-width: 1000px) 50vw, 25vw'); // phpcs:ignore ?>
          <div class="tile__body">
            <span class="tile__n">0<?php echo (int) $n; ?></span>
            <h3><?php echo esc_html(ds_text($t[1])); ?></h3>
            <p><?php echo esc_html(ds_text($t[2])); ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap map-section">
    <div class="map-section__text reveal">
      <span class="kicker"><?php echo esc_html(ds_text('map_kicker')); ?></span>
      <h2><?php ds_e('map_title'); ?></h2>
      <p class="lede"><?php echo esc_html(ds_text('map_sub')); ?></p>
      <a class="link-arrow" href="<?php echo esc_url(ds_article_link('places')); ?>"><?php echo esc_html(ds_text('theme_places')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
    </div>
    <div class="reveal"><?php echo ds_map_svg(); // phpcs:ignore ?></div>
  </div>
</section>

<section class="section section--ivory">
  <div class="wrap feature">
    <div class="feature__media reveal">
      <?php echo ds_img('lanterns', '', '(max-width: 900px) 100vw, 58vw'); // phpcs:ignore ?>
      <?php echo ds_img('hoian_river', '', '25vw', ['class' => 'inset']); // phpcs:ignore ?>
    </div>
    <div class="feature__body reveal">
      <span class="kicker"><?php echo esc_html(ds_text('feature_kicker')); ?></span>
      <?php $hoian = get_posts(['post_type' => 'post', 'meta_key' => 'ds_key', 'meta_value' => 'hoian', 'posts_per_page' => 1, 'lang' => ds_lang()]); ?>
      <h2><?php echo esc_html($hoian ? get_the_title($hoian[0]) : 'Hoi An'); ?></h2>
      <p class="lede"><?php echo esc_html($hoian ? get_the_excerpt($hoian[0]) : ''); ?></p>
      <a class="btn btn--dark" href="<?php echo esc_url($feature_link); ?>"><?php echo esc_html(ds_text('feature_more')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head reveal">
      <div><span class="kicker"><?php echo esc_html(ds_text('areas_kicker')); ?></span><h2><?php ds_e('areas_title'); ?></h2></div>
      <a class="link-arrow" href="<?php echo esc_url(ds_article_link('wheretostay')); ?>"><?php echo esc_html(ds_text('areas_more')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
    </div>
    <div class="areas">
      <?php foreach ($areas as $a => $img) : ?>
        <a class="area reveal" href="<?php echo esc_url(ds_article_link('wheretostay')); ?>">
          <div class="area__img"><?php echo ds_img($img, ds_text('area_' . $a), '(max-width: 700px) 100vw, 25vw'); // phpcs:ignore ?></div>
          <h3><?php echo esc_html(ds_text('area_' . $a)); ?></h3>
          <p><?php echo esc_html(ds_text('area_' . $a . '_d')); ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php $picks = ds_stays_query(['posts_per_page' => 6, 'meta_key' => '_dss_featured', 'meta_value' => '1']);
if ($picks) : ?>
<section class="section">
  <div class="wrap">
    <div class="section-head reveal">
      <div><span class="kicker"><?php echo esc_html(ds_text('concierge_kicker')); ?></span><h2><?php echo wp_kses(ds_stay_t('title'), ['em' => []]); ?></h2></div>
      <a class="link-arrow" href="<?php echo esc_url(ds_stays_url()); ?>"><?php echo esc_html(ds_stay_t('see_all')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
    </div>
    <div class="stays__list stays__list--grid">
      <?php foreach ($picks as $p) {
          ds_stay_card($p, true);
      } ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($latest) : ?>
<section class="section section--ivory">
  <div class="wrap">
    <div class="section-head reveal">
      <div><span class="kicker"><?php echo esc_html(ds_text('journal_kicker')); ?></span><h2><?php ds_e('journal_title'); ?></h2></div>
      <a class="link-arrow" href="<?php echo esc_url(ds_cat_link('plan')); ?>"><?php echo esc_html(ds_text('journal_all')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
    </div>
    <div class="journal">
      <?php foreach ($latest as $i => $p) {
          ds_card($p, $i === 0);
      } ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section section--dark">
  <div class="wrap">
    <div class="section-head reveal">
      <div><span class="kicker"><?php echo esc_html(ds_text('seasons_kicker')); ?></span><h2><?php ds_e('seasons_title'); ?></h2></div>
      <a class="link-arrow" href="<?php echo esc_url(ds_article_link('weather')); ?>"><?php echo esc_html(ds_text('journal_all')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
    </div>
    <div class="reveal"><?php echo ds_seasons_chart(); // phpcs:ignore ?></div>
  </div>
</section>

<section class="section quote">
  <div class="wrap reveal">
    <blockquote><?php echo esc_html(ds_text('quote')); ?></blockquote>
    <cite><?php echo esc_html(ds_text('quote_by')); ?></cite>
  </div>
</section>

<?php get_template_part('parts/concierge'); ?>

<?php get_footer();
