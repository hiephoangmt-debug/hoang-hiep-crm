<?php
/**
 * Plugin Name: Phú Quốc Today – Tùy chỉnh
 * Description: Giao diện trang tin du lịch Phú Quốc (màu biển, font), nút liên hệ nổi, hộp giới thiệu khách sạn cuối mỗi bài, khóa API cho trợ lý (đăng bài, ảnh, bản dịch).
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Author: Phú Quốc Today
 */

if (!defined('ABSPATH')) {
    exit;
}

/* ------------------------------------------------------------------ */
/* 0. Cài đặt                                                          */
/* ------------------------------------------------------------------ */

function pqt_defaults()
{
    return [
        'phone'      => '0909669325',
        'phone_show' => '0909 669 325',
        'name'       => 'Vân Trần',
        'whatsapp'   => '84909669325',
        'hotel_on'   => '1',
        'hotel_name' => 'Golden Mountain Hotel Phú Quốc',
        'hotel_text' => 'Khách sạn 3 sao ở Bắc đảo, vài phút xe tới Grand World, Corona Casino và VinWonders. Hợp cho gia đình, nhóm bạn muốn chơi Bắc đảo với chi phí hợp lý.',
        'hotel_link' => '',
    ];
}

function pqt_opt($k)
{
    $o = wp_parse_args((array) get_option('pqt_settings', []), pqt_defaults());
    return isset($o[$k]) ? $o[$k] : '';
}

add_action('admin_menu', function () {
    add_options_page('Phú Quốc Today', 'Phú Quốc Today', 'manage_options', 'phuquoc-today', 'pqt_settings_page');
    add_options_page('Phú Quốc Today API', 'Phú Quốc Today API', 'manage_options', 'phuquoc-today-api', 'pqt_api_page');
});

add_action('admin_init', function () {
    register_setting('pqt', 'pqt_settings', [
        'sanitize_callback' => function ($in) {
            $out = [];
            foreach (pqt_defaults() as $k => $v) {
                $val = isset($in[$k]) ? (string) $in[$k] : '';
                $out[$k] = $k === 'hotel_link' ? esc_url_raw($val) : ($k === 'hotel_text' ? sanitize_textarea_field($val) : sanitize_text_field($val));
            }
            $out['hotel_on'] = empty($in['hotel_on']) ? '0' : '1';
            return $out;
        },
    ]);
});

function pqt_settings_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $labels = [
        'name' => 'Tên người tư vấn', 'phone' => 'Số Zalo (liền, không dấu cách)', 'phone_show' => 'Số hiển thị',
        'whatsapp' => 'WhatsApp (84…)', 'hotel_name' => 'Tên khách sạn giới thiệu', 'hotel_text' => 'Mô tả ngắn khách sạn',
        'hotel_link' => 'Link trang khách sạn trên web này (tùy chọn)',
    ];
    echo '<div class="wrap"><h1>Phú Quốc Today – cài đặt</h1><form method="post" action="options.php">';
    settings_fields('pqt');
    echo '<table class="form-table">';
    foreach ($labels as $k => $label) {
        $v = pqt_opt($k);
        echo '<tr><th>' . esc_html($label) . '</th><td>';
        if ($k === 'hotel_text') {
            echo '<textarea name="pqt_settings[' . $k . ']" rows="3" class="large-text">' . esc_textarea($v) . '</textarea>';
        } else {
            echo '<input name="pqt_settings[' . $k . ']" value="' . esc_attr($v) . '" class="regular-text">';
        }
        echo '</td></tr>';
    }
    echo '<tr><th>Hộp khách sạn cuối bài</th><td><label><input type="checkbox" name="pqt_settings[hotel_on]" value="1" ' . checked(pqt_opt('hotel_on'), '1', false) . '> Hiện</label></td></tr>';
    echo '</table>';
    submit_button();
    echo '</form></div>';
}

/* ------------------------------------------------------------------ */
/* 1. Giao diện: font, màu biển Phú Quốc, ảnh trong bài               */
/* ------------------------------------------------------------------ */

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('pqt-fonts', 'https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Lora:ital,wght@0,600;0,700;1,500&display=swap', [], null);
}, 20);

