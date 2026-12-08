<?php
/**
 * Language, strings, images and link helpers.
 */

if (!defined('ABSPATH')) {
    exit;
}

/** Supported languages, in menu order. slug => [native name, short, locale, hreflang]. */
function ds_langs()
{
    return [
        'en' => ['English', 'EN', 'en_US', 'en'],
        'ja' => ['日本語', 'JA', 'ja', 'ja'],
        'ko' => ['한국어', 'KO', 'ko_KR', 'ko'],
        'zh' => ['中文', 'ZH', 'zh_CN', 'zh-Hans'],
        'ru' => ['Русский', 'RU', 'ru_RU', 'ru'],
        'vi' => ['Tiếng Việt', 'VI', 'vi', 'vi'],
        'fr' => ['Français', 'FR', 'fr_FR', 'fr'],
        'de' => ['Deutsch', 'DE', 'de_DE', 'de'],
    ];
}

function ds_lang()
{
    $l = function_exists('pll_current_language') ? pll_current_language('slug') : '';
    return isset(ds_langs()[$l]) ? $l : 'en';
}

/** Merged content for a language: {lang}.json plus optional {lang}-*.json packs, falling back to English. */
function ds_content($lang = null)
{
    static $cache = [];
    $lang = $lang ?: ds_lang();
    if (isset($cache[$lang])) {
        return $cache[$lang];
    }
    $load = function ($l) {
        $dir = get_template_directory() . '/content/';
        $data = ['ui' => [], 'cats' => [], 'articles' => []];
        $files = array_merge([$dir . $l . '.json'], glob($dir . $l . '-*.json') ?: []);
        foreach ($files as $f) {
            if (!is_readable($f)) {
                continue;
            }
            $j = json_decode((string) file_get_contents($f), true);
            if (!is_array($j)) {
                continue;
            }
            foreach (['ui', 'cats'] as $k) {
                $data[$k] = array_merge($data[$k], $j[$k] ?? []);
            }
            foreach ($j['articles'] ?? [] as $key => $a) {
                $data['articles'][$key] = array_merge($data['articles'][$key] ?? [], $a);
            }
        }
        return $data;
    };
    $c = $load($lang);
    if ($lang !== 'en') {
        $en = ds_content('en');
        $c['ui'] = array_merge($en['ui'], $c['ui']);
        $c['cats'] = array_merge($en['cats'], $c['cats']);
    }
    return $cache[$lang] = $c;
}

/** UI string (may contain <em>). */
function ds_t($key)
{
    $ui = ds_content()['ui'];
    return isset($ui[$key]) ? $ui[$key] : $key;
}

/** Echo a UI string allowing only inline emphasis. */
function ds_e($key)
{
    echo wp_kses(ds_t($key), ['em' => [], 'br' => [], 'strong' => []]);
}

function ds_text($key)
{
    return wp_strip_all_tags(ds_t($key));
}

/* ------------------------------------------------------------------ */
/* Images (Unsplash License — free for commercial use)                 */
/* ------------------------------------------------------------------ */

function ds_images()
{
    return [
        'hero'          => '1778174739838-8f154a589ed4', // fisherman at sunrise, My Khe
        'dragon_dawn'   => '1781963577464-aae78aa7be67', // Dragon Bridge & Han River at dawn
        'dragon_day'    => '1558002890-c0b30998d1e6',
        'mykhe'         => '1674296067534-0f9769040781', // My Khe beach aerial
        'sontra'        => '1555979864-7a8f9b4fddf8',    // Son Tra coast aerial
        'sontra_bay'    => '1725500221821-c4c770db5290', // Da Nang bay from Son Tra
        'golden_clouds' => '1741138327956-dfa75763b50d', // Golden Bridge above clouds
        'golden_aerial' => '1603852452378-a4e8d84324a2',
        'lanterns'      => '1563354860-799d15199ac3',
        'lantern_shop'  => '1755709986407-f72e45084ff2',
        'hoian_night'   => '1652731011413-93d4c5aa5c7c',
        'hoian_river'   => '1761150285751-c593ab20159c',
        'basket'        => '1722987170598-556327f43fc7', // Cam Thanh basket boats
        'temple'        => '1786739667485-94840acce0ee',
        'lady_buddha'   => '1764611809199-5a11234dc7fc',
        'buddha_sea'    => '1784686777881-a7065ea574de',
        'miquang'       => '1790955333423-96ea0abb9b89',
        'banhmi'        => '1600454309261-3dc9b7597637',
        'streetfood'    => '1763703396043-cc821fcc4bc2',
        'food_spread'   => '1641440615059-42c8ed3af8c8',
        'coffee'        => '1767840272154-4eb32b348cdd',
        'drink_stall'   => '1771945510049-edd4807608f0',
        'market'        => '1746362723270-ae6fba4c1436',
        'market_hat'    => '1488743196279-d2b91fd9e633',
        'fireworks'     => '1780631392137-f3abcbeb16e2',
    ];
}

function ds_img_url($key, $w = 1600)
{
    $map = ds_images();
    $id = isset($map[$key]) ? $map[$key] : $map['hero'];
    return 'https://images.unsplash.com/photo-' . $id . '?auto=format&fit=crop&w=' . (int) $w . '&q=72';
}

