<?php
/**
 * Stays: hotels, resorts and apartments the concierge recommends.
 * One entry serves every language (names, prices and places don't change);
 * labels come from ds_stay_t(). Listing lives at /stays/ and /{lang}/stays/.
 */

if (!defined('ABSPATH')) {
    exit;
}

/* ------------------------------------------------------------------ */
/* Labels                                                              */
/* ------------------------------------------------------------------ */

function ds_stay_strings()
{
    return [
        'nav' => ['en' => 'Stays', 'ja' => '宿泊先', 'ko' => '숙소', 'zh' => '住宿', 'ru' => 'Где жить', 'vi' => 'Chỗ ở', 'fr' => 'Hébergements', 'de' => 'Unterkünfte'],
        'title' => ['en' => 'Hand-picked <em>stays</em>', 'ja' => '厳選した<em>宿泊先</em>', 'ko' => '엄선한 <em>숙소</em>', 'zh' => '精选<em>住宿</em>', 'ru' => 'Проверенное <em>жильё</em>', 'vi' => 'Chỗ ở <em>chọn lọc</em>', 'fr' => 'Des adresses <em>choisies</em>', 'de' => 'Ausgewählte <em>Unterkünfte</em>'],
        'intro' => [
            'en' => 'Hotels, resorts and apartments we have visited ourselves. Prices are a guide for your dates — ask us and we confirm the best rate within hours.',
            'ja' => '私たちが実際に訪れたホテル、リゾート、アパートメントです。料金は目安です。ご希望の日程をお知らせいただければ、数時間以内に最良の料金をご案内します。',
            'ko' => '저희가 직접 다녀온 호텔, 리조트, 아파트입니다. 요금은 참고용이며, 일정을 알려주시면 몇 시간 안에 최적의 요금을 확인해 드립니다.',
            'zh' => '我们亲自考察过的酒店、度假村和公寓。价格仅供参考，告诉我们您的日期，我们会在几小时内确认最优价格。',
            'ru' => 'Отели, курорты и апартаменты, где мы побывали сами. Цены ориентировочные — напишите нам даты, и мы подтвердим лучшую цену в течение нескольких часов.',
            'vi' => 'Khách sạn, resort và căn hộ chúng tôi đã tận mắt trải nghiệm. Giá mang tính tham khảo — gửi ngày đi, chúng tôi xác nhận giá tốt nhất trong vài giờ.',
            'fr' => 'Des hôtels, resorts et appartements que nous avons visités nous-mêmes. Les prix sont indicatifs : donnez-nous vos dates, nous confirmons le meilleur tarif en quelques heures.',
            'de' => 'Hotels, Resorts und Apartments, die wir selbst besucht haben. Die Preise sind Richtwerte – nennen Sie uns Ihre Daten, wir bestätigen den besten Preis innerhalb weniger Stunden.',
        ],
        'from' => ['en' => 'from', 'ja' => '〜', 'ko' => '부터', 'zh' => '起', 'ru' => 'от', 'vi' => 'từ', 'fr' => 'à partir de', 'de' => 'ab'],
        'night' => ['en' => 'per night', 'ja' => '1泊あたり', 'ko' => '1박 기준', 'zh' => '每晚', 'ru' => 'за ночь', 'vi' => '/ đêm', 'fr' => 'par nuit', 'de' => 'pro Nacht'],
        'ask_price' => ['en' => 'Ask for price', 'ja' => '料金はお問い合わせ', 'ko' => '요금 문의', 'zh' => '价格请咨询', 'ru' => 'Цена по запросу', 'vi' => 'Liên hệ báo giá', 'fr' => 'Prix sur demande', 'de' => 'Preis auf Anfrage'],
        'quote' => ['en' => 'Get a quote', 'ja' => '見積もりを依頼', 'ko' => '견적 받기', 'zh' => '获取报价', 'ru' => 'Узнать цену', 'vi' => 'Nhận báo giá', 'fr' => 'Demander un devis', 'de' => 'Angebot anfragen'],
        'all' => ['en' => 'All', 'ja' => 'すべて', 'ko' => '전체', 'zh' => '全部', 'ru' => 'Все', 'vi' => 'Tất cả', 'fr' => 'Tout', 'de' => 'Alle'],
        'area' => ['en' => 'Area', 'ja' => 'エリア', 'ko' => '지역', 'zh' => '区域', 'ru' => 'Район', 'vi' => 'Khu vực', 'fr' => 'Quartier', 'de' => 'Gegend'],
        'type' => ['en' => 'Type', 'ja' => 'タイプ', 'ko' => '유형', 'zh' => '类型', 'ru' => 'Тип', 'vi' => 'Loại hình', 'fr' => 'Type', 'de' => 'Art'],
        'stars' => ['en' => 'Stars', 'ja' => '星', 'ko' => '성급', 'zh' => '星级', 'ru' => 'Звёзды', 'vi' => 'Hạng sao', 'fr' => 'Étoiles', 'de' => 'Sterne'],
        'max_price' => ['en' => 'Max per night', 'ja' => '1泊の上限', 'ko' => '1박 최대', 'zh' => '每晚最高', 'ru' => 'До за ночь', 'vi' => 'Giá tối đa / đêm', 'fr' => 'Max. par nuit', 'de' => 'Max. pro Nacht'],
        'sort' => ['en' => 'Sort', 'ja' => '並び替え', 'ko' => '정렬', 'zh' => '排序', 'ru' => 'Сортировка', 'vi' => 'Sắp xếp', 'fr' => 'Trier', 'de' => 'Sortieren'],
        'sort_rec' => ['en' => 'Our picks', 'ja' => 'おすすめ順', 'ko' => '추천순', 'zh' => '推荐', 'ru' => 'Наш выбор', 'vi' => 'Đề xuất', 'fr' => 'Nos choix', 'de' => 'Empfohlen'],
        'sort_low' => ['en' => 'Price: low to high', 'ja' => '料金の安い順', 'ko' => '낮은 가격순', 'zh' => '价格从低到高', 'ru' => 'Сначала дешевле', 'vi' => 'Giá thấp → cao', 'fr' => 'Prix croissant', 'de' => 'Preis aufsteigend'],
        'sort_high' => ['en' => 'Price: high to low', 'ja' => '料金の高い順', 'ko' => '높은 가격순', 'zh' => '价格从高到低', 'ru' => 'Сначала дороже', 'vi' => 'Giá cao → thấp', 'fr' => 'Prix décroissant', 'de' => 'Preis absteigend'],
        'found' => ['en' => 'stays', 'ja' => '件', 'ko' => '곳', 'zh' => '处住宿', 'ru' => 'вариантов', 'vi' => 'chỗ ở', 'fr' => 'adresses', 'de' => 'Unterkünfte'],
        'none' => ['en' => 'No stay matches these filters. Tell us what you need and we will find it.', 'ja' => '条件に合う宿泊先がありません。ご希望をお知らせください。お探しします。', 'ko' => '조건에 맞는 숙소가 없습니다. 원하시는 조건을 알려주시면 찾아드립니다.', 'zh' => '没有符合条件的住宿。告诉我们您的需求，我们来帮您找。', 'ru' => 'Нет вариантов по этим фильтрам. Напишите, что вам нужно, — мы подберём.', 'vi' => 'Chưa có chỗ ở phù hợp bộ lọc. Hãy cho chúng tôi biết nhu cầu, chúng tôi sẽ tìm giúp.', 'fr' => 'Aucune adresse ne correspond. Dites-nous ce que vous cherchez, nous la trouverons.', 'de' => 'Keine passende Unterkunft. Sagen Sie uns, was Sie suchen – wir finden es.'],
        'map' => ['en' => 'Map', 'ja' => '地図', 'ko' => '지도', 'zh' => '地图', 'ru' => 'Карта', 'vi' => 'Bản đồ', 'fr' => 'Carte', 'de' => 'Karte'],
        'list' => ['en' => 'List', 'ja' => '一覧', 'ko' => '목록', 'zh' => '列表', 'ru' => 'Список', 'vi' => 'Danh sách', 'fr' => 'Liste', 'de' => 'Liste'],
        'see_all' => ['en' => 'See all stays', 'ja' => 'すべての宿泊先', 'ko' => '모든 숙소 보기', 'zh' => '查看全部住宿', 'ru' => 'Все варианты', 'vi' => 'Xem tất cả chỗ ở', 'fr' => 'Toutes les adresses', 'de' => 'Alle Unterkünfte'],
        'interested' => ['en' => 'I am interested in', 'ja' => '希望の宿泊先', 'ko' => '관심 있는 숙소', 'zh' => '我感兴趣的住宿', 'ru' => 'Меня интересует', 'vi' => 'Tôi quan tâm', 'fr' => 'Je suis intéressé(e) par', 'de' => 'Ich interessiere mich für'],
        'details' => ['en' => 'See details', 'ja' => '詳細を見る', 'ko' => '상세 보기', 'zh' => '查看详情', 'ru' => 'Подробнее', 'vi' => 'Xem chi tiết', 'fr' => 'Voir le détail', 'de' => 'Details ansehen'],
        'hide' => ['en' => 'Hide details', 'ja' => '閉じる', 'ko' => '접기', 'zh' => '收起', 'ru' => 'Свернуть', 'vi' => 'Thu gọn', 'fr' => 'Masquer', 'de' => 'Ausblenden'],
        'rooms_t' => ['en' => 'Room types & prices', 'ja' => '客室タイプと料金', 'ko' => '객실 유형 및 요금', 'zh' => '房型与价格', 'ru' => 'Номера и цены', 'vi' => 'Hạng phòng & giá thuê', 'fr' => 'Chambres et tarifs', 'de' => 'Zimmer und Preise'],
        'room' => ['en' => 'Room', 'ja' => '客室', 'ko' => '객실', 'zh' => '房型', 'ru' => 'Номер', 'vi' => 'Hạng phòng', 'fr' => 'Chambre', 'de' => 'Zimmer'],
        'size' => ['en' => 'Size', 'ja' => '広さ', 'ko' => '면적', 'zh' => '面积', 'ru' => 'Площадь', 'vi' => 'Diện tích', 'fr' => 'Surface', 'de' => 'Größe'],
        'guests' => ['en' => 'Guests', 'ja' => '定員', 'ko' => '인원', 'zh' => '入住人数', 'ru' => 'Гостей', 'vi' => 'Số khách', 'fr' => 'Personnes', 'de' => 'Gäste'],
        'per_night' => ['en' => 'Per night', 'ja' => '1泊', 'ko' => '1박', 'zh' => '每晚', 'ru' => 'За ночь', 'vi' => 'Giá / đêm', 'fr' => 'Par nuit', 'de' => 'Pro Nacht'],
        'about' => ['en' => 'About this stay', 'ja' => '施設について', 'ko' => '숙소 소개', 'zh' => '住宿介绍', 'ru' => 'Об объекте', 'vi' => 'Giới thiệu', 'fr' => 'À propos', 'de' => 'Über die Unterkunft'],
        'amen' => ['en' => 'Amenities', 'ja' => '設備・サービス', 'ko' => '편의시설', 'zh' => '设施', 'ru' => 'Удобства', 'vi' => 'Tiện ích', 'fr' => 'Équipements', 'de' => 'Ausstattung'],
        'loc' => ['en' => 'Location', 'ja' => '所在地', 'ko' => '위치', 'zh' => '位置', 'ru' => 'Расположение', 'vi' => 'Vị trí', 'fr' => 'Emplacement', 'de' => 'Lage'],
        'beach' => ['en' => 'To the beach', 'ja' => 'ビーチまで', 'ko' => '해변까지', 'zh' => '距海滩', 'ru' => 'До пляжа', 'vi' => 'Ra biển', 'fr' => 'Jusqu’à la plage', 'de' => 'Zum Strand'],
        'cin' => ['en' => 'Check-in', 'ja' => 'チェックイン', 'ko' => '체크인', 'zh' => '入住', 'ru' => 'Заезд', 'vi' => 'Nhận phòng', 'fr' => 'Arrivée', 'de' => 'Check-in'],
        'cout' => ['en' => 'Check-out', 'ja' => 'チェックアウト', 'ko' => '체크아웃', 'zh' => '退房', 'ru' => 'Выезд', 'vi' => 'Trả phòng', 'fr' => 'Départ', 'de' => 'Check-out'],
        'policy' => ['en' => 'Deposit & cancellation', 'ja' => '予約金・キャンセル', 'ko' => '보증금·취소 규정', 'zh' => '订金与取消政策', 'ru' => 'Депозит и отмена', 'vi' => 'Đặt cọc & huỷ phòng', 'fr' => 'Acompte et annulation', 'de' => 'Anzahlung und Storno'],
        'gmaps' => ['en' => 'Open in Google Maps', 'ja' => 'Google マップで開く', 'ko' => '구글 지도에서 보기', 'zh' => '在 Google 地图中打开', 'ru' => 'Открыть в Google Картах', 'vi' => 'Mở Google Maps', 'fr' => 'Ouvrir dans Google Maps', 'de' => 'In Google Maps öffnen'],
        'quote_room' => ['en' => 'Quote this room', 'ja' => 'この部屋を見積もる', 'ko' => '이 객실 견적', 'zh' => '询问此房型', 'ru' => 'Узнать цену', 'vi' => 'Báo giá phòng này', 'fr' => 'Devis pour cette chambre', 'de' => 'Dieses Zimmer anfragen'],
        // Areas
        'a_beach' => ['en' => 'My Khe beach', 'ja' => 'ミーケー・ビーチ', 'ko' => '미케 비치', 'zh' => '美溪海滩', 'ru' => 'Пляж Мишей', 'vi' => 'Biển Mỹ Khê', 'fr' => 'Plage de My Khe', 'de' => 'My-Khe-Strand'],
        'a_river' => ['en' => 'Han River, centre', 'ja' => 'ハン川・中心部', 'ko' => '한강·시내', 'zh' => '韩江·市中心', 'ru' => 'Река Хан, центр', 'vi' => 'Sông Hàn, trung tâm', 'fr' => 'Rivière Han, centre', 'de' => 'Han-Fluss, Zentrum'],
        'a_sontra' => ['en' => 'Son Tra', 'ja' => 'ソンチャー', 'ko' => '손짜', 'zh' => '山茶半岛', 'ru' => 'Шон Ча', 'vi' => 'Sơn Trà', 'fr' => 'Son Tra', 'de' => 'Son Tra'],
        'a_nonnuoc' => ['en' => 'Non Nuoc, south beach', 'ja' => 'ノンヌック・南ビーチ', 'ko' => '논느억 비치', 'zh' => '侬诺海滩', 'ru' => 'Нон Нуок', 'vi' => 'Non Nước, biển phía nam', 'fr' => 'Non Nuoc, plage sud', 'de' => 'Non Nuoc, Südstrand'],
        'a_hoian' => ['en' => 'Hoi An', 'ja' => 'ホイアン', 'ko' => '호이안', 'zh' => '会安', 'ru' => 'Хойан', 'vi' => 'Hội An', 'fr' => 'Hoi An', 'de' => 'Hoi An'],
        // Types
        't_hotel' => ['en' => 'Hotel', 'ja' => 'ホテル', 'ko' => '호텔', 'zh' => '酒店', 'ru' => 'Отель', 'vi' => 'Khách sạn', 'fr' => 'Hôtel', 'de' => 'Hotel'],
        't_resort' => ['en' => 'Resort', 'ja' => 'リゾート', 'ko' => '리조트', 'zh' => '度假村', 'ru' => 'Курорт', 'vi' => 'Resort', 'fr' => 'Resort', 'de' => 'Resort'],
        't_apartment' => ['en' => 'Apartment', 'ja' => 'アパートメント', 'ko' => '아파트', 'zh' => '公寓', 'ru' => 'Апартаменты', 'vi' => 'Căn hộ', 'fr' => 'Appartement', 'de' => 'Apartment'],
        't_villa' => ['en' => 'Villa', 'ja' => 'ヴィラ', 'ko' => '빌라', 'zh' => '别墅', 'ru' => 'Вилла', 'vi' => 'Villa', 'fr' => 'Villa', 'de' => 'Villa'],
        // Amenities
        'f_beachfront' => ['en' => 'Beachfront', 'ja' => 'ビーチフロント', 'ko' => '해변 앞', 'zh' => '海滨', 'ru' => 'У моря', 'vi' => 'Sát biển', 'fr' => 'Pieds dans l’eau', 'de' => 'Direkt am Strand'],
        'f_seaview' => ['en' => 'Sea view', 'ja' => '海の見える部屋', 'ko' => '오션뷰', 'zh' => '海景', 'ru' => 'Вид на море', 'vi' => 'View biển', 'fr' => 'Vue mer', 'de' => 'Meerblick'],
        'f_pool' => ['en' => 'Pool', 'ja' => 'プール', 'ko' => '수영장', 'zh' => '泳池', 'ru' => 'Бассейн', 'vi' => 'Hồ bơi', 'fr' => 'Piscine', 'de' => 'Pool'],
        'f_breakfast' => ['en' => 'Breakfast', 'ja' => '朝食付き', 'ko' => '조식 포함', 'zh' => '含早餐', 'ru' => 'Завтрак', 'vi' => 'Bữa sáng', 'fr' => 'Petit-déjeuner', 'de' => 'Frühstück'],
        'f_transfer' => ['en' => 'Airport pick-up', 'ja' => '空港送迎', 'ko' => '공항 픽업', 'zh' => '机场接送', 'ru' => 'Трансфер', 'vi' => 'Đưa đón sân bay', 'fr' => 'Transfert aéroport', 'de' => 'Flughafentransfer'],
        'f_kids' => ['en' => 'Kids club', 'ja' => 'キッズクラブ', 'ko' => '키즈클럽', 'zh' => '儿童俱乐部', 'ru' => 'Детский клуб', 'vi' => 'Khu vui chơi trẻ em', 'fr' => 'Club enfants', 'de' => 'Kinderclub'],
        'f_spa' => ['en' => 'Spa', 'ja' => 'スパ', 'ko' => '스파', 'zh' => '水疗', 'ru' => 'Спа', 'vi' => 'Spa', 'fr' => 'Spa', 'de' => 'Spa'],
        'f_kitchen' => ['en' => 'Kitchen', 'ja' => 'キッチン付き', 'ko' => '주방', 'zh' => '厨房', 'ru' => 'Кухня', 'vi' => 'Bếp riêng', 'fr' => 'Cuisine', 'de' => 'Küche'],
        'f_gym' => ['en' => 'Gym', 'ja' => 'ジム', 'ko' => '피트니스', 'zh' => '健身房', 'ru' => 'Спортзал', 'vi' => 'Phòng gym', 'fr' => 'Salle de sport', 'de' => 'Fitnessraum'],
    ];
}

