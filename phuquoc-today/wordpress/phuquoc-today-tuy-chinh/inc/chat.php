<?php
/**
 * Multilingual AI chat for guests (Claude API, key stored server-side only).
 * Admin: Cài đặt → Phú Quốc Today Chat. Endpoint: POST /wp-json/pqt/v1/chat
 */

if (!defined('ABSPATH')) {
    exit;
}

function pqt_chat_cfg()
{
    return wp_parse_args((array) get_option('pqt_chat', []), [
        'enabled'   => '1',
        'model'     => 'claude-haiku-5-5',
        'per_hour'  => '40',
        'per_day'   => '1500',
        'extra'     => '',
    ]);
}

/* ---------------- Admin page ---------------- */

add_action('admin_menu', function () {
    add_options_page('Phú Quốc Today Chat', 'Phú Quốc Today Chat', 'manage_options', 'phuquoc-today-chat', 'pqt_chat_page');
});

add_action('admin_init', function () {
    register_setting('pqt_chat', 'pqt_chat', [
        'sanitize_callback' => function ($in) {
            $c = pqt_chat_cfg();
            return [
                'enabled'  => empty($in['enabled']) ? '0' : '1',
                'model'    => sanitize_text_field($in['model'] ?? $c['model']) ?: 'claude-haiku-5-5',
                'per_hour' => (string) max(1, (int) ($in['per_hour'] ?? 40)),
                'per_day'  => (string) max(1, (int) ($in['per_day'] ?? 1500)),
                'extra'    => sanitize_textarea_field($in['extra'] ?? ''),
            ];
        },
    ]);
    register_setting('pqt_chat_key', 'pqt_ai_key', [
        'sanitize_callback' => function ($in) {
            $in = trim((string) $in);
            return $in === '' ? (string) get_option('pqt_ai_key', '') : sanitize_text_field($in);
        },
    ]);
});

function pqt_chat_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $c = pqt_chat_cfg();
    $has = get_option('pqt_ai_key', '') !== '';
    echo '<div class="wrap"><h1>Chat thông minh (AI) cho khách</h1>';
    echo '<h2>1. Khóa Claude API</h2><p>Lấy khóa tại <a href="https://console.anthropic.com/settings/keys" target="_blank" rel="noopener">console.anthropic.com</a> (cần nạp tiền vào tài khoản API). Khóa chỉ lưu trên máy chủ, không hiện ra trang web.</p>';
    echo '<form method="post" action="options.php">';
    settings_fields('pqt_chat_key');
    echo '<input type="password" name="pqt_ai_key" class="regular-text" autocomplete="off" placeholder="' . ($has ? 'Đã lưu khóa – dán khóa mới để thay' : 'sk-ant-...') . '">';
    submit_button('Lưu khóa');
    echo '</form><p>Trạng thái: <b>' . ($has ? 'đã có khóa' : 'chưa có khóa – khung chat chỉ hiện nút Zalo/WhatsApp') . '</b></p>';
    echo '<h2>2. Cài đặt</h2><form method="post" action="options.php">';
    settings_fields('pqt_chat');
    echo '<table class="form-table">';
    echo '<tr><th>Bật khung chat</th><td><label><input type="checkbox" name="pqt_chat[enabled]" value="1"' . checked($c['enabled'], '1', false) . '> Hiện trên web</label></td></tr>';
    echo '<tr><th>Model</th><td><input name="pqt_chat[model]" value="' . esc_attr($c['model']) . '" class="regular-text"></td></tr>';
    echo '<tr><th>Giới hạn mỗi khách / giờ</th><td><input type="number" name="pqt_chat[per_hour]" value="' . esc_attr($c['per_hour']) . '"></td></tr>';
    echo '<tr><th>Giới hạn toàn web / ngày</th><td><input type="number" name="pqt_chat[per_day]" value="' . esc_attr($c['per_day']) . '"></td></tr>';
    echo '<tr><th>Thông tin thêm cho trợ lý</th><td><textarea name="pqt_chat[extra]" rows="6" class="large-text" placeholder="Ví dụ: giờ nhận phòng, chính sách trẻ em, dịch vụ đưa đón… (không cần ghi giá)">' . esc_textarea($c['extra']) . '</textarea></td></tr>';
    echo '</table>';
    submit_button();
    echo '</form></div>';
}

/* ---------------- Knowledge ---------------- */

