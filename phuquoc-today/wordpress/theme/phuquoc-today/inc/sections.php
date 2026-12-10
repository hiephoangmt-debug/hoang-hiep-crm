<?php
/**
 * Site sections: the four-part menu (Phu Quoc · Events · Tips · Booking), the /discover/ hub,
 * the /events/ calendar with tourism statistics, the News category, self-updating pieces
 * (press headlines over RSS, USD rate, live weather) and links to the partner property site.
 */

if (!defined('ABSPATH')) {
    exit;
}

/* ------------------------------------------------------------------ */
/* Labels                                                              */
/* ------------------------------------------------------------------ */

function ds_sec_strings()
{
    return [
        'm_dn' => ['en' => 'Phu Quoc', 'ko' => '푸꾸옥', 'zh' => '富国岛', 'ru' => 'Фукуок', 'vi' => 'Phú Quốc'],
        'm_overview' => ['en' => 'Overview', 'ja' => '概要', 'ko' => '개요', 'zh' => '概览', 'ru' => 'Обзор', 'vi' => 'Tổng quan', 'fr' => 'Vue d’ensemble', 'de' => 'Überblick'],
        'm_hotels' => ['en' => 'Top hotels', 'ja' => 'おすすめホテル', 'ko' => '추천 호텔', 'zh' => '精选酒店', 'ru' => 'Лучшие отели', 'vi' => 'Top khách sạn', 'fr' => 'Meilleurs hôtels', 'de' => 'Top-Hotels'],
        'm_news' => ['en' => 'News', 'ja' => 'ニュース', 'ko' => '뉴스', 'zh' => '新闻', 'ru' => 'Новости', 'vi' => 'Tin tức', 'fr' => 'Actualités', 'de' => 'Neuigkeiten'],
        'm_events' => ['en' => 'Events', 'ja' => 'イベント', 'ko' => '이벤트', 'zh' => '活动', 'ru' => 'События', 'vi' => 'Sự kiện', 'fr' => 'Événements', 'de' => 'Events'],
        'm_tips' => ['en' => 'Tips', 'ja' => '旅のヒント', 'ko' => '여행 팁', 'zh' => '攻略', 'ru' => 'Советы', 'vi' => 'Kinh nghiệm', 'fr' => 'Conseils', 'de' => 'Tipps'],
        'm_book' => ['en' => 'Book', 'ja' => '予約', 'ko' => '예약', 'zh' => '预订', 'ru' => 'Бронь', 'vi' => 'Đặt phòng', 'fr' => 'Réserver', 'de' => 'Buchen'],
        'm_request' => ['en' => 'Send a request', 'ja' => 'リクエストを送る', 'ko' => '요청 보내기', 'zh' => '提交需求', 'ru' => 'Оставить заявку', 'vi' => 'Gửi yêu cầu', 'fr' => 'Envoyer une demande', 'de' => 'Anfrage senden'],

        'dc_kicker' => ['en' => 'Discover Phu Quoc', 'ko' => '푸꾸옥 알아보기', 'zh' => '探索富国岛', 'ru' => 'Откройте Фукуок', 'vi' => 'Khám phá Phú Quốc'],
        'dc_title' => ['en' => 'Everything about <em>Phu Quoc</em>, in one place', 'ko' => '푸꾸옥의 모든 것을 <em>한곳에</em>', 'zh' => '关于<em>富国岛</em>的一切，尽在一处', 'ru' => 'Всё о <em>Фукуоке</em> в одном месте', 'vi' => 'Mọi điều về <em>Phú Quốc</em>, trong một trang'],
        'dc_intro' => ['en' => 'People, culture, food, beaches, the north and south of the island, the latest news and what is on — written and kept up to date by locals.', 'ko' => '사람과 문화, 음식, 해변, 북부와 남부 여행, 최신 뉴스와 행사까지. 현지인이 직접 쓰고 업데이트합니다.', 'zh' => '人文、美食、海滩、南北岛、最新新闻和活动——由本地人撰写并持续更新。', 'ru' => 'Люди, культура, еда, пляжи, север и юг острова, свежие новости и события — пишут и обновляют местные жители.', 'vi' => 'Con người, văn hoá, ẩm thực, biển đảo, Bắc đảo và Nam đảo, tin mới và sự kiện — do người địa phương viết và cập nhật.'],
        'dc_culture' => ['en' => 'People & culture', 'ja' => '人と文化', 'ko' => '사람과 문화', 'zh' => '人文与文化', 'ru' => 'Люди и культура', 'vi' => 'Con người & văn hoá', 'fr' => 'Habitants & culture', 'de' => 'Menschen & Kultur'],
        'dc_trips' => ['en' => 'North & south of the island', 'ko' => '섬 북부와 남부', 'zh' => '南北岛', 'ru' => 'Север и юг острова', 'vi' => 'Bắc đảo & Nam đảo'],
        'dc_now' => ['en' => 'Phu Quoc right now', 'ko' => '지금 푸꾸옥은', 'zh' => '富国岛近况', 'ru' => 'Фукуок сейчас', 'vi' => 'Phú Quốc lúc này'],
        'dc_rate' => ['en' => 'Exchange rate', 'ja' => '為替レート', 'ko' => '환율', 'zh' => '汇率', 'ru' => 'Курс', 'vi' => 'Tỷ giá', 'fr' => 'Taux de change', 'de' => 'Wechselkurs'],
        'dc_local' => ['en' => 'Local time', 'ja' => '現地時間', 'ko' => '현지 시간', 'zh' => '当地时间', 'ru' => 'Местное время', 'vi' => 'Giờ địa phương', 'fr' => 'Heure locale', 'de' => 'Ortszeit'],
        'dc_weather' => ['en' => 'Weather', 'ja' => '天気', 'ko' => '날씨', 'zh' => '天气', 'ru' => 'Погода', 'vi' => 'Thời tiết', 'fr' => 'Météo', 'de' => 'Wetter'],
        'see_all' => ['en' => 'See all', 'ja' => 'すべて見る', 'ko' => '전체 보기', 'zh' => '查看全部', 'ru' => 'Все', 'vi' => 'Xem tất cả', 'fr' => 'Tout voir', 'de' => 'Alle ansehen'],

        'news_title' => ['en' => 'Latest news', 'ja' => '最新ニュース', 'ko' => '최신 뉴스', 'zh' => '最新消息', 'ru' => 'Свежие новости', 'vi' => 'Tin mới nhất', 'fr' => 'Dernières actualités', 'de' => 'Aktuelle Nachrichten'],
        'press' => ['en' => 'From the press — updated automatically', 'ja' => '報道より（自動更新）', 'ko' => '언론 보도 (자동 업데이트)', 'zh' => '媒体报道（自动更新）', 'ru' => 'Из прессы — обновляется автоматически', 'vi' => 'Tin báo chí — tự động cập nhật', 'fr' => 'Dans la presse — mis à jour automatiquement', 'de' => 'Aus der Presse – automatisch aktualisiert'],
        'press_note' => ['en' => 'Headlines link to the original articles.', 'ja' => '見出しは元記事にリンクしています。', 'ko' => '제목을 누르면 원문 기사로 이동합니다.', 'zh' => '标题链接至原文。', 'ru' => 'Заголовки ведут на оригинальные статьи.', 'vi' => 'Bấm tiêu đề để đọc bài gốc.', 'fr' => 'Les titres renvoient aux articles d’origine.', 'de' => 'Die Überschriften führen zu den Originalartikeln.'],

        're_map' => ['en' => 'Project map', 'ko' => '프로젝트 지도', 'zh' => '项目地图', 'ru' => 'Карта проектов', 'vi' => 'Bản đồ dự án'],
        're_market' => ['en' => 'Market & planning 2026', 'ko' => '시장·도시계획 2026', 'zh' => '2026市场与规划', 'ru' => 'Рынок и планировка 2026', 'vi' => 'Thị trường & quy hoạch 2026'],
        're_news' => ['en' => 'Real estate news', 'ko' => '부동산 뉴스', 'zh' => '房产资讯', 'ru' => 'Новости недвижимости', 'vi' => 'Tin tức bất động sản'],
        're_dev' => ['en' => 'Developers', 'ko' => '개발사', 'zh' => '开发商', 'ru' => 'Девелоперы', 'vi' => 'Chủ đầu tư'],
        're_dn' => ['en' => 'Da Nang projects', 'ko' => '다낭 분양 프로젝트', 'zh' => '岘港楼盘', 'ru' => 'Проекты в Дананге', 'vi' => 'Dự án Đà Nẵng'],
        'm_realestate' => ['en' => 'Real estate', 'ko' => '부동산', 'zh' => '房地产', 'ru' => 'Недвижимость', 'vi' => 'Bất động sản'],
        'm_offers' => ['en' => 'Deals', 'ko' => '특가', 'zh' => '优惠', 'ru' => 'Акции', 'vi' => 'Ưu đãi'],
        'm_deals' => ['en' => 'Deals & offers', 'ko' => '특가·프로모션', 'zh' => '优惠活动', 'ru' => 'Акции и скидки', 'vi' => 'Ưu đãi & khuyến mại'],
        'ev_deals_h' => ['en' => 'Deals & offers on now', 'ko' => '진행 중인 특가·프로모션', 'zh' => '正在进行的优惠', 'ru' => 'Действующие акции', 'vi' => 'Ưu đãi & khuyến mại đang diễn ra'],
        'ev_deals_intro' => ['en' => 'Promotions from well-known resorts, hotels and attractions on the island, checked against official pages. Always confirm terms directly before booking.', 'ko' => '섬의 유명 리조트·호텔·관광지 프로모션을 공식 페이지 기준으로 정리했습니다. 예약 전 조건을 직접 확인하세요.', 'zh' => '岛上知名度假村、酒店和景点的优惠，均核对官方页面。预订前请直接确认条款。', 'ru' => 'Акции известных курортов, отелей и парков острова — по данным официальных сайтов. Перед бронированием уточняйте условия.', 'vi' => 'Chương trình khuyến mại, chính sách ưu đãi của các resort, khách sạn và khu vui chơi nổi tiếng trên đảo – đối chiếu với trang chính thức. Nên kiểm tra lại điều kiện trước khi đặt.'],
        'ev_deals_more' => ['en' => 'All deals', 'ko' => '특가 전체 보기', 'zh' => '全部优惠', 'ru' => 'Все акции', 'vi' => 'Xem tất cả ưu đãi'],
        'ev_kicker' => ['en' => 'What’s on', 'ja' => 'イベント情報', 'ko' => '행사 정보', 'zh' => '活动日历', 'ru' => 'Афиша', 'vi' => 'Lịch sự kiện', 'fr' => 'Agenda', 'de' => 'Veranstaltungen'],
        'ev_title' => ['en' => 'Festivals & events in <em>Phu Quoc</em>', 'ko' => '<em>푸꾸옥</em> 축제와 행사', 'zh' => '<em>富国岛</em>节庆与活动', 'ru' => 'Праздники и события на <em>Фукуоке</em>', 'vi' => 'Lễ hội & sự kiện ở <em>Phú Quốc</em>'],
        'ev_intro' => ['en' => 'Festivals, holidays and events on Phu Quoc island with official dates and sources. Past events move down automatically.', 'ko' => '공식 일정과 출처를 담은 푸꾸옥 축제·행사 달력. 지난 행사는 자동으로 아래로 이동합니다.', 'zh' => '富国岛节庆、假日与活动，附官方日期和来源。已结束的活动会自动下移。', 'ru' => 'Праздники, выходные и события на острове Фукуок с официальными датами и источниками. Прошедшие события автоматически опускаются вниз.', 'vi' => 'Lịch lễ hội, sự kiện trên đảo Phú Quốc có ngày chính thức và nguồn dẫn. Sự kiện đã qua tự động chuyển xuống dưới.'],
        'ev_upcoming' => ['en' => 'Coming up', 'ja' => 'これからのイベント', 'ko' => '다가오는 행사', 'zh' => '即将举行', 'ru' => 'Скоро', 'vi' => 'Sắp diễn ra', 'fr' => 'À venir', 'de' => 'Demnächst'],
        'ev_past' => ['en' => 'Earlier this year — annual highlights (dates change each year)', 'ja' => '今年すでに開催 — 毎年の主な行事（日程は毎年変わります）', 'ko' => '올해 지난 행사 — 매년 열리는 주요 행사 (일정은 매년 변경)', 'zh' => '今年已举行——年度重点活动（日期每年不同）', 'ru' => 'Уже прошли в этом году — ежегодные события (даты меняются)', 'vi' => 'Đã diễn ra trong năm — sự kiện thường niên (ngày thay đổi mỗi năm)', 'fr' => 'Déjà passés cette année — rendez-vous annuels (dates variables)', 'de' => 'Bereits vorbei – jährliche Höhepunkte (Daten ändern sich)'],
        'ev_all' => ['en' => 'All', 'ja' => 'すべて', 'ko' => '전체', 'zh' => '全部', 'ru' => 'Все', 'vi' => 'Tất cả', 'fr' => 'Tous', 'de' => 'Alle'],
        'ev_source' => ['en' => 'Source', 'ja' => '出典', 'ko' => '출처', 'zh' => '来源', 'ru' => 'Источник', 'vi' => 'Nguồn', 'fr' => 'Source', 'de' => 'Quelle'],
        'ev_none' => ['en' => 'No upcoming events listed yet — check back soon.', 'ja' => '現在掲載中のイベントはありません。', 'ko' => '예정된 행사가 아직 없습니다.', 'zh' => '暂无即将举行的活动。', 'ru' => 'Пока нет запланированных событий.', 'vi' => 'Chưa có sự kiện sắp tới — vui lòng quay lại sau.', 'fr' => 'Aucun événement à venir pour le moment.', 'de' => 'Derzeit keine anstehenden Events.'],
        'ev_stay' => ['en' => 'Coming for this event? We will find you a room nearby.', 'ja' => 'このイベントに合わせて来ますか？近くの宿をお探しします。', 'ko' => '이 행사에 오시나요? 가까운 숙소를 찾아드립니다.', 'zh' => '为这个活动而来？我们帮您找附近的住宿。', 'ru' => 'Едете на это событие? Подберём жильё рядом.', 'vi' => 'Đến vì sự kiện này? Chúng tôi tìm phòng gần đó cho bạn.', 'fr' => 'Vous venez pour cet événement ? Nous trouvons une chambre à proximité.', 'de' => 'Kommen Sie zu diesem Event? Wir finden eine Unterkunft in der Nähe.'],
        'stats_title' => ['en' => 'Tourism in numbers', 'ja' => '数字で見る観光', 'ko' => '숫자로 보는 관광', 'zh' => '旅游数据', 'ru' => 'Туризм в цифрах', 'vi' => 'Du lịch qua con số', 'fr' => 'Le tourisme en chiffres', 'de' => 'Tourismus in Zahlen'],
        'c_danang' => ['en' => 'North island', 'ko' => '북부', 'zh' => '北岛', 'ru' => 'Север острова', 'vi' => 'Bắc đảo'],
        'c_hoian' => ['en' => 'Duong Dong', 'ko' => '즈엉동', 'zh' => '阳东', 'ru' => 'Зыонгдонг', 'vi' => 'Dương Đông'],
        'c_hue' => ['en' => 'South island', 'ko' => '남부', 'zh' => '南岛', 'ru' => 'Юг острова', 'vi' => 'Nam đảo'],

        'pt_title' => ['en' => 'Where to stay in the north of the island', 'ko' => '푸꾸옥 북부 추천 숙소', 'zh' => '北岛住哪里', 'ru' => 'Где остановиться на севере острова', 'vi' => 'Ở đâu khi chơi Bắc đảo?'],
        'pt_body' => ['en' => 'Golden Mountain Hotel Phu Quoc is a 3-star hotel in the north of the island, a few minutes by car from Grand World, Corona Casino and VinWonders. Message our hotline for availability and the best rate for your dates.', 'ko' => '골든 마운틴 호텔 푸꾸옥은 섬 북부의 3성급 호텔로, 그랜드 월드·코로나 카지노·빈원더스까지 차로 몇 분 거리입니다. 날짜별 빈방과 최저가는 핫라인으로 문의하세요.', 'zh' => 'Golden Mountain Hotel Phu Quoc 是位于北岛的三星级酒店，距Grand World、Corona赌场和VinWonders仅几分钟车程。请联系热线查询空房和您日期的最优价格。', 'ru' => 'Golden Mountain Hotel Phu Quoc — отель 3* на севере острова, в нескольких минутах езды от Grand World, казино Corona и VinWonders. Узнайте на горячей линии о свободных номерах и лучшей цене на ваши даты.', 'vi' => 'Golden Mountain Hotel Phú Quốc – khách sạn 3 sao ở Bắc đảo, vài phút xe tới Grand World, Corona Casino và VinWonders. Nhắn hotline để hỏi phòng trống và giá tốt theo ngày bạn đi.'],
        'pt_rent' => ['en' => 'Zalo', 'ko' => 'Zalo', 'zh' => 'Zalo', 'ru' => 'Zalo', 'vi' => 'Nhắn Zalo'],
        'pt_buy' => ['en' => 'WhatsApp', 'ko' => 'WhatsApp', 'zh' => 'WhatsApp', 'ru' => 'WhatsApp', 'vi' => 'WhatsApp'],
        'pt_area' => ['en' => 'Ask about rooms', 'ko' => '객실 문의', 'zh' => '咨询客房', 'ru' => 'Спросить о номерах', 'vi' => 'Hỏi phòng'],
    ];
}

