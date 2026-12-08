<?php
/**
 * One-click setup: Polylang languages, categories and the multilingual article import.
 * Tools → DanangStay setup. Safe to run again: existing items are updated, not duplicated.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', function () {
    add_management_page('DanangStay setup', 'DanangStay setup', 'manage_options', 'ds-setup', 'ds_setup_page');
});

/** Readable URL slugs for languages whose titles do not transliterate well. */
function ds_slugs()
{
    return [
        'etiquette' => 'etiquette-central-vietnam',
        'hoian' => 'hoi-an-lanterns-guide',
        'marble' => 'marble-mountains-lady-buddha',
        'food' => 'what-to-eat-da-nang',
        'coffee' => 'vietnamese-coffee-guide',
        'places' => 'best-places-da-nang',
        'practical' => 'da-nang-travel-tips-visa-money',
        'itinerary' => 'da-nang-hoi-an-5-day-itinerary',
        'wheretostay' => 'where-to-stay-in-da-nang',
        'banahills' => 'ba-na-hills-golden-bridge-guide',
        'sontra' => 'son-tra-peninsula-guide',
        'beaches' => 'best-beaches-da-nang',
        'hue' => 'hue-day-trip-hai-van-pass',
        'weather' => 'da-nang-weather-by-month',
        'costs' => 'da-nang-travel-costs',
        'festivals' => 'da-nang-hoi-an-festivals',
        'family' => 'da-nang-with-kids',
        'nightlife' => 'da-nang-nightlife-night-markets',
    ];
}

function ds_post_slug($key, $lang, $title)
{
    $base = ds_slugs()[$key] ?? $key;
    if ($lang === 'en') {
        return $base;
    }
    if (in_array($lang, ['vi', 'fr', 'de'], true)) {
        $s = sanitize_title(remove_accents($title));
        if ($s && preg_match('/^[a-z0-9-]+$/', $s)) {
            return mb_substr($s, 0, 80) . '-' . $lang;
        }
    }
    return $base . '-' . $lang;
}

function ds_setup_page()
{
    $log = [];
    if (isset($_POST['ds_run']) && check_admin_referer('ds_setup')) {
        $log = ds_run_setup();
    }
    $has_pll = function_exists('PLL') && function_exists('pll_set_post_language');
    ?>
    <div class="wrap">
      <h1>DanangStay setup</h1>
      <p>Creates the 8 languages (EN, JA, KO, ZH, RU, VI, FR, DE) in Polylang, the four travel categories and imports every guide in every language from the theme's <code>content/</code> folder. Running it again updates the articles instead of duplicating them.</p>
      <?php if (!$has_pll) : ?>
        <div class="notice notice-error"><p>Please install and activate the <strong>Polylang</strong> plugin first.</p></div>
      <?php else : ?>
        <form method="post"><?php wp_nonce_field('ds_setup'); ?><p><button class="button button-primary button-hero" name="ds_run" value="1">Run setup &amp; import content</button></p></form>
      <?php endif; ?>
      <?php if ($log) : ?>
        <h2>Result</h2>
        <pre style="background:#fff;padding:16px;max-height:520px;overflow:auto;border:1px solid #ccd0d4"><?php echo esc_html(implode("\n", $log)); ?></pre>
      <?php endif; ?>
    </div>
    <?php
}

