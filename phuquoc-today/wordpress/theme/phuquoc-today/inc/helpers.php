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
        'vi' => ['Tiếng Việt', 'VI', 'vi', 'vi'],
        'ko' => ['한국어', 'KO', 'ko_KR', 'ko'],
        'zh' => ['中文', 'ZH', 'zh_CN', 'zh-Hans'],
        'ru' => ['Русский', 'RU', 'ru_RU', 'ru'],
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
/* Images — Wikimedia Commons, free licences (CC0 / CC BY / CC BY-SA)  */
/* ------------------------------------------------------------------ */

function ds_images()
{
    return [
        // key => [Commons file name, original width, author, licence]
        'beach'      => ['Phu Quoc - PhuQuoc10277.jpg', 5007, 'lumoplank', 'CC0'],
        'hero'       => ['Kem Beach aerial view Phu Quoc Island Vietnam.jpg', 8056, 'Vivu Vietnam', 'CC BY-SA 4.0'],
        'sunset'     => ['1 Phu Quoc sunset.jpg', 4080, 'Elmschrat', 'CC0'],
        'saobeach'   => ['Star Beach (Bãi Sao).jpg', 5472, 'Vnecofriendly', 'CC BY-SA 4.0'],
        'kembeach'   => ['Kem Beach aerial view Phu Quoc Island Vietnam.jpg', 8056, 'Vivu Vietnam', 'CC BY-SA 4.0'],
        'dinhcau'    => ['Dinh Cậu Phú Quốc.jpg', 3264, 'Hoangvantoanajc', 'CC BY-SA 3.0'],
        'nightmarket' => ['Chợ Đêm Phú quốc, Duong Dong Vietnam - panoramio.jpg', 2210, 'trungydang', 'CC BY 3.0'],
        'seafood'    => ['Live seafood for sale in Phu Quoc night market Vietnam.jpg', 4096, 'FrogsLegs71', 'CC BY-SA 3.0'],
        'fishsauce'  => ['Vats at a Fish Sauce Factory on Phu Quoc Island in Vietnam 01.jpg', 1400, 'Frank Fox', 'CC BY-SA 4.0'],
        'pepper'     => ['Pepper farm in vietnam.JPG', 1504, 'Tonbi ko', 'CC BY-SA 4.0'],
        'boats'      => ['Fisherman ville at An Thoi Phu Quoc VietNam.JPG', 960, 'Tonbi ko', 'CC BY-SA 4.0'],
        'grandworld' => ['2023-07-30 Grand World Phú Quốc DSCF2045.jpg', 3120, '松岡明芳', 'CC BY-SA 4.0'],
        'river'      => ['Rạch Dương Dóng.jpg', 4624, 'Vano111ru', 'CC BY-SA 4.0'],
        'islands'    => ['An Thới Phú Quốc.JPG', 10240, 'EA', 'CC BY-SA 4.0'],
        'prison'     => ['Phu Quoc Prison.jpg', 1400, 'Frank Fox', 'CC BY-SA 4.0'],
        'venice'     => ['Phu Quoc - PhuQuoc10282.jpg', 5066, 'lumoplank', 'CC0'],
        'coast'      => ['1 Phu Quoc beach Saigon Phu Quoc Resort and Spa.jpg', 4080, 'Elmschrat', 'CC0'],
    ];
}

/** Older template keys mapped onto the Phú Quốc photo set. */
function ds_image_alias($key)
{
    $alias = [
        'dragon_dawn' => 'sunset', 'dragon_day' => 'dinhcau', 'mykhe' => 'kembeach', 'sontra' => 'islands',
        'sontra_bay' => 'islands', 'golden_clouds' => 'grandworld', 'golden_aerial' => 'venice', 'lanterns' => 'nightmarket',
        'lantern_shop' => 'nightmarket', 'hoian_night' => 'nightmarket', 'hoian_river' => 'river', 'basket' => 'boats',
        'temple' => 'dinhcau', 'lady_buddha' => 'dinhcau', 'buddha_sea' => 'dinhcau', 'miquang' => 'seafood',
        'banhmi' => 'seafood', 'streetfood' => 'nightmarket', 'food_spread' => 'seafood', 'coffee' => 'pepper',
        'drink_stall' => 'nightmarket', 'market' => 'nightmarket', 'market_hat' => 'nightmarket', 'fireworks' => 'sunset',
        'cablecar' => 'islands',
    ];
    return $alias[$key] ?? $key;
}

/**
 * URL for a named image at about $w pixels wide. Uses the standard Commons thumbnail
 * widths; falls back to the original file when it is narrower than the request.
 */
function ds_img_url($key, $w = 1600)
{
    return ds_img_local(ds_img_remote($key, $w), $w);
}