function ds_sec_t($key)
{
    $s = ds_sec_strings();
    return $s[$key][ds_lang()] ?? ($s[$key]['en'] ?? $key);
}

/* ------------------------------------------------------------------ */
/* Menu                                                                */
/* ------------------------------------------------------------------ */

/** Four top-level sections; a section with children opens a dropdown. */
/** The real-estate overview article in the current language (falls back to the category). */
/** Developer profile page (post meta pqt_dev) in the current language, or ''. "__hub__" = overview page. */
function ds_dev_page_url($dev)
{
    static $map = null;
    if ($map === null) {
        $map = [];
        $lang = function_exists('ds_lang') ? ds_lang() : 'vi';
        $ids = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'meta_key' => 'pqt_dev', 'posts_per_page' => 100, 'fields' => 'ids', 'lang' => $lang, 'no_found_rows' => true]);
        foreach ($ids as $id) { $k = (string) get_post_meta($id, 'pqt_dev', true); if ($k !== '' && !isset($map[$k])) $map[$k] = get_permalink($id); }
    }
    return $map[$dev] ?? '';
}

function ds_re_overview_url()
{
    $id = 1574;
    if (function_exists('pll_get_post')) {
        $t = pll_get_post($id, ds_lang());
        if ($t) {
            $id = $t;
        }
    }
    return get_post_status($id) === 'publish' ? get_permalink($id) : ds_cat_link('realestate');
}

