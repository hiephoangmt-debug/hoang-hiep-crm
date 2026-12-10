<?php
require_once __DIR__ . '/roads.php';
/**
 * "Điểm đến" page: an island map with clickable pins; the articles for the chosen
 * place are listed underneath. Pins point at Vietnamese post IDs and Polylang
 * finds the translation for the language being read.
 */
if (!defined('ABSPATH')) exit;

/** Same projection as the coastline in ds_map_svg() (viewBox 640 x 760). */
function ds_pm_xy($lat, $lon)
{
    $k = cos(deg2rad(10.2));
    return [round(($lon - 103.80) * $k * 1290 + 122), round((10.465 - $lat) * 1290 + 20)];
}

/** Roads, airport and town names drawn under the pins. */
function ds_pm_roads_svg($towns = true)
{
    $o = '<g class="pmap__roads" aria-hidden="true">';
    foreach (['secondary', 'primary'] as $t) foreach (ds_pm_roads()[$t] as $d) $o .= '<path class="pmap__road pmap__road--' . $t . '" d="' . esc_attr($d) . '"/>';
    $o .= '</g>';
    if (!$towns) return $o;
    $lang = function_exists('ds_lang') ? ds_lang() : 'vi';
    $names = [
        'duongdong' => [10.2170, 103.9600, ['Dương Đông', 'Duong Dong', '즈엉동', 'Зыонгдонг', '阳东']],
        'anthoi'    => [10.0600, 104.0330, ['An Thới', 'An Thoi', '안터이', 'Антхой', '安泰']],
        'hamninh'   => [10.1800, 104.0500, ['Hàm Ninh', 'Ham Ninh', '함닌', 'Хамнинь', '咸宁']],
        'baithom'   => [10.3900, 104.0200, ['Bãi Thơm', 'Bai Thom', '바이텀', 'Байтхом', '拜通']],
        'ganhdau'   => [10.3500, 103.8650, ['Gành Dầu', 'Ganh Dau', '건저우', 'Ганьзау', '干遮']],
    ];
    $i = ['vi' => 0, 'en' => 1, 'ko' => 2, 'ru' => 3, 'zh' => 4][$lang] ?? 1;
    $o .= '<g class="pmap__towns" aria-hidden="true">';
    foreach ($names as $n) { [$x, $y] = ds_pm_xy($n[0], $n[1]); $o .= '<text x="' . $x . '" y="' . $y . '">' . esc_html($n[2][$i]) . '</text>'; }
    $o .= '</g>';
    return $o;
}

function ds_pm_places()
{
    // key => [lat, lon, [vi, en, ko, ru, zh], [Vietnamese post IDs], label side]
    return [
        'ganhdau'   => [10.3740, 103.8470, ['Mũi Gành Dầu', 'Ganh Dau Cape', '건저우 곶', 'Мыс Ганьзау', '干遮角'], [1231], 'end'],
        'grandworld' => [10.3380, 103.8560, ['Grand World', 'Grand World', '그랜드 월드', 'Grand World', '珍珠岛大世界'], [566], 'end'],
        'safari'    => [10.3330, 103.8900, ['Vinpearl Safari', 'Vinpearl Safari', '빈펄 사파리', 'Сафари Vinpearl', '珍珠野生动物园'], [542], 'start'],
        'baidai'    => [10.3000, 103.8560, ['Bãi Dài', 'Dai Beach', '바이자이 해변', 'Пляж Бай Зай', '长滩（Bãi Dài）'], [1237], 'end'],
        'rachvem'   => [10.3735, 103.9370, ['Rạch Vẹm', 'Rach Vem', '락벰', 'Рач Вем', '海星滩'], [554], 'start'],
        'rachtram'  => [10.3550, 103.9800, ['Rạch Tràm', 'Rach Tram', '락짬', 'Рач Чам', '拉占渔村'], [1243], 'start'],
        'park'      => [10.2900, 103.9900, ['Vườn quốc gia', 'National Park', '국립공원', 'Нацпарк', '国家公园'], [1249], 'start'],
        'duongdong' => [10.2167, 103.9600, ['Dương Đông', 'Duong Dong', '즈엉동', 'Зыонг Донг', '阳东'], [430, 436, 29], 'end'],
        'hamninh'   => [10.1800, 104.0500, ['Hàm Ninh', 'Ham Ninh', '함닌', 'Хам Нинь', '咸宁渔村'], [1170], 'start'],
        'suoitranh' => [10.1580, 104.0230, ['Suối Tranh', 'Suoi Tranh', '수오이짠 폭포', 'Водопад Суой Чань', '苏奥伊占瀑布'], [530], 'end'],
        'hoquoc'    => [10.0920, 104.0430, ['Chùa Hộ Quốc', 'Ho Quoc Pagoda', '호꾸옥 사원', 'Пагода Хо Куок', '护国寺'], [536], 'start'],
        'baisao'    => [10.0573, 104.0367, ['Bãi Sao', 'Sao Beach', '사오 해변', 'Пляж Сао', '星沙滩'], [524], 'start'],
        'baikhem'   => [10.0400, 104.0280, ['Bãi Khem', 'Khem Beach', '켐 해변', 'Пляж Кем', '金沙滩'], [1164], 'start'],
        'nhatu'     => [10.0470, 104.0150, ['Nhà tù Phú Quốc', 'Phu Quoc Prison', '푸꾸옥 감옥', 'Тюрьма Фукуок', '富国监狱'], [1152], 'end'],
        'sunset'    => [10.0150, 104.0000, ['Sunset Town', 'Sunset Town', '선셋 타운', 'Sunset Town', '日落小镇'], [548], 'end'],
        'anthoi'    => [10.0260, 104.0120, ['An Thới', 'An Thoi', '안터이', 'Ан Тхой', '安泰'], [1158], 'start'],
        'honthom'   => [9.9540, 104.0176, ['Hòn Thơm & 4 đảo', 'Hon Thom & islands', '혼텀·4섬', 'Хон Тхом и острова', '香岛与群岛'], [1146, 560, 442], 'start'],
    ];
}

