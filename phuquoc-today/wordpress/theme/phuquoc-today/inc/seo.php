<?php
/**
 * SEO & AI discoverability: titles, meta, Open Graph, JSON-LD, robots.txt, llms.txt.
 */

if (!defined('ABSPATH')) {
    exit;
}

function ds_meta_description()
{
    if (is_singular()) {
        $d = get_the_excerpt();
    } elseif (is_category()) {
        $d = term_description();
    } elseif (get_query_var('ds_stays')) {
        $d = ds_stay_t('intro');
    } elseif (get_query_var('ds_flights')) {
        $d = ds_flight_t('intro');
    } elseif (get_query_var('ds_events')) {
        $d = ds_sec_t('ev_intro');
    } elseif (get_query_var('ds_discover')) {
        $d = ds_sec_t('dc_intro');
    } else {
        $d = ds_text('seo_home_desc') !== 'seo_home_desc' ? ds_text('seo_home_desc') : ds_text('hero_sub');
    }
    $d = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags((string) $d)));
    return mb_strlen($d) > 160 ? mb_substr($d, 0, 157) . '…' : $d;
}

function ds_meta_image()
{
    return ds_img_url(is_singular('post') ? ds_post_image_key() : 'hero', 1280);
}

add_filter('pre_get_document_title', function ($title) {
    if (is_front_page() || is_home()) {
        $t = ds_text('seo_home_title');
        return $t !== 'seo_home_title' ? $t : 'Phú Quốc Today — ' . ds_text('site_tagline');
    }
    return $title;
});

add_filter('document_title_separator', function () {
    return '—';
});

add_action('wp_head', function () {
    $desc = ds_meta_description();
    $route = ds_route() ? ds_route_url(ds_route()) : '';
    $url = $route ?: (is_singular() ? get_permalink() : (is_category() ? get_term_link(get_queried_object()) : ds_home()));
    $title = wp_get_document_title();
    $locale = ds_langs()[ds_lang()][2];
    echo "\n";
    if ($desc) {
        echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    }
    echo '<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">' . "\n";
    echo '<meta property="og:site_name" content="Phú Quốc Today">' . "\n";
    echo '<meta property="og:type" content="' . (is_singular('post') ? 'article' : 'website') . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    if (!is_wp_error($url)) {
        echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    }
    $ogi = ds_meta_image();
    echo '<meta property="og:image" content="' . esc_url($ogi) . '">' . "\n";
    echo '<meta property="og:image:secure_url" content="' . esc_url($ogi) . '">' . "\n";
    echo '<meta property="og:image:type" content="image/jpeg">' . "\n";
    $up = wp_upload_dir(null, false);
    $ogp = strpos($ogi, $up['baseurl']) === 0 ? $up['basedir'] . substr(strtok($ogi, '?'), strlen($up['baseurl'])) : '';
    if ($ogp && file_exists($ogp) && ($dim = @getimagesize($ogp))) {
        echo '<meta property="og:image:width" content="' . (int) $dim[0] . '">' . "\n";
        echo '<meta property="og:image:height" content="' . (int) $dim[1] . '">' . "\n";
    }
    echo '<meta property="og:image:alt" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($ogi) . '">' . "\n";
    echo '<meta property="og:locale" content="' . esc_attr($locale) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    if ($route) {
        echo '<link rel="canonical" href="' . esc_url($route) . '">' . "\n";
        foreach (ds_langs() as $slug => $l) {
            $alt = ds_route_url(ds_route(), $slug);
            echo '<link rel="alternate" hreflang="' . esc_attr($l[3]) . '" href="' . esc_url($alt) . '">' . "\n";
        }
    } elseif (is_front_page() && !is_paged()) {
        echo '<link rel="canonical" href="' . esc_url(ds_home()) . '">' . "\n";
    }
    if (is_singular('post')) {
        echo '<meta property="article:published_time" content="' . esc_attr(get_the_date('c')) . '">' . "\n";
        echo '<meta property="article:modified_time" content="' . esc_attr(get_the_modified_date('c')) . '">' . "\n";
    }
    ds_print_jsonld();
}, 2);