function ds_menu()
{
    $k = is_category() ? ds_term_key(get_queried_object_id()) : '';
    return [
        ['label' => ds_sec_t('m_dn'), 'url' => ds_route_url('discover'), 'on' => ds_route() === 'discover' || in_array($k, ['culture', 'food', 'places', 'plan'], true), 'children' => [
            ['label' => ds_sec_t('m_overview'), 'url' => ds_route_url('discover')],
            ['label' => ds_sec_t('dc_culture'), 'url' => ds_cat_link('culture')],
            ['label' => ds_text('nav_food'), 'url' => ds_cat_link('food')],
            ['label' => ds_text('nav_places'), 'url' => ds_cat_link('places')],
            ['label' => ds_sec_t('m_tips'), 'url' => ds_cat_link('plan')],
        ]],
        ['label' => ds_sec_t('m_news'), 'url' => ds_cat_link('news'), 'on' => $k === 'news' || $k === 'deals' || ds_route() === 'events', 'children' => [
            ['label' => ds_sec_t('m_news'), 'url' => ds_cat_link('news')],
            ['label' => ds_sec_t('m_events'), 'url' => ds_route_url('events')],
            ['label' => ds_sec_t('m_offers'), 'url' => ds_cat_link('deals')],
        ]],
        ['label' => ds_sec_t('m_book'), 'url' => ds_cat_link('hotels'), 'on' => $k === 'hotels'],
        ['label' => ds_sec_t('m_realestate'), 'url' => ds_cat_link('realestate'), 'on' => $k === 'realestate', 'children' => array_merge([
            ['label' => ds_sec_t('re_market'), 'url' => ds_re_overview_url()],
            ['label' => ds_sec_t('re_map'), 'url' => ds_cat_link('realestate') . '#ban-do'],
            ['label' => ds_sec_t('re_news'), 'url' => ds_cat_link('realestate')],
        ], ds_dev_page_url('__hub__') ? [['label' => ds_sec_t('re_dev'), 'url' => ds_dev_page_url('__hub__')]] : [])],
    ];
}

