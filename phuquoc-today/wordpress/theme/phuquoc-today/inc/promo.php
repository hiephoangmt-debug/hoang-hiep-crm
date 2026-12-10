<?php
/**
 * Soft promotion: articles no longer carry a fixed hotline / hotel sentence.
 * Instead, roughly one article in three shows a small banner part-way through,
 * rotating between a few messages. The hotel's own article keeps its text.
 */
if (!defined('ABSPATH')) exit;

function ds_promo_is_hotel_post($post = null)
{
    $post = get_post($post);
    return $post && strpos($post->post_name, 'golden-mountain') === 0;
}

/** Remove the fixed "contact our hotline / Golden Mountain" paragraphs written into older articles. */
function ds_promo_strip($html)
{
    return preg_replace_callback('#<p\b[^>]*>.*?</p>#su', function ($m) {
        $t = wp_strip_all_tags($m[0]);
        if (preg_match('/0904\s?567\s?009|84904567009|Golden Mountain/u', $t)) return '';
        return $m[0];
    }, $html);
}

function ds_promo_texts($lang)
{
    $all = [
        'vi' => ['tag' => 'Gợi ý chỗ nghỉ', 'cta' => 'Nhắn Zalo hỏi phòng', 'items' => [
            ['Ở ngay trong Grand World', 'Khách sạn mới, đi bộ ra phố đêm và show bên kênh, cách VinWonders vài phút xe.'],
            ['Chơi Bắc đảo, ngủ gần Bắc đảo', 'Đỡ chạy xe đường dài mỗi tối: chọn chỗ nghỉ quanh Gành Dầu – Grand World.'],
            ['Cần hỏi nhanh về phòng dịp lễ?', 'Nhắn một tin, chúng tôi kiểm tra phòng trống và gợi ý theo ngày bạn đi.'],
        ]],
        'en' => ['tag' => 'Where to stay', 'cta' => 'Ask on WhatsApp', 'items' => [
            ['Stay right inside Grand World', 'A new hotel a short walk from the night streets and canal shows, minutes from VinWonders.'],
            ['Exploring the north? Sleep in the north', 'Skip the long evening rides: base yourself around Ganh Dau and Grand World.'],
            ['Travelling over the holidays?', 'Send one message and we will check availability for your dates.'],
        ]],
        'ko' => ['tag' => '숙소 추천', 'cta' => 'WhatsApp 문의', 'items' => [
            ['그랜드월드 안에서 머물기', '야시장 거리와 운하 쇼까지 걸어서, 빈원더스까지 차로 몇 분 거리의 새 호텔.'],
            ['북부를 여행한다면 북부에서 숙박', '매일 밤 긴 이동 없이 건저우·그랜드월드 주변에 숙소를 잡으세요.'],
            ['연휴 여행 객실이 궁금하다면', '메시지 한 번이면 날짜에 맞춰 빈 객실을 확인해 드립니다.'],
        ]],
        'ru' => ['tag' => 'Где остановиться', 'cta' => 'Написать в WhatsApp', 'items' => [
            ['Жить прямо в Grand World', 'Новый отель в шаге от ночных улиц и шоу на канале, в нескольких минутах от VinWonders.'],
            ['Север острова — ночуйте на севере', 'Без долгих поездок по вечерам: остановитесь у Ганьзау и Grand World.'],
            ['Едете в праздники?', 'Одно сообщение — и мы проверим свободные номера на ваши даты.'],
        ]],
        'zh' => ['tag' => '住宿推荐', 'cta' => 'WhatsApp 咨询', 'items' => [
            ['就住在珍珠岛大世界里', '新酒店，步行可达夜市街与运河表演，距 VinWonders 几分钟车程。'],
            ['玩北岛，就住北岛', '免去每晚长途奔波：住在 Gành Dầu 与大世界一带。'],
            ['假期出行想问房？', '发一条消息，我们按您的日期查询空房。'],
        ]],
    ];
    return $all[$lang] ?? $all['en'];
}

