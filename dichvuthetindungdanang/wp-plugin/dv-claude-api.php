<?php
/**
 * Plugin Name: DV Claude API
 * Description: API riêng để sửa web từ xa bằng khoá bí mật (header X-DV-Key). Tạo / thu hồi khoá ở Công cụ → Khoá API Claude.
 * Phiên bản 3: thêm đọc / tạo / sửa bài viết theo slug, ảnh đại diện, meta bài, đọc mã giao diện (chỉ đọc).
 * Chỉ cho đọc/ghi file .html .json .css .js trong wp-content/mu-plugins (mỗi lần ghi đều tự lưu bản sao) và cho dùng REST API WordPress với quyền quản trị.
 * Đặt file này vào: wp-content/mu-plugins/dv-claude-api.php
 */
if (!defined('ABSPATH')) exit;

const DVAPI_OPT  = 'dvapi_key_hash';
const DVAPI_USER = 'dvapi_user_id';
const DVAPI_EXT  = ['html', 'json', 'css', 'js', 'txt'];

/* ---------- Xác thực bằng header X-DV-Key ---------- */
function dvapi_key_ok() {
    $h = get_option(DVAPI_OPT);
    $k = isset($_SERVER['HTTP_X_DV_KEY']) ? trim(wp_unslash($_SERVER['HTTP_X_DV_KEY'])) : '';
    if (!$h || strlen($k) < 32 || !is_ssl()) return false;
    return hash_equals($h, hash('sha256', $k));
}

/* Khoá đúng → REST API chạy với quyền của quản trị viên đã tạo khoá (sửa bài, trang… qua /wp-json/wp/v2) */
add_filter('determine_current_user', function ($uid) {
    if ($uid) return $uid;
    if (!defined('REST_REQUEST') && strpos($_SERVER['REQUEST_URI'] ?? '', '/wp-json/') === false) return $uid;
    if (!dvapi_key_ok()) return $uid;
    $id = (int) get_option(DVAPI_USER);
    return ($id && user_can($id, 'manage_options')) ? $id : $uid;
}, 30);

/* ---------- Đường dẫn file được phép ---------- */
function dvapi_path($rel) {
    $rel = ltrim(str_replace('\\', '/', (string) $rel), '/');
    if ($rel === '' || strpos($rel, '..') !== false) return new WP_Error('dvapi_path', 'Đường dẫn không hợp lệ', ['status' => 400]);
    $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION));
    if (!in_array($ext, DVAPI_EXT, true)) return new WP_Error('dvapi_ext', 'Chỉ cho phép .' . implode(' .', DVAPI_EXT), ['status' => 403]);
    if (strpos($rel, 'dvapi-sao-luu/') === 0) return new WP_Error('dvapi_bak', 'Không ghi vào thư mục sao lưu', ['status' => 403]);
    return WPMU_PLUGIN_DIR . '/' . $rel;
}

function dvapi_perm() { return dvapi_key_ok() ? true : new WP_Error('dvapi_auth', 'Sai hoặc thiếu khoá', ['status' => 401]); }

