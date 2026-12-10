<?php
get_header();
$term = get_queried_object();
$key = $term && isset($term->term_id) ? ds_term_key($term->term_id) : '';
?>
<header class="page-head">
  <div class="wrap">
    <span class="kicker"><?php echo esc_html(ds_text('journal_kicker')); ?></span>
    <h1><?php echo esc_html(single_term_title('', false) ?: ds_text('nav_journal')); ?></h1>
    <?php if ($term && !empty($term->description)) : ?><p><?php echo esc_html($term->description); ?></p><?php endif; ?>
    <?php if ($key === 'realestate') : ?>
    <nav class="filter" aria-label="<?php echo esc_attr(ds_sec_t('m_realestate')); ?>">
      <?php foreach (ds_menu() as $m) {
          if (!empty($m['children']) && strpos($m['url'], 'realestate') !== false) {
              foreach ($m['children'] as $c) {
                  $cur = $c['url'] === ds_cat_link('realestate');
                  echo '<a href="' . esc_url($c['url']) . '"' . ($cur ? ' aria-current="page"' : '') . '>' . esc_html($c['label']) . '</a>';
              }
          }
      } ?>
    </nav>
    <?php else : ?>
    <nav class="filter" aria-label="<?php echo esc_attr(ds_text('nav_journal')); ?>">
      <a href="<?php echo esc_url(ds_route_url('events')); ?>"><?php echo esc_html(ds_sec_t('m_events')); ?></a>
      <?php foreach (['culture' => ds_sec_t('dc_culture'), 'food' => ds_text('nav_food'), 'places' => ds_text('nav_places'), 'plan' => ds_sec_t('m_tips'), 'news' => ds_sec_t('m_news')] as $k => $label) : ?>
        <a href="<?php echo esc_url(ds_cat_link($k)); ?>"<?php echo $k === $key ? ' aria-current="page"' : ''; ?>><?php echo esc_html($label); ?></a>
      <?php endforeach; ?>
    </nav>
    <?php endif; ?>
  </div>
</header>

<?php if ($key === 'realestate' && !is_paged()) : echo ds_project_map_section(); echo ds_re_hub_section(); // phpcs:ignore
else : ?>

<section class="section">
  <div class="wrap">
    <?php if (have_posts()) : ?>
      <div class="journal">
        <?php $i = 0;
        while (have_posts()) :
            the_post();
            ds_card(get_post(), $i === 0 && !is_paged());
            $i++;
        endwhile; ?>
      </div>
      <div class="pager"><?php echo paginate_links(['prev_text' => '←', 'next_text' => '→']); // phpcs:ignore ?></div>
    <?php elseif ($key === 'news' && ($en = ds_cat_term('news', 'en')) && ($fallback = get_posts(['post_type' => 'post', 'cat' => $en->term_id, 'posts_per_page' => 12, 'lang' => 'en']))) : ?>
      <div class="journal"><?php foreach ($fallback as $p) {
          ds_card($p);
      } ?></div>
    <?php elseif ($key !== 'news') : ?>
      <p class="lede"><?php echo esc_html(ds_text('not_found_body')); ?></p>
    <?php endif; ?>
    <?php if ($key === 'news') {
        ds_press_list(16);
    } ?>
  </div>
</section>
<?php endif; ?>

<?php if ($key !== 'realestate') { get_template_part('parts/concierge'); } ?>
<?php get_footer();