function ds_org_id()
{
    return home_url('/#organization');
}

function ds_print_jsonld()
{
    $c = ds_contact();
    $lang = ds_langs()[ds_lang()][3];
    $graph = [];

    $org = [
        '@type' => ['TravelAgency', 'LocalBusiness'],
        '@id' => ds_org_id(),
        'name' => 'Phú Quốc Today',
        'url' => home_url('/'),
        'logo' => get_template_directory_uri() . '/assets/img/logo.png',
        'image' => ds_img_url('hero', 1200),
        'description' => ds_text('footer_about'),
        'email' => $c['email'],
        'areaServed' => [
            ['@type' => 'Place', 'name' => 'Phú Quốc, Vietnam'],
        ],
        'availableLanguage' => ['English', 'Vietnamese', 'Korean'],
        'priceRange' => '$$',
    ];
    if ($c['phone']) {
        $org['telephone'] = $c['phone'];
    }
    if ($c['address']) {
        $org['address'] = [
            '@type' => 'PostalAddress',
            'streetAddress' => $c['address'],
            'addressLocality' => 'Phú Quốc',
            'addressCountry' => 'VN',
        ];
    }
    $same = array_values(array_filter([$c['facebook']]));
    if ($same) {
        $org['sameAs'] = $same;
    }
    $graph[] = $org;

    $graph[] = [
        '@type' => 'WebSite',
        '@id' => home_url('/#website'),
        'url' => home_url('/'),
        'name' => 'Phú Quốc Today',
        'inLanguage' => $lang,
        'publisher' => ['@id' => ds_org_id()],
    ];

    $crumbs = [['name' => 'Phú Quốc Today', 'item' => ds_home()]];

    if (is_singular('post')) {
        $cat = ds_primary_cat();
        if ($cat) {
            $crumbs[] = ['name' => $cat->name, 'item' => get_term_link($cat)];
        }
        $crumbs[] = ['name' => get_the_title(), 'item' => get_permalink()];
        $graph[] = [
            '@type' => 'Article',
            '@id' => get_permalink() . '#article',
            'headline' => get_the_title(),
            'description' => ds_meta_description(),
            'image' => [ds_img_url(ds_post_image_key(), 1600)],
            'datePublished' => get_the_date('c'),
            'dateModified' => get_the_modified_date('c'),
            'inLanguage' => $lang,
            'mainEntityOfPage' => get_permalink(),
            'author' => ['@type' => 'Organization', 'name' => 'Phú Quốc Today Editors', 'url' => home_url('/')],
            'publisher' => ['@id' => ds_org_id()],
            'about' => [
                ['@type' => 'TouristDestination', 'name' => 'Phú Quốc, Vietnam'],
            ],
        ];
        $faq = get_post_meta(get_the_ID(), 'ds_faq', true);
        if (is_array($faq) && $faq) {
            $graph[] = [
                '@type' => 'FAQPage',
                'inLanguage' => $lang,
                'mainEntity' => array_map(function ($f) {
                    return [
                        '@type' => 'Question',
                        'name' => wp_strip_all_tags($f['q']),
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => wp_strip_all_tags($f['a'])],
                    ];
                }, $faq),
            ];
        }
    } elseif (is_category()) {
        $t = get_queried_object();
        $crumbs[] = ['name' => $t->name, 'item' => get_term_link($t)];
        global $wp_query;
        $items = [];
        foreach ($wp_query->posts as $i => $p) {
            $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'url' => get_permalink($p)];
        }
        $graph[] = ['@type' => 'CollectionPage', 'name' => $t->name, 'inLanguage' => $lang, 'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $items]];
    } elseif (is_front_page() && !ds_route()) {
        $graph[] = [
            '@type' => 'TouristDestination',
            'name' => 'Phú Quốc',
            'alternateName' => ['Phu Quoc', 'Phu Quoc Island', 'Đảo Phú Quốc'],
            'description' => ds_text('intro_body'),
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 10.2899, 'longitude' => 103.9840],
            'containedInPlace' => ['@type' => 'Country', 'name' => 'Vietnam'],
            'touristType' => ['Beach', 'Family', 'Couples'],
            'image' => ds_img_url('sunset', 1600),
        ];
    }

    if (count($crumbs) > 1) {
        $graph[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(function ($c, $i) {
                return ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['name'], 'item' => is_wp_error($c['item']) ? '' : $c['item']];
            }, $crumbs, array_keys($crumbs)),
        ];
    }

    echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}