function pqt_chat_lang($l)
{
    $l = strtolower(substr((string) $l, 0, 2));
    return in_array($l, ['vi', 'en', 'ko', 'ru', 'zh'], true) ? $l : 'en';
}

function pqt_chat_articles($lang)
{
    $key = 'pqt_chat_kb_' . $lang;
    $kb = get_transient($key);
    if ($kb !== false) {
        return $kb;
    }
    $args = ['post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 80, 'orderby' => 'date', 'order' => 'DESC'];
    if (function_exists('pll_languages_list')) {
        $args['lang'] = $lang;
    }
    $lines = [];
    foreach (get_posts($args) as $p) {
        $ex = wp_strip_all_tags(get_the_excerpt($p));
        $lines[] = '- ' . get_the_title($p) . ' | ' . get_permalink($p) . ' | ' . mb_substr($ex, 0, 220);
    }
    $kb = implode("\n", $lines);
    set_transient($key, $kb, 6 * HOUR_IN_SECONDS);
    return $kb;
}

add_action('save_post_post', function () {
    foreach (['vi', 'en', 'ko', 'ru', 'zh'] as $l) {
        delete_transient('pqt_chat_kb_' . $l);
    }
});

function pqt_chat_system($lang)
{
    $o = function_exists('pqt_opts') ? pqt_opts() : [];
    $phone = $o['phone_show'] ?? '0904 567 009';
    $wa = $o['whatsapp'] ?? '84904567009';
    $zalo = $o['zalo'] ?? '0904567009';
    $c = pqt_chat_cfg();
    $names = ['vi' => 'Vietnamese', 'en' => 'English', 'ko' => 'Korean', 'ru' => 'Russian', 'zh' => 'Simplified Chinese'];
    return "You are the friendly travel assistant of Phú Quốc Today (phuquoc-today.com), a Phú Quốc island travel guide.\n"
        . "LANGUAGE: Always reply in the language the guest writes in. If unclear, use {$names[$lang]}.\n"
        . "STYLE: short, warm, practical. 2–6 sentences or a short list. Plain text, no markdown headings, no tables. You may include full URLs from the article list.\n"
        . "SCOPE: Phú Quốc travel (areas, beaches, attractions, food, weather, transport, itineraries, visas in general terms) and Golden Mountain Hotel.\n"
        . "FACTS – Golden Mountain Hotel Phú Quốc: 3-star, opened 2025, inside Grand World (Bãi Dài / Gành Dầu, north of the island), about 40 rooms, NO swimming pool, about 5 minutes' drive to Corona Casino and about 7 minutes to VinWonders / Vinpearl Safari. Website: https://goldenmountainhotel.com/vi/phuquoc\n"
        . "BOOKING / PRICES: You do not know prices or live availability and must never invent them. For rooms, prices, airport transfer or tours, ask the guest's dates and number of guests, then invite them to message the hotline {$phone} on Zalo (https://zalo.me/{$zalo}) or WhatsApp (https://wa.me/{$wa}). Never mention any staff member's name.\n"
        . "HONESTY: If you are not sure (opening hours, ticket prices, schedules, visa rules), say so and suggest checking the official source or the hotline. Do not make up facts.\n"
        . ($c['extra'] !== '' ? "EXTRA INFO FROM THE OWNER:\n" . $c['extra'] . "\n" : '')
        . "ARTICLES ON THIS SITE (title | url | summary) – recommend the most relevant 1–2 when helpful:\n" . pqt_chat_articles($lang);
}

/* ---------------- REST endpoint ---------------- */

add_action('rest_api_init', function () {
    register_rest_route('pqt/v1', '/chat', [
        'methods' => 'POST',
        'permission_callback' => '__return_true',
        'callback' => 'pqt_chat_handle',
    ]);
});

/** Without an AI key: answer by pointing to the site's own articles that best match the question. */
function pqt_chat_fold($t)
{
    $t = mb_strtolower(remove_accents((string) $t));
    $t = str_replace(['đ'], ['d'], $t);
    return preg_split('/[^\p{L}\p{N}]+/u', $t, -1, PREG_SPLIT_NO_EMPTY);
}

function pqt_chat_offline(WP_REST_Request $r)
{
    $lang = pqt_chat_lang($r->get_param('lang'));
    $msgs = (array) $r->get_param('messages');
    $last = '';
    foreach (array_reverse($msgs) as $m) {
        if (($m['role'] ?? '') === 'user') { $last = (string) ($m['content'] ?? ''); break; }
    }
    $stop = array_flip(['phu', 'quoc', 'the', 'and', 'for', 'what', 'how', 'where', 'nen', 'nao', 'gi', 'khong', 'co', 'la', 'cua', 'va', 'o', 'di', 'toi', 'minh', 'ban', 'cho', 'voi', 'nhung', 'cac', 'mot', 'is', 'in', 'to', 'of', 'a', 'i', 'my', 'do']);
    $q = array_values(array_filter(pqt_chat_fold($last), function ($w) use ($stop) { return !isset($stop[$w]) && mb_strlen($w) > 1; }));
    $hits = [];
    if ($q) {
        $args = ['post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 200, 'no_found_rows' => true];
        if (function_exists('pll_languages_list')) $args['lang'] = $lang;
        foreach (get_posts($args) as $p) {
            $title = pqt_chat_fold(get_the_title($p));
            $body = pqt_chat_fold(get_the_excerpt($p));
            $score = 0;
            foreach ($q as $w) {
                if (in_array($w, $title, true)) $score += 3;
                if (in_array($w, $body, true)) $score += 1;
            }
            if ($score > 0) $hits[] = [$score, get_the_title($p), get_permalink($p)];
        }
        usort($hits, function ($a, $b) { return $b[0] <=> $a[0]; });
        $hits = array_slice($hits, 0, 3);
    }
    $t = [
        'vi' => ['Mình gợi ý mấy bài trên trang có thể giúp bạn:', 'Mình chưa tìm thấy bài phù hợp. Bạn thử hỏi ngắn hơn (ví dụ: "Bãi Sao", "ăn hải sản", "lịch trình 3 ngày") nhé.', 'Cần hỏi phòng, tour hay giá cụ thể, bạn nhắn Zalo/WhatsApp 0904 567 009 để được trả lời nhanh.'],
        'en' => ['These articles on our site should help:', 'I could not find a matching article. Try a shorter question, e.g. "Sao Beach", "seafood" or "3-day itinerary".', 'For rooms, tours or exact prices, message us on WhatsApp/Zalo +84 904 567 009 for a quick reply.'],
        'ko' => ['도움이 될 만한 글을 찾았어요:', '맞는 글을 찾지 못했어요. "사오비치", "해산물", "3일 일정"처럼 짧게 물어봐 주세요.', '객실·투어·가격 문의는 WhatsApp/Zalo +84 904 567 009 로 연락 주세요.'],
        'ru' => ['Эти статьи на нашем сайте помогут:', 'Не нашёл подходящей статьи. Спросите короче, например «Бай Сао», «морепродукты», «маршрут на 3 дня».', 'По номерам, турам и ценам пишите в WhatsApp/Zalo +84 904 567 009.'],
        'zh' => ['以下站内文章可能对您有帮助：', '暂未找到相关文章，请换个简短的问法，例如“星沙滩”“海鲜”“三日行程”。', '咨询房间、行程或价格，请通过 WhatsApp/Zalo +84 904 567 009 联系我们。'],
    ][$lang];
    if ($hits) {
        $lines = [$t[0]];
        foreach ($hits as $h) $lines[] = '• [' . str_replace(['[', ']'], ['(', ')'], $h[1]) . '](' . $h[2] . ')';
        $reply = implode("\n", $lines);
    } else {
        $reply = $t[1];
    }
    return new WP_REST_Response(['ok' => true, 'reply' => $reply, 'mode' => 'search'], 200);
}

function pqt_chat_handle(WP_REST_Request $r)
{
    $c = pqt_chat_cfg();
    $key = (string) get_option('pqt_ai_key', '');
    if ($c['enabled'] !== '1') {
        return new WP_REST_Response(['ok' => false, 'error' => 'offline'], 200);
    }
    if ($key === '') {
        return pqt_chat_offline($r);
    }
    $ip = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . wp_salt());
    $hk = 'pqt_chat_h_' . substr($ip, 0, 20);
    $n = (int) get_transient($hk);
    if ($n >= (int) $c['per_hour']) {
        return new WP_REST_Response(['ok' => false, 'error' => 'limit'], 200);
    }
    $dk = 'pqt_chat_d_' . gmdate('Ymd');
    $dn = (int) get_option($dk, 0);
    if ($dn >= (int) $c['per_day']) {
        return new WP_REST_Response(['ok' => false, 'error' => 'limit'], 200);
    }
    $lang = pqt_chat_lang($r->get_param('lang'));
    $msgs = [];
    foreach (array_slice((array) $r->get_param('messages'), -10) as $m) {
        $role = ($m['role'] ?? '') === 'assistant' ? 'assistant' : 'user';
        $text = mb_substr(trim(wp_strip_all_tags((string) ($m['content'] ?? ''))), 0, 800);
        if ($text === '') {
            continue;
        }
        if ($msgs && end($msgs)['role'] === $role) {
            $msgs[count($msgs) - 1]['content'] .= "\n" . $text;
        } else {
            $msgs[] = ['role' => $role, 'content' => $text];
        }
    }
    while ($msgs && $msgs[0]['role'] !== 'user') {
        array_shift($msgs);
    }
    if (!$msgs || end($msgs)['role'] !== 'user') {
        return new WP_REST_Response(['ok' => false, 'error' => 'empty'], 400);
    }
    set_transient($hk, $n + 1, HOUR_IN_SECONDS);
    update_option($dk, $dn + 1, false);
    delete_option('pqt_chat_d_' . gmdate('Ymd', time() - 2 * DAY_IN_SECONDS));

    $res = wp_remote_post('https://api.anthropic.com/v1/messages', [
        'timeout' => 40,
        'headers' => ['x-api-key' => $key, 'anthropic-version' => '2023-06-01', 'content-type' => 'application/json'],
        'body' => wp_json_encode([
            'model' => $c['model'],
            'max_tokens' => 700,
            'system' => pqt_chat_system($lang),
            'messages' => $msgs,
        ]),
    ]);
    if (is_wp_error($res)) {
        return new WP_REST_Response(['ok' => false, 'error' => 'network'], 200);
    }
    $code = wp_remote_retrieve_response_code($res);
    $body = json_decode(wp_remote_retrieve_body($res), true);
    if ($code !== 200 || empty($body['content'])) {
        update_option('pqt_chat_last_error', $code . ' ' . substr(wp_remote_retrieve_body($res), 0, 300), false);
        return new WP_REST_Response(['ok' => false, 'error' => 'api'], 200);
    }
    $out = '';
    foreach ($body['content'] as $b) {
        if (($b['type'] ?? '') === 'text') {
            $out .= $b['text'];
        }
    }
    return new WP_REST_Response(['ok' => true, 'reply' => trim($out)], 200);
}

/* ---------------- Front-end widget ---------------- */

function pqt_chat_strings($lang)
{
    $s = [
        'vi' => ['title' => 'Phú Quốc – hỏi gì cũng được', 'hi' => 'Xin chào! Mình có thể giúp gì cho chuyến đi Phú Quốc của bạn? Hỏi mình về chỗ ở, điểm chơi, ăn uống, thời tiết… bằng bất kỳ ngôn ngữ nào.', 'ph' => 'Nhập câu hỏi…', 'send' => 'Gửi', 'open' => 'Chat với chúng tôi', 'err' => 'Xin lỗi, trợ lý đang bận. Bạn nhắn Zalo hoặc WhatsApp giúp nhé:', 'limit' => 'Bạn đã hỏi khá nhiều, nhắn Zalo hoặc WhatsApp để được hỗ trợ tiếp nhé:', 'q' => ['Nên ở khu nào?', 'Golden Mountain Hotel', 'Lịch trình 3 ngày']],
        'en' => ['title' => 'Phu Quoc – ask us anything', 'hi' => 'Hi! How can we help with your Phu Quoc trip? Ask about where to stay, things to do, food, weather… in any language.', 'ph' => 'Type your question…', 'send' => 'Send', 'open' => 'Chat with us', 'err' => 'Sorry, the assistant is busy. Please message us on Zalo or WhatsApp:', 'limit' => 'You have asked a lot – please continue on Zalo or WhatsApp:', 'q' => ['Where should I stay?', 'Golden Mountain Hotel', '3-day itinerary']],
        'ko' => ['title' => '푸꾸옥, 무엇이든 물어보세요', 'hi' => '안녕하세요! 푸꾸옥 여행에 대해 무엇이든 물어보세요. 숙소, 볼거리, 음식, 날씨 등 어떤 언어로도 답해 드려요.', 'ph' => '질문을 입력하세요…', 'send' => '보내기', 'open' => '채팅 문의', 'err' => '죄송합니다. 잠시 후 다시 시도하시거나 Zalo/WhatsApp으로 문의해 주세요:', 'limit' => '질문이 많아요. Zalo/WhatsApp으로 이어서 문의해 주세요:', 'q' => ['어디에 묵을까요?', 'Golden Mountain Hotel', '3일 일정 추천']],
        'ru' => ['title' => 'Фукуок – спрашивайте о чём угодно', 'hi' => 'Здравствуйте! Чем помочь с поездкой на Фукуок? Спрашивайте о жилье, пляжах, еде, погоде — на любом языке.', 'ph' => 'Ваш вопрос…', 'send' => 'Отправить', 'open' => 'Написать нам', 'err' => 'Извините, ассистент занят. Напишите нам в Zalo или WhatsApp:', 'limit' => 'Вопросов много — продолжим в Zalo или WhatsApp:', 'q' => ['Где лучше жить?', 'Golden Mountain Hotel', 'Маршрут на 3 дня']],
        'zh' => ['title' => '富国岛，有问必答', 'hi' => '您好！关于富国岛旅行有什么可以帮您？住宿、景点、美食、天气……任何语言都可以问。', 'ph' => '请输入问题…', 'send' => '发送', 'open' => '在线咨询', 'err' => '抱歉，助手暂时繁忙。请通过 Zalo 或 WhatsApp 联系我们：', 'limit' => '提问较多，请通过 Zalo 或 WhatsApp 继续咨询：', 'q' => ['住哪个区域好？', 'Golden Mountain Hotel', '3天行程推荐']],
    ];
    return $s[$lang] ?? $s['en'];
}

add_action('wp_footer', function () {
    if (is_admin() || pqt_chat_cfg()['enabled'] !== '1') {
        return;
    }
    $lang = pqt_chat_lang(function_exists('pll_current_language') ? pll_current_language() : get_locale());
    $s = pqt_chat_strings($lang);
    $o = function_exists('pqt_opts') ? pqt_opts() : [];
    $cfg = [
        'api' => esc_url_raw(rest_url('pqt/v1/chat')),
        'lang' => $lang,
        's' => $s,
        'ai' => get_option('pqt_ai_key', '') !== '',
        'zalo' => 'https://zalo.me/' . ($o['zalo'] ?? '0904567009'),
        'wa' => 'https://wa.me/' . ($o['whatsapp'] ?? '84904567009'),
        'phone' => $o['phone_show'] ?? '0904 567 009',
    ];
    ?>
<div class="pqc" id="pqc" data-open="0">
  <button class="pqc__fab" type="button" aria-controls="pqc-panel" aria-expanded="false">
    <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M12 3C6.5 3 2 6.9 2 11.6c0 2.4 1.2 4.6 3.1 6.1L4.4 21l3.7-1.9c1.2.4 2.5.6 3.9.6 5.5 0 10-3.9 10-8.6S17.5 3 12 3Z"/></svg>
    <span><?php echo esc_html($s['open']); ?></span>
  </button>
  <section class="pqc__panel" id="pqc-panel" role="dialog" aria-label="<?php echo esc_attr($s['title']); ?>" hidden>
    <header class="pqc__head"><b><?php echo esc_html($s['title']); ?></b><button type="button" class="pqc__x" aria-label="Close">×</button></header>
    <div class="pqc__log" aria-live="polite"></div>
    <div class="pqc__quick"></div>
    <form class="pqc__form"><input type="text" maxlength="800" placeholder="<?php echo esc_attr($s['ph']); ?>" aria-label="<?php echo esc_attr($s['ph']); ?>"><button type="submit"><?php echo esc_html($s['send']); ?></button></form>
  </section>
</div>
<style>
.pqc{position:fixed;right:18px;bottom:18px;z-index:9999;font-family:inherit}
.pqc__fab{display:flex;align-items:center;gap:8px;border:0;border-radius:999px;padding:12px 18px;background:#f47b20;color:#fff;font-weight:600;font-size:14px;box-shadow:0 8px 24px rgba(5,20,40,.28);cursor:pointer}
.pqc__fab:hover{background:#e06a12}
.pqc[data-open="1"] .pqc__fab{display:none}
.pqc__panel{width:min(380px,calc(100vw - 24px));height:min(560px,calc(100vh - 100px));background:#fff;border-radius:16px;box-shadow:0 16px 48px rgba(5,20,40,.32);display:flex;flex-direction:column;overflow:hidden}
.pqc__panel[hidden]{display:none}
.pqc__head{display:flex;justify-content:space-between;align-items:center;padding:14px 16px;background:#0a2a52;color:#fff;font-size:15px}
.pqc__x{background:none;border:0;color:#fff;font-size:26px;line-height:1;cursor:pointer}
.pqc__log{flex:1;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:10px;background:#f3f6fa}
.pqc__m{max-width:86%;padding:10px 13px;border-radius:14px;font-size:14px;line-height:1.5;white-space:pre-wrap;word-wrap:break-word;color:#0b1f3a}
.pqc__m--a{background:#fff;border:1px solid #d5dfea;align-self:flex-start;border-bottom-left-radius:4px}
.pqc__m--u{background:#0a2a52;color:#fff;align-self:flex-end;border-bottom-right-radius:4px}
.pqc__m a{color:#e06a12;text-decoration:underline}
.pqc__m--typing{color:#5f6f84;font-style:italic}
.pqc__quick{display:flex;flex-wrap:wrap;gap:6px;padding:8px 12px 0}
.pqc__quick button{border:1px solid #d5dfea;background:#fff;border-radius:999px;padding:6px 10px;font-size:12.5px;cursor:pointer;color:#0a2a52}
.pqc__form{display:flex;gap:8px;padding:10px 12px}
.pqc__form input{flex:1;min-width:0;border:1px solid #d5dfea;border-radius:10px;padding:10px 12px;font-size:16px}
.pqc__form button{border:0;border-radius:10px;padding:0 14px;background:#f47b20;color:#fff;font-weight:600;cursor:pointer}
.pqc__foot{display:flex;gap:12px;align-items:center;padding:8px 14px 12px;font-size:12.5px;color:#5f6f84;border-top:1px solid #e6edf5}
.pqc__foot a{color:#0a2a52;font-weight:600}
@media (max-width:560px){.pqc{right:12px;bottom:12px}.pqc__fab span{display:none}.pqc__fab{padding:14px}}
</style>
<script>
(function(){
  var C=<?php echo wp_json_encode($cfg); ?>,root=document.getElementById('pqc');if(!root)return;
  var fab=root.querySelector('.pqc__fab'),panel=root.querySelector('.pqc__panel'),log=root.querySelector('.pqc__log'),
      form=root.querySelector('.pqc__form'),input=form.querySelector('input'),quick=root.querySelector('.pqc__quick'),busy=false,
      KEY='pqc_'+C.lang,hist=[];
  try{hist=JSON.parse(sessionStorage.getItem(KEY)||'[]')}catch(e){}
  function esc(t){return t.replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
  function link(t){var k=[];t=esc(t).replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g,function(_,a,u){k.push('<a href="'+u+'" target="_blank" rel="noopener">'+a+'</a>');return '\u0001'+(k.length-1)+'\u0001'});
    t=t.replace(/\*\*(.+?)\*\*/g,'<b>$1</b>').replace(/(https?:\/\/[^\s<)]+[^\s<).,!?;:])/g,'<a href="$1" target="_blank" rel="noopener">$1</a>');
    return t.replace(/\u0001(\d+)\u0001/g,function(_,i){return k[+i]})}
  function add(role,text,cls){var d=document.createElement('div');d.className='pqc__m pqc__m--'+(role==='user'?'u':'a')+(cls?' '+cls:'');d.innerHTML=link(text);log.appendChild(d);log.scrollTop=log.scrollHeight;return d}
  function save(){try{sessionStorage.setItem(KEY,JSON.stringify(hist.slice(-20)))}catch(e){}}
  function contact(msg){add('assistant',msg+'\nZalo: '+C.zalo+'\nWhatsApp: '+C.wa)}
  function render(){log.innerHTML='';add('assistant',C.s.hi);hist.forEach(function(m){add(m.role,m.content)});
    quick.innerHTML='';if(!hist.length){C.s.q.forEach(function(q){var b=document.createElement('button');b.type='button';b.textContent=q;b.onclick=function(){send(q)};quick.appendChild(b)})}}
  function open(v){root.dataset.open=v?'1':'0';panel.hidden=!v;fab.setAttribute('aria-expanded',v?'true':'false');if(v){render();input.focus()}}
  function send(text){text=(text||'').trim();if(!text||busy)return;busy=true;quick.innerHTML='';
    hist.push({role:'user',content:text});add('user',text);save();input.value='';
    var t=add('assistant','…','pqc__m--typing');
    fetch(C.api,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({lang:C.lang,messages:hist})})
      .then(function(r){return r.json()}).then(function(j){t.remove();
        if(j&&j.ok){hist.push({role:'assistant',content:j.reply});add('assistant',j.reply);save()}
        else contact(j&&j.error==='limit'?C.s.limit:C.s.err)})
      .catch(function(){t.remove();contact(C.s.err)}).then(function(){busy=false})}
  fab.addEventListener('click',function(){open(true)});
  root.querySelector('.pqc__x').addEventListener('click',function(){open(false)});
  form.addEventListener('submit',function(e){e.preventDefault();send(input.value)});
})();
</script>
    <?php
}, 50);

/* ---------------- Mirror Wikimedia photos locally (admin token) ---------------- */
add_action('rest_api_init', function () {
    register_rest_route('pqt/v1', '/mirror-images', [
        'methods' => 'POST',
        'permission_callback' => function () {
            return current_user_can('manage_options');
        },
        'callback' => function (WP_REST_Request $r) {
            if (!function_exists('ds_images') || !function_exists('ds_img_remote')) {
                return new WP_Error('no_theme', 'Theme helpers missing', ['status' => 400]);
            }
            $urls = [];
            foreach (array_keys(ds_images()) as $k) {
                foreach ([500, 960, 1280, 1920] as $w) {
                    $urls[ds_img_remote($k, $w)] = 1;
                }
            }
            foreach ((array) $r->get_param('extra') as $u) {
                if (is_string($u) && strpos($u, 'https://upload.wikimedia.org/') === 0) {
                    $urls[$u] = 1;
                }
            }
            $urls = array_keys($urls);
            $off = (int) $r->get_param('offset');
            $lim = max(1, min(40, (int) ($r->get_param('limit') ?: 20)));
            $up = wp_upload_dir();
            $dir = trailingslashit($up['basedir']) . 'pq-img/';
            wp_mkdir_p($dir);
            $done = 0; $skip = 0; $fail = [];
            foreach (array_slice($urls, $off, $lim) as $u) {
                $path = $dir . md5($u) . '.' . (preg_match('/\.png$/i', $u) ? 'png' : 'jpg');
                if (file_exists($path)) { $skip++; continue; }
                $res = wp_remote_get($u, ['timeout' => 40, 'user-agent' => 'PhuQuocToday/1.0 (https://phuquoc-today.com) WordPress']);
                $code = is_wp_error($res) ? 0 : wp_remote_retrieve_response_code($res);
                $body = is_wp_error($res) ? '' : wp_remote_retrieve_body($res);
                if ($code === 200 && strlen($body) > 2000) {
                    file_put_contents($path, $body);
                    $done++;
                } else {
                    $fail[] = $code;
                }
                usleep(300000);
            }
            return ['total' => count($urls), 'offset' => $off, 'saved' => $done, 'skipped' => $skip, 'failed' => $fail];
        },
    ]);
});


/* Compress mirrored photos: cap at 1920px, quality ~74, and make 500/960/1280 copies. */
add_action('rest_api_init', function () {
    register_rest_route('pqt/v1', '/compress-images', [
        'methods' => 'POST',
        'permission_callback' => function () { return current_user_can('manage_options'); },
        'callback' => function (WP_REST_Request $r) {
            @set_time_limit(280);
            $up = wp_upload_dir();
            $dir = trailingslashit($up['basedir']) . 'pq-img/';
            $all = (bool) $r->get_param('all');
            $files = array_values(array_filter(glob($dir . '*.jpg') ?: [], function ($f) use ($all) { return $all || !preg_match('/-w\d+\.jpg$/', $f); }));
            sort($files);
            $off = max(0, (int) $r->get_param('offset'));
            $lim = min(20, max(1, (int) ($r->get_param('limit') ?: 8)));
            $out = ['total' => count($files), 'offset' => $off, 'done' => [], 'errors' => []];
            foreach (array_slice($files, $off, $lim) as $f) {
                $before = filesize($f);
                $ed = wp_get_image_editor($f);
                if (is_wp_error($ed)) { $out['errors'][] = basename($f); continue; }
                $sz = $ed->get_size();
                $w = (int) $sz['width'];
                $made = [];
                foreach ([1280, 960, 500] as $step) {
                    $vf = preg_replace('/\.jpg$/', '-w' . $step . '.jpg', $f);
                    if ($w > $step * 1.15 && !file_exists($vf)) {
                        $e2 = wp_get_image_editor($f);
                        if (!is_wp_error($e2)) {
                            $e2->resize($step, null, false);
                            $e2->set_quality($step <= 500 ? 70 : 72);
                            $res = $e2->save($vf, 'image/jpeg');
                            if (!is_wp_error($res)) $made[] = $step;
                        }
                    }
                }
                $q = (int) ($r->get_param('q') ?: 74);
                $thr = (int) ($r->get_param('min_bytes') ?: 450000);
                if ($w > 1920 || $before > $thr) {
                    if ($w > 1920) $ed->resize(1920, null, false);
                    $ed->set_quality($q);
                    $tmp = $f . '.tmp.jpg';
                    $res = $ed->save($tmp, 'image/jpeg');
                    if (!is_wp_error($res) && file_exists($tmp) && filesize($tmp) < $before) {
                        rename($tmp, $f);
                    } elseif (file_exists($tmp)) {
                        unlink($tmp);
                    }
                }
                clearstatcache();
                $out['done'][] = [basename($f), $w, round($before / 1024), round(filesize($f) / 1024), $made];
            }
            return $out;
        },
    ]);
});

/* WebP copies of mirrored photos (served by the theme when present; much smaller than JPEG). */
add_action('rest_api_init', function () {
    register_rest_route('pqt/v1', '/webp-images', [
        'methods' => 'POST',
        'permission_callback' => function () { return current_user_can('manage_options'); },
        'callback' => function (WP_REST_Request $r) {
            @set_time_limit(280);
            if (!wp_image_editor_supports(['mime_type' => 'image/webp'])) return new WP_Error('nowebp', 'Server cannot write WebP', ['status' => 500]);
            $dir = trailingslashit(wp_upload_dir()['basedir']) . 'pq-img/';
            $files = glob($dir . '*.jpg') ?: [];
            sort($files);
            $off = max(0, (int) $r->get_param('offset'));
            $lim = min(40, max(1, (int) ($r->get_param('limit') ?: 20)));
            $q = (int) ($r->get_param('q') ?: 70);
            $out = ['total' => count($files), 'offset' => $off, 'made' => 0, 'kb_jpg' => 0, 'kb_webp' => 0, 'errors' => []];
            foreach (array_slice($files, $off, $lim) as $f) {
                $wf = preg_replace('/\.jpg$/', '.webp', $f);
                if (file_exists($wf) && filemtime($wf) >= filemtime($f)) continue;
                $ed = wp_get_image_editor($f);
                if (is_wp_error($ed)) { $out['errors'][] = basename($f); continue; }
                $ed->set_quality($q);
                $res = $ed->save($wf, 'image/webp');
                if (is_wp_error($res) || !file_exists($wf)) { $out['errors'][] = basename($f); continue; }
                if (filesize($wf) >= filesize($f)) { unlink($wf); continue; }
                $out['made']++; $out['kb_jpg'] += round(filesize($f) / 1024); $out['kb_webp'] += round(filesize($wf) / 1024);
            }
            return $out;
        },
    ]);
});


/* Hourly: mirror Wikimedia photos that pages used before a local copy existed (queued by the theme). */
add_action('init', function () {
    if (!wp_next_scheduled('pqt_mirror_queue_run')) wp_schedule_event(time() + 300, 'hourly', 'pqt_mirror_queue_run');
});
add_action('pqt_mirror_queue_run', function () {
    $q = (array) get_option('pqt_mirror_queue', []);
    if (!$q) return;
    @set_time_limit(240);
    $dir = trailingslashit(wp_upload_dir()['basedir']) . 'pq-img/';
    wp_mkdir_p($dir);
    $saved = 0; $tries = 0;
    foreach (array_keys($q) as $u) {
        $path = $dir . md5($u) . '.' . (preg_match('/\.png$/i', $u) ? 'png' : 'jpg');
        if (file_exists($path)) { unset($q[$u]); continue; }
        if (++$tries > 15) break;
        $res = wp_remote_get($u, ['timeout' => 40, 'user-agent' => 'PhuQuocToday/1.0 (https://phuquoc-today.com) WordPress']);
        $code = is_wp_error($res) ? 0 : wp_remote_retrieve_response_code($res);
        $body = is_wp_error($res) ? '' : wp_remote_retrieve_body($res);
        if ($code === 200 && strlen($body) > 2000) { file_put_contents($path, $body); unset($q[$u]); $saved++; }
        elseif ($code === 429) break;
        elseif ($code === 404) unset($q[$u]);
        sleep(3);
    }
    update_option('pqt_mirror_queue', $q, false);
    if ($saved) do_action('litespeed_purge_all');
});