function ds_stay_t($key)
{
    $s = ds_stay_strings();
    return $s[$key][ds_lang()] ?? ($s[$key]['en'] ?? $key);
}

function ds_stay_areas()
{
    return ['beach', 'river', 'sontra', 'nonnuoc', 'hoian'];
}

function ds_stay_types()
{
    return ['hotel', 'resort', 'apartment', 'villa'];
}

function ds_stay_features()
{
    return ['beachfront', 'seaview', 'pool', 'breakfast', 'transfer', 'kids', 'spa', 'kitchen', 'gym'];
}

/* ------------------------------------------------------------------ */
/* Post type & admin                                                   */
/* ------------------------------------------------------------------ */

add_action('init', function () {
    register_post_type('ds_stay', [
        'labels' => [
            'name' => 'Chỗ ở',
            'singular_name' => 'Chỗ ở',
            'add_new' => 'Thêm chỗ ở',
            'add_new_item' => 'Thêm chỗ ở mới',
            'edit_item' => 'Sửa chỗ ở',
            'all_items' => 'Tất cả chỗ ở',
            'search_items' => 'Tìm chỗ ở',
            'not_found' => 'Chưa có chỗ ở nào',
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 21,
        'menu_icon' => 'dashicons-building',
        'supports' => ['title', 'thumbnail', 'page-attributes'],
    ]);

    add_rewrite_rule('^(?:(ja|ko|zh|ru|vi|fr|de)/)?stays/?$', 'index.php?ds_stays=1&lang=$matches[1]', 'top');
});

add_filter('query_vars', function ($v) {
    $v[] = 'ds_stays';
    return $v;
});

/* Keep stays out of Polylang's translation system: one entry serves all languages. */
add_filter('pll_get_post_types', function ($types) {
    unset($types['ds_stay']);
    return $types;
}, 20);

function ds_stay_fields()
{
    return [
        'type' => 'hotel', 'area' => 'beach', 'stars' => '', 'price' => '', 'address' => '',
        'lat' => '', 'lng' => '', 'rating' => '', 'rating_src' => '', 'highlight' => '',
        'features' => [], 'gallery' => '', 'featured' => '',
        'desc' => '', 'rooms' => '', 'beach' => '', 'checkin' => '', 'checkout' => '', 'policy' => '',
    ];
}

function ds_stay($id)
{
    $d = ds_stay_fields();
    foreach ($d as $k => $def) {
        $v = get_post_meta($id, '_dss_' . $k, true);
        $d[$k] = $v === '' || $v === null ? $def : $v;
    }
    $d['features'] = is_array($d['features']) ? $d['features'] : [];
    $d['room_list'] = ds_stay_rooms($d['rooms']);
    if (!$d['price'] && $d['room_list']) {
        $prices = array_filter(array_column($d['room_list'], 'price'));
        $d['price'] = $prices ? (string) min($prices) : '';
    }
    return $d;
}

/** Rooms are entered one per line: name | size | guests | price VND | note */
function ds_stay_rooms($raw)
{
    $out = [];
    foreach (preg_split('/\r?\n/', (string) $raw) as $line) {
        $p = array_map('trim', explode('|', $line));
        if ($p[0] === '') {
            continue;
        }
        $out[] = [
            'name' => $p[0],
            'size' => $p[1] ?? '',
            'guests' => $p[2] ?? '',
            'price' => isset($p[3]) ? (int) preg_replace('/\D/', '', $p[3]) : 0,
            'note' => $p[4] ?? '',
        ];
    }
    return $out;
}

/** Short price for tables: VND for Vietnamese readers, US$ with VND for everyone else. */
function ds_stay_price_short($vnd)
{
    if (!$vnd) {
        return ds_stay_t('ask_price');
    }
    $v = number_format((int) $vnd, 0, ',', '.') . ' ₫';
    return ds_lang() === 'vi' ? $v : 'US$' . max(1, (int) round($vnd / max(1, (int) get_option('ds_usd_rate', 26000)))) . ' · ' . $v;
}

add_action('add_meta_boxes_ds_stay', function () {
    add_meta_box('dss_info', 'Thông tin chỗ ở', 'ds_stay_box', 'ds_stay', 'normal', 'high');
});

function ds_stay_box($post)
{
    wp_nonce_field('dss_save', 'dss_nonce');
    $d = ds_stay($post->ID);
    $vi = function ($key) {
        return ds_stay_strings()[$key]['vi'] ?? $key;
    };
    $sel = function ($name, $opts, $val) {
        $h = '<select name="dss[' . esc_attr($name) . ']">';
        foreach ($opts as $k => $label) {
            $h .= '<option value="' . esc_attr($k) . '"' . selected($val, (string) $k, false) . '>' . esc_html($label) . '</option>';
        }
        return $h . '</select>';
    };
    $types = [];
    foreach (ds_stay_types() as $t) {
        $types[$t] = $vi('t_' . $t);
    }
    $areas = [];
    foreach (ds_stay_areas() as $a) {
        $areas[$a] = $vi('a_' . $a);
    }
    $stars = ['' => '—', '2' => '2 sao', '3' => '3 sao', '4' => '4 sao', '5' => '5 sao'];
    ?>
    <style>.dss td,.dss th{padding:8px 10px;vertical-align:top;text-align:left}.dss input[type=text],.dss input[type=number],.dss textarea{width:100%}.dss .feat label{display:inline-block;min-width:170px;margin:0 8px 6px 0}.dss small{color:#646970}</style>
    <table class="dss widefat striped"><tbody>
      <tr><th style="width:190px">Loại hình</th><td><?php echo $sel('type', $types, $d['type']); // phpcs:ignore ?></td></tr>
      <tr><th>Khu vực</th><td><?php echo $sel('area', $areas, $d['area']); // phpcs:ignore ?></td></tr>
      <tr><th>Hạng sao</th><td><?php echo $sel('stars', $stars, (string) $d['stars']); // phpcs:ignore ?></td></tr>
      <tr><th>Giá từ (VND / đêm)</th><td><input type="number" min="0" step="1000" name="dss[price]" value="<?php echo esc_attr($d['price']); ?>"><br><small>Để trống nếu muốn hiện "Liên hệ báo giá". Khách nước ngoài sẽ thấy thêm giá quy đổi ≈ US$.</small></td></tr>
      <tr><th>Địa chỉ</th><td><input type="text" name="dss[address]" value="<?php echo esc_attr($d['address']); ?>"></td></tr>
      <tr><th>Toạ độ bản đồ</th><td><input type="text" name="dss[lat]" value="<?php echo esc_attr($d['lat']); ?>" placeholder="Vĩ độ, vd 16.0612" style="width:48%"> <input type="text" name="dss[lng]" value="<?php echo esc_attr($d['lng']); ?>" placeholder="Kinh độ, vd 108.2466" style="width:48%"><br><small>Mở Google Maps, nhấp chuột phải vào khách sạn → bấm dòng số đầu tiên để sao chép, rồi dán vào đây (dán "16.0612, 108.2466" vào ô đầu cũng được).</small></td></tr>
      <tr><th>Điểm đánh giá</th><td><input type="text" name="dss[rating]" value="<?php echo esc_attr($d['rating']); ?>" placeholder="vd 9.2" style="width:120px"> nguồn <input type="text" name="dss[rating_src]" value="<?php echo esc_attr($d['rating_src']); ?>" placeholder="vd Agoda (3.264 đánh giá)" style="width:300px"><br><small>Không bắt buộc. Chỉ ghi điểm thật đang hiển thị trên Agoda/Booking/Google.</small></td></tr>
      <tr><th>Điểm nổi bật</th><td><textarea name="dss[highlight]" rows="2" placeholder="1–2 câu ngắn bằng tiếng Anh, vd: Rooftop infinity pool facing My Khe, five minutes' walk to the beach."><?php echo esc_textarea($d['highlight']); ?></textarea><br><small>Viết bằng tiếng Anh để khách mọi nước đọc được.</small></td></tr>
      <tr><th>Hạng phòng &amp; giá</th><td><textarea name="dss[rooms]" rows="5" placeholder="Mỗi dòng một hạng phòng:  Tên | Diện tích | Số khách | Giá VND/đêm | Ghi chú
Studio view biển | 35 m² | 2 | 900000 | Ban công
Căn 1 phòng ngủ | 55 m² | 3 | 1300000 | Có bếp"><?php echo esc_textarea($d['rooms']); ?></textarea><br><small>Ngăn cách bằng dấu |. Giá "từ" trên thẻ tự lấy giá rẻ nhất nếu ô Giá từ để trống.</small></td></tr>
      <tr><th>Mô tả chi tiết</th><td><textarea name="dss[desc]" rows="4" placeholder="Giới thiệu chi tiết (nên viết tiếng Anh): phong cách, phòng, hồ bơi, nhà hàng, phù hợp với ai…"><?php echo esc_textarea($d['desc']); ?></textarea></td></tr>
      <tr><th>Ra biển / Giờ nhận–trả</th><td><input type="text" name="dss[beach]" value="<?php echo esc_attr($d['beach']); ?>" placeholder="vd 2 min walk / 200 m" style="width:32%"> <input type="text" name="dss[checkin]" value="<?php echo esc_attr($d['checkin']); ?>" placeholder="Nhận phòng, vd 14:00" style="width:32%"> <input type="text" name="dss[checkout]" value="<?php echo esc_attr($d['checkout']); ?>" placeholder="Trả phòng, vd 12:00" style="width:32%"></td></tr>
      <tr><th>Đặt cọc &amp; huỷ phòng</th><td><textarea name="dss[policy]" rows="2" placeholder="vd Deposit 30%. Free cancellation up to 7 days before arrival."><?php echo esc_textarea($d['policy']); ?></textarea></td></tr>
      <tr><th>Tiện ích</th><td class="feat"><?php foreach (ds_stay_features() as $f) : ?><label><input type="checkbox" name="dss[features][]" value="<?php echo esc_attr($f); ?>"<?php checked(in_array($f, $d['features'], true)); ?>> <?php echo esc_html($vi('f_' . $f)); ?></label><?php endforeach; ?></td></tr>
      <tr><th>Ảnh thêm</th><td>
        <input type="hidden" name="dss[gallery]" id="dss-gallery" value="<?php echo esc_attr($d['gallery']); ?>">
        <div id="dss-thumbs" style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:8px"><?php foreach (array_filter(explode(',', (string) $d['gallery'])) as $aid) {
            echo wp_get_attachment_image((int) $aid, [80, 80]);
        } ?></div>
        <button type="button" class="button" id="dss-pick">Chọn ảnh…</button> <small>Ảnh đại diện đặt ở khung "Ảnh đại diện" bên phải.</small>
      </td></tr>
      <tr><th>Nổi bật trên trang chủ</th><td><label><input type="checkbox" name="dss[featured]" value="1"<?php checked($d['featured'], '1'); ?>> Hiện trong mục "Chỗ ở chọn lọc" ở trang chủ</label></td></tr>
    </tbody></table>
    <script>
    jQuery(function ($) {
      $('#dss-pick').on('click', function () {
        var frame = wp.media({ title: 'Ảnh chỗ ở', multiple: true, library: { type: 'image' } });
        frame.on('select', function () {
          var ids = [], html = '';
          frame.state().get('selection').each(function (a) {
            ids.push(a.id);
            var s = a.attributes.sizes && (a.attributes.sizes.thumbnail || a.attributes.sizes.full);
            html += '<img src="' + (s ? s.url : a.attributes.url) + '" width="80" height="80" style="object-fit:cover">';
          });
          $('#dss-gallery').val(ids.join(','));
          $('#dss-thumbs').html(html);
        });
        frame.open();
      });
    });
    </script>
    <?php
}

add_action('admin_enqueue_scripts', function ($hook) {
    if (in_array($hook, ['post.php', 'post-new.php'], true) && get_post_type() === 'ds_stay') {
        wp_enqueue_media();
    }
});

add_action('save_post_ds_stay', function ($id) {
    if (!isset($_POST['dss_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dss_nonce'])), 'dss_save')) {
        return;
    }
    if (!current_user_can('edit_post', $id) || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)) {
        return;
    }
    $in = isset($_POST['dss']) ? wp_unslash($_POST['dss']) : []; // phpcs:ignore
    // "16.06, 108.24" pasted into the first box
    if (!empty($in['lat']) && empty($in['lng']) && strpos($in['lat'], ',') !== false) {
        [$in['lat'], $in['lng']] = array_map('trim', explode(',', $in['lat'], 2));
    }
    $out = [
        'type' => in_array($in['type'] ?? '', ds_stay_types(), true) ? $in['type'] : 'hotel',
        'area' => in_array($in['area'] ?? '', ds_stay_areas(), true) ? $in['area'] : 'beach',
        'stars' => in_array($in['stars'] ?? '', ['2', '3', '4', '5'], true) ? $in['stars'] : '',
        'price' => isset($in['price']) && $in['price'] !== '' ? (string) absint($in['price']) : '',
        'address' => sanitize_text_field($in['address'] ?? ''),
        'lat' => is_numeric($in['lat'] ?? '') ? (string) (float) $in['lat'] : '',
        'lng' => is_numeric($in['lng'] ?? '') ? (string) (float) $in['lng'] : '',
        'rating' => is_numeric($in['rating'] ?? '') ? (string) round((float) $in['rating'], 1) : '',
        'rating_src' => sanitize_text_field($in['rating_src'] ?? ''),
        'highlight' => sanitize_textarea_field($in['highlight'] ?? ''),
        'features' => array_values(array_intersect((array) ($in['features'] ?? []), ds_stay_features())),
        'gallery' => implode(',', array_filter(array_map('absint', explode(',', (string) ($in['gallery'] ?? ''))))),
        'featured' => !empty($in['featured']) ? '1' : '',
        'desc' => sanitize_textarea_field($in['desc'] ?? ''),
        'rooms' => sanitize_textarea_field($in['rooms'] ?? ''),
        'beach' => sanitize_text_field($in['beach'] ?? ''),
        'checkin' => sanitize_text_field($in['checkin'] ?? ''),
        'checkout' => sanitize_text_field($in['checkout'] ?? ''),
        'policy' => sanitize_textarea_field($in['policy'] ?? ''),
    ];
    foreach ($out as $k => $v) {
        update_post_meta($id, '_dss_' . $k, $v);
    }
});