function ds_pm_ui($lang)
{
    $t = [
        'vi' => ['Bản đồ điểm đến', 'Chạm vào một điểm trên bản đồ để xem bài viết về nơi đó.', 'Tất cả', 'Toàn đảo', 'Đọc nhiều', 'bài viết', 'phút đọc'],
        'en' => ['Destination map', 'Tap a place on the map to see its guides below.', 'All', 'Whole island', 'Popular guides', 'guides', 'min read'],
        'ko' => ['여행지 지도', '지도에서 장소를 누르면 아래에 관련 글이 나옵니다.', '전체', '섬 전체', '인기 글', '개의 글', '분 읽기'],
        'ru' => ['Карта мест', 'Нажмите на место на карте — ниже появятся статьи о нём.', 'Все', 'Весь остров', 'Популярное', 'статей', 'мин чтения'],
        'zh' => ['目的地地图', '点击地图上的地点，下方显示相关文章。', '全部', '全岛', '热门文章', '篇文章', '分钟阅读'],
    ];
    return $t[$lang] ?? $t['en'];
}

function ds_pm_name($names, $lang)
{
    $i = ['vi' => 0, 'en' => 1, 'ko' => 2, 'ru' => 3, 'zh' => 4][$lang] ?? 1;
    return $names[$i];
}

/** Coastline paths reused from the home-page map. */
function ds_pm_coast()
{
    static $d = null;
    if ($d === null) {
        $d = '';
        if (function_exists('ds_map_svg') && preg_match('#class="map__coast" d="([^"]+)"#', ds_map_svg(), $m)) $d = $m[1];
    }
    return $d;
}

