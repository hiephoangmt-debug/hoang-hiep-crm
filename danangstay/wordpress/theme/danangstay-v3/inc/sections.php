<?php
/**
 * Site sections: the four-part menu (Da Nang · Events · Tips · Booking), the /discover/ hub,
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
        'm_dn' => ['en' => 'Da Nang', 'ja' => 'ダナン', 'ko' => '다낭', 'zh' => '岘港', 'ru' => 'Дананг', 'vi' => 'Đà Nẵng', 'fr' => 'Da Nang', 'de' => 'Da Nang'],
        'm_overview' => ['en' => 'Overview', 'ja' => '概要', 'ko' => '개요', 'zh' => '概览', 'ru' => 'Обзор', 'vi' => 'Tổng quan', 'fr' => 'Vue d’ensemble', 'de' => 'Überblick'],
        're_projects' => ['en' => 'Projects', 'ja' => 'プロジェクト', 'ko' => '분양 프로젝트', 'zh' => '楼盘项目', 'ru' => 'Проекты', 'vi' => 'Dự án', 'fr' => 'Projets', 'de' => 'Projekte'],
        're_map' => ['en' => 'Project map', 'ja' => 'プロジェクトマップ', 'ko' => '프로젝트 지도', 'zh' => '项目地图', 'ru' => 'Карта проектов', 'vi' => 'Bản đồ dự án', 'fr' => 'Carte des projets', 'de' => 'Projektkarte'],
        're_river' => ['en' => 'Han River apartments', 'ja' => 'ハン川沿いのマンション', 'ko' => '한강변 아파트', 'zh' => '韩江沿岸公寓', 'ru' => 'Квартиры у реки Хан', 'vi' => 'Căn hộ ven sông Hàn', 'fr' => 'Appartements bord de la Han', 'de' => 'Wohnungen am Han-Fluss'],
        're_new' => ['en' => 'New launches', 'ja' => '新規販売プロジェクト', 'ko' => '신규 분양', 'zh' => '新开盘项目', 'ru' => 'Новые проекты', 'vi' => 'Dự án mới, sắp mở bán', 'fr' => 'Nouveaux lancements', 'de' => 'Neue Projekte'],
        're_sale' => ['en' => 'Buy & sell', 'ja' => '売買', 'ko' => '매매', 'zh' => '买卖', 'ru' => 'Купля-продажа', 'vi' => 'Mua bán', 'fr' => 'Achat & vente', 'de' => 'Kaufen & Verkaufen'],
        're_rent' => ['en' => 'For rent', 'ja' => '賃貸', 'ko' => '임대', 'zh' => '出租', 'ru' => 'Аренда', 'vi' => 'Cho thuê', 'fr' => 'Location', 'de' => 'Mieten'],
        're_news' => ['en' => 'Real estate news', 'ja' => '不動産ニュース', 'ko' => '부동산 뉴스', 'zh' => '房产资讯', 'ru' => 'Новости недвижимости', 'vi' => 'Tin tức bất động sản', 'fr' => 'Actualités immobilières', 'de' => 'Immobilien-News'],
        'm_realestate' => ['en' => 'Real estate', 'ja' => '不動産', 'ko' => '부동산', 'zh' => '房地产', 'ru' => 'Недвижимость', 'vi' => 'Bất động sản', 'fr' => 'Immobilier', 'de' => 'Immobilien'],
        'm_news' => ['en' => 'News', 'ja' => 'ニュース', 'ko' => '뉴스', 'zh' => '新闻', 'ru' => 'Новости', 'vi' => 'Tin tức', 'fr' => 'Actualités', 'de' => 'Neuigkeiten'],
        'm_events' => ['en' => 'Events', 'ja' => 'イベント', 'ko' => '이벤트', 'zh' => '活动', 'ru' => 'События', 'vi' => 'Sự kiện', 'fr' => 'Événements', 'de' => 'Events'],
        'm_tips' => ['en' => 'Tips', 'ja' => '旅のヒント', 'ko' => '여행 팁', 'zh' => '攻略', 'ru' => 'Советы', 'vi' => 'Kinh nghiệm', 'fr' => 'Conseils', 'de' => 'Tipps'],
        'm_book' => ['en' => 'Book', 'ja' => '予約', 'ko' => '예약', 'zh' => '预订', 'ru' => 'Бронь', 'vi' => 'Đặt phòng', 'fr' => 'Réserver', 'de' => 'Buchen'],
        'm_request' => ['en' => 'Send a request', 'ja' => 'リクエストを送る', 'ko' => '요청 보내기', 'zh' => '提交需求', 'ru' => 'Оставить заявку', 'vi' => 'Gửi yêu cầu', 'fr' => 'Envoyer une demande', 'de' => 'Anfrage senden'],

        'dc_kicker' => ['en' => 'Discover Da Nang', 'ja' => 'ダナンを知る', 'ko' => '다낭 알아보기', 'zh' => '探索岘港', 'ru' => 'Знакомство с Данангом', 'vi' => 'Khám phá Đà Nẵng', 'fr' => 'Découvrir Da Nang', 'de' => 'Da Nang entdecken'],
        'dc_title' => ['en' => 'Everything about <em>Da Nang</em>, in one place', 'ja' => 'ダナンのすべてを<em>ひとつに</em>', 'ko' => '다낭의 모든 것을 <em>한곳에</em>', 'zh' => '关于岘港的<em>一切</em>', 'ru' => 'Всё о <em>Дананге</em> в одном месте', 'vi' => 'Mọi điều về <em>Đà Nẵng</em>, trong một trang', 'fr' => 'Tout sur <em>Da Nang</em>, au même endroit', 'de' => 'Alles über <em>Da Nang</em> an einem Ort'],
        'dc_intro' => [
            'en' => 'People, culture, food, places, day trips to Hoi An and Hue, the latest news and what is on — written and kept up to date by locals.',
            'ja' => '人々、文化、食、名所、ホイアンやフエへの日帰り旅、最新ニュースやイベントまで。地元の私たちが書き、更新しています。',
            'ko' => '사람과 문화, 음식, 명소, 호이안·후에 당일 여행, 최신 뉴스와 행사까지. 현지인이 직접 쓰고 업데이트합니다.',
            'zh' => '人文、美食、景点、会安和顺化一日游、最新新闻与活动——由本地人撰写并持续更新。',
            'ru' => 'Люди, культура, еда, места, поездки в Хойан и Хюэ, свежие новости и события — пишут и обновляют местные жители.',
            'vi' => 'Con người, văn hoá, ẩm thực, địa điểm, đi Hội An – Huế trong ngày, tin mới và sự kiện — do người địa phương viết và cập nhật.',
            'fr' => 'Habitants, culture, cuisine, lieux, excursions à Hoi An et Hué, actualités et agenda — écrits et tenus à jour par des locaux.',
            'de' => 'Menschen, Kultur, Essen, Orte, Tagesausflüge nach Hoi An und Hue, Neuigkeiten und Termine – von Einheimischen geschrieben und aktuell gehalten.',
        ],
        'dc_culture' => ['en' => 'People & culture', 'ja' => '人と文化', 'ko' => '사람과 문화', 'zh' => '人文与文化', 'ru' => 'Люди и культура', 'vi' => 'Con người & văn hoá', 'fr' => 'Habitants & culture', 'de' => 'Menschen & Kultur'],
        'dc_trips' => ['en' => 'Day trips: Hoi An & Hue', 'ja' => '日帰り旅：ホイアンとフエ', 'ko' => '당일 여행: 호이안·후에', 'zh' => '一日游：会安与顺化', 'ru' => 'Поездки: Хойан и Хюэ', 'vi' => 'Đi trong ngày: Hội An & Huế', 'fr' => 'Excursions : Hoi An & Hué', 'de' => 'Ausflüge: Hoi An & Hue'],
        'dc_now' => ['en' => 'Da Nang right now', 'ja' => '今のダナン', 'ko' => '지금 다낭은', 'zh' => '此刻的岘港', 'ru' => 'Дананг сейчас', 'vi' => 'Đà Nẵng lúc này', 'fr' => 'Da Nang en ce moment', 'de' => 'Da Nang gerade jetzt'],
        'dc_rate' => ['en' => 'Exchange rate', 'ja' => '為替レート', 'ko' => '환율', 'zh' => '汇率', 'ru' => 'Курс', 'vi' => 'Tỷ giá', 'fr' => 'Taux de change', 'de' => 'Wechselkurs'],
        'dc_local' => ['en' => 'Local time', 'ja' => '現地時間', 'ko' => '현지 시간', 'zh' => '当地时间', 'ru' => 'Местное время', 'vi' => 'Giờ địa phương', 'fr' => 'Heure locale', 'de' => 'Ortszeit'],
        'dc_weather' => ['en' => 'Weather', 'ja' => '天気', 'ko' => '날씨', 'zh' => '天气', 'ru' => 'Погода', 'vi' => 'Thời tiết', 'fr' => 'Météo', 'de' => 'Wetter'],
        'see_all' => ['en' => 'See all', 'ja' => 'すべて見る', 'ko' => '전체 보기', 'zh' => '查看全部', 'ru' => 'Все', 'vi' => 'Xem tất cả', 'fr' => 'Tout voir', 'de' => 'Alle ansehen'],

        'news_title' => ['en' => 'Latest news', 'ja' => '最新ニュース', 'ko' => '최신 뉴스', 'zh' => '最新消息', 'ru' => 'Свежие новости', 'vi' => 'Tin mới nhất', 'fr' => 'Dernières actualités', 'de' => 'Aktuelle Nachrichten'],
        'press' => ['en' => 'From the press — updated automatically', 'ja' => '報道より（自動更新）', 'ko' => '언론 보도 (자동 업데이트)', 'zh' => '媒体报道（自动更新）', 'ru' => 'Из прессы — обновляется автоматически', 'vi' => 'Tin báo chí — tự động cập nhật', 'fr' => 'Dans la presse — mis à jour automatiquement', 'de' => 'Aus der Presse – automatisch aktualisiert'],
        'press_note' => ['en' => 'Headlines link to the original articles.', 'ja' => '見出しは元記事にリンクしています。', 'ko' => '제목을 누르면 원문 기사로 이동합니다.', 'zh' => '标题链接至原文。', 'ru' => 'Заголовки ведут на оригинальные статьи.', 'vi' => 'Bấm tiêu đề để đọc bài gốc.', 'fr' => 'Les titres renvoient aux articles d’origine.', 'de' => 'Die Überschriften führen zu den Originalartikeln.'],

        'ev_kicker' => ['en' => 'What’s on', 'ja' => 'イベント情報', 'ko' => '행사 정보', 'zh' => '活动日历', 'ru' => 'Афиша', 'vi' => 'Lịch sự kiện', 'fr' => 'Agenda', 'de' => 'Veranstaltungen'],
        'ev_title' => ['en' => 'Festivals & events in <em>Hue · Da Nang · Hoi An</em>', 'ja' => '<em>フエ・ダナン・ホイアン</em>の祭りとイベント', 'ko' => '<em>후에·다낭·호이안</em> 축제와 행사', 'zh' => '<em>顺化·岘港·会安</em>节庆与活动', 'ru' => 'Фестивали и события <em>Хюэ · Дананг · Хойан</em>', 'vi' => 'Lễ hội & sự kiện <em>Huế · Đà Nẵng · Hội An</em>', 'fr' => 'Fêtes et événements à <em>Hué · Da Nang · Hoi An</em>', 'de' => 'Feste und Events in <em>Hue · Da Nang · Hoi An</em>'],
        'ev_intro' => [
            'en' => 'The festival calendar of Central Vietnam with official dates and sources — plus the latest tourism figures. Past events move down automatically.',
            'ja' => '中部ベトナムの祭り・イベントを公式の日程と出典つきでまとめ、最新の観光統計も掲載。終了したイベントは自動で下へ移動します。',
            'ko' => '공식 일정과 출처를 담은 베트남 중부 축제 달력과 최신 관광 통계. 지난 행사는 자동으로 아래로 이동합니다.',
            'zh' => '越南中部节庆日历，附官方日期与来源，以及最新旅游数据。已结束的活动会自动下移。',
            'ru' => 'Календарь фестивалей Центрального Вьетнама с официальными датами и источниками, а также свежая туристическая статистика. Прошедшие события уходят вниз автоматически.',
            'vi' => 'Lịch lễ hội miền Trung có ngày chính thức và nguồn dẫn, kèm số liệu du lịch mới nhất. Sự kiện đã qua tự động chuyển xuống dưới.',
            'fr' => 'Le calendrier des fêtes du Centre du Vietnam, avec dates officielles et sources, et les derniers chiffres du tourisme. Les événements passés descendent automatiquement.',
            'de' => 'Der Festkalender Zentralvietnams mit offiziellen Daten und Quellen – dazu die neuesten Tourismuszahlen. Vergangene Termine rutschen automatisch nach unten.',
        ],
        'ev_upcoming' => ['en' => 'Coming up', 'ja' => 'これからのイベント', 'ko' => '다가오는 행사', 'zh' => '即将举行', 'ru' => 'Скоро', 'vi' => 'Sắp diễn ra', 'fr' => 'À venir', 'de' => 'Demnächst'],
        'ev_past' => ['en' => 'Earlier this year — annual highlights (dates change each year)', 'ja' => '今年すでに開催 — 毎年の主な行事（日程は毎年変わります）', 'ko' => '올해 지난 행사 — 매년 열리는 주요 행사 (일정은 매년 변경)', 'zh' => '今年已举行——年度重点活动（日期每年不同）', 'ru' => 'Уже прошли в этом году — ежегодные события (даты меняются)', 'vi' => 'Đã diễn ra trong năm — sự kiện thường niên (ngày thay đổi mỗi năm)', 'fr' => 'Déjà passés cette année — rendez-vous annuels (dates variables)', 'de' => 'Bereits vorbei – jährliche Höhepunkte (Daten ändern sich)'],
        'ev_all' => ['en' => 'All', 'ja' => 'すべて', 'ko' => '전체', 'zh' => '全部', 'ru' => 'Все', 'vi' => 'Tất cả', 'fr' => 'Tous', 'de' => 'Alle'],
        'ev_source' => ['en' => 'Source', 'ja' => '出典', 'ko' => '출처', 'zh' => '来源', 'ru' => 'Источник', 'vi' => 'Nguồn', 'fr' => 'Source', 'de' => 'Quelle'],
        'ev_none' => ['en' => 'No upcoming events listed yet — check back soon.', 'ja' => '現在掲載中のイベントはありません。', 'ko' => '예정된 행사가 아직 없습니다.', 'zh' => '暂无即将举行的活动。', 'ru' => 'Пока нет запланированных событий.', 'vi' => 'Chưa có sự kiện sắp tới — vui lòng quay lại sau.', 'fr' => 'Aucun événement à venir pour le moment.', 'de' => 'Derzeit keine anstehenden Events.'],
        'ev_stay' => ['en' => 'Coming for this event? We will find you a room nearby.', 'ja' => 'このイベントに合わせて来ますか？近くの宿をお探しします。', 'ko' => '이 행사에 오시나요? 가까운 숙소를 찾아드립니다.', 'zh' => '为这个活动而来？我们帮您找附近的住宿。', 'ru' => 'Едете на это событие? Подберём жильё рядом.', 'vi' => 'Đến vì sự kiện này? Chúng tôi tìm phòng gần đó cho bạn.', 'fr' => 'Vous venez pour cet événement ? Nous trouvons une chambre à proximité.', 'de' => 'Kommen Sie zu diesem Event? Wir finden eine Unterkunft in der Nähe.'],
        'stats_title' => ['en' => 'Tourism in numbers', 'ja' => '数字で見る観光', 'ko' => '숫자로 보는 관광', 'zh' => '旅游数据', 'ru' => 'Туризм в цифрах', 'vi' => 'Du lịch qua con số', 'fr' => 'Le tourisme en chiffres', 'de' => 'Tourismus in Zahlen'],
        'c_danang' => ['en' => 'Da Nang', 'ja' => 'ダナン', 'ko' => '다낭', 'zh' => '岘港', 'ru' => 'Дананг', 'vi' => 'Đà Nẵng', 'fr' => 'Da Nang', 'de' => 'Da Nang'],
        'c_hoian' => ['en' => 'Hoi An', 'ja' => 'ホイアン', 'ko' => '호이안', 'zh' => '会安', 'ru' => 'Хойан', 'vi' => 'Hội An', 'fr' => 'Hoi An', 'de' => 'Hoi An'],
        'c_hue' => ['en' => 'Hue', 'ja' => 'フエ', 'ko' => '후에', 'zh' => '顺化', 'ru' => 'Хюэ', 'vi' => 'Huế', 'fr' => 'Hué', 'de' => 'Hue'],

        'pt_title' => ['en' => 'Staying longer, renting or buying?', 'ja' => '長期滞在・賃貸・購入をお考えですか？', 'ko' => '장기 체류, 임대, 매입을 고려 중이신가요?', 'zh' => '长住、租房或置业？', 'ru' => 'Надолго, аренда или покупка?', 'vi' => 'Ở dài hạn, thuê hay mua nhà?', 'fr' => 'Long séjour, location ou achat ?', 'de' => 'Länger bleiben, mieten oder kaufen?'],
        'pt_body' => ['en' => 'Our partner Hoang Hiep Real Estate lists apartments, villas and new projects across Da Nang and Hoi An for monthly rental or purchase.', 'ja' => '提携先のHoang Hiep不動産では、ダナンとホイアンのアパート、ヴィラ、新築プロジェクトを月極賃貸・購入向けに紹介しています。', 'ko' => '파트너 Hoang Hiep 부동산에서 다낭·호이안의 아파트, 빌라, 신규 프로젝트를 월세·매매로 소개합니다.', 'zh' => '合作伙伴 Hoang Hiep 房产提供岘港与会安的公寓、别墅和新项目，可月租或购买。', 'ru' => 'Наш партнёр Hoang Hiep Real Estate предлагает квартиры, виллы и новые проекты в Дананге и Хойане в аренду и на продажу.', 'vi' => 'Đối tác Hoàng Hiệp Bất động sản: căn hộ, biệt thự, dự án mới tại Đà Nẵng – Hội An cho thuê theo tháng hoặc mua bán, pháp lý minh bạch.', 'fr' => 'Notre partenaire Hoang Hiep Immobilier propose appartements, villas et programmes neufs à Da Nang et Hoi An, en location mensuelle ou à l’achat.', 'de' => 'Unser Partner Hoang Hiep Immobilien bietet Apartments, Villen und Neubauprojekte in Da Nang und Hoi An zur Monatsmiete oder zum Kauf.'],
        'pt_rent' => ['en' => 'Monthly rentals', 'ja' => '月極賃貸', 'ko' => '월세 매물', 'zh' => '月租房源', 'ru' => 'Аренда помесячно', 'vi' => 'Cho thuê dài hạn', 'fr' => 'Locations au mois', 'de' => 'Monatsmiete'],
        'pt_buy' => ['en' => 'Buy property', 'ja' => '物件を購入', 'ko' => '부동산 매입', 'zh' => '购买房产', 'ru' => 'Купить', 'vi' => 'Mua bán', 'fr' => 'Acheter', 'de' => 'Kaufen'],
        'pt_area' => ['en' => 'Property in this area', 'ja' => 'このエリアの物件', 'ko' => '이 지역 매물', 'zh' => '该区域房源', 'ru' => 'Недвижимость в районе', 'vi' => 'Bất động sản khu này', 'fr' => 'Biens dans ce quartier', 'de' => 'Immobilien in dieser Gegend'],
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

/** Link to the owner's real-estate site, in the closest language it has (vi, en, ko). */
function ds_hh_url($path)
{
    $l = ds_lang();
    $pre = $l === 'vi' ? '' : ($l === 'ko' ? 'ko/' : 'en/');
    return 'https://hiephoangmt.com/' . $pre . ltrim($path, '/');
}