add_filter('manage_ds_stay_posts_columns', function ($c) {
    return ['cb' => $c['cb'], 'title' => 'Tên', 'dss_area' => 'Khu vực', 'dss_type' => 'Loại', 'dss_price' => 'Giá từ', 'dss_map' => 'Bản đồ', 'date' => $c['date']];
});

add_action('manage_ds_stay_posts_custom_column', function ($col, $id) {
    $d = ds_stay($id);
    $vi = ds_stay_strings();
    switch ($col) {
        case 'dss_area':
            echo esc_html($vi['a_' . $d['area']]['vi'] ?? '');
            break;
        case 'dss_type':
            echo esc_html(($vi['t_' . $d['type']]['vi'] ?? '') . ($d['stars'] ? ' · ' . $d['stars'] . '★' : ''));
            break;
        case 'dss_price':
            echo $d['price'] ? esc_html(number_format((int) $d['price'], 0, ',', '.') . ' ₫') : '—';
            break;
        case 'dss_map':
            echo $d['lat'] && $d['lng'] ? '✓' : '<span style="color:#b32d2e">thiếu toạ độ</span>';
            break;
    }
}, 10, 2);

/* ------------------------------------------------------------------ */
/* Front end                                                           */
/* ------------------------------------------------------------------ */

function ds_stays_url()
{
    return ds_lang() === 'en' ? home_url('/stays/') : home_url('/' . ds_lang() . '/stays/');
}