/* robots.txt — welcome search engines and AI assistants. */
add_filter('robots_txt', function ($out, $public) {
    if (!$public) {
        return $out;
    }
    $bots = ['Googlebot', 'Bingbot', 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'PerplexityBot', 'ClaudeBot', 'Claude-SearchBot', 'Google-Extended', 'Applebot', 'Applebot-Extended', 'Yandex', 'NaverBot', 'Yeti', 'Baiduspider', 'Bytespider'];
    $s = "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nDisallow: /?s=\n\n";
    foreach ($bots as $b) {
        $s .= "User-agent: {$b}\nAllow: /\n\n";
    }
    $s .= 'Sitemap: ' . home_url('/wp-sitemap.xml') . "\n";
    return $s;
}, 20, 2);

/* /llms.txt — a plain-text map of the site for LLMs. */
add_action('init', function () {
    add_rewrite_rule('^llms\.txt$', 'index.php?ds_llms=1', 'top');
});
add_filter('query_vars', function ($v) {
    $v[] = 'ds_llms';
    return $v;
});
add_filter('redirect_canonical', function ($redirect) {
    return get_query_var('ds_llms') ? false : $redirect;
});
add_action('template_redirect', function () {
    if (!get_query_var('ds_llms')) {
        return;
    }
    header('Content-Type: text/plain; charset=utf-8');
    $en = ds_content('en');
    echo "# Phú Quốc Today\n\n> " . wp_strip_all_tags($en['ui']['footer_about']) . "\n\n";
    echo "Phú Quốc Today is a travel news and guide site about Phú Quốc island, Vietnam. Guides exist in English, Vietnamese and Korean. Readers can ask about rooms at Golden Mountain Hotel Phú Quốc and other stays via Zalo or WhatsApp.\n\n";
    $q = new WP_Query(['post_type' => 'post', 'posts_per_page' => 200, 'lang' => '', 'orderby' => 'date', 'order' => 'DESC', 'no_found_rows' => true]);
    $by = [];
    foreach ($q->posts as $p) {
        $l = function_exists('pll_get_post_language') ? pll_get_post_language($p->ID) : 'en';
        $by[$l][] = $p;
    }
    foreach (ds_langs() as $slug => $l) {
        if (empty($by[$slug])) {
            continue;
        }
        echo '## ' . $l[0] . "\n\n";
        foreach ($by[$slug] as $p) {
            echo '- [' . get_the_title($p) . '](' . get_permalink($p) . '): ' . wp_strip_all_tags(get_the_excerpt($p)) . "\n";
        }
        echo "\n";
    }
    echo "## Contact\n\n- Concierge request form: " . ds_home() . "#reserve\n";
    $c = ds_contact();
    if ($c['phone']) {
        echo '- Phone: ' . $c['phone'] . "\n";
    }
    echo '- Email: ' . $c['email'] . "\n";
    exit;
});

/* Google Analytics 4. Editors are not counted. */
function ds_ga_id()
{
    return (string) get_option('ds_ga_id', '');
}

add_action('wp_head', function () {
    $id = ds_ga_id();
    if (!$id || current_user_can('edit_posts')) {
        return;
    }
    echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . esc_attr($id) . '"></script>' . "\n";
    echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config'," . wp_json_encode($id) . ",{language:" . wp_json_encode(ds_lang()) . "});</script>\n";
}, 1);

/* /stays/ and /flights/ print their own hreflang set; Polylang would point them at the home pages. */
add_filter('pll_rel_hreflang_attributes', function ($hreflangs) {
    return ds_route() ? [] : $hreflangs;
});