function ds_place_map_section()
{
    $lang = ds_lang();
    $ui = ds_pm_ui($lang);
    $places = ds_pm_places();
    $pins_for = []; // translated post ID => [place keys]
    foreach ($places as $key => $p) {
        foreach ($p[3] as $vid) {
            $id = function_exists('pll_get_post') ? (int) pll_get_post($vid, $lang) : $vid;
            if ($id && get_post_status($id) === 'publish') $pins_for[$id][] = $key;
        }
    }
    // Every other article in the category is listed too, tagged "whole island".
    $term = ds_cat_term('places');
    $all = $term ? get_posts(['post_type' => 'post', 'cat' => $term->term_id, 'posts_per_page' => 80, 'lang' => $lang, 'no_found_rows' => true]) : [];
    $coast = ds_pm_coast();
    ob_start(); ?>
<section class="section pmap" id="pmap">
  <div class="wrap">
    <div class="section-head"><h2><?php echo esc_html($ui[0]); ?></h2><p><?php echo esc_html($ui[1]); ?></p></div>
    <div class="pmap__grid">
      <div class="pmap__map">
        <svg viewBox="40 10 540 720" xmlns="http://www.w3.org/2000/svg" role="group" aria-label="<?php echo esc_attr($ui[0]); ?>">
          <path class="pmap__land" d="<?php echo esc_attr($coast); ?>"/>
          <?php echo ds_pm_roads_svg(false); // phpcs:ignore ?>
          <?php foreach ($places as $key => $p) :
              $hit = false;
              foreach ($pins_for as $keys) { if (in_array($key, $keys, true)) { $hit = true; break; } }
              if (!$hit) continue;
              [$x, $y] = ds_pm_xy($p[0], $p[1]);
              $right = $p[4] === 'start'; ?>
            <g class="pmap__pin" data-pin="<?php echo esc_attr($key); ?>" tabindex="0" role="button" aria-label="<?php echo esc_attr(ds_pm_name($p[2], $lang)); ?>">
              <circle class="pmap__halo" cx="<?php echo $x; ?>" cy="<?php echo $y; ?>" r="14"/>
              <circle class="pmap__dot" cx="<?php echo $x; ?>" cy="<?php echo $y; ?>" r="7"/>
              <text x="<?php echo $x + ($right ? 12 : -12); ?>" y="<?php echo $y + 5; ?>" text-anchor="<?php echo $right ? 'start' : 'end'; ?>"><?php echo esc_html(ds_pm_name($p[2], $lang)); ?></text>
            </g>
          <?php endforeach; ?>
        </svg>
      </div>
      <div class="pmap__side">
        <div class="pmap__chips">
          <button type="button" class="pmap__chip is-on" data-pin=""><?php echo esc_html($ui[2]); ?></button>
          <?php foreach ($places as $key => $p) :
              $hit = false;
              foreach ($pins_for as $keys) { if (in_array($key, $keys, true)) { $hit = true; break; } }
              if (!$hit) continue; ?>
            <button type="button" class="pmap__chip" data-pin="<?php echo esc_attr($key); ?>"><?php echo esc_html(ds_pm_name($p[2], $lang)); ?></button>
          <?php endforeach; ?>
        </div>
        <div class="pmap__panel" aria-live="polite">
          <?php
          $item = function ($post) use ($ui) {
              $o = '<a class="pmap__item" href="' . esc_url(get_permalink($post)) . '"><span class="pmap__thumb">' . ds_img(ds_post_image_key($post->ID), get_the_title($post), '120px') . '</span><span class="pmap__it"><b>' . esc_html(get_the_title($post)) . '</b><small>' . (int) ds_reading_time($post->post_content) . ' ' . esc_html($ui[6]) . '</small></span></a>';
              return $o;
          };
          $groups = ['' => [$ui[4], array_slice($all, 0, 5)]];
          foreach ($places as $key => $p) {
              $ps = [];
              foreach ($pins_for as $pid => $keys) { if (in_array($key, $keys, true)) $ps[] = get_post($pid); }
              if ($ps) $groups[$key] = [ds_pm_name($p[2], $lang), $ps];
          }
          foreach ($groups as $gk => $g) : ?>
            <div class="pmap__group" data-group="<?php echo esc_attr($gk); ?>"<?php echo $gk === '' ? '' : ' hidden'; ?>>
              <h3><?php echo esc_html($g[0]); ?> <span><?php echo count($g[1]) . ' ' . esc_html($ui[5]); ?></span></h3>
              <?php foreach ($g[1] as $gp) echo $item($gp); // phpcs:ignore ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="journal pmap__list" id="pmapList">
      <?php foreach ($all as $post) {
          $keys = $pins_for[$post->ID] ?? ['island'];
          ob_start();
          ds_card($post);
          $html = ob_get_clean();
          echo preg_replace('#<a class="card#', '<a data-pins="' . esc_attr(implode(' ', $keys)) . '" class="card', $html, 1); // phpcs:ignore
      } ?>
    </div>
  </div>
</section>
<script>
(function(){
  var root=document.getElementById('pmap'); if(!root) return;
  var cards=root.querySelectorAll('#pmapList .card'), ctrls=root.querySelectorAll('[data-pin]');
  function pick(k, scroll){
    ctrls.forEach(function(c){ c.classList.toggle('is-on', c.getAttribute('data-pin')===k); });
    cards.forEach(function(c){ var on=!k||(' '+c.getAttribute('data-pins')+' ').indexOf(' '+k+' ')>-1; c.style.display=on?'':'none'; if(on) c.classList.add('is-in'); });
    root.querySelectorAll('.pmap__group').forEach(function(g){ g.hidden = g.getAttribute('data-group')!==k; });
    if(scroll && window.innerWidth<861){ var l=root.querySelector('.pmap__panel'); window.scrollTo({top:l.getBoundingClientRect().top+window.scrollY-90,behavior:'smooth'}); }
  }
  ctrls.forEach(function(c){
    c.addEventListener('click',function(){ pick(c.getAttribute('data-pin'), c.tagName.toLowerCase()==='g'); });
    c.addEventListener('keydown',function(e){ if(e.key==='Enter'||e.key===' '){ e.preventDefault(); pick(c.getAttribute('data-pin'), true); } });
  });
})();
</script>
<?php
    return ob_get_clean();
}