/** Four top-level sections; a section with children opens a dropdown. */
function ds_menu()
{
    return [
        ['label' => ds_sec_t('m_dn'), 'url' => ds_route_url('discover'), 'on' => ds_route() === 'discover' || (is_category() && in_array(ds_term_key(get_queried_object_id()), ['culture', 'food', 'places', 'news'], true)), 'children' => [
            ['label' => ds_sec_t('m_overview'), 'url' => ds_route_url('discover')],
            ['label' => ds_sec_t('dc_culture'), 'url' => ds_cat_link('culture')],
            ['label' => ds_text('nav_food'), 'url' => ds_cat_link('food')],
            ['label' => ds_text('nav_places'), 'url' => ds_cat_link('places')],
            ['label' => ds_sec_t('m_news'), 'url' => ds_cat_link('news')],
        ]],
        ['label' => ds_sec_t('m_events'), 'url' => ds_route_url('events'), 'on' => ds_route() === 'events'],
        ['label' => ds_sec_t('m_tips'), 'url' => ds_cat_link('plan'), 'on' => is_category() && ds_term_key(get_queried_object_id()) === 'plan'],
        ['label' => ds_sec_t('m_book'), 'url' => ds_stays_url(), 'on' => ds_route() === 'stays'],
        ['label' => ds_sec_t('m_realestate'), 'url' => ds_cat_link('realestate'), 'on' => is_category() && ds_term_key(get_queried_object_id()) === 'realestate', 'children' => [
            ['label' => ds_sec_t('re_projects'), 'url' => ds_hh_url('du-an/')],
            ['label' => ds_sec_t('re_map'), 'url' => ds_cat_link('realestate') . '#ban-do'],
            ['label' => ds_sec_t('re_river'), 'url' => ds_hh_url('can-ho-ven-song-han-da-nang/')],
            ['label' => ds_sec_t('re_new'), 'url' => ds_hh_url('du-an-can-ho-moi-da-nang/')],
            ['label' => ds_sec_t('re_sale'), 'url' => ds_hh_url('mua-ban/')],
            ['label' => ds_sec_t('re_rent'), 'url' => ds_hh_url('cho-thue/')],
            ['label' => ds_sec_t('re_news'), 'url' => ds_cat_link('realestate')],
        ]],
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
        return ds_sec_t('dc_kicker') . ' — DanangStay';
    }
    if (get_query_var('ds_events')) {
        return wp_strip_all_tags(ds_sec_t('ev_title')) . ' — DanangStay';
    }
    return $title;
}, 20);