/* ------------------------------------------------------------------ */
/* Routes                                                              */
/* ------------------------------------------------------------------ */

add_action('init', function () {
    add_rewrite_rule('^(?:(ja|ko|zh|ru|vi|fr|de)/)?discover/?$', 'index.php?ds_discover=1&lang=$matches[1]', 'top');
    add_rewrite_rule('^(?:(ja|ko|zh|ru|vi|fr|de)/)?events/?$', 'index.php?ds_events=1&lang=$matches[1]', 'top');
    if (get_option('ds_sections_rules') !== '1') {
        flush_rewrite_rules(false);
        update_option('ds_sections_rules', '1');
    }
}, 20);

add_filter('query_vars', function ($v) {
    $v[] = 'ds_discover';
    $v[] = 'ds_events';
    return $v;
});

add_filter('template_include', function ($t) {
    if (get_query_var('ds_discover')) {
        status_header(200);
        return get_template_directory() . '/discover.php';
    }
    if (get_query_var('ds_events')) {
        status_header(200);
        return get_template_directory() . '/events.php';
    }
    return $t;
});

add_filter('pre_get_document_title', function ($title) {
    if (get_query_var('ds_discover')) {
        return ds_sec_t('dc_kicker') . ' — Phú Quốc Today';
    }
    if (get_query_var('ds_events')) {
        return wp_strip_all_tags(ds_sec_t('ev_title')) . ' — Phú Quốc Today';
    }
    return $title;
}, 20);

/* ------------------------------------------------------------------ */
/* News category (created once, in every language)                     */
/* ------------------------------------------------------------------ */

add_action('admin_init', function () {
    ds_ensure_news_cat(false);
});