function ds_run_setup()
{
    @set_time_limit(300); // phpcs:ignore
    $log = [];
    $langs = ds_langs();
    $model = PLL()->model;

    // 1. Pretty permalinks.
    if (get_option('permalink_structure') !== '/%postname%/') {
        update_option('permalink_structure', '/%postname%/');
        $log[] = 'Permalinks set to /%postname%/';
    }

    // 2. Languages.
    $flags = ['en' => 'gb', 'ja' => 'jp', 'ko' => 'kr', 'zh' => 'cn', 'ru' => 'ru', 'vi' => 'vn', 'fr' => 'fr', 'de' => 'de'];
    $order = 0;
    foreach ($langs as $slug => $l) {
        $order++;
        if ($model->get_language($slug)) {
            continue;
        }
        $r = $model->add_language([
            'name' => $l[0],
            'slug' => $slug,
            'locale' => $l[2],
            'rtl' => 0,
            'term_group' => $order,
            'flag' => $flags[$slug],
        ]);
        $log[] = is_wp_error($r) ? 'Language ' . $slug . ' failed: ' . $r->get_error_message() : 'Language added: ' . $l[0];
    }
    if (method_exists($model, 'clean_languages_cache')) {
        $model->clean_languages_cache();
    }

    $opts = get_option('polylang', []);
    $opts = array_merge(is_array($opts) ? $opts : [], [
        'default_lang' => 'en',
        'force_lang' => 1,      // language from the directory: /ja/…
        'rewrite' => 1,         // no /language/ prefix
        'hide_default' => 1,    // English at the root
        'browser' => 1,         // send first-time visitors to their browser language
        'redirect_lang' => 0,
        'media_support' => 0,
    ]);
    update_option('polylang', $opts);
    $log[] = 'Polylang: English default at /, other languages at /ja/, /ko/, … ; browser detection on.';

    // Assign any untranslated existing posts/terms to English so nothing is orphaned.
    if (method_exists($model, 'set_language_in_mass')) {
        $model->set_language_in_mass('en');
    }

    // 3. Retire the WordPress sample content.
    foreach ([get_page_by_path('hello-world', OBJECT, 'post'), get_page_by_path('sample-page', OBJECT, 'page')] as $p) {
        if ($p && $p->post_status !== 'trash') {
            wp_trash_post($p->ID);
            $log[] = 'Moved sample content to trash: ' . $p->post_title;
        }
    }

    // 4. Categories in every language, linked as translations.
    $map = get_option('ds_cat_map', []);
    foreach (['culture', 'food', 'places', 'plan'] as $key) {
        $group = [];
        foreach ($langs as $slug => $l) {
            $c = ds_content($slug)['cats'][$key];
            $term_slug = $key . ($slug === 'en' ? '' : '-' . $slug);
            $existing = get_term_by('slug', $term_slug, 'category');
            if ($existing) {
                wp_update_term($existing->term_id, 'category', ['name' => $c['name'], 'description' => $c['desc']]);
                $tid = $existing->term_id;
            } else {
                $r = wp_insert_term($c['name'], 'category', ['slug' => $term_slug, 'description' => $c['desc']]);
                if (is_wp_error($r)) {
                    $log[] = 'Category ' . $term_slug . ' failed: ' . $r->get_error_message();
                    continue;
                }
                $tid = $r['term_id'];
            }
            pll_set_term_language($tid, $slug);
            update_term_meta($tid, 'ds_key', $key);
            $group[$slug] = $tid;
        }
        pll_save_term_translations($group);
        $map[$key] = $group;
    }
    update_option('ds_cat_map', $map);
    $log[] = 'Categories ready: culture, food, places, plan × ' . count($langs) . ' languages';

    // 5. Articles.
    $meta = json_decode((string) file_get_contents(get_template_directory() . '/content/meta.json'), true);
    $created = 0;
    $updated = 0;
    $now = time();
    foreach ($meta as $key => $m) {
        $group = [];
        foreach ($langs as $slug => $l) {
            $a = ds_content($slug)['articles'][$key] ?? null;
            if (!$a || empty($a['title']) || empty($a['content'])) {
                $log[] = "Skipped {$key} [{$slug}]: no translation yet";
                continue;
            }
            $found = get_posts(['post_type' => 'post', 'post_status' => 'any', 'meta_key' => 'ds_key', 'meta_value' => $key, 'lang' => $slug, 'posts_per_page' => 1, 'fields' => 'ids']);
            $data = [
                'post_type' => 'post',
                'post_status' => 'publish',
                'post_title' => wp_strip_all_tags($a['title']),
                'post_excerpt' => wp_strip_all_tags($a['excerpt'] ?? ''),
                'post_content' => ds_fill_images($a['content']),
                'post_category' => isset($map[$m['cat']][$slug]) ? [(int) $map[$m['cat']][$slug]] : [],
            ];
            if ($found) {
                $data['ID'] = $found[0];
                $id = wp_update_post(wp_slash($data), true);
                $updated++;
            } else {
                $data['post_name'] = ds_post_slug($key, $slug, $a['title']);
                $data['post_date'] = gmdate('Y-m-d H:i:s', $now - (int) $m['order'] * DAY_IN_SECONDS + 7 * HOUR_IN_SECONDS);
                $id = wp_insert_post(wp_slash($data), true);
                $created++;
            }
            if (is_wp_error($id)) {
                $log[] = "Failed {$key} [{$slug}]: " . $id->get_error_message();
                continue;
            }
            pll_set_post_language($id, $slug);
            update_post_meta($id, 'ds_key', $key);
            update_post_meta($id, 'ds_image', $m['image']);
            update_post_meta($id, 'ds_summary', $a['summary'] ?? []);
            update_post_meta($id, 'ds_facts', $a['facts'] ?? []);
            update_post_meta($id, 'ds_faq', $a['faq'] ?? []);
            $group[$slug] = $id;
        }
        if ($group) {
            pll_save_post_translations($group);
        }
    }
    $log[] = "Articles: {$created} created, {$updated} updated";

    // 6. Site basics.
    update_option('blogname', 'DanangStay');
    update_option('blogdescription', ds_content('en')['ui']['site_tagline']);
    update_option('show_on_front', 'posts');
    update_option('posts_per_page', 12);
    $o = get_option('dsl_settings', []);
    if (is_array($o)) {
        $o['mode'] = 'none';
        update_option('dsl_settings', $o);
    }

    flush_rewrite_rules();
    $log[] = 'Done. Visit the site: ' . home_url('/');
    return $log;
}
