<?php
/**
 * Plugin Name: Phú Quốc Today – Tùy chỉnh
 * Description: Đi kèm giao diện Phú Quốc Today: thông tin liên hệ (Zalo, WhatsApp…), nhận yêu cầu đặt phòng từ form trên web (lưu vào mục "Yêu cầu đặt phòng" và gửi email), khóa API cho trợ lý (đăng bài, ảnh, bản dịch).
 * Version: 1.8.2
 * Requires PHP: 7.4
 * Author: Phú Quốc Today
 */

if (!defined('ABSPATH')) {
    exit;
}

/* ------------------------------------------------------------------ */
/* 0. Cài đặt liên hệ (giao diện đọc qua ds_contact())                 */
/* ------------------------------------------------------------------ */

require_once __DIR__ . '/inc/chat.php';

function pqt_defaults()
{
    return [
        'name'       => '',
        'phone'      => '0904567009',
        'phone_show' => '0904 567 009',
        'zalo'       => '0904567009',
        'whatsapp'   => '84904567009',
        'kakao'      => '',
        'email'      => '',
        'facebook'   => '',
        'address'    => '',
        'hotel_name' => 'Golden Mountain Hotel Phú Quốc',
        'hotel_text' => 'Khách sạn ở Bắc đảo Phú Quốc. Hỏi phòng trống và giá tốt qua Zalo hoặc WhatsApp.',
        'hotel_link' => 'https://goldenmountainhotel.com/vi/phuquoc',
    ];
}

/** All settings merged with defaults. Used by the theme's ds_contact(). */
function pqt_opts()
{
    return wp_parse_args((array) get_option('pqt_settings', []), pqt_defaults());
}

function pqt_opt($k)
{
    $o = pqt_opts();
    return isset($o[$k]) ? (string) $o[$k] : '';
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
                if (in_array($k, ['hotel_link', 'facebook'], true)) {
                    $out[$k] = esc_url_raw($val);
                } elseif ($k === 'email') {
                    $out[$k] = sanitize_email($val);
                } elseif ($k === 'hotel_text') {
                    $out[$k] = sanitize_textarea_field($val);
                } else {
                    $out[$k] = sanitize_text_field($val);
                }
            }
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
        'name' => 'Tên người tư vấn', 'phone' => 'Số điện thoại (liền, không dấu cách)', 'phone_show' => 'Số hiển thị',
        'zalo' => 'Số Zalo (liền)', 'whatsapp' => 'WhatsApp (dạng 84…)', 'kakao' => 'KakaoTalk ID / link (tùy chọn)',
        'email' => 'Email nhận yêu cầu đặt phòng (trống = email quản trị)', 'facebook' => 'Link Facebook (tùy chọn)',
        'address' => 'Địa chỉ (tùy chọn)', 'hotel_name' => 'Tên khách sạn giới thiệu', 'hotel_text' => 'Mô tả ngắn khách sạn (shortcode [pqt_khach_san])',
        'hotel_link' => 'Link khách sạn',
    ];
    echo '<div class="wrap"><h1>Phú Quốc Today – cài đặt</h1><form method="post" action="options.php">';
    settings_fields('pqt');
    echo '<table class="form-table">';
    foreach ($labels as $k => $label) {
        $v = pqt_opt($k);
        echo '<tr><th>' . esc_html($label) . '</th><td>';
        if ($k === 'hotel_text') {
            echo '<textarea name="pqt_settings[' . esc_attr($k) . ']" rows="3" class="large-text">' . esc_textarea($v) . '</textarea>';
        } else {
            echo '<input name="pqt_settings[' . esc_attr($k) . ']" value="' . esc_attr($v) . '" class="regular-text">';
        }
        echo '</td></tr>';
    }
    echo '</table>';
    submit_button();
    echo '</form></div>';
}

/* ------------------------------------------------------------------ */
/* 1. Yêu cầu đặt phòng từ form (POST /wp-json/pqt/v1/lead)            */
/* ------------------------------------------------------------------ */

add_action('init', function () {
    register_post_type('pqt_lead', [
        'labels' => ['name' => 'Yêu cầu đặt phòng', 'singular_name' => 'Yêu cầu đặt phòng', 'menu_name' => 'Yêu cầu đặt phòng'],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'exclude_from_search' => true,
        'publicly_queryable' => false,
        'menu_icon' => 'dashicons-email-alt',
        'supports' => ['title', 'editor'],
        'capability_type' => 'post',
        'capabilities' => ['create_posts' => 'do_not_allow'],
        'map_meta_cap' => true,
    ]);
});

