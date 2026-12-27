<?php
/**
 * Homepage hero v4: crossfading full-bleed photos, centred headline,
 * four slanted "where to go" cards and an animated sea-wave edge.
 */

/** Permalink of a post by its English slug, in the current language when a translation exists. */
function ds_slug_link($slug, $fallback = '')
{
    $p = get_page_by_path($slug, OBJECT, 'post');
    if ($p) {
        $id = $p->ID;
        if (function_exists('pll_get_post')) {
            $t = pll_get_post($id, ds_lang());
            if ($t) {
                $id = $t;
            }
        }
        return get_permalink($id);
    }
    return $fallback ?: home_url('/');
}

function ds_home_places()
{
    $L = [
        'vi' => ['beach' => ['Biển Mỹ Khê', 'Bình minh & tắm biển'], 'river' => ['Sông Hàn', 'Cầu Rồng & phố đêm'], 'sontra' => ['Sơn Trà', 'Rừng xanh sát biển'], 'hoian' => ['Phố cổ Hội An', 'Đèn lồng & sông Hoài'], 'go' => 'Đi đâu trước?'],
        'ko' => ['beach' => ['미케 비치', '일출과 해수욕'], 'river' => ['한강', '용다리와 야경'], 'sontra' => ['선짜 반도', '바다 옆 숲'], 'hoian' => ['호이안 구시가', '등불과 투본강'], 'go' => '어디부터 갈까요?'],
        'ja' => ['beach' => ['ミーケー・ビーチ', '朝日と海水浴'], 'river' => ['ハン川', 'ドラゴン橋と夜景'], 'sontra' => ['ソンチャ半島', '海辺の森'], 'hoian' => ['ホイアン旧市街', 'ランタンの街'], 'go' => 'どこから行く？'],
        'zh' => ['beach' => ['美溪海滩', '日出与海水浴'], 'river' => ['汉江', '龙桥与夜景'], 'sontra' => ['山茶半岛', '海边森林'], 'hoian' => ['会安古镇', '灯笼与秋盆河'], 'go' => '先去哪里？'],
        'ru' => ['beach' => ['Пляж Микхе', 'Рассвет и море'], 'river' => ['Река Хан', 'Мост Дракона'], 'sontra' => ['Шонча', 'Лес у моря'], 'hoian' => ['Хойан', 'Фонари старого города'], 'go' => 'Куда сначала?'],
        'en' => ['beach' => ['My Khe Beach', 'Sunrise & swimming'], 'river' => ['Han River', 'Dragon Bridge by night'], 'sontra' => ['Son Tra', 'Forest by the sea'], 'hoian' => ['Hoi An Old Town', 'Lanterns & river'], 'go' => 'Where first?'],
    ];
    $t = $L[ds_lang()] ?? $L['en'];
    return [
        't' => $t,
        'cards' => [
            ['beach', 'mykhe', ds_slug_link('top-5-beaches-da-nang', ds_article_link('places'))],
            ['river', 'dragon_dawn', ds_slug_link('han-river-events-2027', ds_article_link('places'))],
            ['sontra', 'sontra_bay', ds_slug_link('son-tra-peninsula-guide', ds_article_link('places'))],
            ['hoian', 'hoian_night', ds_article_link('hoian')],
        ],
    ];
}

function ds_wave_svg($cls)
{
    $d1 = 'M0 40 C 180 10 360 10 540 40 S 900 70 1080 40 S 1260 10 1440 40 L1440 120 L0 120 Z';
    $d2 = 'M0 60 C 200 30 400 30 600 60 S 1000 90 1200 60 S 1350 40 1440 55 L1440 120 L0 120 Z';
    return '<div class="ds-wave ' . esc_attr($cls) . '" aria-hidden="true">'
        . '<svg class="ds-wave__b" viewBox="0 0 2880 120" preserveAspectRatio="none"><path d="' . $d2 . '"/><path transform="translate(1440 0)" d="' . $d2 . '"/></svg>'
        . '<svg class="ds-wave__f" viewBox="0 0 2880 120" preserveAspectRatio="none"><path d="' . $d1 . '"/><path transform="translate(1440 0)" d="' . $d1 . '"/></svg>'
        . '</div>';
}

function ds_home_hero()
{
    $pl = ds_home_places();
    $slides = ['hero', 'mykhe', 'dragon_dawn', 'sontra_bay', 'hoian_night'];
    ob_start(); ?>
<section class="hero">
  <div class="hx-slides" data-hx>
    <?php foreach ($slides as $i => $s) : ?>
      <div class="hx-slide<?php echo $i === 0 ? ' is-on' : ''; ?>" data-k="<?php echo esc_attr($s); ?>"><?php echo ds_img($s, $i === 0 ? ds_text('hero_caption') : '', '100vw', $i === 0 ? ['loading' => 'eager', 'fetchpriority' => 'high'] : []); // phpcs:ignore ?></div>
    <?php endforeach; ?>
  </div>
  <div class="wrap hx-inner">
    <span class="hx-kicker"><?php echo esc_html(ds_text('hero_kicker')); ?></span>
    <h1 class="display hx-title"><?php ds_e('hero_title'); ?></h1>
    <p class="hx-sub"><?php echo esc_html(ds_text('hero_sub')); ?></p>
    <div class="hx-ctas">
      <a class="hx-btn hx-btn--solid" href="#reserve"><?php echo esc_html(ds_text('hero_cta_stay')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
      <a class="hx-btn hx-btn--ghost" href="#discover"><?php echo esc_html(ds_text('hero_cta_explore')); ?></a>
    </div>
    <p class="hx-go"><?php echo esc_html($pl['t']['go']); ?></p>
    <div class="hx-cards">
      <?php foreach ($pl['cards'] as $i => $c) : ?>
        <a class="hx-card" href="<?php echo esc_url($c[2]); ?>" data-k="<?php echo esc_attr($c[1]); ?>" style="--i:<?php echo (int) $i; ?>">
          <span class="hx-card__img"><?php echo ds_img($c[1], $pl['t'][$c[0]][0], '(max-width: 760px) 45vw, 240px'); // phpcs:ignore ?></span>
          <span class="hx-card__tx"><b><?php echo esc_html($pl['t'][$c[0]][0]); ?></b><small><?php echo esc_html($pl['t'][$c[0]][1]); ?></small></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
  <?php echo ds_wave_svg('ds-wave--hero'); // phpcs:ignore ?>
</section>
<script>
(function(){var r=document.querySelector('[data-hx]');if(!r)return;var s=[].slice.call(r.children),i=0,t,hold=false;
function show(k){if(typeof k!=='number'&&!s.some(function(e){return e.getAttribute('data-k')===k}))return;s.forEach(function(e,j){var on=(typeof k==='number')?j===k:e.getAttribute('data-k')===k;e.classList.toggle('is-on',on);if(on)i=j;});}
function next(){if(!hold)show((i+1)%s.length);}
if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){t=setInterval(next,6000);}
[].forEach.call(document.querySelectorAll('.hx-card'),function(c){c.addEventListener('mouseenter',function(){hold=true;show(c.getAttribute('data-k'));});c.addEventListener('mouseleave',function(){hold=false;});});
})();
</script>
    <?php
    return ob_get_clean();
}