/* ------------------------------------------------------------------ */
/* News category (created once, in every language)                     */
/* ------------------------------------------------------------------ */

add_action('admin_init', function () {
    if (get_option('ds_news_cat') === '2' || !function_exists('pll_set_term_language')) {
        return;
    }
    $map = get_option('ds_cat_map', []);
    foreach (['news' => 'm_news', 'realestate' => 'm_realestate'] as $ckey => $sk) {
    $names = ds_sec_strings()[$sk];
    $group = [];
    foreach (ds_langs() as $slug => $l) {
        $term_slug = $ckey . ($slug === 'en' ? '' : '-' . $slug);
        $t = get_term_by('slug', $term_slug, 'category');
        $id = $t ? $t->term_id : 0;
        if (!$id) {
            $r = wp_insert_term($names[$slug], 'category', ['slug' => $term_slug]);
            if (is_wp_error($r)) {
                continue;
            }
            $id = $r['term_id'];
        }
        pll_set_term_language($id, $slug);
        update_term_meta($id, 'ds_key', $ckey);
        $group[$slug] = $id;
    }
    if ($group) {
        pll_save_term_translations($group);
        $map[$ckey] = $group;
    }
    }
    update_option('ds_cat_map', $map);
    update_option('ds_news_cat', '2');
});