add_action('rest_api_init', function () {
    register_rest_route('dvapi/v1', '/ping', ['methods' => 'GET', 'permission_callback' => 'dvapi_perm',
        'callback' => function () { return ['ok' => true, 'site' => home_url('/'), 'wp' => get_bloginfo('version'), 'user' => (int) get_option(DVAPI_USER)]; }]);

    /* Danh sách file được phép trong mu-plugins */
    register_rest_route('dvapi/v1', '/files', ['methods' => 'GET', 'permission_callback' => 'dvapi_perm',
        'callback' => function () {
            $out = []; $base = WPMU_PLUGIN_DIR . '/';
            $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS));
            foreach ($it as $f) {
                $rel = substr($f->getPathname(), strlen($base));
                if (strpos($rel, 'dvapi-sao-luu/') === 0) continue;
                if (in_array(strtolower($f->getExtension()), DVAPI_EXT, true))
                    $out[] = ['path' => $rel, 'size' => $f->getSize(), 'sha1' => sha1_file($f->getPathname()), 'mtime' => gmdate('c', $f->getMTime())];
            }
            return $out;
        }]);

    /* Đọc file (nội dung base64 để tường lửa hosting không chặn) */
    register_rest_route('dvapi/v1', '/file', ['methods' => 'GET', 'permission_callback' => 'dvapi_perm',
        'callback' => function (WP_REST_Request $r) {
            $p = dvapi_path($r->get_param('path')); if (is_wp_error($p)) return $p;
            if (!is_file($p)) return new WP_Error('dvapi_404', 'Không có file', ['status' => 404]);
            $c = file_get_contents($p);
            return ['path' => $r->get_param('path'), 'sha1' => sha1($c), 'size' => strlen($c), 'content_b64' => base64_encode($c)];
        }]);

    /* Ghi file: gửi JSON {path, content_b64, base_sha1}. base_sha1 phải khớp bản đang có (chống ghi đè nhầm). Tự sao lưu bản cũ. */
    register_rest_route('dvapi/v1', '/file', ['methods' => 'POST', 'permission_callback' => 'dvapi_perm',
        'callback' => function (WP_REST_Request $r) {
            $rel = $r->get_param('path'); $p = dvapi_path($rel); if (is_wp_error($p)) return $p;
            $new = base64_decode((string) $r->get_param('content_b64'), true);
            if ($new === false || $new === '') return new WP_Error('dvapi_b64', 'Nội dung base64 lỗi hoặc rỗng', ['status' => 400]);
            $old = is_file($p) ? file_get_contents($p) : null;
            if ($old !== null && sha1($old) !== (string) $r->get_param('base_sha1'))
                return new WP_Error('dvapi_conflict', 'File đã thay đổi – đọc lại rồi gửi base_sha1 mới', ['status' => 409, 'sha1' => sha1($old)]);
            if ($old !== null) {
                $bdir = WPMU_PLUGIN_DIR . '/dvapi-sao-luu/' . gmdate('Ymd-His');
                wp_mkdir_p(dirname($bdir . '/' . $rel));
                copy($p, $bdir . '/' . $rel);
                @file_put_contents(WPMU_PLUGIN_DIR . '/dvapi-sao-luu/.htaccess', "Require all denied\nDeny from all\n");
            }
            wp_mkdir_p(dirname($p));
            if (file_put_contents($p, $new, LOCK_EX) === false) return new WP_Error('dvapi_write', 'Không ghi được file', ['status' => 500]);
            return ['ok' => true, 'path' => $rel, 'sha1' => sha1($new), 'backup' => isset($bdir) ? substr($bdir, strlen(WPMU_PLUGIN_DIR) + 1) : null];
        }]);

    /* ---------- Bài viết: đọc / tạo / sửa theo đường dẫn (slug). WordPress tự lưu bản sửa cũ (Revisions). ---------- */
    register_rest_route('dvapi/v1', '/posts', ['methods' => 'GET', 'permission_callback' => 'dvapi_perm',
        'callback' => function () {
            $q = get_posts(['post_type' => 'post', 'post_status' => ['publish', 'draft', 'pending', 'private'], 'numberposts' => -1]);
            return array_map(function ($p) { return ['id' => $p->ID, 'slug' => $p->post_name, 'title' => $p->post_title, 'status' => $p->post_status, 'modified' => $p->post_modified_gmt]; }, $q);
        }]);
    register_rest_route('dvapi/v1', '/post', ['methods' => 'GET', 'permission_callback' => 'dvapi_perm',
        'callback' => function (WP_REST_Request $r) {
            $p = get_page_by_path(sanitize_title($r->get_param('slug')), OBJECT, 'post');
            if (!$p) return new WP_Error('dvapi_404', 'Không có bài', ['status' => 404]);
            return ['id' => $p->ID, 'slug' => $p->post_name, 'title' => $p->post_title, 'status' => $p->post_status,
                    'excerpt' => $p->post_excerpt, 'content_b64' => base64_encode($p->post_content), 'sha1' => sha1($p->post_content)];
        }]);
    /* Gửi JSON {slug, title, content_b64, excerpt, status, base_sha1}. Bài đã có thì base_sha1 phải khớp nội dung hiện tại. */
    register_rest_route('dvapi/v1', '/post', ['methods' => 'POST', 'permission_callback' => 'dvapi_perm',
        'callback' => function (WP_REST_Request $r) {
            $uid = (int) get_option(DVAPI_USER);
            if (!$uid || !user_can($uid, 'manage_options')) return new WP_Error('dvapi_user', 'Chưa có quản trị viên gắn với khoá', ['status' => 403]);
            wp_set_current_user($uid);
            $slug = sanitize_title((string) $r->get_param('slug'));
            if ($slug === '') return new WP_Error('dvapi_slug', 'Thiếu slug', ['status' => 400]);
            $content = base64_decode((string) $r->get_param('content_b64'), true);
            if ($content === false || $content === '') return new WP_Error('dvapi_b64', 'Nội dung base64 lỗi hoặc rỗng', ['status' => 400]);
            $status = in_array($r->get_param('status'), ['publish', 'draft'], true) ? $r->get_param('status') : 'publish';
            $data = ['post_type' => 'post', 'post_name' => $slug, 'post_title' => wp_strip_all_tags((string) $r->get_param('title')),
                     'post_content' => $content, 'post_excerpt' => (string) $r->get_param('excerpt'), 'post_status' => $status];
            $old = get_page_by_path($slug, OBJECT, 'post');
            if ($old && sha1($old->post_content) !== (string) $r->get_param('base_sha1'))
                return new WP_Error('dvapi_conflict', 'Bài đã thay đổi – đọc lại rồi gửi base_sha1 mới', ['status' => 409, 'sha1' => sha1($old->post_content)]);
            kses_remove_filters();
            if ($old) {
                $data['ID'] = $old->ID;
                $id = wp_update_post(wp_slash($data), true);
            } else {
                $id = wp_insert_post(wp_slash($data), true);
            }
            kses_init_filters();
            if (is_wp_error($id)) return $id;
            $p = get_post($id);
            return ['ok' => true, 'id' => $id, 'slug' => $p->post_name, 'status' => $p->post_status, 'created' => !$old, 'url' => get_permalink($id)];
        }]);

    /* ---------- v3: dữ liệu ảnh & meta của bài, ảnh đại diện, đọc mã giao diện (chỉ đọc) ---------- */
    register_rest_route('dvapi/v1', '/meta', ['methods' => 'GET', 'permission_callback' => 'dvapi_perm',
        'callback' => function (WP_REST_Request $r) {
            $p = get_page_by_path(sanitize_title($r->get_param('slug')), OBJECT, 'post');
            if (!$p) return new WP_Error('dvapi_404', 'Không có bài', ['status' => 404]);
            $m = [];
            foreach (get_post_meta($p->ID) as $k => $v) { $m[$k] = is_array($v) && count($v) === 1 ? maybe_unserialize($v[0]) : $v; }
            $tid = get_post_thumbnail_id($p->ID);
            return ['id' => $p->ID, 'meta' => $m, 'thumbnail_id' => $tid, 'thumbnail_url' => $tid ? wp_get_attachment_url($tid) : null];
        }]);
    /* Ghi một meta: {slug, key, value}. Không cho ghi khoá bắt đầu bằng _wp hoặc _edit. */
    register_rest_route('dvapi/v1', '/meta', ['methods' => 'POST', 'permission_callback' => 'dvapi_perm',
        'callback' => function (WP_REST_Request $r) {
            $p = get_page_by_path(sanitize_title($r->get_param('slug')), OBJECT, 'post');
            if (!$p) return new WP_Error('dvapi_404', 'Không có bài', ['status' => 404]);
            $k = (string) $r->get_param('key');
            if ($k === '' || preg_match('/^_(wp|edit)/', $k)) return new WP_Error('dvapi_key', 'Khoá meta không được phép', ['status' => 403]);
            update_post_meta($p->ID, $k, wp_slash($r->get_param('value')));
            return ['ok' => true, 'id' => $p->ID, 'key' => $k];
        }]);
    /* Ảnh đại diện: {slug, url, alt}. Tải ảnh về thư viện Media (dùng lại nếu đã tải cùng url) rồi đặt làm ảnh đại diện. */
    register_rest_route('dvapi/v1', '/thumb', ['methods' => 'POST', 'permission_callback' => 'dvapi_perm',
        'callback' => function (WP_REST_Request $r) {
            $uid = (int) get_option(DVAPI_USER); if ($uid) wp_set_current_user($uid);
            $p = get_page_by_path(sanitize_title($r->get_param('slug')), OBJECT, 'post');
            if (!$p) return new WP_Error('dvapi_404', 'Không có bài', ['status' => 404]);
            $url = esc_url_raw((string) $r->get_param('url'));
            if (!preg_match('#^https://images\.unsplash\.com/#', $url)) return new WP_Error('dvapi_url', 'Chỉ nhận ảnh từ images.unsplash.com', ['status' => 400]);
            $found = get_posts(['post_type' => 'attachment', 'meta_key' => '_dvapi_src', 'meta_value' => $url, 'numberposts' => 1, 'fields' => 'ids']);
            if ($found) { $aid = $found[0]; }
            else {
                require_once ABSPATH . 'wp-admin/includes/media.php';
                require_once ABSPATH . 'wp-admin/includes/file.php';
                require_once ABSPATH . 'wp-admin/includes/image.php';
                $tmp = download_url($url, 60);
                if (is_wp_error($tmp)) return $tmp;
                $name = sanitize_file_name(($r->get_param('name') ?: $p->post_name) . '.jpg');
                $aid = media_handle_sideload(['name' => $name, 'tmp_name' => $tmp], $p->ID, (string) $r->get_param('alt'));
                if (is_wp_error($aid)) { @unlink($tmp); return $aid; }
                update_post_meta($aid, '_dvapi_src', $url);
            }
            if ($r->get_param('alt')) update_post_meta($aid, '_wp_attachment_image_alt', sanitize_text_field($r->get_param('alt')));
            set_post_thumbnail($p->ID, $aid);
            return ['ok' => true, 'id' => $p->ID, 'attachment_id' => $aid, 'url' => wp_get_attachment_url($aid), 'reused' => (bool) $found];
        }]);
    /* Đọc (chỉ đọc) file .php trong mu-plugins để xem giao diện lấy ảnh, tiêu đề từ đâu */
    register_rest_route('dvapi/v1', '/php', ['methods' => 'GET', 'permission_callback' => 'dvapi_perm',
        'callback' => function (WP_REST_Request $r) {
            $rel = ltrim(str_replace('\\', '/', (string) $r->get_param('path')), '/');
            if ($rel === '' || strpos($rel, '..') !== false || strtolower(pathinfo($rel, PATHINFO_EXTENSION)) !== 'php' || $rel === 'dv-claude-api.php')
                return new WP_Error('dvapi_path', 'Đường dẫn không hợp lệ', ['status' => 400]);
            $f = WPMU_PLUGIN_DIR . '/' . $rel; if (!is_file($f)) return new WP_Error('dvapi_404', 'Không có file', ['status' => 404]);
            $c = file_get_contents($f);
            $c = preg_replace("/(define\\s*\\(\\s*'[A-Z_]*(KEY|SALT|PASSWORD|SECRET|TOKEN)[A-Z_]*'\\s*,\\s*)'[^']*'/i", "$1'***'", $c);
            return ['path' => $rel, 'size' => strlen($c), 'content_b64' => base64_encode($c)];
        }]);
});

