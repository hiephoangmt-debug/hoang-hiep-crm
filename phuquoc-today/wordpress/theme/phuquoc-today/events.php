<?php
/**
 * Events calendar for Phú Quốc (north island, Dương Đông, south island).
 * Upcoming and past split automatically by today's date.
 */
get_header();
[$upcoming, $past] = ds_events_split();
$groups = [];
foreach ($upcoming as $row) {
    $groups[substr($row[1]['start'], 0, 7)][] = $row;
}
?>
<header class="page-head">
  <div class="wrap">
    <span class="kicker"><?php echo esc_html(ds_sec_t('ev_kicker')); ?></span>
    <h1><?php echo wp_kses(ds_sec_t('ev_title'), ['em' => []]); ?></h1>
    <p><?php echo esc_html(ds_sec_t('ev_intro')); ?></p>
  </div>
</header>

<?php if (!$groups) : ?>
<?php $deals = ds_deals_posts(6); $deals_shown = true; if ($deals) : ?>
<section class="section section--ivory section--tight ev-deals">
  <div class="wrap">
    <div class="section-head"><div><h2><?php echo esc_html(ds_sec_t('ev_deals_h')); ?></h2><p class="lede"><?php echo esc_html(ds_sec_t('ev_deals_intro')); ?></p></div>
    <a class="link-arrow" href="<?php echo esc_url(ds_cat_link('deals')); ?>"><?php echo esc_html(ds_sec_t('ev_deals_more')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a></div>
    <div class="journal"><?php foreach ($deals as $p) {
        ds_card($p);
    } ?></div>
  </div>
</section>
<?php endif; ?>
<?php endif; ?>
<section class="section section--dark section--tight">
  <div class="wrap">
    <h2 class="stats__h"><?php echo esc_html(ds_sec_t('stats_title')); ?></h2>
    <?php ds_stats_band(); ?>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <nav class="stay-tabs ev-tabs" id="evTabs">
      <button type="button" data-city="" class="is-on"><?php echo esc_html(ds_sec_t('ev_all')); ?></button>
      <?php foreach (['danang', 'hoian', 'hue'] as $c) : ?><button type="button" data-city="<?php echo esc_attr($c); ?>"><?php echo esc_html(ds_sec_t('c_' . $c)); ?></button><?php endforeach; ?>
    </nav>

    <h2 class="ev-h"><?php echo esc_html(ds_sec_t('ev_upcoming')); ?></h2>
    <?php if (!$groups) : ?><p class="lede"><?php echo esc_html(ds_sec_t('ev_none')); ?></p><?php endif; ?>
    <?php foreach ($groups as $ym => $rows) : ?>
      <div class="ev-month">
        <h3 class="ev-month__h"><?php echo esc_html(date_i18n(['ja' => 'Y年n月', 'ko' => 'Y년 n월', 'zh' => 'Y年n月'][ds_lang()] ?? 'F Y', strtotime($ym . '-15'))); ?></h3>
        <div class="ev-list"><?php foreach ($rows as [$p, $d]) {
            ds_event_item($p, $d);
        } ?></div>
      </div>
    <?php endforeach; ?>

    <aside class="stay-cta ev-cta">
      <div><span class="kicker"><?php echo esc_html(ds_text('stay_kicker')); ?></span><h3><?php echo esc_html(ds_sec_t('ev_stay')); ?></h3></div>
      <a class="btn btn--light" href="<?php echo esc_url(ds_stays_url()); ?>"><?php echo esc_html(ds_stay_t('nav')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
    </aside>

    <?php if ($past) : ?>
      <h2 class="ev-h ev-h--past"><?php echo esc_html(ds_sec_t('ev_past')); ?></h2>
      <div class="ev-list ev-list--past"><?php foreach (array_reverse($past) as [$p, $d]) {
          ds_event_item($p, $d);
      } ?></div>
    <?php endif; ?>
  </div>
</section>

<?php if ($groups) : ?>
<?php $deals = ds_deals_posts(6); if ($deals) : ?>
<section class="section section--ivory section--tight ev-deals">
  <div class="wrap">
    <div class="section-head"><div><h2><?php echo esc_html(ds_sec_t('ev_deals_h')); ?></h2><p class="lede"><?php echo esc_html(ds_sec_t('ev_deals_intro')); ?></p></div>
    <a class="link-arrow" href="<?php echo esc_url(ds_cat_link('deals')); ?>"><?php echo esc_html(ds_sec_t('ev_deals_more')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a></div>
    <div class="journal"><?php foreach ($deals as $p) {
        ds_card($p);
    } ?></div>
  </div>
</section>
<?php endif; ?>
<?php endif; ?>
<?php get_footer();