function ds_promo_banner($post_id)
{
    $lang = ds_lang();
    $t = ds_promo_texts($lang);
    $item = $t['items'][$post_id % count($t['items'])];
    $c = ds_contact();
    $wa = $c['whatsapp'] ? 'https://wa.me/' . preg_replace('/\D/', '', $c['whatsapp']) : '';
    $zl = $c['zalo'] ? 'https://zalo.me/' . preg_replace('/\D/', '', $c['zalo']) : '';
    $href = ($lang === 'vi' && $zl) ? $zl : ($wa ?: $zl);
    if (!$href) return '';
    $img = function_exists('ds_img_url') ? ds_img_url('grandworld', 960) : '';
    ob_start(); ?>
<aside class="promo" aria-label="<?php echo esc_attr($t['tag']); ?>">
  <?php if ($img) : ?><div class="promo__img" style="background-image:url('<?php echo esc_url($img); ?>')"></div><?php endif; ?>
  <div class="promo__body">
    <span class="promo__tag"><?php echo esc_html($t['tag']); ?></span>
    <strong class="promo__title"><?php echo esc_html($item[0]); ?></strong>
    <span class="promo__text"><?php echo esc_html($item[1]); ?></span>
    <a class="promo__btn" href="<?php echo esc_url($href); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html($t['cta']); ?> →</a>
  </div>
</aside>
<?php
    return ob_get_clean();
}

add_filter('the_content', function ($html) {
    if (!is_singular('post') || !in_the_loop() || !is_main_query()) return $html;
    $id = get_the_ID();
    if (ds_promo_is_hotel_post($id)) return $html;
    $html = ds_promo_strip($html);
    // Show on about one article in three, never on news.
    if (has_category(['news', 'news-vi', 'news-ko', 'news-ru', 'news-zh'], $id)) return $html;
    if ($id % 3 !== 0) return $html;
    $banner = ds_promo_banner($id);
    if (!$banner) return $html;
    // Before the third H2, or before the last one if there are fewer.
    if (preg_match_all('#<h2\b#i', $html, $m, PREG_OFFSET_CAPTURE) && count($m[0]) >= 2) {
        $pos = $m[0][min(2, count($m[0]) - 1)][1];
        return substr($html, 0, $pos) . $banner . substr($html, $pos);
    }
    return $html . $banner;
}, 20);


function ds_fly_texts($lang)
{
    $all = [
        'vi' => ['Đặt vé máy bay đi Phú Quốc', 'Nội địa & quốc tế · báo giá nhanh 7:00–22:00', 'Xem giá vé'],
        'en' => ['Book flights to Phu Quoc', 'Domestic & international · quick quotes 7am–10pm', 'Check fares'],
        'ko' => ['푸꾸옥 항공권 예약', '국내선·국제선 · 7:00–22:00 빠른 견적', '요금 보기'],
        'ru' => ['Авиабилеты на Фукуок', 'Внутренние и международные · быстрый расчёт 7:00–22:00', 'Узнать цены'],
        'zh' => ['预订飞往富国岛的机票', '国内及国际航线 · 7:00–22:00 快速报价', '查看票价'],
    ];
    return $all[$lang] ?? $all['en'];
}

function ds_fly_banner()
{
    if (!function_exists('ds_flights_url')) return '';
    $lang = ds_lang();
    $t = ds_fly_texts($lang);
    $ph = preg_replace('/\D/', '', ds_flight_phone());
    $intl = '84' . ltrim($ph, '0');
    $zl = 'https://zalo.me/' . $ph;
    $wa = 'https://wa.me/' . $intl;
    ob_start(); ?>
<aside class="flybar" aria-label="<?php echo esc_attr($t[0]); ?>">
  <a class="flybar__main" href="<?php echo esc_url(ds_flights_url()); ?>">
    <span class="flybar__plane" aria-hidden="true">✈</span>
    <span class="flybar__txt"><strong><?php echo esc_html($t[0]); ?></strong><small><?php echo esc_html($t[1]); ?></small></span>
  </a>
  <span class="flybar__btns">
    <?php if ($lang === 'vi') : ?><a class="flybar__b flybar__b--zl" href="<?php echo esc_url($zl); ?>" target="_blank" rel="noopener nofollow">Zalo</a><?php endif; ?>
    <a class="flybar__b flybar__b--wa" href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener nofollow">WhatsApp</a>
    <a class="flybar__b flybar__b--go" href="<?php echo esc_url(ds_flights_url()); ?>"><?php echo esc_html($t[2]); ?> →</a>
  </span>
</aside>
<?php
    return ob_get_clean();
}

