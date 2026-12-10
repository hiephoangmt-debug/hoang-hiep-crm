<?php
/**
 * Real-estate project map (category "realestate", page 1).
 * Data: inc/re-projects.json, taken from the owner's site hiephoangmt.com (vi/en/ko).
 */

function ds_repm_t($k)
{
    $s = [
        'kicker' => ['en' => 'Project map', 'ja' => 'プロジェクトマップ', 'ko' => '프로젝트 지도', 'zh' => '项目地图', 'ru' => 'Карта проектов', 'vi' => 'Bản đồ dự án', 'fr' => 'Carte des projets', 'de' => 'Projektkarte'],
        'title' => ['en' => 'Featured projects in Da Nang', 'ja' => 'ダナンの注目プロジェクト', 'ko' => '다낭 주요 분양 프로젝트', 'zh' => '岘港重点楼盘', 'ru' => 'Главные проекты Дананга', 'vi' => 'Dự án nổi bật ở Đà Nẵng', 'fr' => 'Projets phares à Da Nang', 'de' => 'Wichtige Projekte in Da Nang'],
        'lead' => ['en' => 'Tap a pin for a quick look at each project. Full details, price lists and floor plans are on the project page.', 'ja' => 'ピンをタップすると各プロジェクトの概要が表示されます。詳細・価格表・間取りはプロジェクトページへ。', 'ko' => '핀을 누르면 프로젝트 요약을 볼 수 있습니다. 상세 정보·가격표·평면도는 프로젝트 페이지에서 확인하세요.', 'zh' => '点击地图标记即可快速查看各项目，详细资料、价格表和户型图请见项目页面。', 'ru' => 'Нажмите на метку, чтобы кратко увидеть проект. Подробности, цены и планировки — на странице проекта.', 'vi' => 'Bấm vào từng ghim để xem nhanh dự án. Thông tin chi tiết, bảng giá và mặt bằng có ở trang dự án.', 'fr' => 'Touchez un repère pour un aperçu du projet. Détails, prix et plans sur la page du projet.', 'de' => 'Tippen Sie auf eine Markierung für einen Kurzüberblick. Details, Preise und Grundrisse auf der Projektseite.'],
        'more' => ['en' => 'View project details', 'ja' => 'プロジェクト詳細を見る', 'ko' => '프로젝트 자세히 보기', 'zh' => '查看项目详情', 'ru' => 'Подробнее о проекте', 'vi' => 'Xem chi tiết dự án', 'fr' => 'Voir le projet', 'de' => 'Projektdetails ansehen'],
        'all' => ['en' => 'All projects on the map', 'ja' => '地図上のすべてのプロジェクト', 'ko' => '지도에 표시된 모든 프로젝트', 'zh' => '地图上的全部项目', 'ru' => 'Все проекты на карте', 'vi' => 'Tất cả dự án trên bản đồ', 'fr' => 'Tous les projets de la carte', 'de' => 'Alle Projekte auf der Karte'],
        'a_all' => ['en' => 'All areas', 'ja' => 'すべて', 'ko' => '전체', 'zh' => '全部', 'ru' => 'Все районы', 'vi' => 'Tất cả', 'fr' => 'Toutes les zones', 'de' => 'Alle Gebiete'],
        'a_danang' => ['en' => 'Da Nang (former city)', 'ja' => 'ダナン（旧市）', 'ko' => '다낭 (구 다낭시)', 'zh' => '岘港（原市区）', 'ru' => 'Дананг (бывший город)', 'vi' => 'Đà Nẵng cũ', 'fr' => 'Da Nang (ancienne ville)', 'de' => 'Da Nang (alte Stadt)'],
        'a_hoian' => ['en' => 'Hoi An (former)', 'ja' => 'ホイアン（旧）', 'ko' => '호이안 (구)', 'zh' => '会安（原）', 'ru' => 'Хойан (бывший)', 'vi' => 'Hội An cũ', 'fr' => 'Hoi An (ancien)', 'de' => 'Hoi An (alt)'],
        'a_duyxuyen' => ['en' => 'Duy Xuyen', 'ja' => 'ズイスエン', 'ko' => '주이쑤옌', 'zh' => '维川', 'ru' => 'Зуйсюен', 'vi' => 'Duy Xuyên', 'fr' => 'Duy Xuyen', 'de' => 'Duy Xuyen'],
        'a_nuithanh' => ['en' => 'Nui Thanh (former)', 'ja' => 'ヌイタイン（旧）', 'ko' => '누이타인 (구)', 'zh' => '山城（原）', 'ru' => 'Нуйтхань (бывший)', 'vi' => 'Núi Thành cũ', 'fr' => 'Nui Thanh (ancien)', 'de' => 'Nui Thanh (alt)'],
        'a_empty' => ['en' => 'Projects in this area are being added.', 'ja' => 'このエリアのプロジェクトは準備中です。', 'ko' => '이 지역 프로젝트는 업데이트 중입니다.', 'zh' => '该区域项目正在更新中。', 'ru' => 'Проекты этого района скоро появятся.', 'vi' => 'Dự án khu vực này đang được cập nhật.', 'fr' => 'Projets de cette zone en cours d’ajout.', 'de' => 'Projekte dieses Gebiets folgen.'],
        'src' => ['en' => 'Project data: hiephoangmt.com', 'ja' => 'プロジェクト情報：hiephoangmt.com', 'ko' => '프로젝트 정보: hiephoangmt.com', 'zh' => '项目资料：hiephoangmt.com', 'ru' => 'Данные о проектах: hiephoangmt.com', 'vi' => 'Dữ liệu dự án: hiephoangmt.com', 'fr' => 'Données : hiephoangmt.com', 'de' => 'Projektdaten: hiephoangmt.com'],
    ];
    $l = ds_lang();
    return $s[$k][$l] ?? $s[$k]['en'];
}