/* ------------------------------------------------------------------ */
/* Bất động sản: bản đồ dự án (dữ liệu option pqt_projects).           */
/* ------------------------------------------------------------------ */
function ds_pj_ui($lang)
{
    $t = [
        'vi' => ['Bản đồ dự án', 'Chạm vào một dự án để xem thông tin và bài viết liên quan.', 'Tất cả', 'Tin bất động sản mới', 'Chủ đầu tư', 'Loại hình', 'Tình trạng', 'Quy mô', 'Nguồn', 'phút đọc', 'dự án', 'Dự án bất động sản', 'Dự án hạ tầng', 'Đường chính', 'Hồ sơ chủ đầu tư', 'Tất cả chủ đầu tư'],
        'en' => ['Project map', 'Tap a project to see its details and related articles.', 'All', 'Latest real-estate news', 'Developer', 'Type', 'Status', 'Size', 'Source', 'min read', 'projects', 'Real-estate projects', 'Infrastructure projects', 'Main roads', 'Developer profile', 'All developers'],
        'ko' => ['프로젝트 지도', '프로젝트를 누르면 정보와 관련 글이 나옵니다.', '전체', '최신 부동산 소식', '개발사', '유형', '현황', '규모', '출처', '분 읽기', '개 프로젝트', '부동산 프로젝트', '인프라 프로젝트', '주요 도로', '개발사 프로필', '전체 개발사'],
        'ru' => ['Карта проектов', 'Нажмите на проект, чтобы увидеть данные и статьи.', 'Все', 'Свежие новости недвижимости', 'Девелопер', 'Тип', 'Статус', 'Масштаб', 'Источник', 'мин чтения', 'проектов', 'Проекты недвижимости', 'Инфраструктурные проекты', 'Главные дороги', 'Профиль девелопера', 'Все девелоперы'],
        'zh' => ['项目地图', '点击项目查看信息与相关文章。', '全部', '最新房地产资讯', '开发商', '类型', '状态', '规模', '来源', '分钟阅读', '个项目', '房地产项目', '基础设施项目', '主要道路', '开发商简介', '全部开发商'],
    ];
    return $t[$lang] ?? $t['en'];
}