/* Occasional flight banner: about one article in four that has no stay banner, news included. */
add_filter('the_content', function ($html) {
    if (!is_singular('post') || !in_the_loop() || !is_main_query()) return $html;
    $id = get_the_ID();
    if (ds_promo_is_hotel_post($id) || (crc32((string) get_post_field('post_name', $id)) % 4) !== 1) return $html;
    if ($id % 3 === 0 && !has_category(['news', 'news-vi', 'news-ko', 'news-ru', 'news-zh'], $id)) return $html;
    $b = ds_fly_banner();
    if (!$b) return $html;
    if (preg_match_all('#<h2\b#i', $html, $m, PREG_OFFSET_CAPTURE) && count($m[0]) >= 3) {
        $pos = $m[0][1][1];
        return substr($html, 0, $pos) . $b . substr($html, $pos);
    }
    return $html . $b;
}, 21);

/* Give article photos a srcset of the smaller compressed copies, so phones load ~500–960px files. */
add_filter('the_content', function ($html) {
    $up = wp_upload_dir(null, false);
    $base = trailingslashit($up['baseurl']) . 'pq-img/';
    $dir = trailingslashit($up['basedir']) . 'pq-img/';
    return preg_replace_callback('#<img\b([^>]*?)\ssrc="(' . preg_quote($base, '#') . '([0-9a-f]{32})\.jpg)(?:\?v=\d+)?"([^>]*)>#i', function ($m) use ($base, $dir) {
        if (stripos($m[0], 'srcset=') !== false) return $m[0];
        $set = [];
        foreach ([500, 960, 1280] as $w) {
            if (file_exists($dir . $m[3] . '-w' . $w . '.jpg')) $set[] = $base . $m[3] . '-w' . $w . '.jpg?v=2 ' . $w . 'w';
        }
        if (!$set) return $m[0];
        $set[] = $m[2] . '?v=2 1920w';
        $lazy = stripos($m[0], 'loading=') === false ? ' loading="lazy" decoding="async"' : '';
        return '<img' . $m[1] . ' src="' . $m[2] . '?v=2" srcset="' . esc_attr(implode(', ', $set)) . '" sizes="(max-width: 760px) 100vw, 760px"' . $m[4] . $lazy . '>';
    }, $html);
}, 30);

/* Serve locally mirrored copies of Wikimedia images written inline in article HTML. */
add_filter('the_content', function ($html) {
    if (strpos($html, 'upload.wikimedia.org') === false || !function_exists('ds_img_local')) return $html;
    return preg_replace_callback('#(<img\b[^>]*\bsrc=")(https://upload\.wikimedia\.org/[^"]+)(")#i', function ($m) {
        $u = html_entity_decode($m[2]);
        $local = ds_img_local($u, 1280);
        return $m[1] . esc_url($local) . $m[3];
    }, $html);
}, 25);


/* Pinned ("ghim") articles: WordPress sticky posts in the current language, shown first. */
function ds_pinned_posts()
{
    $ids = array_map('intval', (array) get_option('sticky_posts', []));
    if (!$ids) return [];
    return get_posts(['post_type' => 'post', 'post__in' => $ids, 'posts_per_page' => 2, 'lang' => ds_lang(), 'orderby' => 'post__in', 'no_found_rows' => true]);
}

/* On the first page of a category/home listing, move pinned articles to the top. */
add_filter('the_posts', function ($posts, $q) {
    if (is_admin() || !$q->is_main_query() || $q->is_singular() || (int) $q->get('paged') > 1 || !($q->is_category() || $q->is_home())) return $posts;
    $ids = array_map('intval', (array) get_option('sticky_posts', []));
    if (!$ids || !$posts) return $posts;
    $top = []; $rest = [];
    foreach ($posts as $p) { if (in_array((int) $p->ID, $ids, true)) $top[] = $p; else $rest[] = $p; }
    return array_merge($top, $rest);
}, 10, 2);