/* ------------------------------------------------------------------ */
/* Self-updating press headlines (RSS, cached)                         */
/* ------------------------------------------------------------------ */

function ds_feed_sources()
{
    return ds_lang() === 'vi'
        ? ['https://vnexpress.net/rss/du-lich.rss', 'https://tuoitre.vn/rss/du-lich.rss', 'https://baovanhoa.vn/rss/du-lich.rss', 'https://vietnamnet.vn/rss/du-lich.rss']
        : ['https://e.vnexpress.net/rss/travel.rss'];
}

/** Recent headlines that mention Da Nang, Hoi An or Hue. Titles and links only. */
function ds_feed_items($limit = 8)
{
    $key = 'ds_feed_' . (ds_lang() === 'vi' ? 'vi' : 'en');
    $items = get_transient($key);
    if (!is_array($items)) {
        $items = [];
        $re = '/(Đà Nẵng|Da Nang|Danang|Hội An|Hoi An|Huế|\bHue\b|Sơn Trà|Son Tra|Bà Nà|Ba Na|Mỹ Khê|My Khe)/iu';
        foreach (ds_feed_sources() as $url) {
            $res = wp_remote_get($url, ['timeout' => 8, 'user-agent' => 'Mozilla/5.0 (DanangStay headline reader)']);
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
          <tr><th>Thành phố</th><td><select name="dse[city]"><?php foreach (['danang' => 'Đà Nẵng', 'hoian' => 'Hội An', 'hue' => 'Huế'] as $k => $v) : ?><option value="<?php echo esc_attr($k); ?>"<?php selected($d['city'], $k); ?>><?php echo esc_html($v); ?></option><?php endforeach; ?></select></td></tr>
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
        echo esc_html(['danang' => 'Đà Nẵng', 'hoian' => 'Hội An', 'hue' => 'Huế'][$d['city']] ?? '');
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
    $P1 = 'https://danangfantasticity.com/vi/news/danang-2026-the-official-events-festivals-calendar';
    $P3 = 'https://www.vietnamplus.vn/da-nang-cong-bo-loat-su-kien-le-hoi-to-chuc-dip-cuoi-nam-post1145565.vnp';
    $HUE = 'https://baovanhoa.vn/van-hoa/tai-hien-le-ban-soc-va-cong-bo-festival-hue-2026-194361.html';
    $ev = [
        ['Hoi An International Lantern Festival — “Hoi An, Colours of Heritage”', 'Lễ hội Đèn lồng quốc tế Hội An – “Hội An – Sắc màu Di sản”', '2026-12-03', '2026-12-06', 'hoian', 'Hoai River Square, An Hoi sculpture garden and old-town streets', 'Lantern displays, art shows and lantern-making across the Ancient Town.', 'Không gian đèn lồng, nghệ thuật và trải nghiệm làm đèn khắp phố cổ.', $P3, ''],
        ['Da Nang Christmas Market 2026', 'Chợ Giáng sinh Đà Nẵng 2026', '2026-12-04', '2026-12-06', 'danang', 'Ariyana Convention Centre, 107 Vo Nguyen Giap', 'European-style Christmas market with more than 80 stalls of food, gifts and music.', 'Chợ Giáng sinh phong cách châu Âu với hơn 80 gian hàng ẩm thực, quà tặng và âm nhạc.', $P3, ''],
        ['“Echoes of My Son” Cham art performance', 'Chương trình nghệ thuật “Âm vang Mỹ Sơn”', '2026-12-15', '', 'hoian', 'My Son Sanctuary (towers B and C)', 'Cham dance and music at the UNESCO-listed temple complex, at 9:00 and 14:45.', 'Múa và nhạc Chăm tại Khu đền tháp Mỹ Sơn, suất 9:00 và 14:45.', $P1, 'Every 15th of the month'],
        ['Christmas in Hoi An Ancient Town', 'Giáng sinh tại phố cổ Hội An', '2026-12-24', '2026-12-25', 'hoian', 'Hoi An Ancient Town', 'Christmas decorations and evening events in the lantern-lit old town.', 'Trang trí và hoạt động Giáng sinh trong phố cổ lung linh đèn lồng.', $P1, ''],
        ['Da Nang New Year Festival 2027', 'Lễ hội chào năm mới Đà Nẵng 2027', '2026-12-30', '2027-01-03', 'danang', 'Bach Dang walking street and both banks by the Dragon Bridge', 'Music, light shows, a night run along the Han River and street celebrations.', 'Âm nhạc, ánh sáng, giải chạy đêm “Thắp sáng sông Hàn” và hoạt động đường phố.', $P3, ''],
        ['Countdown to 2027', 'Countdown chào năm mới 2027', '2026-12-31', '', 'danang', 'East Sea Park (Công viên Biển Đông)', 'New Year’s Eve countdown by the sea.', 'Đếm ngược chào năm mới bên bờ biển.', $P3, ''],
        ['Hue Festival 2026 — Countdown to 2027', 'Festival Huế 2026 – Countdown chào năm mới 2027', '2026-12-31', '', 'hue', 'Hue', 'The closing night of the year-long Hue Festival 2026.', 'Đêm khép lại Festival Huế 2026 bốn mùa.', $HUE, ''],
        ['Da Nang New Year Concert', 'Hoà nhạc chào năm mới Đà Nẵng', '2027-01-01', '', 'danang', 'Da Nang Museum', 'New Year’s Day concert.', 'Hoà nhạc ngày đầu năm mới.', $P3, ''],
        ['Hoi An Full Moon (Nguyen Tieu) Festival', 'Lễ hội Nguyên Tiêu Hội An', '2026-03-01', '2026-03-04', 'hoian', 'Hoi An Ancient Quarter', 'First full moon of the lunar year: lanterns, rituals and folk games.', 'Rằm tháng Giêng: đèn lồng, nghi lễ và trò chơi dân gian.', $P1, 'Annual'],
        ['Da Nang International Marathon', 'Giải Marathon quốc tế Đà Nẵng', '2026-03-22', '', 'danang', 'East Sea Park', 'Full and half marathon along the coast and Han River bridges.', 'Chạy marathon dọc biển và các cây cầu sông Hàn.', $P1, 'Annual'],
        ['Quan The Am Festival, Marble Mountains', 'Lễ hội Quán Thế Âm Ngũ Hành Sơn', '2026-04-04', '2026-04-07', 'danang', 'Marble Mountains (Ngu Hanh Son)', 'Buddhist festival honouring the goddess of mercy, with processions and folk performances.', 'Lễ hội Phật giáo tôn vinh Quán Thế Âm, có rước kiệu và văn nghệ dân gian.', $P1, 'Annual'],
        ['Hue International Festival — opening & “Imperial Palace by Night”', 'Khai mạc Festival Quốc tế Huế – Hoàng Cung Huyễn Dạ', '2026-04-25', '', 'hue', 'Ngo Mon Square, Imperial City', 'Opening night of the spring–summer season of Hue Festival.', 'Đêm khai mạc mùa Xuân – Hạ của Festival Huế.', 'https://baophapluat.vn/nhieu-su-kien-dac-sac-tai-le-hoi-mua-ha-festival-hue-2026.html', 'Annual'],
        ['IRONMAN 70.3 Vietnam', 'IRONMAN 70.3 Việt Nam', '2026-05-10', '', 'danang', 'City beaches and coastal roads', 'Swim, bike and run triathlon — one of Da Nang’s signature sports events.', 'Ba môn phối hợp bơi – đạp – chạy, sự kiện thể thao tiêu biểu của Đà Nẵng.', $P1, 'Annual'],
        ['Da Nang International Fireworks Festival (DIFF)', 'Lễ hội Pháo hoa quốc tế Đà Nẵng (DIFF)', '2026-05-30', '2026-07-11', 'danang', 'Han River, stands on Tran Hung Dao street', 'Six competition nights with international teams over the Han River.', 'Sáu đêm thi pháo hoa của các đội quốc tế trên sông Hàn.', 'https://vietnamnews.vn/life-style/1767134/da-nang-international-fireworks-festival-to-take-place-from-may-30-to-july-11.html', 'Annual'],
        ['Hue International Arts Festival Week', 'Tuần lễ Festival Nghệ thuật Quốc tế Huế', '2026-06-13', '2026-06-18', 'hue', 'Hue', 'International music and performing-arts week.', 'Tuần lễ âm nhạc và nghệ thuật biểu diễn quốc tế.', 'https://baophapluat.vn/nhieu-chuong-trinh-nghe-thuat-dac-sac-tai-tuan-le-am-nhac-quoc-te-hue.html', ''],
        ['Da Nang Asian Film Festival (DANAFF)', 'Liên hoan phim châu Á Đà Nẵng (DANAFF)', '2026-06-28', '2026-07-04', 'danang', 'Da Nang', 'Screenings, awards and talks with Asian filmmakers.', 'Chiếu phim, trao giải và giao lưu điện ảnh châu Á.', $P1, 'Annual'],
        ['Enjoy Da Nang Festival', 'Lễ hội Tận hưởng Đà Nẵng', '2026-07-22', '2026-07-26', 'danang', 'An Hai ward', 'Street food, music and beach activities.', 'Ẩm thực đường phố, âm nhạc và hoạt động bãi biển.', $P1, 'Annual'],
        ['Hue Autumn Festival — traditional boat racing on the Perfume River', 'Lễ hội mùa Thu Huế – đua ghe truyền thống sông Hương', '2026-08-01', '2026-09-30', 'hue', 'Perfume River, Hue', 'Autumn season of Hue Festival with the traditional boat race.', 'Mùa Thu của Festival Huế với giải đua ghe truyền thống.', 'https://baoquocte.vn/festival-hue-2026-trai-nghiem-mua-thu-day-cam-xuc-giua-long-co-do-426173.html', 'Annual'],
        ['Hoi An Mid-Autumn Festival', 'Tết Trung thu Hội An', '2026-09-23', '2026-09-26', 'hoian', 'Hoi An Ancient Town', 'Lanterns, lion dances and mooncakes for the mid-autumn full moon.', 'Đèn lồng, múa lân và bánh trung thu dịp rằm tháng Tám.', $P1, 'Annual'],
    ];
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
    return "16 million | 16 triệu | overnight visitors | lượt khách lưu trú | Jan–Sep 2026 | 9 tháng 2026 | https://www.vietnamplus.vn/da-nang-don-gan-16-trieu-luot-khach-luu-tru-trong-9-thang-nam-2026-post1140183.vnp\n"
        . "9.7 million | 9,7 triệu | visitors | lượt khách | Jan–Jun 2026 | 6 tháng 2026 | https://vov.vn/du-lich/da-nang-don-97-trieu-luot-khach-trong-6-thang-khach-quoc-te-tang-gan-29-post1318204.vov\n"
        . "+29% | +29% | international visitors, year on year | khách quốc tế so với cùng kỳ | Jan–Jun 2026 | 6 tháng 2026 | https://vov.vn/du-lich/da-nang-don-97-trieu-luot-khach-trong-6-thang-khach-quoc-te-tang-gan-29-post1318204.vov\n"
        . "17.3 million | 17,3 triệu | visitors served | lượt khách phục vụ | 2025 | Năm 2025 | https://vietnamnet.vn/en/da-nang-tourism-surpasses-pre-pandemic-peak-remains-top-regional-leader-2477340.html";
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
          <p>Mỗi dòng một số liệu: <code>Giá trị (EN) | Giá trị (VI) | Mô tả (EN) | Mô tả (VI) | Thời gian (EN) | Thời gian (VI) | Link nguồn</code> — ví dụ <code>16 million | 16 triệu | overnight visitors | lượt khách lưu trú | Jan–Sep 2026 | 9 tháng 2026 | https://…</code>. Chỉ ghi số liệu có nguồn chính thức. Tỷ giá USD hiện tại: <b><?php echo esc_html(number_format((int) get_option('ds_usd_rate', 26000), 0, ',', '.')); ?> ₫</b> (tự cập nhật mỗi ngày).</p>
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
/* Partner property site                                               */
/* ------------------------------------------------------------------ */

function ds_partner_url($path = '')
{
    $base = 'https://hiephoangmt.com/';
    if (ds_lang() === 'vi') {
        return $base . ltrim($path, '/');
    }
    return $base . (ds_lang() === 'ko' ? 'ko/' : 'en/');
}

function ds_partner_area_url($area)
{
    $map = ['beach' => 'khu-vuc/son-tra/', 'river' => 'can-ho-ven-song-han-da-nang/', 'sontra' => 'khu-vuc/son-tra/', 'nonnuoc' => 'khu-vuc/ngu-hanh-son/', 'hoian' => 'khu-vuc/hoi-an/'];
    return ds_partner_url($map[$area] ?? '');
}

function ds_partner_box()
{
    ?>
    <aside class="partner">
      <div>
        <span class="kicker">hiephoangmt.com</span>
        <h3><?php echo esc_html(ds_sec_t('pt_title')); ?></h3>
        <p><?php echo esc_html(ds_sec_t('pt_body')); ?></p>
      </div>
      <div class="partner__links">
        <a class="btn btn--dark" href="<?php echo esc_url(ds_partner_url('cho-thue/')); ?>" target="_blank" rel="noopener"><?php echo esc_html(ds_sec_t('pt_rent')); ?> ↗</a>
        <a class="btn btn--dark" href="<?php echo esc_url(ds_partner_url('mua-ban/')); ?>" target="_blank" rel="noopener"><?php echo esc_html(ds_sec_t('pt_buy')); ?> ↗</a>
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