function ds_project_map_section()
{
    $lang = ds_lang();
    $ui = ds_pj_ui($lang);
    $projects = array_values((array) get_option('pqt_projects', []));
    $term = ds_cat_term('realestate');
    $all = $term ? get_posts(['post_type' => 'post', 'cat' => $term->term_id, 'posts_per_page' => 60, 'lang' => $lang, 'no_found_rows' => true]) : [];
    if (!$projects) return '';
    $f = function ($p, $k) use ($lang) {
        foreach ([$lang, 'en', 'vi'] as $l) { if (!empty($p[$k . '_' . $l])) return (string) $p[$k . '_' . $l]; }
        return '';
    };
    // Infrastructure first, then real estate; numbering follows this order.
    $is_infra = function ($p) { return ($p['group'] ?? '') === 'infra' || in_array($p['key'] ?? '', ['san-bay-quoc-te-phu-quoc-mo-rong', 'nha-may-nuoc-ho-cua-can', 'khu-xu-ly-rac-dien-rac-bai-bon'], true); };
    $infra = array_values(array_filter($projects, $is_infra));
    $re = array_values(array_filter($projects, function ($p) use ($is_infra) { return !$is_infra($p); }));
    $projects = array_merge($re, $infra);
    $dev_of = function ($p) { $d = trim((string) ($p['developer'] ?? '')); if (preg_match('/\(([^)]+)\)/', $d, $m)) $d = trim($m[1]); return $d; };
    $devs = [];
    foreach ($projects as $p) { $d = $dev_of($p); if ($d !== '' && !$is_infra($p)) $devs[$d] = ($devs[$d] ?? 0) + 1; }
    arsort($devs);
    $coast = ds_pm_coast();
    $pins_for = [];
    foreach ($projects as $p) {
        foreach ((array) ($p['posts'] ?? []) as $vid) {
            $id = function_exists('pll_get_post') ? (int) pll_get_post($vid, $lang) : $vid;
            if ($id && get_post_status($id) === 'publish') $pins_for[$id][] = $p['key'];
        }
    }
    $item = function ($post) use ($ui) {
        return '<a class="pmap__item" href="' . esc_url(get_permalink($post)) . '"><span class="pmap__thumb">' . ds_img(ds_post_image_key($post->ID), get_the_title($post), '120px') . '</span><span class="pmap__it"><b>' . esc_html(get_the_title($post)) . '</b><small>' . (int) ds_reading_time($post->post_content) . ' ' . esc_html($ui[9]) . '</small></span></a>';
    };
    ob_start(); ?>
<section class="section pmap pmap--pj" id="ban-do">
  <div class="wrap">
    <div class="section-head"><h2><?php echo esc_html($ui[0]); ?></h2><p><?php echo esc_html($ui[1]); ?></p></div>
    <?php if (count($devs) > 1) : ?>
    <div class="pmap__devbar"><label for="pmapDev"><?php echo esc_html($ui[4]); ?></label>
      <select id="pmapDev" class="pmap__dev"><option value=""><?php echo esc_html($ui[2]); ?> (<?php echo count($devs); ?>)</option>
        <?php foreach ($devs as $d => $n) : ?><option value="<?php echo esc_attr($d); ?>"><?php echo esc_html($d . ' · ' . $n); ?></option><?php endforeach; ?>
      </select>
      <?php foreach ($devs as $d => $n) { $u = function_exists('ds_dev_page_url') ? ds_dev_page_url($d) : ''; if ($u) echo '<a class="pmap__devlink" data-devlink="' . esc_attr($d) . '" href="' . esc_url($u) . '" hidden>' . esc_html($ui[14]) . ' →</a>'; } // phpcs:ignore ?>
      <?php $hub = function_exists('ds_dev_page_url') ? ds_dev_page_url('__hub__') : ''; if ($hub) : ?><a class="pmap__devlink is-hub" data-devlink="" href="<?php echo esc_url($hub); ?>"><?php echo esc_html($ui[15]); ?> →</a><?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="pmap__grid">
      <div class="pmap__left">
      <div class="pmap__map">
        <svg viewBox="40 10 540 720" xmlns="http://www.w3.org/2000/svg" role="group" aria-label="<?php echo esc_attr($ui[0]); ?>">
          <path class="pmap__land" d="<?php echo esc_attr($coast); ?>"/>
          <?php echo ds_pm_roads_svg(); // phpcs:ignore ?>
          <?php foreach ($projects as $i => $p) :
              [$x, $y] = ds_pm_xy($p['lat'], $p['lon']);
              $right = $x < 330; ?>
            <g class="pmap__pin<?php echo $is_infra($p) ? ' pmap__pin--infra' : ''; echo !empty($p['approx']) ? ' pmap__pin--approx' : ''; ?>" data-dev="<?php echo esc_attr($dev_of($p)); ?>" data-pin="<?php echo esc_attr($p['key']); ?>" tabindex="0" role="button" aria-label="<?php echo esc_attr($f($p, 'name')); ?>">
              <circle class="pmap__halo" cx="<?php echo $x; ?>" cy="<?php echo $y; ?>" r="14"/>
              <circle class="pmap__dot" cx="<?php echo $x; ?>" cy="<?php echo $y; ?>" r="9"/>
              <text class="pmap__num" x="<?php echo $x; ?>" y="<?php echo $y + 4; ?>" text-anchor="middle"><?php echo $i + 1; ?></text>
            </g>
          <?php endforeach; ?>
        </svg>
        <div class="pmap__zoom"><button type="button" data-zoom="+" aria-label="Zoom in">+</button><button type="button" data-zoom="-" aria-label="Zoom out">−</button><button type="button" data-zoom="0" aria-label="Reset">⤢</button></div>
        <div class="pmap__overlay">
          <div class="pmap__olist">
            <button type="button" class="pmap__ochip is-on" data-pin=""><?php echo esc_html($ui[2]); ?> · <?php echo count($projects); ?></button>
            <?php foreach ($projects as $i => $p) : ?>
              <button type="button" class="pmap__ochip<?php echo $is_infra($p) ? ' is-infra' : ''; ?>" data-dev="<?php echo esc_attr($dev_of($p)); ?>" data-pin="<?php echo esc_attr($p['key']); ?>"><b><?php echo $i + 1; ?></b><span><?php echo esc_html($f($p, 'name')); ?></span></button>
            <?php endforeach; ?>
          </div>
          <?php if ($infra) : ?><div class="pmap__olegend"><span><i></i><?php echo esc_html($ui[11]); ?></span><span class="is-infra"><i></i><?php echo esc_html($ui[12]); ?></span><span class="is-road"><i></i><?php echo esc_html($ui[13]); ?></span></div><?php endif; ?>
        </div>
        <?php if ($infra) : ?>
        <div class="pmap__legend"><span><i></i><?php echo esc_html($ui[11]); ?></span><span class="is-infra"><i></i><?php echo esc_html($ui[12]); ?></span><span class="is-road"><i></i><?php echo esc_html($ui[13]); ?></span></div>
        <?php endif; ?>
      </div>
        <?php
          $regions = [
              ['north', 10.30, 99, [10.38, 103.95], ['Bắc đảo', 'North island', '북부', 'Север острова', '北岛'], ['Gành Dầu · Bãi Dài · Grand World', 'Ganh Dau · Bai Dai · Grand World', '건저우 · 바이자이 · 그랜드 월드', 'Ганьзау · Байзай · Grand World', '干遮 · 长滩北 · Grand World']],
              ['duongdong', 10.17, 10.30, [10.23, 103.97], ['Dương Đông', 'Duong Dong', '즈엉동', 'Зыонгдонг', '阳东'], ['Trung tâm · Cửa Cạn', 'Town centre · Cua Can', '시내 · 끄어깐', 'Центр · Кыакан', '市中心 · 汝干']],
              ['baitruong', 10.07, 10.17, [10.12, 103.99], ['Bãi Trường', 'Long Beach', '롱비치', 'Лонг-Бич', '长滩'], ['Dọc biển Tây · gần sân bay', 'West coast · near the airport', '서해안 · 공항 인근', 'Западный берег · у аэропорта', '西海岸 · 近机场']],
              ['south', 0, 10.07, [10.03, 104.02], ['Nam đảo', 'South island', '남부', 'Юг острова', '南岛'], ['An Thới · Bãi Kem · Hòn Thơm', 'An Thoi · Kem Beach · Hon Thom', '안터이 · 켐비치 · 혼텀', 'Антхой · Кем · Хонтхом', '安泰 · 奶油滩 · 香岛']],
          ];
          $li = ['vi' => 0, 'en' => 1, 'ko' => 2, 'ru' => 3, 'zh' => 4][$lang] ?? 1;
          $re_n = count($re); $infra_n = count($infra);
          $lbl = [['Dự án BĐS', 'Chủ đầu tư', 'Hạ tầng', 'Khu vực trên đảo', 'Chạm để phóng to khu vực', 'Cần bảng giá, căn trống hoặc pháp lý dự án?', 'Nhắn Hoàng Hiệp', 'dự án'],
                  ['Projects', 'Developers', 'Infrastructure', 'Areas of the island', 'Tap to zoom into an area', 'Need prices, availability or legal details?', 'Message Hoang Hiep', 'projects'],
                  ['부동산 프로젝트', '개발사', '인프라', '섬의 지역', '눌러서 지역 확대', '가격·잔여 호실·법적 사항이 궁금하세요?', '호앙히엡에게 문의', '개'],
                  ['Проекты', 'Девелоперы', 'Инфраструктура', 'Районы острова', 'Нажмите, чтобы приблизить', 'Нужны цены, наличие или юр. детали?', 'Написать Хоанг Хиепу', 'проектов'],
                  ['房地产项目', '开发商', '基础设施', '岛上区域', '点击放大该区域', '需要价格、房源或法律信息？', '联系黄协', '个项目']][$li];
        ?>
        <div class="pmap__extra">
          <div class="pmap__stats">
            <div><b><?php echo (int) $re_n; ?></b><span><?php echo esc_html($lbl[0]); ?></span></div>
            <div><b><?php echo (int) count($devs); ?></b><span><?php echo esc_html($lbl[1]); ?></span></div>
            <div><b><?php echo (int) $infra_n; ?></b><span><?php echo esc_html($lbl[2]); ?></span></div>
          </div>
          <h3 class="pmap__exh"><?php echo esc_html($lbl[3]); ?> <small><?php echo esc_html($lbl[4]); ?></small></h3>
          <div class="pmap__regions">
            <?php foreach ($regions as $rg) :
                $n = count(array_filter($re, function ($p) use ($rg) { return $p['lat'] > $rg[1] && $p['lat'] <= $rg[2]; }));
                [$rx, $ry] = ds_pm_xy($rg[3][0], $rg[3][1]); ?>
              <button type="button" class="pmap__region" data-zoomto="<?php echo $rx . ',' . $ry; ?>"><b><?php echo esc_html($rg[4][$li]); ?></b><span><?php echo esc_html($rg[5][$li]); ?></span><em><?php echo (int) $n . ' ' . esc_html($lbl[7]); ?></em></button>
            <?php endforeach; ?>
          </div>
          <a class="pmap__cta" href="https://zalo.me/84904567009" target="_blank" rel="noopener"><span><?php echo esc_html($lbl[5]); ?></span><b>Zalo · <?php echo esc_html($lbl[6]); ?> · 0904&nbsp;567&nbsp;009 →</b></a>
        </div>
      </div>
      <div class="pmap__side">
        <div class="pmap__chips">
          <button type="button" class="pmap__chip is-on" data-pin=""><?php echo esc_html($ui[2]); ?> · <?php echo count($projects) . ' ' . esc_html($ui[10]); ?></button>
          <?php foreach ([[$ui[11], false], [$ui[12], true]] as $grp) :
              $rows = array_filter($projects, function ($p) use ($is_infra, $grp) { return $is_infra($p) === $grp[1]; });
              if (!$rows) continue; ?>
            <p class="pmap__chiphead<?php echo $grp[1] ? ' is-infra' : ''; ?>"><?php echo esc_html($grp[0]); ?> <span><?php echo count($rows); ?></span></p>
            <?php foreach ($rows as $i => $p) : ?>
              <button type="button" class="pmap__chip<?php echo $grp[1] ? ' pmap__chip--infra' : ''; ?>" data-dev="<?php echo esc_attr($dev_of($p)); ?>" data-pin="<?php echo esc_attr($p['key']); ?>"><b><?php echo $i + 1; ?></b> <?php echo esc_html($f($p, 'name')); ?></button>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </div>
        <div class="pmap__panel" aria-live="polite">
          <div class="pmap__group" data-group="">
            <h3><?php echo esc_html($ui[3]); ?></h3>
            <?php foreach (array_slice($all, 0, 5) as $gp) echo $item($gp); // phpcs:ignore ?>
          </div>
          <?php foreach ($projects as $i => $p) : ?>
            <div class="pmap__group" data-group="<?php echo esc_attr($p['key']); ?>" hidden>
              <h3><?php echo esc_html(($i + 1) . '. ' . $f($p, 'name')); ?></h3>
              <dl class="pmap__facts">
                <?php foreach ([[$ui[4], $p['developer'] ?? ''], [$ui[5], $f($p, 'type')], [$ui[7], $f($p, 'area')], [$ui[6], $f($p, 'status')]] as $row) : if ($row[1] === '') continue; ?>
                  <div><dt><?php echo esc_html($row[0]); ?></dt><dd><?php echo esc_html($row[1]); ?></dd></div>
                <?php endforeach; ?>
                <?php if (!empty($p['source'])) : ?><div><dt><?php echo esc_html($ui[8]); ?></dt><dd><a href="<?php echo esc_url($p['source']); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html(wp_parse_url($p['source'], PHP_URL_HOST)); ?></a></dd></div><?php endif; ?>
              </dl>
              <?php foreach ($pins_for as $pid => $keys) { if (in_array($p['key'], $keys, true)) echo $item(get_post($pid)); } // phpcs:ignore ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
(function(){
  var root=document.getElementById('ban-do'); if(!root) return;
  var ctrls=root.querySelectorAll('[data-pin]'), svg=root.querySelector('.pmap__map svg');
  var B=[40,10,540,720], vb=B.slice(), z=1, anim=null;
  function mob(){ return window.innerWidth<861; }
  function sizes(){
    var m=mob()?1.55:1;
    root.querySelectorAll('.pmap__map g.pmap__pin').forEach(function(g){ g.style.transform='scale('+(m/Math.pow(z,.85)).toFixed(3)+')'; });
    root.querySelectorAll('.pmap__towns text').forEach(function(t){ t.style.transform='scale('+(1/Math.pow(z,.7)).toFixed(3)+')'; });
  }
  function setVB(t){
    if(anim) cancelAnimationFrame(anim);
    var f=vb.slice(), t0=performance.now();
    (function step(now){ var p=Math.min(1,(now-t0)/450), e=p<.5?2*p*p:1-Math.pow(-2*p+2,2)/2;
      vb=f.map(function(v,i){ return v+(t[i]-v)*e; }); z=B[2]/vb[2];
      svg.setAttribute('viewBox',vb.map(function(v){return v.toFixed(1);}).join(' ')); sizes();
      if(p<1) anim=requestAnimationFrame(step); })(t0);
  }
  function zoomTo(cx,cy,nz){
    nz=Math.max(1,Math.min(4,nz)); var w=B[2]/nz, h=B[3]/nz;
    var x=Math.max(B[0],Math.min(B[0]+B[2]-w,cx-w/2)), y=Math.max(B[1],Math.min(B[1]+B[3]-h,cy-h/2));
    setVB([x,y,w,h]);
  }
  function center(){ return [vb[0]+vb[2]/2, vb[1]+vb[3]/2]; }
  function pick(k, scroll){
    ctrls.forEach(function(c){ c.classList.toggle('is-on', c.getAttribute('data-pin')===k); });
    root.querySelectorAll('.pmap__group').forEach(function(g){ g.hidden = g.getAttribute('data-group')!==k; });
    var d=k&&root.querySelector('g.pmap__pin[data-pin="'+k+'"] .pmap__dot');
    if(d){ var nz=mob()?2.6:1.8; zoomTo(+d.getAttribute('cx')-(mob()?B[2]/nz*.22:0), +d.getAttribute('cy'), nz); } else setVB(B.slice());
    if(scroll && mob()){ var l=root.querySelector('.pmap__panel'); window.scrollTo({top:l.getBoundingClientRect().top+window.scrollY-90,behavior:'smooth'}); }
  }
  ctrls.forEach(function(c){
    c.addEventListener('click',function(){ pick(c.getAttribute('data-pin'), c.tagName.toLowerCase()==='g'); });
    c.addEventListener('keydown',function(e){ if(e.key==='Enter'||e.key===' '){ e.preventDefault(); pick(c.getAttribute('data-pin'), true); } });
  });
  root.querySelectorAll('[data-zoom]').forEach(function(b){ b.addEventListener('click',function(){
    var a=b.getAttribute('data-zoom'), c=center();
    if(a==='0') return setVB(B.slice());
    zoomTo(c[0],c[1], z*(a==='+'?1.6:1/1.6));
  }); });
  var dsel=root.querySelector('.pmap__dev');
  if(dsel) dsel.addEventListener('change',function(){
    var v=dsel.value, pts=[];
    root.querySelectorAll('[data-dev]').forEach(function(el){
      var ok=!v||el.getAttribute('data-dev')===v;
      if(el.tagName.toLowerCase()==='g'){ el.classList.toggle('is-dim',!ok); if(ok&&v){ var d=el.querySelector('.pmap__dot'); pts.push([+d.getAttribute('cx'),+d.getAttribute('cy')]); } }
      else el.style.display=ok?'':'none';
    });
    root.querySelectorAll('[data-devlink]').forEach(function(a){ a.hidden = a.getAttribute('data-devlink')!==v; });
    pick('',false);
    if(pts.length){ var xs=pts.map(function(p){return p[0];}), ys=pts.map(function(p){return p[1];});
      var cx=(Math.min.apply(0,xs)+Math.max.apply(0,xs))/2, cy=(Math.min.apply(0,ys)+Math.max.apply(0,ys))/2;
      var span=Math.max((Math.max.apply(0,xs)-Math.min.apply(0,xs))/B[2],(Math.max.apply(0,ys)-Math.min.apply(0,ys))/B[3]);
      zoomTo(cx-(mob()?B[2]/2.2*.2:0),cy,Math.min(mob()?2.6:2.2,1/Math.max(span*1.6,.35))); }
  });
  root.querySelectorAll('[data-zoomto]').forEach(function(b){ b.addEventListener('click',function(){
    var c=b.getAttribute('data-zoomto').split(','); pick('',false); zoomTo(+c[0],+c[1],2.2);
    var m=root.querySelector('.pmap__map'); if(m.getBoundingClientRect().top<70) window.scrollTo({top:m.getBoundingClientRect().top+window.scrollY-90,behavior:'smooth'});
  }); });
  sizes(); window.addEventListener('resize',sizes);
})();
</script>
<?php
    return ob_get_clean();
}