function ds_ensure_news_cat($force = false)
{
    if ((!$force && get_option('ds_news_cat') === '5') || !function_exists('pll_set_term_language')) {
        return 'Extra categories: unchanged';
    }
    $map = get_option('ds_cat_map', []);
    $n = 0;
    foreach (['news' => 'm_news', 'hotels' => 'm_hotels', 'deals' => 'm_deals', 'realestate' => 'm_realestate'] as $key => $str) {
        $names = ds_sec_strings()[$str];
        $group = [];
        foreach (ds_langs() as $slug => $l) {
            $term_slug = $key . ($slug === 'en' ? '' : '-' . $slug);
            $t = get_term_by('slug', $term_slug, 'category');
            $id = $t ? $t->term_id : 0;
            if (!$id) {
                $r = wp_insert_term($names[$slug] ?? $names['en'], 'category', ['slug' => $term_slug]);
                if (is_wp_error($r)) {
                    continue;
                }
                $id = $r['term_id'];
            }
            pll_set_term_language($id, $slug);
            update_term_meta($id, 'ds_key', $key);
            $group[$slug] = $id;
        }
        if ($group) {
            pll_save_term_translations($group);
            $map[$key] = $group;
            $n++;
        }
    }
    update_option('ds_cat_map', $map);
    update_option('ds_news_cat', '5');
    return 'Extra categories ready: ' . $n;
}

add_action('init', function () {
    if (get_option('ds_news_cat') !== '5' && function_exists('pll_set_term_language')) {
        ds_ensure_news_cat(true);
    }
}, 30);

/** Latest posts in the Deals category for the current language. */
function ds_deals_posts($n = 6)
{
    $t = ds_cat_term('deals');
    if (!$t) {
        return [];
    }
    return get_posts(['post_type' => 'post', 'cat' => $t->term_id, 'posts_per_page' => $n, 'no_found_rows' => true]);
}

/* ------------------------------------------------------------------ */
/* Self-updating press headlines (RSS, cached)                         */
/* ------------------------------------------------------------------ */

function ds_feed_sources()
{
    return ds_lang() === 'vi'
        ? ['https://vnexpress.net/rss/du-lich.rss', 'https://tuoitre.vn/rss/du-lich.rss', 'https://baovanhoa.vn/rss/du-lich.rss', 'https://vietnamnet.vn/rss/du-lich.rss']
        : ['https://e.vnexpress.net/rss/travel.rss'];
}

/** Recent headlines that mention Phu Quoc. Titles and links only. */
function ds_feed_items($limit = 8)
{
    $key = 'ds_feed_' . (ds_lang() === 'vi' ? 'vi' : 'en');
    $items = get_transient($key);
    if (!is_array($items)) {
        $items = [];
        $re = '/(Phú Quốc|Phu Quoc|Phuquoc|Dương Đông|Duong Dong|An Thới|An Thoi|Hòn Thơm|Hon Thom|Grand World|VinWonders Phú Quốc|Bãi Sao|Bai Sao)/iu';
        foreach (ds_feed_sources() as $url) {
            $res = wp_remote_get($url, ['timeout' => 8, 'user-agent' => 'Mozilla/5.0 (PhuQuocToday headline reader)']);
            if (is_wp_error($res) || wp_remote_retrieve_response_code($res) !== 200) {
                continue;
            }
            $xml = @simplexml_load_string(wp_remote_retrieve_body($res), 'SimpleXMLElement', LIBXML_NOCDATA); // phpcs:ignore
            if (!$xml || !isset($xml->channel->item)) {
                continue;
            }
            $host = preg_replace('/^www\./', '', (string) wp_parse_url($url, PHP_URL_HOST));
            foreach ($xml->channel->item as $it) {
                $title = trim(wp_strip_all_tags((string) $it->title));
                $desc = wp_strip_all_tags((string) $it->description);
                if (!$title || !preg_match($re, $title . ' ' . $desc)) {
                    continue;
                }
                $items[] = [
                    'title' => html_entity_decode($title, ENT_QUOTES, 'UTF-8'),
                    'url' => esc_url_raw((string) $it->link),
                    'time' => strtotime((string) $it->pubDate) ?: 0,
                    'source' => $host,
                ];
            }
        }
        usort($items, function ($a, $b) {
            return $b['time'] <=> $a['time'];
        });
        $seen = [];
        $items = array_values(array_filter($items, function ($i) use (&$seen) {
            $k = mb_strtolower($i['title']);
            if (isset($seen[$k])) {
                return false;
            }
            return $seen[$k] = true;
        }));
        $items = array_slice($items, 0, 20);
        set_transient($key, $items, $items ? 3 * HOUR_IN_SECONDS : 20 * MINUTE_IN_SECONDS);
    }
    return array_slice($items, 0, $limit);
}

function ds_press_list($limit = 8)
{
    return; // external press links removed: news is rewritten as our own articles
    $items = ds_feed_items($limit);
    if (!$items) {
        return;
    }
    ?>
    <div class="press">
      <h3 class="press__title"><?php echo esc_html(ds_sec_t('press')); ?></h3>
      <ul>
        <?php foreach ($items as $i) : ?>
          <li><a href="<?php echo esc_url($i['url']); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html($i['title']); ?></a><small><?php echo esc_html($i['source'] . ($i['time'] ? ' · ' . date_i18n(ds_date_format(), $i['time']) : '')); ?></small></li>
        <?php endforeach; ?>
      </ul>
      <p class="press__note"><?php echo esc_html(ds_sec_t('press_note')); ?></p>
    </div>
    <?php
}

/* ------------------------------------------------------------------ */
/* Daily USD → VND rate                                                */
/* ------------------------------------------------------------------ */

