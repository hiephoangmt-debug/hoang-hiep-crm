<?php
/**
 * Homepage hero v4: crossfading full-bleed photos, centred headline,
 * four slanted "where to go" cards and an animated sea-wave edge.
 */

function ds_home_places()
{
    $L = [
        'vi' => ['beach' => ['Bãi Sao', 'Cát trắng, nước xanh'], 'north' => ['Bắc đảo', 'Grand World & Safari'], 'south' => ['Nam đảo', 'Cáp treo & đảo An Thới'], 'town' => ['Dương Đông', 'Dinh Cậu & chợ đêm'], 'go' => 'Đi đâu trước?'],
        'ko' => ['beach' => ['사오 비치', '하얀 모래, 푸른 바다'], 'north' => ['북부', '그랜드 월드 & 사파리'], 'south' => ['남부', '케이블카 & 안터이 섬'], 'town' => ['즈엉동', '딘까우 & 야시장'], 'go' => '어디부터 갈까요?'],
        'zh' => ['beach' => ['星沙滩', '白沙碧海'], 'north' => ['北岛', '大世界与野生动物园'], 'south' => ['南岛', '跨海缆车与安泰群岛'], 'town' => ['阳东', '丁琴庙与夜市'], 'go' => '先去哪里？'],
        'ru' => ['beach' => ['Пляж Сао', 'Белый песок'], 'north' => ['Север острова', 'Grand World и сафари'], 'south' => ['Юг острова', 'Канатная дорога'], 'town' => ['Зыонгдонг', 'Храм и ночной рынок'], 'go' => 'Куда сначала?'],
        'en' => ['beach' => ['Sao Beach', 'White sand, clear water'], 'north' => ['North island', 'Grand World & Safari'], 'south' => ['South island', 'Cable car & An Thoi islands'], 'town' => ['Duong Dong', 'Dinh Cau & night market'], 'go' => 'Where first?'],
    ];
    $t = $L[ds_lang()] ?? $L['en'];
    return [
        't' => $t,
        'cards' => [
            ['beach', 'saobeach', ds_article_link('beaches')],
            ['north', 'grandworld', ds_article_link('north')],
            ['south', 'islands', ds_article_link('south')],
            ['town', 'nightmarket', ds_article_link('duongdong')],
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
    $slides = ['sunset', 'saobeach', 'grandworld', 'islands', 'nightmarket'];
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
      <a class="hx-btn hx-btn--solid" href="<?php echo esc_url(ds_stays_url()); ?>"><?php echo esc_html(ds_text('hero_cta_stay')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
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