add_action('rest_api_init', function () {
    register_rest_route('pqt/v1', '/lead', [
        'methods' => 'POST',
        'permission_callback' => '__return_true',
        'callback' => 'pqt_lead',
    ]);
});

function pqt_lead(WP_REST_Request $r)
{
    $d = (array) $r->get_json_params();
    if (!$d) {
        $d = (array) $r->get_body_params();
    }
    // Honeypot: bots fill the hidden "website" field. Pretend success.
    if (!empty($d['website'])) {
        return ['ok' => true];
    }
    // Rate limit: 5 requests / 10 minutes per IP.
    $ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '';
    $rk = 'pqt_rl_' . md5($ip . wp_salt('nonce'));
    $n = (int) get_transient($rk);
    if ($n >= 5) {
        return new WP_Error('pqt_rate', 'Too many requests', ['status' => 429]);
    }
    set_transient($rk, $n + 1, 10 * MINUTE_IN_SECONDS);

    $fields = [
        'name' => 'Tên', 'contact_id' => 'Liên hệ', 'phone' => 'Điện thoại', 'email' => 'Email', 'via' => 'Liên hệ qua',
        'checkin' => 'Nhận phòng', 'checkout' => 'Trả phòng', 'nights' => 'Số đêm', 'guests' => 'Số khách', 'rooms' => 'Số phòng',
        'budget' => 'Ngân sách', 'area' => 'Khu vực', 'msg' => 'Lời nhắn', 'lang' => 'Ngôn ngữ', 'source' => 'Nguồn',
        'page' => 'Trang', 'utm' => 'UTM',
    ];
    $v = [];
    foreach ($fields as $k => $label) {
        $raw = isset($d[$k]) && is_scalar($d[$k]) ? (string) $d[$k] : '';
        $v[$k] = $k === 'msg' ? sanitize_textarea_field(mb_substr($raw, 0, 2000)) : sanitize_text_field(mb_substr($raw, 0, 300));
    }
    if ($v['name'] === '' || ($v['contact_id'] === '' && $v['phone'] === '' && $v['email'] === '')) {
        return new WP_Error('pqt_missing', 'Name and contact are required', ['status' => 400]);
    }

    $lines = [];
    foreach ($fields as $k => $label) {
        if ($v[$k] !== '') {
            $lines[] = $label . ': ' . $v[$k];
        }
    }
    $body = implode("\n", $lines);
    $title = $v['name'] . ' – ' . ($v['contact_id'] ?: $v['phone'] ?: $v['email']);
    $id = wp_insert_post([
        'post_type' => 'pqt_lead',
        'post_status' => 'private',
        'post_title' => $title,
        'post_content' => $body,
    ]);
    if ($id && !is_wp_error($id)) {
        foreach ($v as $k => $val) {
            update_post_meta($id, 'pqt_' . $k, $val);
        }
    }

    $to = pqt_opt('email') ?: get_option('admin_email');
    $headers = [];
    if (is_email($v['email'])) {
        $headers[] = 'Reply-To: ' . $v['email'];
    }
    wp_mail($to, '[Phú Quốc Today] Yêu cầu đặt phòng: ' . $title, $body . "\n\n" . admin_url('edit.php?post_type=pqt_lead'), $headers);

    return ['ok' => true];
}

/* ------------------------------------------------------------------ */
/* 2. Shortcode hộp khách sạn (tùy chọn) + bảo mật nhỏ                 */
/* ------------------------------------------------------------------ */

function pqt_lang()
{
    return function_exists('pll_current_language') ? (string) pll_current_language() : 'vi';
}