add_action('ds_daily', function () {
    $res = wp_remote_get('https://open.er-api.com/v6/latest/USD', ['timeout' => 10]);
    if (is_wp_error($res)) {
        return;
    }
    $j = json_decode(wp_remote_retrieve_body($res), true);
    $vnd = (float) ($j['rates']['VND'] ?? 0);
    if ($vnd > 15000 && $vnd < 50000) {
        update_option('ds_usd_rate', (int) round($vnd));
        update_option('ds_usd_rate_at', time());
    }
});

add_action('init', function () {
    if (!wp_next_scheduled('ds_daily')) {
        wp_schedule_event(time() + 60, 'daily', 'ds_daily');
    }
});

/* ------------------------------------------------------------------ */
/* Events                                                              */
/* ------------------------------------------------------------------ */

add_action('init', function () {
    register_post_type('ds_event', [
        'labels' => ['name' => 'Sự kiện', 'singular_name' => 'Sự kiện', 'add_new' => 'Thêm sự kiện', 'add_new_item' => 'Thêm sự kiện', 'edit_item' => 'Sửa sự kiện', 'all_items' => 'Tất cả sự kiện'],
        'public' => false,
        'show_ui' => true,
        'menu_position' => 22,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => ['title'],
    ]);
});

add_filter('pll_get_post_types', function ($types) {
    unset($types['ds_event']);
    return $types;
}, 20);

function ds_event_fields()
{
    return ['start' => '', 'end' => '', 'city' => 'danang', 'venue' => '', 'title_vi' => '', 'desc_en' => '', 'desc_vi' => '', 'source' => '', 'recurring' => ''];
}

function ds_event($id)
{
    $d = ds_event_fields();
    foreach ($d as $k => $v) {
        $m = get_post_meta($id, '_dse_' . $k, true);
        $d[$k] = $m === '' ? $v : $m;
    }
    return $d;
}

add_action('add_meta_boxes_ds_event', function () {
    add_meta_box('dse', 'Thông tin sự kiện', function ($post) {
        wp_nonce_field('dse_save', 'dse_nonce');
        $d = ds_event($post->ID);
        ?>
        <style>.dse th{width:170px;text-align:left;padding:8px}.dse td{padding:8px}.dse input[type=text],.dse input[type=url],.dse textarea{width:100%}</style>
        <p>Tiêu đề phía trên viết bằng <b>tiếng Anh</b> (khách nước ngoài thấy). Bản tiếng Việt nhập ở ô dưới.</p>
        <table class="dse widefat striped"><tbody>
          <tr><th>Tiêu đề tiếng Việt</th><td><input type="text" name="dse[title_vi]" value="<?php echo esc_attr($d['title_vi']); ?>"></td></tr>
          <tr><th>Bắt đầu / Kết thúc</th><td><input type="date" name="dse[start]" value="<?php echo esc_attr($d['start']); ?>"> → <input type="date" name="dse[end]" value="<?php echo esc_attr($d['end']); ?>"> <small>Bỏ trống ngày kết thúc nếu diễn ra trong 1 ngày.</small></td></tr>
          <tr><th>Thành phố</th><td><select name="dse[city]"><?php foreach (['danang' => 'Bắc đảo', 'hoian' => 'Dương Đông', 'hue' => 'Nam đảo'] as $k => $v) : ?><option value="<?php echo esc_attr($k); ?>"<?php selected($d['city'], $k); ?>><?php echo esc_html($v); ?></option><?php endforeach; ?></select></td></tr>
          <tr><th>Địa điểm</th><td><input type="text" name="dse[venue]" value="<?php echo esc_attr($d['venue']); ?>"></td></tr>
          <tr><th>Mô tả (tiếng Anh)</th><td><textarea name="dse[desc_en]" rows="2"><?php echo esc_textarea($d['desc_en']); ?></textarea></td></tr>
          <tr><th>Mô tả (tiếng Việt)</th><td><textarea name="dse[desc_vi]" rows="2"><?php echo esc_textarea($d['desc_vi']); ?></textarea></td></tr>
          <tr><th>Lặp lại</th><td><input type="text" name="dse[recurring]" value="<?php echo esc_attr($d['recurring']); ?>" placeholder="vd: Every 15th of the month / Hằng năm"></td></tr>
          <tr><th>Nguồn (link)</th><td><input type="url" name="dse[source]" value="<?php echo esc_attr($d['source']); ?>" placeholder="https://…"></td></tr>
        </tbody></table>
        <?php
    }, 'ds_event', 'normal', 'high');
});

add_action('save_post_ds_event', function ($id) {
    if (!isset($_POST['dse_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dse_nonce'])), 'dse_save') || !current_user_can('edit_post', $id)) {
        return;
    }
    $in = isset($_POST['dse']) ? wp_unslash($_POST['dse']) : []; // phpcs:ignore
    $date = function ($v) {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $v) ? $v : '';
    };
    $out = [
        'start' => $date($in['start'] ?? ''),
        'end' => $date($in['end'] ?? ''),
        'city' => in_array($in['city'] ?? '', ['danang', 'hoian', 'hue'], true) ? $in['city'] : 'danang',
        'venue' => sanitize_text_field($in['venue'] ?? ''),
        'title_vi' => sanitize_text_field($in['title_vi'] ?? ''),
        'desc_en' => sanitize_textarea_field($in['desc_en'] ?? ''),
        'desc_vi' => sanitize_textarea_field($in['desc_vi'] ?? ''),
        'recurring' => sanitize_text_field($in['recurring'] ?? ''),
        'source' => esc_url_raw($in['source'] ?? ''),
    ];
    foreach ($out as $k => $v) {
        update_post_meta($id, '_dse_' . $k, $v);
    }
    update_post_meta($id, '_dse_sort', $out['start'] ?: '9999-12-31');
});