/** VND → display price: VND for Vietnamese, approximate US$ for everyone else. */
function ds_stay_price_html($vnd)
{
    if (!$vnd) {
        return '<span class="stay__ask">' . esc_html(ds_stay_t('ask_price')) . '</span>';
    }
    $vnd = (int) $vnd;
    $rate = (int) get_option('ds_usd_rate', 26000);
    $main = number_format($vnd, 0, ',', '.') . ' ₫';
    if (ds_lang() === 'vi') {
        return '<small>' . esc_html(ds_stay_t('from')) . '</small> <b>' . esc_html($main) . '</b> <small>' . esc_html(ds_stay_t('night')) . '</small>';
    }
    $usd = max(1, (int) round($vnd / max(1, $rate)));
    return '<small>' . esc_html(ds_stay_t('from')) . '</small> <b>US$' . esc_html($usd) . '</b> <small>' . esc_html(ds_stay_t('night')) . ' · ' . esc_html($main) . '</small>';
}

function ds_stays_query($args = [])
{
    return get_posts(array_merge([
        'post_type' => 'ds_stay',
        'post_status' => 'publish',
        'posts_per_page' => 200,
        'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
        'no_found_rows' => true,
        'lang' => '',
    ], $args));
}

/** Data for the map and client-side filters. */
function ds_stay_json($p)
{
    $d = ds_stay($p->ID);
    return [
        'id' => $p->ID,
        'name' => get_the_title($p),
        'area' => $d['area'],
        'type' => $d['type'],
        'stars' => (int) $d['stars'],
        'price' => (int) $d['price'],
        'lat' => $d['lat'] !== '' ? (float) $d['lat'] : null,
        'lng' => $d['lng'] !== '' ? (float) $d['lng'] : null,
        'pin' => $d['price'] ? (ds_lang() === 'vi' ? number_format((int) $d['price'] / 1000, 0, ',', '.') . 'k' : 'US$' . max(1, (int) round((int) $d['price'] / max(1, (int) get_option('ds_usd_rate', 26000))))) : '?',
    ];
}