function ds_repm_data()
{
    $f = get_template_directory() . '/inc/re-projects.json';
    $d = is_readable($f) ? json_decode(file_get_contents($f), true) : [];
    return is_array($d) ? $d : [];
}

function ds_repm_areas()
{
    return [
        'danang' => [[15.95, 108.10], [16.17, 108.33]],
        'hoian' => [[15.84, 108.28], [15.93, 108.42]],
        'duyxuyen' => [[15.72, 108.20], [15.87, 108.46]],
        'nuithanh' => [[15.33, 108.55], [15.56, 108.76]],
    ];
}

function ds_repm_area_of($ll)
{
    if (!empty($ll[2])) {
        return $ll[2];
    }
    foreach (ds_repm_areas() as $k => $b) {
        if ($ll[0] >= $b[0][0] && $ll[0] <= $b[1][0] && $ll[1] >= $b[0][1] && $ll[1] <= $b[1][1]) {
            return $k;
        }
    }
    return 'danang';
}

function ds_project_map_section()
{
    $items = ds_repm_data();
    if (!$items) {
        return '';
    }
    $l = ds_lang();
    $tl = $l === 'vi' ? 'vi' : ($l === 'ko' ? 'ko' : 'en');
    $pre = $tl === 'vi' ? '' : $tl . '/';
    $pins = [];
    ob_start(); ?>
<section class="section repm" id="ban-do">
  <div class="wrap">
    <div class="repm__head">
      <span class="kicker"><?php echo esc_html(ds_repm_t('kicker')); ?></span>
      <h2><?php echo esc_html(ds_repm_t('title')); ?></h2>
      <p><?php echo esc_html(ds_repm_t('lead')); ?></p>
    </div>
    <div class="repm__areas" role="tablist">
      <button type="button" class="is-on" data-a=""><?php echo esc_html(ds_repm_t('a_all')); ?></button>
      <?php foreach (array_keys(ds_repm_areas()) as $a) : ?><button type="button" data-a="<?php echo esc_attr($a); ?>"><?php echo esc_html(ds_repm_t('a_' . $a)); ?></button><?php endforeach; ?>
    </div>
    <div class="repm__grid">
      <div class="repm__map" id="repmMap" role="region" aria-label="<?php echo esc_attr(ds_repm_t('kicker')); ?>"></div>
      <div class="repm__panel">
        <?php foreach ($items as $i => $p) :
            $t = $p[$tl] ?? $p['vi'];
            if (empty($t['name'])) { $t = $p['vi']; }
            $url = 'https://hiephoangmt.com/' . $pre . 'du-an/' . $p['slug'] . '/';
            $pins[] = [$p['ll'][0], $p['ll'][1], $t['name'], $p['area'] ?? ds_repm_area_of($p['ll'])]; ?>
        <article class="repm__card<?php echo $i === 0 ? ' is-on' : ''; ?>" data-i="<?php echo (int) $i; ?>">
          <?php if (!empty($p['img'])) : ?><a class="repm__img" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener"><img src="<?php echo esc_url($p['img']); ?>" alt="<?php echo esc_attr($t['name']); ?>" loading="lazy" decoding="async"></a><?php endif; ?>
          <div class="repm__body">
            <?php if (!empty($t['badge'])) : ?><span class="repm__badge"><?php echo esc_html($t['badge']); ?></span><?php endif; ?>
            <h3><span class="repm__no"><?php echo (int) $i + 1; ?></span><?php echo esc_html($t['name']); ?></h3>
            <?php if (!empty($t['sub'])) : ?><p class="repm__sub"><?php echo esc_html($t['sub']); ?></p><?php endif; ?>
            <?php if (!empty($t['chips'])) : ?><div class="repm__chips"><?php foreach (array_slice($t['chips'], 0, 4) as $c) : ?><div class="repm__chip"><b><?php echo esc_html($c[0]); ?></b><span><?php echo esc_html($c[1]); ?></span></div><?php endforeach; ?></div><?php endif; ?>
            <div class="repm__acts">
              <a class="repm__btn" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener"><?php echo esc_html(ds_repm_t('more')); ?> ↗</a>
              <a class="repm__btn repm__btn--ghost" href="https://zalo.me/84904567009" target="_blank" rel="noopener">Zalo Hoàng Hiệp · 0904&nbsp;567&nbsp;009</a>
            </div>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
    <h3 class="repm__alltitle"><?php echo esc_html(ds_repm_t('all')); ?></h3>
    <ol class="repm__list">
      <?php foreach ($pins as $i => $p) : ?><li data-a="<?php echo esc_attr($p[3]); ?>"><button type="button" data-i="<?php echo (int) $i; ?>"<?php echo $i === 0 ? ' class="is-on"' : ''; ?>><span><?php echo (int) $i + 1; ?></span><?php echo esc_html($p[2]); ?></button></li><?php endforeach; ?>
    </ol>
    <p class="repm__empty" hidden><?php echo esc_html(ds_repm_t('a_empty')); ?></p>
    <p class="repm__src"><?php echo esc_html(ds_repm_t('src')); ?> · Esri, © OpenStreetMap</p>
  </div>
</section>
<script>
(function(){
  var areas=<?php echo wp_json_encode(ds_repm_areas()); ?>;
  var pins=<?php echo wp_json_encode($pins); ?>, root=document.getElementById('ban-do'); if(!root) return;
  var cards=root.querySelectorAll('.repm__card'), btns=root.querySelectorAll('.repm__list button'), markers=[], map=null;
  function show(i, fly){
    cards.forEach(function(c){c.classList.toggle('is-on', +c.dataset.i===i);});
    btns.forEach(function(b){b.classList.toggle('is-on', +b.dataset.i===i);});
    markers.forEach(function(m,k){ var el=m.getElement&&m.getElement(); if(el) el.classList.toggle('is-on',k===i); });
    if(map) setTimeout(function(){map.invalidateSize();},50);
    if(map&&fly) map.flyTo([pins[i][0],pins[i][1]], Math.max(map.getZoom(),14), {duration:.6});
    if(innerWidth<861 && fly!=='pin'){} 
  }
  btns.forEach(function(b){ b.addEventListener('click',function(){ show(+b.dataset.i,true); var p=root.querySelector('.repm__panel'); if(innerWidth<861&&p) p.scrollIntoView({behavior:'smooth',block:'start'}); }); });
  root.querySelectorAll('.repm__areas button').forEach(function(b){ b.addEventListener('click',function(){
    var a=b.dataset.a, first=-1;
    root.querySelectorAll('.repm__areas button').forEach(function(x){x.classList.toggle('is-on',x===b);});
    root.querySelectorAll('.repm__list li').forEach(function(li){ var ok=!a||li.dataset.a===a; li.hidden=!ok; if(ok&&first<0) first=+li.querySelector('button').dataset.i; });
    root.querySelector('.repm__empty').hidden=first>=0;
    if(first>=0) show(first,false);
    if(map){ if(a&&areas[a]) map.flyToBounds(areas[a],{padding:[20,20],duration:.7}); else map.flyToBounds(allB,{padding:[24,24],duration:.7}); }
  }); });
  var allB=pins.map(function(p){return [p[0],p[1]];});
  function init(){
    var L=window.L; if(!L||map) return;
    map=L.map('repmMap',{scrollWheelZoom:false, zoomControl:true});
    var src=[['https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}','Tiles © Esri'],['https://tile.openstreetmap.org/{z}/{x}/{y}.png','© OpenStreetMap']], si=0, bad=0, layer;
    function base(){ if(layer) map.removeLayer(layer); bad=0; layer=L.tileLayer(src[si][0],{maxZoom:19,attribution:src[si][1]}).addTo(map);
      layer.on('tileerror',function(){ if(++bad>4 && si<src.length-1){ si++; base(); } }); }
    base();
    var b=[];
    pins.forEach(function(p,i){
      var m=L.marker([p[0],p[1]],{icon:L.divIcon({className:'repm__pin'+(i===0?' is-on':''),html:'<span>'+(i+1)+'</span>',iconSize:[30,30],iconAnchor:[15,15]}),title:p[2]}).addTo(map);
      m.on('click',function(){ show(i,false); var p=root.querySelector('.repm__panel'); if(innerWidth<861&&p) p.scrollIntoView({behavior:'smooth',block:'start'}); });
      markers.push(m); b.push([p[0],p[1]]);
    });
    map.fitBounds(b,{padding:[24,24]});
  }
  function load(){
    if(window.L){init();return;}
    var c=document.createElement('link');c.rel='stylesheet';c.href=<?php echo wp_json_encode(get_template_directory_uri() . '/assets/vendor/leaflet/leaflet.css'); ?>;document.head.appendChild(c);
    var s=document.createElement('script');s.src=<?php echo wp_json_encode(get_template_directory_uri() . '/assets/vendor/leaflet/leaflet.js'); ?>;s.onload=init;document.head.appendChild(s);
  }
  if('IntersectionObserver' in window){ var io=new IntersectionObserver(function(e){ if(e[0].isIntersecting){io.disconnect();load();} },{rootMargin:'400px'}); io.observe(root); } else load();
})();
</script>
<?php
    return ob_get_clean();
}
