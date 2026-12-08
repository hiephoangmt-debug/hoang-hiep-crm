<?php
/**
 * Stays listing: filters, cards and a price map, then the concierge form.
 */
get_header();
$stays = ds_stays_query();
$data = array_map('ds_stay_json', $stays);
?>
<header class="page-head page-head--stays">
  <div class="wrap">
    <span class="kicker"><?php echo esc_html(ds_text('concierge_kicker')); ?></span>
    <h1><?php echo wp_kses(ds_stay_t('title'), ['em' => []]); ?></h1>
    <p><?php echo esc_html(ds_stay_t('intro')); ?></p>
  </div>
</header>

<?php if ($stays) : ?>
<section class="stays-wrap">
  <div class="wrap">
    <?php $counts = array_count_values(array_column($data, 'type')); ?>
    <nav class="stay-tabs" id="stayTabs" aria-label="<?php echo esc_attr(ds_stay_t('type')); ?>">
      <button type="button" data-type="" class="is-on"><?php echo esc_html(ds_stay_t('all')); ?> <span><?php echo count($data); ?></span></button>
      <?php foreach (ds_stay_types() as $t) : ?>
        <button type="button" data-type="<?php echo esc_attr($t); ?>"<?php echo empty($counts[$t]) ? ' disabled' : ''; ?>><?php echo esc_html(ds_stay_t('t_' . $t)); ?> <span><?php echo (int) ($counts[$t] ?? 0); ?></span></button>
      <?php endforeach; ?>
    </nav>
    <form class="stay-filters" id="stayFilters" onsubmit="return false">
      <label><span><?php echo esc_html(ds_stay_t('area')); ?></span>
        <select name="area"><option value=""><?php echo esc_html(ds_stay_t('all')); ?></option><?php foreach (ds_stay_areas() as $a) : ?><option value="<?php echo esc_attr($a); ?>"><?php echo esc_html(ds_stay_t('a_' . $a)); ?></option><?php endforeach; ?></select></label>
      <label><span><?php echo esc_html(ds_stay_t('type')); ?></span>
        <select name="type"><option value=""><?php echo esc_html(ds_stay_t('all')); ?></option><?php foreach (ds_stay_types() as $t) : ?><option value="<?php echo esc_attr($t); ?>"><?php echo esc_html(ds_stay_t('t_' . $t)); ?></option><?php endforeach; ?></select></label>
      <label><span><?php echo esc_html(ds_stay_t('stars')); ?></span>
        <select name="stars"><option value=""><?php echo esc_html(ds_stay_t('all')); ?></option><?php foreach ([3, 4, 5] as $s) : ?><option value="<?php echo (int) $s; ?>"><?php echo (int) $s; ?>★+</option><?php endforeach; ?></select></label>
      <label><span><?php echo esc_html(ds_stay_t('max_price')); ?></span>
        <select name="max"><option value=""><?php echo esc_html(ds_stay_t('all')); ?></option><?php foreach ([1000000, 2000000, 4000000] as $m) : ?><option value="<?php echo (int) $m; ?>"><?php echo esc_html(ds_lang() === 'vi' ? number_format($m / 1000000) . ' triệu' : 'US$' . round($m / (int) get_option('ds_usd_rate', 26000))); ?></option><?php endforeach; ?></select></label>
      <label><span><?php echo esc_html(ds_stay_t('sort')); ?></span>
        <select name="sort"><option value="rec"><?php echo esc_html(ds_stay_t('sort_rec')); ?></option><option value="low"><?php echo esc_html(ds_stay_t('sort_low')); ?></option><option value="high"><?php echo esc_html(ds_stay_t('sort_high')); ?></option></select></label>
      <p class="stay-filters__count"><b id="stayCount"><?php echo count($stays); ?></b> <?php echo esc_html(ds_stay_t('found')); ?></p>
      <div class="stay-filters__view">
        <button type="button" data-view="list" class="is-on"><?php echo esc_html(ds_stay_t('list')); ?></button>
        <button type="button" data-view="map"><?php echo esc_html(ds_stay_t('map')); ?></button>
      </div>
    </form>

    <div class="stays">
      <div class="stays__list" id="stayList">
        <?php foreach ($stays as $p) {
            ds_stay_card($p);
        } ?>
        <p class="stays__none" id="stayNone"<?php echo $stays ? ' hidden' : ''; ?>><?php echo esc_html(ds_stay_t('none')); ?> <a href="#reserve"><?php echo esc_html(ds_text('reserve')); ?> →</a></p>
      </div>
      <aside class="stays__map"><div id="stayMap" aria-label="<?php echo esc_attr(ds_stay_t('map')); ?>"></div></aside>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section<?php echo $stays ? ' section--ivory' : ''; ?>"><div class="wrap"><?php ds_guide_section(); ?></div></section>

<section class="section section--tight"><div class="wrap"><?php ds_partner_box(); ?></div></section>

<script>window.DSTAYS = <?php echo wp_json_encode(['stays' => $data, 'interested' => ds_stay_t('interested')]); ?>;</script>

<?php get_template_part('parts/concierge'); ?>
<?php get_footer();