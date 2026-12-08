<?php
/**
 * Visual explainers: illustrated area map and the 12-month weather chart.
 * Both are shortcodes so they can sit inside imported articles: [ds_map] [ds_seasons].
 */

if (!defined('ABSPATH')) {
    exit;
}

function ds_map_svg()
{
    $t = function ($k) {
        return esc_html(ds_text($k));
    };
    $min = $t('min');
    // [x, y, label key, approx. drive from Duong Dong, label anchor, dx, dy]
    $places = [
        [206, 138, 'pl_north', '40 ' . $min, 'start', 16, 4],
        [160, 84, 'pl_ganhdau', '45 ' . $min, 'end', -14, -6],
        [286, 452, 'pl_airport', '15 ' . $min, 'start', 16, 5],
        [236, 512, 'pl_longbeach', '20 ' . $min, 'end', -16, 5],
        [503, 330, 'pl_hamninh', '25 ' . $min, 'start', 14, 5],
        [424, 604, 'pl_saobeach', '40 ' . $min, 'start', 16, 5],
        [338, 698, 'pl_anthoi', '45 ' . $min, 'end', -18, 5],
    ];
    $island = 'M150,90 C175,62 230,58 300,60 C380,62 470,70 540,108 C552,150 530,200 518,250 C508,300 506,330 498,370 C486,440 462,500 432,570 C410,620 380,670 340,712 C318,690 298,650 280,600 C262,550 250,520 240,470 C232,420 228,380 222,340 C214,290 196,240 176,190 C162,150 146,120 150,90 Z';
    $islets = 'M372,742 a14,8 0 1,0 28,0 a14,8 0 1,0 -28,0 Z M318,746 a9,6 0 1,0 18,0 a9,6 0 1,0 -18,0 Z M412,724 a8,5 0 1,0 16,0 a8,5 0 1,0 -16,0 Z';
    ob_start(); ?>
<figure class="map" role="img" aria-label="<?php echo esc_attr(ds_text('map_sub')); ?>">
  <svg viewBox="0 0 640 760" xmlns="http://www.w3.org/2000/svg">
    <defs>
      <pattern id="dsWaves" width="28" height="14" patternUnits="userSpaceOnUse">
        <path d="M0 7 Q7 2 14 7 T28 7" fill="none" stroke="currentColor" stroke-width=".6" opacity=".28"/>
      </pattern>
    </defs>
    <path class="map__sea" fill-rule="evenodd" d="M0,0 H640 V760 H0 Z <?php echo $island . ' ' . $islets; ?>"/>
    <path class="map__waves" fill-rule="evenodd" d="M0,0 H640 V760 H0 Z <?php echo $island . ' ' . $islets; ?>" fill="url(#dsWaves)"/>
    <path class="map__coast" d="<?php echo $island . ' ' . $islets; ?>" fill="none"/>
    <g class="map__hills">
      <path d="M320,220 l26,-42 l16,26 l14,-20 l28,36 z"/>
      <path d="M400,180 l20,-32 l14,20 l12,-16 l22,28 z"/>
      <path d="M380,290 l18,-28 l12,18 l10,-12 l18,22 z"/>
    </g>
    <text class="map__sea-label" x="40" y="640"><?php echo $t('map_sea'); ?></text>
    <text class="map__river-label" x="352" y="262"><?php echo $t('map_park'); ?></text>

    <g class="map__routes">
      <?php foreach ($places as $p) : ?>
        <path d="M228,340 L<?php echo (int) $p[0]; ?>,<?php echo (int) $p[1]; ?>"/>
      <?php endforeach; ?>
    </g>

    <?php foreach ($places as $p) : ?>
      <g class="map__place">
        <circle cx="<?php echo (int) $p[0]; ?>" cy="<?php echo (int) $p[1]; ?>" r="6"/>
        <text x="<?php echo (int) ($p[0] + $p[5]); ?>" y="<?php echo (int) ($p[1] + $p[6]); ?>" text-anchor="<?php echo esc_attr($p[4]); ?>"><?php echo $t($p[2]); ?><tspan class="map__time" x="<?php echo (int) ($p[0] + $p[5]); ?>" dy="18"><?php echo esc_html($p[3]); ?></tspan></text>
      </g>
    <?php endforeach; ?>

    <g class="map__centre">
      <circle cx="228" cy="340" r="16" class="map__halo"/>
      <circle cx="228" cy="340" r="7"/>
      <text x="212" y="334" text-anchor="end"><?php echo $t('map_centre'); ?></text>
    </g>

    <g class="map__compass" transform="translate(588 64)">
      <circle r="20"/><path d="M0,-14 L5,4 L0,0 L-5,4 Z"/><text y="38" text-anchor="middle">N</text>
    </g>
  </svg>
</figure>
<?php
    return ob_get_clean();
}

/** Approximate typical daytime highs (°C) in Phu Quoc and season for each month. */
function ds_climate()
{
    return [
        [30, 'best'], [31, 'best'], [32, 'best'], [33, 'good'], [32, 'good'], [31, 'rain'],
        [30, 'rain'], [30, 'rain'], [30, 'rain'], [30, 'rain'], [30, 'good'], [30, 'best'],
    ];
}

function ds_seasons_chart()
{
    $c = ds_climate();
    ob_start(); ?>
<div class="climate">
  <ol class="climate__bars">
    <?php foreach ($c as $i => $m) : $n = $i + 1; ?>
      <li class="m-<?php echo esc_attr($m[1]); ?>">
        <span class="climate__temp"><?php echo (int) $m[0]; ?>°</span>
        <span class="climate__bar" style="--h:<?php echo (int) round(($m[0] - 18) / 18 * 100); ?>%"></span>
        <b><?php echo esc_html(ds_text('m' . $n)); ?></b>
        <small><?php echo esc_html(ds_text('m' . $n . '_t')); ?></small>
      </li>
    <?php endforeach; ?>
  </ol>
  <p class="climate__legend">
    <span><i class="m-best"></i><?php echo esc_html(ds_text('seasons_best')); ?></span>
    <span><i class="m-good"></i><?php echo esc_html(ds_text('seasons_good')); ?></span>
    <span><i class="m-rain"></i><?php echo esc_html(ds_text('seasons_rain')); ?></span>
  </p>
</div>
<?php
    return ob_get_clean();
}

add_shortcode('ds_map', 'ds_map_svg');
add_shortcode('ds_seasons', 'ds_seasons_chart');