add_filter('manage_ds_event_posts_columns', function ($c) {
    return ['cb' => $c['cb'], 'title' => 'Sự kiện', 'dse_when' => 'Thời gian', 'dse_city' => 'Thành phố'];
});
add_action('manage_ds_event_posts_custom_column', function ($col, $id) {
    $d = ds_event($id);
    if ($col === 'dse_when') {
        echo esc_html($d['start'] . ($d['end'] && $d['end'] !== $d['start'] ? ' → ' . $d['end'] : ''));
    } elseif ($col === 'dse_city') {
        echo esc_html(['danang' => 'Bắc đảo', 'hoian' => 'Dương Đông', 'hue' => 'Nam đảo'][$d['city']] ?? '');
    }
}, 10, 2);

/** All events, soonest first; split into upcoming and past by today's date (Vietnam time). */
function ds_events_split()
{
    $posts = get_posts(['post_type' => 'ds_event', 'post_status' => 'publish', 'posts_per_page' => 300, 'meta_key' => '_dse_sort', 'orderby' => 'meta_value', 'order' => 'ASC', 'lang' => '', 'no_found_rows' => true]);
    $today = wp_date('Y-m-d');
    $up = [];
    $past = [];
    foreach ($posts as $p) {
        $d = ds_event($p->ID);
        $end = $d['end'] ?: $d['start'];
        if ($end && $end < $today) {
            $past[] = [$p, $d];
        } else {
            $up[] = [$p, $d];
        }
    }
    return [$up, $past];
}

function ds_event_title($p, $d)
{
    return ds_lang() === 'vi' && $d['title_vi'] ? $d['title_vi'] : get_the_title($p);
}

function ds_event_desc($d)
{
    return ds_lang() === 'vi' && $d['desc_vi'] ? $d['desc_vi'] : $d['desc_en'];
}

function ds_short_date($ymd)
{
    $f = ['ja' => 'n月j日', 'ko' => 'n월 j일', 'zh' => 'n月j日', 'vi' => 'j/n', 'de' => 'j. M', 'ru' => 'j M', 'fr' => 'j M', 'en' => 'j M'][ds_lang()] ?? 'j M';
    return date_i18n($f, strtotime($ymd . ' 12:00'));
}

function ds_event_when($d)
{
    if (!$d['start']) {
        return '';
    }
    $s = ds_short_date($d['start']);
    if ($d['end'] && $d['end'] !== $d['start']) {
        $s .= ' – ' . ds_short_date($d['end']);
    }
    $y = substr($d['end'] ?: $d['start'], 0, 4);
    return $s . ', ' . $y;
}

function ds_event_item($p, $d, $compact = false)
{
    $mon = date_i18n(['ja' => 'n月', 'ko' => 'n월', 'zh' => 'n月'][ds_lang()] ?? 'M', strtotime($d['start'] . ' 12:00'));
    ?>
    <article class="ev" data-city="<?php echo esc_attr($d['city']); ?>">
      <div class="ev__date"><b><?php echo esc_html(date('j', strtotime($d['start'] . ' 12:00'))); ?></b><span><?php echo esc_html($mon); ?></span></div>
      <div class="ev__body">
        <p class="ev__meta"><span class="ev__city ev__city--<?php echo esc_attr($d['city']); ?>"><?php echo esc_html(ds_sec_t('c_' . $d['city'])); ?></span><?php echo esc_html(ds_event_when($d)); ?><?php if ($d['recurring']) : ?> · <?php echo esc_html($d['recurring']); ?><?php endif; ?></p>
        <h3><?php echo esc_html(ds_event_title($p, $d)); ?></h3>
        <?php if (!$compact && ds_event_desc($d)) : ?><p class="ev__desc"><?php echo esc_html(ds_event_desc($d)); ?></p><?php endif; ?>
        <?php if ($d['venue']) : ?><p class="ev__venue"><?php echo ds_icon('pin'); // phpcs:ignore ?><?php echo esc_html($d['venue']); ?></p><?php endif; ?>
        <?php if (!$compact && $d['source']) : ?><p class="ev__src"><?php echo esc_html(ds_sec_t('ev_source')); ?>: <a href="<?php echo esc_url($d['source']); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html(preg_replace('/^www\./', '', (string) wp_parse_url($d['source'], PHP_URL_HOST))); ?></a></p><?php endif; ?>
      </div>
    </article>
    <?php
}

/* Seed the calendar once with verified dates (sources noted on each event). */
add_action('admin_init', function () {
    if (get_option('ds_events_seeded') === '1') {
        return;
    }
    // Phú Quốc Today ships without seed events: add real events with official sources in Sự kiện → Thêm sự kiện.
    $ev = [];
    foreach ($ev as $e) {
        $id = wp_insert_post(['post_type' => 'ds_event', 'post_status' => 'publish', 'post_title' => $e[0]]);
        if (is_wp_error($id)) {
            continue;
        }
        $vals = ['title_vi' => $e[1], 'start' => $e[2], 'end' => $e[3], 'city' => $e[4], 'venue' => $e[5], 'desc_en' => $e[6], 'desc_vi' => $e[7], 'source' => $e[8], 'recurring' => $e[9]];
        foreach ($vals as $k => $v) {
            update_post_meta($id, '_dse_' . $k, $v);
        }
        update_post_meta($id, '_dse_sort', $e[2]);
    }
    update_option('ds_events_seeded', '1');
});

/* ------------------------------------------------------------------ */
/* Tourism statistics (editable: Sự kiện → Số liệu du lịch)            */
/* ------------------------------------------------------------------ */

function ds_stats_default()
{
    // Empty until there are official figures with sources (Sự kiện → Số liệu du lịch).
    return '';
}