/** [pqt_khach_san] — uses the theme's box when available. */
function pqt_hotel_box()
{
    if (function_exists('ds_partner_box')) {
        ob_start();
        ds_partner_box();
        return (string) ob_get_clean();
    }
    $p = rawurlencode(pqt_opt('zalo') ?: pqt_opt('phone'));
    $w = rawurlencode(pqt_opt('whatsapp'));
    $h = '<aside class="pq-hotel"><h3>' . esc_html(pqt_opt('hotel_name')) . '</h3>'
        . '<p>' . esc_html(pqt_opt('hotel_text')) . '</p>'
        . '<p><strong>' . esc_html(pqt_opt('name')) . ' – ' . esc_html(pqt_opt('phone_show')) . '</strong></p>'
        . '<p><a href="https://zalo.me/' . esc_attr($p) . '" rel="nofollow">Zalo</a> · <a href="https://wa.me/' . esc_attr($w) . '" rel="nofollow">WhatsApp</a>';
    if (pqt_opt('hotel_link')) {
        $h .= ' · <a href="' . esc_url(pqt_opt('hotel_link')) . '" rel="nofollow">' . esc_html(pqt_opt('hotel_name')) . '</a>';
    }
    return $h . '</p></aside>';
}

add_shortcode('pqt_khach_san', 'pqt_hotel_box');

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

    // Chạy trang setup của giao diện (ngôn ngữ Polylang, chuyên mục, bài nền) qua API
    register_rest_route('pqt/v1', '/run-setup', [
        'methods' => 'POST',
        'permission_callback' => function () {
            return current_user_can('manage_options');
        },
        'callback' => function () {
            if (!function_exists('PLL')) {
                return new WP_Error('no_polylang', 'Polylang chưa bật', ['status' => 400]);
            }
            $file = get_template_directory() . '/inc/setup.php';
            if (!function_exists('ds_run_setup') && is_readable($file)) {
                require_once $file;
            }
            if (!function_exists('ds_run_setup')) {
                return new WP_Error('no_setup', 'Giao diện không có ds_run_setup', ['status' => 400]);
            }
            return ['ok' => true, 'log' => ds_run_setup()];
        },
    ]);

    // Đọc / ghi một số tùy chọn an toàn (không cho sửa siteurl, home, admin_email, users_can_register)
    register_rest_route('pqt/v1', '/options', [
        'methods' => 'POST',
        'permission_callback' => function () {
            return current_user_can('manage_options');
        },
        'callback' => function (WP_REST_Request $r) {
            $deny = ['siteurl', 'home', 'admin_email', 'users_can_register', 'default_role', 'active_plugins', 'template', 'stylesheet'];
            $out = [];
            foreach ((array) $r->get_param('set') as $k => $v) {
                $k = sanitize_key($k);
                if (in_array($k, $deny, true)) {
                    continue;
                }
                update_option($k, $v);
                $out[$k] = get_option($k);
            }
            foreach ((array) $r->get_param('get') as $k) {
                $k = sanitize_key($k);
                $out[$k] = get_option($k);
            }
            if ($r->get_param('flush')) {
                require_once ABSPATH . 'wp-admin/includes/file.php';
                require_once ABSPATH . 'wp-admin/includes/misc.php';
                flush_rewrite_rules(true);
                $out['htaccess_writable'] = function_exists('got_mod_rewrite') ? got_mod_rewrite() : null;
            }
            return $out;
        },
    ]);

    // Cập nhật giao diện phuquoc-today từ tệp zip (field "package")
    register_rest_route('pqt/v1', '/theme-update', [
        'methods' => 'POST',
        'permission_callback' => function () {
            return current_user_can('install_themes') && current_user_can('update_themes');
        },
        'callback' => function (WP_REST_Request $r) {
            $slug = 'phuquoc-today';
            $files = $r->get_file_params();
            if (empty($files['package']['tmp_name']) || !is_uploaded_file($files['package']['tmp_name']) || !class_exists('ZipArchive')) {
                return new WP_Error('no_file', 'Thiếu tệp package', ['status' => 400]);
            }
            $zip = new ZipArchive();
            if ($zip->open($files['package']['tmp_name']) !== true) {
                return new WP_Error('bad_zip', 'Tệp zip lỗi', ['status' => 400]);
            }
            $ok = $zip->locateName("$slug/style.css") !== false;
            for ($i = 0; $ok && $i < $zip->numFiles; $i++) {
                $n = $zip->getNameIndex($i);
                $ok = strpos($n, "$slug/") === 0 && strpos($n, '..') === false;
            }
            $zip->close();
            if (!$ok) {
                return new WP_Error('wrong_package', "Chỉ nhận gói $slug", ['status' => 400]);
            }
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/misc.php';
            require_once ABSPATH . 'wp-admin/includes/theme.php';
            require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
            $tmp = wp_tempnam("$slug.zip");
            if (!@copy($files['package']['tmp_name'], $tmp)) {
                return new WP_Error('copy_failed', 'Không chép được tệp tạm', ['status' => 500]);
            }
            $skin = new WP_Ajax_Upgrader_Skin();
            $res = (new Theme_Upgrader($skin))->install($tmp, ['overwrite_package' => true]);
            @unlink($tmp);
            if (is_wp_error($res) || !$res) {
                return new WP_Error('install_failed', is_wp_error($res) ? $res->get_error_message() : 'Cài thất bại', ['status' => 500]);
            }
            if (function_exists('opcache_reset')) {
                @opcache_reset();
            }
            return ['ok' => true, 'version' => wp_get_theme($slug)->get('Version')];
        },
    ]);

    // Gắn meta giao diện cho bài (ảnh bìa, tóm tắt, số liệu nhanh, hỏi đáp) và thay {{img:key}} trong nội dung
    register_rest_route('pqt/v1', '/post-meta/(?P<id>\\d+)', [
        'methods' => 'POST',
        'permission_callback' => function (WP_REST_Request $r) {
            return current_user_can('edit_post', (int) $r['id']);
        },
        'callback' => function (WP_REST_Request $r) {
            $id = (int) $r['id'];
            if (!get_post($id)) {
                return new WP_Error('no_post', 'Không có bài', ['status' => 404]);
            }
            foreach (['ds_key', 'ds_image', 'ds_summary', 'ds_facts', 'ds_faq', 'pqt_dev'] as $k) {
                $v = $r->get_param($k);
                if ($v !== null) {
                    update_post_meta($id, $k, $v);
                }
            }
            if ($r->get_param('fill_images') && function_exists('ds_fill_images')) {
                $p = get_post($id);
                wp_update_post(wp_slash(['ID' => $id, 'post_content' => ds_fill_images($p->post_content)]));
            }
            return ['ok' => true, 'meta' => array_map(function ($k) use ($id) {
                return get_post_meta($id, $k, true);
            }, ['ds_key' => 'ds_key', 'ds_image' => 'ds_image'])];
        },
    ]);

    // Thêm/sửa sự kiện trên trang Sự kiện (khoá "key" để không tạo trùng)
    register_rest_route('pqt/v1', '/event', [
        'methods' => 'POST',
        'permission_callback' => function () {
            return current_user_can('edit_posts');
        },
        'callback' => function (WP_REST_Request $r) {
            $key = sanitize_key((string) $r->get_param('key'));
            $title = sanitize_text_field((string) $r->get_param('title_en'));
            if ($key === '' || $title === '') {
                return new WP_Error('bad', 'Cần key và title_en', ['status' => 400]);
            }
            $found = get_posts(['post_type' => 'ds_event', 'post_status' => 'any', 'meta_key' => '_dse_key', 'meta_value' => $key, 'posts_per_page' => 1, 'lang' => '']);
            if ($r->get_param('delete')) {
                if ($found) {
                    wp_delete_post($found[0]->ID, true);
                }
                return ['ok' => true, 'deleted' => (bool) $found];
            }
            $id = $found ? $found[0]->ID : wp_insert_post(['post_type' => 'ds_event', 'post_status' => 'publish', 'post_title' => $title]);
            if (is_wp_error($id)) {
                return $id;
            }
            if ($found) {
                wp_update_post(['ID' => $id, 'post_title' => $title, 'post_status' => 'publish']);
            }
            $date = function ($v) {
                return preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $v) ? $v : '';
            };
            $city = (string) $r->get_param('city');
            $vals = [
                'key' => $key,
                'start' => $date($r->get_param('start')),
                'end' => $date($r->get_param('end')),
                'city' => in_array($city, ['danang', 'hoian', 'hue'], true) ? $city : 'danang',
                'venue' => sanitize_text_field((string) $r->get_param('venue')),
                'title_vi' => sanitize_text_field((string) $r->get_param('title_vi')),
                'desc_en' => sanitize_textarea_field((string) $r->get_param('desc_en')),
                'desc_vi' => sanitize_textarea_field((string) $r->get_param('desc_vi')),
                'recurring' => sanitize_text_field((string) $r->get_param('recurring')),
                'source' => esc_url_raw((string) $r->get_param('source')),
            ];
            foreach ($vals as $k => $v) {
                update_post_meta($id, '_dse_' . $k, $v);
            }
            update_post_meta($id, '_dse_sort', $vals['start'] ?: '9999-12-31');
            return ['ok' => true, 'id' => $id];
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

/* Bộ công cụ cho các việc chạy tự động (lưu riêng, chỉ tải được khi có khóa API). */
function pqt_toolkit_path() {
    $u = wp_upload_dir();
    $dir = trailingslashit($u['basedir']) . 'pqt-private';
    if (!is_dir($dir)) {
        wp_mkdir_p($dir);
    }
    if (!file_exists($dir . '/.htaccess')) {
        file_put_contents($dir . '/.htaccess', "Require all denied\nDeny from all\n");
        file_put_contents($dir . '/index.php', "<?php // silence\n");
    }
    return $dir . '/toolkit.zip';
}
add_action('rest_api_init', function () {
    register_rest_route('pqt/v1', '/toolkit', [
        [
            'methods' => 'GET',
            'permission_callback' => function () { return current_user_can('edit_posts'); },
            'callback' => function () {
                $p = pqt_toolkit_path();
                if (!file_exists($p)) {
                    return new WP_Error('none', 'Chưa có bộ công cụ', ['status' => 404]);
                }
                return ['ok' => true, 'size' => filesize($p), 'updated' => gmdate('c', filemtime($p)), 'zip_b64' => base64_encode(file_get_contents($p))];
            },
        ],
        [
            'methods' => 'POST',
            'permission_callback' => function () { return current_user_can('edit_posts'); },
            'callback' => function (WP_REST_Request $r) {
                $f = $r->get_file_params();
                if (empty($f['package']['tmp_name'])) {
                    return new WP_Error('bad', 'Thiếu file package', ['status' => 400]);
                }
                if ($f['package']['size'] > 20 * 1024 * 1024) {
                    return new WP_Error('big', 'File quá lớn', ['status' => 400]);
                }
                $p = pqt_toolkit_path();
                if (!move_uploaded_file($f['package']['tmp_name'], $p) && !copy($f['package']['tmp_name'], $p)) {
                    return new WP_Error('io', 'Không lưu được', ['status' => 500]);
                }
                return ['ok' => true, 'size' => filesize($p)];
            },
        ],
    ]);
});

/* Dự án bất động sản cho bản đồ trang Bất động sản (lưu trong option pqt_projects). */
add_action('rest_api_init', function () {
    register_rest_route('pqt/v1', '/project', [
        [
            'methods' => 'GET',
            'permission_callback' => '__return_true',
            'callback' => function () { return array_values((array) get_option('pqt_projects', [])); },
        ],
        [
            'methods' => 'POST',
            'permission_callback' => function () { return current_user_can('edit_posts'); },
            'callback' => function (WP_REST_Request $r) {
                $key = sanitize_key((string) $r->get_param('key'));
                if ($key === '') return new WP_Error('bad', 'Cần key', ['status' => 400]);
                $all = (array) get_option('pqt_projects', []);
                if ($r->get_param('delete')) { unset($all[$key]); update_option('pqt_projects', $all, false); return ['ok' => true, 'deleted' => $key]; }
                $lat = (float) $r->get_param('lat'); $lon = (float) $r->get_param('lon');
                if ($lat < 9.8 || $lat > 10.5 || $lon < 103.8 || $lon > 104.15) return new WP_Error('bad', 'Toạ độ ngoài Phú Quốc', ['status' => 400]);
                $txt = function ($k) use ($r) { return sanitize_text_field((string) $r->get_param($k)); };
                $p = ['key' => $key, 'lat' => $lat, 'lon' => $lon, 'developer' => $txt('developer'), 'source' => esc_url_raw((string) $r->get_param('source')), 'posts' => array_values(array_filter(array_map('intval', (array) $r->get_param('posts')))), 'group' => in_array($r->get_param('group'), ['re', 'infra'], true) ? $r->get_param('group') : 're', 'approx' => (bool) $r->get_param('approx')];
                foreach (['vi', 'en', 'ko', 'ru', 'zh'] as $l) {
                    foreach (['name', 'type', 'status', 'area'] as $f) $p[$f . '_' . $l] = $txt($f . '_' . $l);
                }
                if ($p['name_en'] === '' && $p['name_vi'] === '') return new WP_Error('bad', 'Cần name_vi hoặc name_en', ['status' => 400]);
                $all[$key] = $p;
                update_option('pqt_projects', $all, false);
                return ['ok' => true, 'key' => $key, 'count' => count($all)];
            },
        ],
    ]);
});