/** Serve a locally mirrored copy (wp-content/uploads/pq-img) when one exists. */
function ds_img_local($url, $w = 0)
{
    static $up = null;
    if ($up === null) {
        $up = wp_upload_dir(null, false);
    }
    $ext = preg_match('/\.png$/i', $url) ? 'png' : 'jpg';
    if ($w > 0 && $w < 1600) {
        // Smaller pre-compressed copy made by the plugin's compress-images step.
        $step = $w <= 500 ? 500 : ($w <= 960 ? 960 : 1280);
        $v = 'pq-img/' . md5($url) . '-w' . $step . '.jpg';
        if (file_exists(trailingslashit($up['basedir']) . $v)) {
            return trailingslashit($up['baseurl']) . $v . '?v=3';
        }
    }
    $file = 'pq-img/' . md5($url) . '.' . $ext;
    if (file_exists(trailingslashit($up['basedir']) . $file)) {
        return trailingslashit($up['baseurl']) . $file . '?v=3';
    }
    // No local copy yet: queue it so the plugin's hourly job mirrors it (Wikimedia rate-limits hotlinks).
    if (strpos($url, 'https://upload.wikimedia.org/') === 0) {
        $GLOBALS['ds_img_missing'][$url] = 1;
        if (empty($GLOBALS['ds_img_missing_hooked'])) {
            $GLOBALS['ds_img_missing_hooked'] = 1;
            add_action('shutdown', function () {
                $q = (array) get_option('pqt_mirror_queue', []);
                $n = count($q);
                foreach (array_keys((array) $GLOBALS['ds_img_missing']) as $u) $q[$u] = 1;
                if (count($q) !== $n) update_option('pqt_mirror_queue', array_slice($q, -300, null, true), false);
            });
        }
    }
    return $url;
}

function ds_img_remote($key, $w = 1600)
{
    if (is_string($key) && strpos($key, 'https://upload.wikimedia.org/') === 0) {
        $step = $w <= 500 ? 500 : ($w <= 960 ? 960 : 1280);
        return preg_replace('#/\d+px-#', '/' . $step . 'px-', $key);
    }
    $map = ds_images();
    $key = ds_image_alias($key);
    $img = $map[$key] ?? $map['hero'];
    $name = str_replace(' ', '_', $img[0]);
    $h = md5($name);
    $enc = rawurlencode($name);
    $base = 'https://upload.wikimedia.org/wikipedia/commons/';
    $step = 1920;
    foreach ([500, 960, 1280, 1920] as $s) {
        if ($s >= $w) {
            $step = $s;
            break;
        }
    }
    if ($step >= $img[1]) {
        return $base . $h[0] . '/' . substr($h, 0, 2) . '/' . $enc;
    }
    return $base . 'thumb/' . $h[0] . '/' . substr($h, 0, 2) . '/' . $enc . '/' . $step . 'px-' . $enc;
}

/** Photo credits for the footer: "Author (licence)" for each distinct photo. */
function ds_image_credits()
{
    $out = [];
    foreach (ds_images() as $img) {
        $out[$img[0]] = $img[2] . ' — ' . preg_replace('/\.(jpe?g|png)$/i', '', $img[0]) . ' (' . $img[3] . ', Wikimedia Commons)';
    }
    return array_values($out);
}

/** Responsive <img> for a named image. */
function ds_img($key, $alt = '', $sizes = '100vw', $attrs = [])
{
    $srcset = [];
    // Only full-width hero images (fetchpriority=high) get the big files; cards and thumbnails stop at 960px.
    $steps = (!empty($attrs['fetchpriority']) && $sizes === '100vw') ? [500, 960, 1280, 1920] : [500, 960];
    foreach ($steps as $w) {
        $srcset[] = esc_url(ds_img_url($key, $w)) . ' ' . $w . 'w';
    }
    $a = array_merge(['loading' => 'lazy', 'decoding' => 'async'], $attrs);
    $extra = '';
    foreach ($a as $k => $v) {
        $extra .= ' ' . $k . '="' . esc_attr($v) . '"';
    }
    return '<img src="' . esc_url(ds_img_url($key, end($steps) >= 1280 ? 1600 : 960)) . '" srcset="' . implode(', ', $srcset) . '" sizes="' . esc_attr($sizes) . '" alt="' . esc_attr($alt) . '"' . $extra . '>';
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
        // Polylang links an empty translated category to the language home; link the category itself.
        if (!$route && is_category() && function_exists('pll_get_term')) {
            $tid = pll_get_term(get_queried_object_id(), $slug);
            $link = $tid ? get_term_link((int) $tid, 'category') : '';
            if ($link && !is_wp_error($link)) {
                $r = ['url' => $link];
            }
        }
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

/** Contact options from the "Phú Quốc Today – Tùy chỉnh" plugin settings (option pqt_settings). */
function ds_contact()
{
    $o = function_exists('pqt_opts') ? pqt_opts() : (array) get_option('pqt_settings', []);
    $o = array_filter($o, 'strlen');
    $o += ['phone' => '0904567009', 'zalo' => '0904567009', 'whatsapp' => '84904567009'];
    return [
        'phone' => $o['phone'] ?? '',
        'zalo' => $o['zalo'] ?? '',
        'whatsapp' => $o['whatsapp'] ?? '',
        'kakao' => $o['kakao'] ?? '',
        'email' => $o['email'] ?? '',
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
