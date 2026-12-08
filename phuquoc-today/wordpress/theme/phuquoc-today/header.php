<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sr-only" href="#main"><?php echo esc_html(ds_text('nav_journal')); ?></a>
<header class="site-header">
  <div class="wrap site-header__bar">
    <a class="brand" href="<?php echo esc_url(ds_home()); ?>" aria-label="Phú Quốc Today">
      <?php get_template_part('parts/logo'); ?>
      <span class="brand__word" translate="no">PhuQuoc<i>Today</i></span>
    </a>

    <nav class="nav" aria-label="<?php echo esc_attr(ds_text('menu')); ?>">
      <?php foreach (ds_menu() as $i => $m) : ?>
        <?php if (empty($m['children'])) : ?>
          <a href="<?php echo esc_url($m['url']); ?>"<?php echo !empty($m['on']) ? ' aria-current="page"' : ''; ?>><?php echo esc_html($m['label']); ?></a>
        <?php else : ?>
          <div class="nav__group">
            <a href="<?php echo esc_url($m['url']); ?>" class="nav__parent"<?php echo !empty($m['on']) ? ' aria-current="page"' : ''; ?> aria-haspopup="true"><?php echo esc_html($m['label']); ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></a>
            <div class="nav__sub">
              <?php foreach ($m['children'] as $c) : ?><a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['label']); ?></a><?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
      <a href="<?php echo esc_url(ds_home() . '#reserve'); ?>" class="nav__reserve"><?php echo esc_html(ds_text('reserve')); ?></a>
    </nav>

    <div class="header-tools">
      <div class="lang">
        <button class="lang__btn" type="button" aria-haspopup="true" aria-expanded="false" aria-label="<?php echo esc_attr(ds_text('language')); ?>">
          <?php echo ds_icon('globe'); // phpcs:ignore ?><span><?php echo esc_html(ds_langs()[ds_lang()][1]); ?></span>
        </button>
        <ul class="lang__menu">
          <?php foreach (ds_switcher() as $slug => $l) : ?>
            <li><a href="<?php echo esc_url($l['url']); ?>" hreflang="<?php echo esc_attr(ds_langs()[$slug][3]); ?>" lang="<?php echo esc_attr(ds_langs()[$slug][3]); ?>"<?php echo $l['current'] ? ' aria-current="true"' : ''; ?>><?php echo esc_html($l['name']); ?><span><?php echo esc_html($l['short']); ?></span></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <a class="btn btn--light header-cta" href="<?php echo esc_url(ds_home() . '#reserve'); ?>"><?php echo esc_html(ds_text('reserve')); ?></a>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-label="<?php echo esc_attr(ds_text('menu')); ?>"><?php echo ds_icon('menu'); // phpcs:ignore ?></button>
    </div>
  </div>
</header>
<main id="main">