/** Responsive <img> for a named image. */
function ds_img($key, $alt = '', $sizes = '100vw', $attrs = [])
{
    $srcset = [];
    foreach ([640, 1024, 1600, 2200] as $w) {
        $srcset[] = esc_url(ds_img_url($key, $w)) . ' ' . $w . 'w';
    }
    $a = array_merge(['loading' => 'lazy', 'decoding' => 'async'], $attrs);
    $extra = '';
    foreach ($a as $k => $v) {
        $extra .= ' ' . $k . '="' . esc_attr($v) . '"';
    }
    return '<img src="' . esc_url(ds_img_url($key, 1600)) . '" srcset="' . implode(', ', $srcset) . '" sizes="' . esc_attr($sizes) . '" alt="' . esc_attr($alt) . '"' . $extra . '>';
}

/** Replace {{img:key}} placeholders in imported content. */
function ds_fill_images($html)
{
    return preg_replace_callback('/\{\{img:(\w+)\}\}/', function ($m) {
        return ds_img_url($m[1], 1600);
    }, $html);
}

function ds_post_image_key($post_id = null)
{
    return get_post_meta($post_id ?: get_the_ID(), 'ds_image', true) ?: 'hero';
}

/* ------------------------------------------------------------------ */
/* Links                                                               */
/* ------------------------------------------------------------------ */

function ds_home()
{
    return function_exists('pll_home_url') ? pll_home_url() : home_url('/');
}

/** Category link for a theme key (culture, food, places, plan) in the current language. */
function ds_cat_link($key)
{
    $t = ds_cat_term($key);
    if ($t) {
        $l = get_term_link($t);
        if (!is_wp_error($l)) {
            return $l;
        }
    }
    return ds_home();
}

function ds_cat_term($key, $lang = null)
{
    $map = get_option('ds_cat_map', []);
    $lang = $lang ?: ds_lang();
    $id = $map[$key][$lang] ?? ($map[$key]['en'] ?? 0);
    return $id ? get_term((int) $id, 'category') : null;
}

/** Key (culture/food/places/plan) of a category term. */
function ds_term_key($term_id)
{
    return get_term_meta($term_id, 'ds_key', true);
}

function ds_primary_cat($post_id = null)
{
    $cats = get_the_category($post_id ?: get_the_ID());
    return $cats ? $cats[0] : null;
}

/** Language switcher entries: slug => [name, short, url, current]. */
function ds_switcher()
{
    $out = [];
    $raw = function_exists('pll_the_languages') ? pll_the_languages(['raw' => 1, 'hide_if_empty' => 0]) : [];
    $route = ds_route();
    foreach (ds_langs() as $slug => $l) {
        $r = $raw[$slug] ?? null;
        $out[$slug] = [
            'name' => $l[0],
            'short' => $l[1],
            'url' => $route ? home_url('/' . ($slug === 'en' ? '' : $slug . '/') . $route . '/') : ($r ? $r['url'] : home_url('/' . ($slug === 'en' ? '' : $slug . '/'))),
            'current' => $slug === ds_lang(),
        ];
    }
    return $out;
}

function ds_reading_time($content)
{
    $text = wp_strip_all_tags($content);
    if (in_array(ds_lang(), ['ja', 'zh', 'ko'], true)) {
        $n = mb_strlen(preg_replace('/\s+/u', '', $text)) / (ds_lang() === 'ko' ? 700 : 500);
    } else {
        $n = str_word_count($text) / 220;
    }
    return max(2, (int) round($n));
}

function ds_icon($name)
{
    $p = [
        'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'globe'   => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
        'menu'    => '<path d="M4 7h16M4 12h16M4 17h10"/>',
        'check'   => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
        'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'sun'     => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        'wallet'  => '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M16 14h2"/>',
        'pin'     => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
        'car'     => '<path d="M5 16V11l2-5h10l2 5v5M5 16h14M5 16v2M19 16v2"/><circle cx="8" cy="13.5" r="1"/><circle cx="16" cy="13.5" r="1"/>',
        'users'   => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.5a3.5 3.5 0 0 1 0 7M21.5 20a6.5 6.5 0 0 0-4-6"/>',
        'shirt'   => '<path d="M8 3 3 6l2 4 2-1v12h10V9l2 1 2-4-5-3a4 4 0 0 1-8 0Z"/>',
        'info'    => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>',
        'chat'    => '<path d="M4 5h16v11H9l-5 4Z"/>',
    ];
    $d = $p[$name] ?? $p['info'];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}

/** Contact options from the DanangStay lead plugin settings. */
function ds_contact()
{
    $o = function_exists('dsl_opts') ? dsl_opts() : [];
    return [
        'phone' => $o['phone'] ?? '',
        'zalo' => $o['zalo'] ?? '',
        'whatsapp' => $o['whatsapp'] ?? '',
        'kakao' => $o['kakao'] ?? '',
        'email' => $o['email'] ?? get_option('admin_email'),
        'facebook' => $o['facebook'] ?? '',
        'address' => $o['address'] ?? '',
    ];
}

function ds_date_format()
{
    $f = ['ja' => 'Y年n月j日', 'ko' => 'Y년 n월 j일', 'zh' => 'Y年n月j日', 'vi' => 'j/n/Y', 'de' => 'j. F Y'];
    return $f[ds_lang()] ?? 'j F Y';
}

/** Theme routes that live outside WordPress posts: /stays/, /flights/, /events/, /discover/ (+ /{lang}/…). */
function ds_routes()
{
    return ['stays' => 'ds_stays', 'flights' => 'ds_flights', 'events' => 'ds_events', 'discover' => 'ds_discover'];
}

function ds_route()
{
    foreach (ds_routes() as $slug => $var) {
        if (get_query_var($var)) {
            return $slug;
        }
    }
    return '';
}

function ds_route_url($slug, $lang = null)
{
    $lang = $lang ?: ds_lang();
    return home_url('/' . ($lang === 'en' ? '' : $lang . '/') . $slug . '/');
}
