<?php
/**
 * Phú Quốc Today theme.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('DS_VER', '1.15.1');

require_once __DIR__ . '/inc/helpers.php';
require_once __DIR__ . '/inc/visuals.php';
require_once __DIR__ . '/inc/seo.php';
require_once __DIR__ . '/inc/stays.php';
require_once __DIR__ . '/inc/flights.php';
require_once __DIR__ . '/inc/sections.php';
require_once __DIR__ . '/inc/extras.php';
require_once __DIR__ . '/inc/promo.php';
require_once __DIR__ . '/inc/placemap.php';
require_once __DIR__ . '/inc/home-hero.php';
if (is_admin()) {
    require_once __DIR__ . '/inc/setup.php';
}

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('responsive-embeds');
});

/** Google Fonts: Latin/Cyrillic/Vietnamese serif + sans, and a CJK serif only on those pages. */
function ds_fonts_url()
{
    $fam = [
        'family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400',
        'family=Inter:wght@400;500;600',
    ];
    $cjk = ['ja' => 'Noto+Serif+JP', 'ko' => 'Noto+Serif+KR', 'zh' => 'Noto+Serif+SC'];
    if (isset($cjk[ds_lang()])) {
        $fam[] = 'family=' . $cjk[ds_lang()] . ':wght@400;500;600';
    }
    return 'https://fonts.googleapis.com/css2?' . implode('&', $fam) . '&display=swap';
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('ds-fonts', ds_fonts_url(), [], null);
    wp_enqueue_style('ds-main', get_template_directory_uri() . '/assets/css/main.css', [], DS_VER);
    wp_enqueue_script('ds-main', get_template_directory_uri() . '/assets/js/main.js', [], DS_VER, true);
    wp_add_inline_script('ds-main', 'window.DSTAY=' . wp_json_encode([
        'endpoint' => rest_url('pqt/v1/lead'),
        'i18n' => ['required' => ds_text('required'), 'failed' => ds_text('failed')],
    ]) . ';', 'before');

    // Not needed on the front end.
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
}, 20);

add_action('wp_head', function () {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<link rel="preconnect" href="https://upload.wikimedia.org">' . "\n";
    echo '<link rel="icon" href="' . esc_url(get_template_directory_uri() . '/assets/img/icon.svg') . '?v=3' . '" type="image/svg+xml">' . "\n";
    echo '<meta name="theme-color" content="#1d3638">' . "\n";
}, 1);

remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');

add_filter('body_class', function ($c) {
    if ((is_front_page() && !in_array(ds_route(), ['stays', 'discover', 'events'], true)) || is_singular('post')) {
        $c[] = 'has-hero';
    }
    if (is_singular('post')) {
        $key = get_post_meta(get_the_ID(), 'ds_key', true);
        if ($key) {
            $c[] = 'ds-' . sanitize_html_class($key);
        }
    }
    return $c;
});

add_filter('excerpt_length', function () {
    return 30;
});

/** Article permalink for a content key in the current language. */
function ds_article_link($key)
{
    $ids = get_posts([
        'post_type' => 'post',
        'meta_key' => 'ds_key',
        'meta_value' => $key,
        'posts_per_page' => 1,
        'fields' => 'ids',
        'lang' => ds_lang(),
        'no_found_rows' => true,
    ]);
    return $ids ? get_permalink($ids[0]) : ds_home();
}

/** Card markup for an article in a grid. */
function ds_card($post, $lead = false)
{
    $cat = ds_primary_cat($post->ID);
    $sizes = $lead ? '(max-width: 960px) 100vw, 66vw' : '(max-width: 620px) 100vw, (max-width: 960px) 50vw, 33vw';
    ?>
    <a class="card<?php echo $lead ? ' card--lead' : ''; ?> reveal" href="<?php echo esc_url(get_permalink($post)); ?>">
      <div class="card__img"><?php echo ds_img(ds_post_image_key($post->ID), get_the_title($post), $sizes); // phpcs:ignore ?></div>
      <?php if ($cat) : ?><span class="kicker"><?php echo esc_html($cat->name); ?></span><?php endif; ?>
      <h3><?php echo esc_html(get_the_title($post)); ?></h3>
      <p><?php echo esc_html(get_the_excerpt($post)); ?></p>
      <div class="card__meta"><?php echo (int) ds_reading_time($post->post_content); ?> <?php echo esc_html(ds_text('min_read')); ?></div>
    </a>
    <?php
}

add_action('after_switch_theme', 'flush_rewrite_rules');
/* Page cache (LiteSpeed Cache): keep public pages 4 hours so "upcoming events" and new posts roll over the same day */
add_action('template_redirect', function () {
    if (!is_user_logged_in()) {
        do_action('litespeed_control_set_ttl', is_front_page() || is_home() || is_archive() || is_page() ? 3600 : 14400);
    }
});

/* After a theme update, empty the page cache once so visitors get the new CSS/JS */
add_action('init', function () {
    if (get_option('ds_cache_ver') !== DS_VER) {
        update_option('ds_cache_ver', DS_VER);
        do_action('litespeed_purge_all');
    }
});