add_action('wp_head', function () {
    ?>
<style id="pqt-custom">
:root { --pq-sea:#0a5c7a; --pq-deep:#073b4c; --pq-sun:#f4a300; --pq-sand:#fbf6ec; --pq-ink:#1d2a33; --pq-line:#e3e8ec;
  --sans:'Be Vietnam Pro',system-ui,sans-serif; --serif:'Lora',Georgia,serif; }
body { font-family:var(--sans); color:var(--pq-ink); }
h1,h2,h3,.entry-title,.site-title { font-family:var(--serif); color:var(--pq-deep); }
a { color:var(--pq-sea); }
a:hover { color:var(--pq-sun); }
.entry-content { font-size:17.5px; line-height:1.75; }
.entry-content table { border-collapse:collapse; width:100%; font-size:15px; }
.entry-content th { background:var(--pq-deep); color:#fff; }
.entry-content th,.entry-content td { border:1px solid var(--pq-line); padding:8px 10px; vertical-align:top; }
.ds-fig,.pq-fig { margin:1.6em 0; }
.ds-fig img,.pq-fig img { width:100%; height:auto; border-radius:10px; }
.ds-fig figcaption,.pq-fig figcaption { font-size:13.5px; color:#667; margin-top:6px; }
.pq-hotel { margin:2.2em 0 1em; padding:20px 22px; border-radius:14px; background:var(--pq-sand); border:1px solid #efe2c4; }
.pq-hotel .k { font-size:12px; letter-spacing:.08em; text-transform:uppercase; color:var(--pq-sun); font-weight:700; }
.pq-hotel h3 { margin:.3em 0 .4em; font-size:22px; }
.pq-hotel p { margin:0 0 .9em; }
.pq-btn { display:inline-block; padding:10px 16px; border-radius:999px; font-weight:600; text-decoration:none!important; margin:0 8px 8px 0; }
.pq-btn.z { background:#0068ff; color:#fff!important; } .pq-btn.w { background:#25d366; color:#fff!important; } .pq-btn.o { border:1px solid var(--pq-sea); color:var(--pq-sea)!important; }
.pq-float { position:fixed; right:14px; bottom:16px; z-index:9999; display:flex; flex-direction:column; gap:10px; }
.pq-float a { width:52px; height:52px; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; font:700 13px var(--sans); text-decoration:none; box-shadow:0 4px 14px rgba(0,0,0,.25); }
.pq-float .z { background:#0068ff; } .pq-float .w { background:#25d366; } .pq-float .c { background:var(--pq-sun); }
@media (max-width:600px){ .entry-content { font-size:17px; } .pq-float a { width:46px; height:46px; } }
</style>
    <?php
}, 99);

/* ------------------------------------------------------------------ */
/* 2. Nút liên hệ nổi + hộp khách sạn cuối bài                         */
/* ------------------------------------------------------------------ */

function pqt_lang()
{
    return function_exists('pll_current_language') ? (string) pll_current_language() : 'vi';
}

add_action('wp_footer', function () {
    $p = esc_attr(pqt_opt('phone'));
    $w = esc_attr(pqt_opt('whatsapp'));
    echo '<div class="pq-float">'
        . '<a class="z" href="https://zalo.me/' . $p . '" rel="nofollow" aria-label="Zalo">Zalo</a>'
        . '<a class="w" href="https://wa.me/' . $w . '" rel="nofollow" aria-label="WhatsApp">WA</a>'
        . '<a class="c" href="tel:' . $p . '" aria-label="Gọi">☎</a></div>';
});

function pqt_hotel_box()
{
    $lang = pqt_lang();
    $t = [
        'vi' => ['Gợi ý chỗ ở Bắc đảo', 'Hỏi phòng trống, giá tốt qua', 'Xem khách sạn'],
        'en' => ['Where to stay in North Phu Quoc', 'Ask for availability & best rate:', 'View hotel'],
        'ko' => ['푸꾸옥 북부 추천 숙소', '빈방·최저가 문의:', '호텔 보기'],
    ];
    $t = isset($t[$lang]) ? $t[$lang] : $t['en'];
    $p = esc_attr(pqt_opt('phone'));
    $w = esc_attr(pqt_opt('whatsapp'));
    $link = pqt_opt('hotel_link');
    $h = '<aside class="pq-hotel"><div class="k">' . esc_html($t[0]) . '</div>'
        . '<h3>' . esc_html(pqt_opt('hotel_name')) . '</h3>'
        . ($lang === 'vi' ? '<p>' . esc_html(pqt_opt('hotel_text')) . '</p>' : '')
        . '<p>' . esc_html($t[1]) . ' <strong>' . esc_html(pqt_opt('name')) . ' – ' . esc_html(pqt_opt('phone_show')) . '</strong></p>'
        . '<a class="pq-btn z" href="https://zalo.me/' . $p . '" rel="nofollow">Zalo</a>'
        . '<a class="pq-btn w" href="https://wa.me/' . $w . '" rel="nofollow">WhatsApp</a>';
    if ($link) {
        $h .= '<a class="pq-btn o" href="' . esc_url($link) . '">' . esc_html($t[2]) . '</a>';
    }
    return $h . '</aside>';
}

add_shortcode('pqt_khach_san', 'pqt_hotel_box');

add_filter('the_content', function ($c) {
    if (is_singular('post') && in_the_loop() && is_main_query() && pqt_opt('hotel_on') === '1' && strpos($c, 'class="pq-hotel"') === false) {
        $c .= pqt_hotel_box();
    }
    return $c;
}, 20);

// Ẩn trang tác giả (lộ tên đăng nhập)
add_action('template_redirect', function () {
    if (is_author()) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
}, 1);
add_filter('rest_endpoints', function ($e) {
    if (!is_user_logged_in()) {
        unset($e['/wp/v2/users'], $e['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $e;
});

/* ------------------------------------------------------------------ */
/* 3. Khóa API cho trợ lý – header X-PQ-Token, chỉ cho /wp-json         */
/* ------------------------------------------------------------------ */

function pqt_is_rest()
{
    $uri = isset($_SERVER['REQUEST_URI']) ? (string) wp_unslash($_SERVER['REQUEST_URI']) : '';
    return strpos($uri, '/wp-json/') !== false || isset($_GET['rest_route']); // phpcs:ignore WordPress.Security.NonceVerification
}

add_filter('determine_current_user', function ($uid) {
    if ($uid || empty($_SERVER['HTTP_X_PQ_TOKEN']) || !pqt_is_rest()) {
        return $uid;
    }
    $hash = (string) get_option('pqt_api_key_hash', '');
    $user = (int) get_option('pqt_api_user', 0);
    if ($hash === '' || $user <= 0) {
        return $uid;
    }
    if (!hash_equals($hash, hash('sha256', (string) wp_unslash($_SERVER['HTTP_X_PQ_TOKEN'])))) {
        return $uid;
    }
    update_option('pqt_api_last_used', current_time('mysql'), false);
    return $user;
}, 30);

function pqt_api_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $new = '';
    if (isset($_POST['pqt_action']) && check_admin_referer('pqt_api')) {
        if ($_POST['pqt_action'] === 'create') {
            $new = 'pqk_' . bin2hex(random_bytes(24));
            update_option('pqt_api_key_hash', hash('sha256', $new), false);
            update_option('pqt_api_user', get_current_user_id(), false);
            update_option('pqt_api_created', current_time('mysql'), false);
            delete_option('pqt_api_last_used');
        } else {
            foreach (['pqt_api_key_hash', 'pqt_api_user', 'pqt_api_created', 'pqt_api_last_used'] as $o) {
                delete_option($o);
            }
        }
    }
    $has = (string) get_option('pqt_api_key_hash', '') !== '';
    echo '<div class="wrap"><h1>Phú Quốc Today API – khóa cho trợ lý</h1>';
    echo '<p>Khóa cho phép trợ lý (Claude) đăng bài, tải ảnh, cập nhật website qua REST API với quyền của tài khoản tạo khóa. Thu hồi bất cứ lúc nào.</p>';
    if ($new) {
        echo '<div class="notice notice-success"><p><strong>Khóa mới (chỉ hiện một lần — copy ngay):</strong></p>';
        echo '<p><input type="text" readonly class="large-text code" value="' . esc_attr($new) . '" onclick="this.select()"></p>';
        echo '<p>Dán khóa vào ô bảo mật trợ lý gửi, KHÔNG dán vào khung chat.</p></div>';
    }
    echo '<p>Trạng thái: <strong>' . ($has ? 'Đang bật · dùng lần cuối: ' . esc_html((string) get_option('pqt_api_last_used', 'chưa dùng')) : 'Chưa có khóa') . '</strong></p>';
    echo '<form method="post" style="display:inline-block;margin-right:8px">';
    wp_nonce_field('pqt_api');
    echo '<input type="hidden" name="pqt_action" value="create">';
    submit_button($has ? 'Tạo khóa mới (khóa cũ hết hiệu lực)' : 'Tạo khóa', 'primary', 'submit', false);
    echo '</form>';
    if ($has) {
        echo '<form method="post" style="display:inline-block">';
        wp_nonce_field('pqt_api');
        echo '<input type="hidden" name="pqt_action" value="revoke">';
        submit_button('Thu hồi khóa', 'delete', 'submit', false);
        echo '</form>';
    }
    echo '</div>';
}

/* ------------------------------------------------------------------ */
/* 4. API: liên kết bản dịch Polylang, tự cập nhật plugin               */
/* ------------------------------------------------------------------ */

add_action('rest_api_init', function () {
    register_rest_route('pqt/v1', '/translations', [
        'methods' => 'POST',
        'permission_callback' => function () {
            return current_user_can('edit_others_posts');
        },
        'callback' => function (WP_REST_Request $r) {
            if (!function_exists('pll_save_post_translations')) {
                return new WP_Error('no_polylang', 'Polylang chưa bật', ['status' => 400]);
            }
            $map = [];
            foreach ((array) $r->get_param('translations') as $lang => $pid) {
                $pid = (int) $pid;
                if (!$pid || !get_post($pid) || !current_user_can('edit_post', $pid)) {
                    return new WP_Error('bad_post', 'Không sửa được bài ' . $pid, ['status' => 400]);
                }
                $map[sanitize_key($lang)] = $pid;
            }
            foreach ($map as $lang => $pid) {
                pll_set_post_language($pid, $lang);
            }
            if (count($map) > 1) {
                $merged = [];
                foreach ($map as $pid) {
                    $merged = array_merge($merged, (array) pll_get_post_translations($pid));
                }
                pll_save_post_translations(array_merge($merged, $map));
            }
            return ['ok' => true];
        },
    ]);

    register_rest_route('pqt/v1', '/self-update', [
        'methods' => 'POST',
        'permission_callback' => function () {
            return current_user_can('install_plugins') && current_user_can('update_plugins');
        },
        'callback' => 'pqt_self_update',
    ]);
});

function pqt_self_update(WP_REST_Request $r)
{
    $slug = 'phuquoc-today-tuy-chinh';
    $files = $r->get_file_params();
    if (empty($files['package']['tmp_name']) || !is_uploaded_file($files['package']['tmp_name']) || !class_exists('ZipArchive')) {
        return new WP_Error('no_file', 'Thiếu tệp package hoặc ZipArchive', ['status' => 400]);
    }
    $zip = new ZipArchive();
    if ($zip->open($files['package']['tmp_name']) !== true) {
        return new WP_Error('bad_zip', 'Tệp zip lỗi', ['status' => 400]);
    }
    $ok = $zip->locateName("$slug/$slug.php") !== false;
    for ($i = 0; $ok && $i < $zip->numFiles; $i++) {
        $n = $zip->getNameIndex($i);
        $ok = strpos($n, "$slug/") === 0 && strpos($n, '..') === false;
    }
    $zip->close();
    if (!$ok) {
        return new WP_Error('wrong_package', "Chỉ nhận gói $slug", ['status' => 400]);
    }
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
    require_once ABSPATH . 'wp-admin/includes/misc.php';
    require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
    $tmp = wp_tempnam("$slug.zip");
    if (!@copy($files['package']['tmp_name'], $tmp)) {
        return new WP_Error('copy_failed', 'Không chép được tệp tạm', ['status' => 500]);
    }
    $skin = new WP_Ajax_Upgrader_Skin();
    $res = (new Plugin_Upgrader($skin))->install($tmp, ['overwrite_package' => true]);
    @unlink($tmp);
    if (is_wp_error($res) || !$res) {
        return new WP_Error('install_failed', is_wp_error($res) ? $res->get_error_message() : 'Cài thất bại', ['status' => 500]);
    }
    $file = "$slug/$slug.php";
    if (!is_plugin_active($file)) {
        activate_plugin($file);
    }
    if (function_exists('opcache_reset')) {
        @opcache_reset();
    }
    return ['ok' => true, 'version' => get_plugin_data(WP_PLUGIN_DIR . '/' . $file, false, false)['Version']];
}