/* ---------- Trang quản trị: Công cụ → Khoá API Claude ---------- */
add_action('admin_menu', function () {
    add_management_page('Khoá API Claude', 'Khoá API Claude', 'manage_options', 'dvapi', 'dvapi_admin');
});
function dvapi_admin() {
    if (!current_user_can('manage_options')) return;
    $key = '';
    if (isset($_POST['dvapi_act']) && check_admin_referer('dvapi')) {
        if ($_POST['dvapi_act'] === 'tao') {
            $key = 'dv_' . bin2hex(random_bytes(24));
            update_option(DVAPI_OPT, hash('sha256', $key), false);
            update_option(DVAPI_USER, get_current_user_id(), false);
        } elseif ($_POST['dvapi_act'] === 'huy') {
            delete_option(DVAPI_OPT); delete_option(DVAPI_USER);
        }
    }
    $has = (bool) get_option(DVAPI_OPT);
    echo '<div class="wrap"><h1>Khoá API Claude</h1>';
    if ($key) {
        echo '<div class="notice notice-success"><p><b>Khoá mới (chỉ hiện 1 lần – chép ngay):</b></p><p><code style="font-size:15px;user-select:all">' . esc_html($key) . '</code></p>'
           . '<p>Dán khoá này vào ô bảo mật mà Claude hiện ra (tên header: <code>X-DV-Key</code>). Không dán vào khung chat.</p></div>';
    }
    echo '<p>Trạng thái: ' . ($has ? '<b style="color:green">Đang có khoá</b>' : '<b>Chưa có khoá</b>') . '</p><form method="post">';
    wp_nonce_field('dvapi');
    echo '<button class="button button-primary" name="dvapi_act" value="tao">' . ($has ? 'Tạo khoá mới (khoá cũ hết hiệu lực)' : 'Tạo khoá') . '</button> ';
    if ($has) echo '<button class="button" name="dvapi_act" value="huy" onclick="return confirm(\'Thu hồi khoá?\')">Thu hồi khoá</button>';
    echo '</form><p style="color:#666">API chỉ chạy qua https, chỉ đọc/ghi file .html .json .css .js .txt trong mu-plugins (tự sao lưu mỗi lần ghi vào mu-plugins/dvapi-sao-luu/) và dùng REST API WordPress với quyền quản trị.</p></div>';
}