function ds_stay_card($p, $compact = false)
{
    $d = ds_stay($p->ID);
    $imgs = [];
    if (has_post_thumbnail($p)) {
        $imgs[] = get_post_thumbnail_id($p);
    }
    foreach (array_filter(explode(',', (string) $d['gallery'])) as $aid) {
        $imgs[] = (int) $aid;
    }
    $imgs = array_slice(array_unique($imgs), 0, 6);
    ?>
    <article class="stay<?php echo $compact ? ' stay--compact' : ''; ?>" data-id="<?php echo (int) $p->ID; ?>" data-area="<?php echo esc_attr($d['area']); ?>" data-type="<?php echo esc_attr($d['type']); ?>" data-stars="<?php echo (int) $d['stars']; ?>" data-price="<?php echo (int) $d['price']; ?>" data-order="<?php echo (int) $p->menu_order; ?>">
      <div class="stay__media">
        <?php if ($imgs) : ?>
          <div class="stay__slides">
            <?php foreach ($imgs as $i => $aid) {
                echo wp_get_attachment_image($aid, 'large', false, ['loading' => 'lazy', 'sizes' => '(max-width: 760px) 100vw, 360px', 'alt' => get_the_title($p)]);
            } ?>
          </div>
          <?php if (count($imgs) > 1) : ?><span class="stay__count"><?php echo count($imgs); ?> ⧉</span><?php endif; ?>
        <?php else : ?>
          <?php echo ds_img(['beach' => 'mykhe', 'river' => 'dragon_dawn', 'sontra' => 'sontra', 'nonnuoc' => 'mykhe', 'hoian' => 'hoian_river'][$d['area']] ?? 'hero', get_the_title($p), '360px'); // phpcs:ignore ?>
        <?php endif; ?>
      </div>
      <div class="stay__body">
        <p class="stay__meta"><span><?php echo esc_html(ds_stay_t('t_' . $d['type'])); ?></span><?php if ($d['stars']) : ?><span class="stay__stars" aria-label="<?php echo (int) $d['stars']; ?> ★"><?php echo esc_html(str_repeat('★', (int) $d['stars'])); ?></span><?php endif; ?></p>
        <h3><?php echo esc_html(get_the_title($p)); ?></h3>
        <p class="stay__where"><?php echo ds_icon('pin'); // phpcs:ignore ?><?php echo esc_html(ds_stay_t('a_' . $d['area'])); ?></p>
        <?php if ($d['rating']) : ?><p class="stay__rating"><b><?php echo esc_html($d['rating']); ?></b><span><?php echo esc_html($d['rating_src']); ?></span></p><?php endif; ?>
        <?php if (!$compact && $d['highlight']) : ?><p class="stay__hl"><?php echo esc_html($d['highlight']); ?></p><?php endif; ?>
        <?php if ($d['features']) : ?>
          <ul class="stay__feats"><?php foreach (array_slice($d['features'], 0, $compact ? 3 : 6) as $f) : ?><li><?php echo esc_html(ds_stay_t('f_' . $f)); ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
      </div>
      <div class="stay__side">
        <p class="stay__price"><?php echo ds_stay_price_html($d['price']); // phpcs:ignore ?></p>
        <?php if (!$compact) : ?><button type="button" class="stay__more" aria-expanded="false" aria-controls="stay-d-<?php echo (int) $p->ID; ?>" data-hide="<?php echo esc_attr(ds_stay_t('hide')); ?>"><?php echo esc_html(ds_stay_t('details')); ?></button><?php endif; ?>
        <a class="btn btn--solid stay__cta" href="<?php echo esc_url(ds_stays_url() . '#reserve'); ?>" data-stay="<?php echo esc_attr(get_the_title($p)); ?>" data-area-label="<?php echo esc_attr(ds_text('f_area_' . (['nonnuoc' => 'beach'][$d['area']] ?? $d['area']))); ?>"><?php echo esc_html(ds_stay_t('quote')); ?></a>
      </div>
      <?php if (!$compact) {
          ds_stay_detail($p, $d, $imgs);
      } ?>
    </article>
    <?php
}