function ds_stats()
{
    $raw = (string) get_option('ds_stats', ds_stats_default());
    $vi = ds_lang() === 'vi';
    $out = [];
    foreach (preg_split('/\r?\n/', $raw) as $line) {
        $p = array_map('trim', explode('|', $line));
        if (count($p) < 4 || $p[0] === '') {
            continue;
        }
        // New format: value EN | value VI | label EN | label VI | period EN | period VI | source
        // Old format: value EN | value VI | label EN | label VI | source
        $has_period = count($p) >= 7;
        $value = $vi ? $p[1] : $p[0];
        preg_match('/^([^\d]*?)\s*([\d][\d.,]*)\s*(.*)$/u', $value, $m);
        $out[] = [
            'pre' => $m[1] ?? '',
            'num' => $m[2] ?? $value,
            'unit' => $m[3] ?? '',
            'label' => $vi ? $p[3] : $p[2],
            'period' => $has_period ? ($vi ? $p[5] : $p[4]) : '',
            'source' => $has_period ? ($p[6] ?? '') : ($p[4] ?? ''),
        ];
    }
    return $out;
}

add_action('admin_menu', function () {
    add_submenu_page('edit.php?post_type=ds_event', 'Số liệu du lịch', 'Số liệu du lịch', 'manage_options', 'ds-stats', function () {
        if (isset($_POST['ds_stats']) && check_admin_referer('ds_stats')) {
            update_option('ds_stats', sanitize_textarea_field(wp_unslash($_POST['ds_stats'])));
            echo '<div class="notice notice-success"><p>Đã lưu.</p></div>';
        }
        ?>
        <div class="wrap"><h1>Số liệu du lịch</h1>
          <p>Mỗi dòng một số liệu: <code>Giá trị (EN) | Giá trị (VI) | Mô tả (EN) | Mô tả (VI) | Thời gian (EN) | Thời gian (VI) | Link nguồn</code> — ví dụ <code>1 million | 1 triệu | visitors | lượt khách | Jan–Jun | 6 tháng | https://…</code>. Chỉ ghi số liệu có nguồn chính thức. Tỷ giá USD hiện tại: <b><?php echo esc_html(number_format((int) get_option('ds_usd_rate', 26000), 0, ',', '.')); ?> ₫</b> (tự cập nhật mỗi ngày).</p>
          <form method="post"><?php wp_nonce_field('ds_stats'); ?>
            <textarea name="ds_stats" rows="10" style="width:100%;font-family:monospace"><?php echo esc_textarea((string) get_option('ds_stats', ds_stats_default())); ?></textarea>
            <p><button class="button button-primary">Lưu</button></p>
          </form>
        </div>
        <?php
    });
});

function ds_stats_band()
{
    $stats = ds_stats();
    if (!$stats) {
        return;
    }
    ?>
    <div class="stats">
      <?php foreach ($stats as $s) : ?>
        <div class="stat">
          <?php if ($s['period']) : ?><span class="stat__period"><?php echo esc_html($s['period']); ?></span><?php endif; ?>
          <p class="stat__num"><?php if ($s['pre']) : ?><small class="stat__pre"><?php echo esc_html($s['pre']); ?></small><?php endif; ?><b><?php echo esc_html($s['num']); ?></b><?php if ($s['unit']) : ?><small class="stat__unit"><?php echo esc_html($s['unit']); ?></small><?php endif; ?></p>
          <span class="stat__label"><?php echo esc_html($s['label']); ?></span>
          <?php if ($s['source']) : ?><a href="<?php echo esc_url($s['source']); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html(ds_sec_t('ev_source')); ?> · <?php echo esc_html(preg_replace('/^www\./', '', (string) wp_parse_url($s['source'], PHP_URL_HOST))); ?></a><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php
}

/* ------------------------------------------------------------------ */
/* Featured hotel: Golden Mountain Hotel Phu Quoc                     */
/* ------------------------------------------------------------------ */

function ds_partner_url($path = '')
{
    $c = ds_contact();
    $z = preg_replace('/\D/', '', (string) ($c['zalo'] ?: $c['phone']));
    return $z ? 'https://zalo.me/' . $z : ds_stays_url() . '#reserve';
}

function ds_partner_area_url($area)
{
    return ds_partner_url();
}

function ds_partner_box()
{
    $c = ds_contact();
    $wa = preg_replace('/\D/', '', (string) $c['whatsapp']);
    ?>
    <aside class="partner" style="--partner-img:url('<?php echo esc_url(ds_img_url('grandworld', 1600)); ?>')">
      <div class="partner__body">
        <span class="kicker">Golden Mountain Hotel · ★★★</span>
        <h3><?php echo esc_html(ds_sec_t('pt_title')); ?></h3>
        <p><?php echo esc_html(ds_sec_t('pt_body')); ?></p>
        <div class="partner__links">
          <a class="btn partner__main" href="<?php echo esc_url(ds_partner_url()); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html(ds_sec_t('pt_rent')); ?> · <?php echo esc_html(ds_pretty_phone($c['phone'])); ?></a>
          <?php if ($wa) : ?><a class="btn partner__ghost" href="<?php echo esc_url('https://wa.me/' . $wa); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html(ds_sec_t('pt_buy')); ?> ↗</a><?php endif; ?>
          <a class="partner__more" href="<?php echo esc_url(ds_stays_url() . '#reserve'); ?>"><?php echo esc_html(ds_sec_t('pt_area')); ?> →</a>
        </div>
      </div>
    </aside>
    <?php
}

/** 0909669325 → 0909 669 325 */
function ds_pretty_phone($p)
{
    $d = preg_replace('/\D/', '', (string) $p);
    return strlen($d) === 10 ? substr($d, 0, 4) . ' ' . substr($d, 4, 3) . ' ' . substr($d, 7) : (string) $p;
}