function ds_stay_detail($p, $d, $imgs)
{
    $q = rawurlencode(get_the_title($p) . ($d['address'] ? ', ' . $d['address'] : ', Da Nang'));
    $map = $d['lat'] && $d['lng'] ? 'https://www.google.com/maps/search/?api=1&query=' . $d['lat'] . ',' . $d['lng'] : 'https://www.google.com/maps/search/?api=1&query=' . $q;
    ?>
    <div class="stay__detail" id="stay-d-<?php echo (int) $p->ID; ?>" hidden>
      <?php if (count($imgs) > 1) : ?>
        <div class="stay__gallery"><?php foreach ($imgs as $aid) {
            echo wp_get_attachment_image($aid, 'medium_large', false, ['loading' => 'lazy', 'alt' => get_the_title($p)]);
        } ?></div>
      <?php endif; ?>
      <div class="stay__cols">
        <div>
          <?php if ($d['room_list']) : ?>
            <h4><?php echo esc_html(ds_stay_t('rooms_t')); ?></h4>
            <table class="rooms">
              <thead><tr><th><?php echo esc_html(ds_stay_t('room')); ?></th><th><?php echo esc_html(ds_stay_t('size')); ?></th><th><?php echo esc_html(ds_stay_t('guests')); ?></th><th><?php echo esc_html(ds_stay_t('per_night')); ?></th><th></th></tr></thead>
              <tbody>
              <?php foreach ($d['room_list'] as $r) : ?>
                <tr>
                  <td data-label="<?php echo esc_attr(ds_stay_t('room')); ?>"><b><?php echo esc_html($r['name']); ?></b><?php if ($r['note']) : ?><small><?php echo esc_html($r['note']); ?></small><?php endif; ?></td>
                  <td data-label="<?php echo esc_attr(ds_stay_t('size')); ?>"><?php echo esc_html($r['size'] ?: '—'); ?></td>
                  <td data-label="<?php echo esc_attr(ds_stay_t('guests')); ?>"><?php echo esc_html($r['guests'] ?: '—'); ?></td>
                  <td data-label="<?php echo esc_attr(ds_stay_t('per_night')); ?>" class="rooms__price"><?php echo esc_html(ds_stay_price_short($r['price'])); ?></td>
                  <td><button type="button" class="rooms__quote" data-room="<?php echo esc_attr($r['name']); ?>"><?php echo esc_html(ds_stay_t('quote_room')); ?></button></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
          <?php if ($d['desc']) : ?>
            <h4><?php echo esc_html(ds_stay_t('about')); ?></h4>
            <p class="stay__desc"><?php echo nl2br(esc_html($d['desc'])); ?></p>
          <?php endif; ?>
        </div>
        <div>
          <?php if ($d['features']) : ?>
            <h4><?php echo esc_html(ds_stay_t('amen')); ?></h4>
            <ul class="stay__feats stay__feats--all"><?php foreach ($d['features'] as $f) : ?><li><?php echo esc_html(ds_stay_t('f_' . $f)); ?></li><?php endforeach; ?></ul>
          <?php endif; ?>
          <h4><?php echo esc_html(ds_stay_t('loc')); ?></h4>
          <dl class="stay__facts">
            <?php if ($d['address']) : ?><dt><?php echo ds_icon('pin'); // phpcs:ignore ?></dt><dd><?php echo esc_html($d['address']); ?></dd><?php endif; ?>
            <?php if ($d['beach']) : ?><dt><?php echo ds_icon('sun'); // phpcs:ignore ?></dt><dd><?php echo esc_html(ds_stay_t('beach') . ': ' . $d['beach']); ?></dd><?php endif; ?>
            <?php if ($d['checkin'] || $d['checkout']) : ?><dt><?php echo ds_icon('clock'); // phpcs:ignore ?></dt><dd><?php echo esc_html(trim(($d['checkin'] ? ds_stay_t('cin') . ' ' . $d['checkin'] : '') . ($d['checkin'] && $d['checkout'] ? ' · ' : '') . ($d['checkout'] ? ds_stay_t('cout') . ' ' . $d['checkout'] : ''))); ?></dd><?php endif; ?>
          </dl>
          <a class="link-arrow" href="<?php echo esc_url($map); ?>" target="_blank" rel="noopener"><?php echo esc_html(ds_stay_t('gmaps')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
          <?php if ($d['policy']) : ?>
            <h4><?php echo esc_html(ds_stay_t('policy')); ?></h4>
            <p class="stay__desc"><?php echo nl2br(esc_html($d['policy'])); ?></p>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php
}

/* Route /stays/ to its template. */
add_filter('template_include', function ($t) {
    if (get_query_var('ds_stays')) {
        status_header(200);
        return get_template_directory() . '/stays.php';
    }
    return $t;
});

add_filter('pre_get_document_title', function ($title) {
    return get_query_var('ds_stays') ? wp_strip_all_tags(ds_stay_t('title')) . ' — DanangStay' : $title;
}, 20);

add_filter('body_class', function ($c) {
    if (get_query_var('ds_stays')) {
        $c[] = 'ds-stays-page';
    }
    return $c;
});

/* Leaflet only where a map is shown. */
add_action('wp_enqueue_scripts', function () {
    if (!get_query_var('ds_stays')) {
        return;
    }
    wp_enqueue_style('leaflet', 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css', [], null);
    wp_enqueue_script('leaflet', 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js', [], null, true);
    wp_enqueue_script('ds-stays', get_template_directory_uri() . '/assets/js/stays.js', ['leaflet', 'ds-main'], DS_VER, true);
}, 30);

