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
    $hr = $t('hr');
    // [x, y, label key, travel time, label anchor, dx, dy]
    $places = [
        [150, 128, 'pl_haivan', '45 ' . $min, 'end', -16, 4],
        [96, 392, 'pl_bana', '50 ' . $min, 'middle', 0, 60],
        [500, 168, 'pl_sontra', '20 ' . $min, 'middle', 0, -26],
        [232, 334, 'pl_airport', '10 ' . $min, 'end', -16, 5],
        [432, 338, 'pl_mykhe', '10 ' . $min, 'start', 16, 5],
        [458, 528, 'pl_marble', '20 ' . $min, 'start', 18, 5],
        [522, 692, 'pl_hoian', '45 ' . $min, 'end', -18, 5],
    ];
    ob_start(); ?>
<figure class="map" role="img" aria-label="<?php echo esc_attr(ds_text('map_sub')); ?>">
  <svg viewBox="0 0 640 760" xmlns="http://www.w3.org/2000/svg">
    <defs>
      <pattern id="dsWaves" width="28" height="14" patternUnits="userSpaceOnUse">
        <path d="M0 7 Q7 2 14 7 T28 7" fill="none" stroke="currentColor" stroke-width=".6" opacity=".28"/>
      </pattern>
    </defs>
    <path class="map__sea" d="M140,0 C150,60 120,110 170,140 C220,170 250,230 300,245 C330,252 345,240 360,215 C380,175 400,140 450,128 C510,115 575,140 585,175 C595,210 560,240 515,250 C470,260 440,270 430,300 C425,380 440,470 465,540 C490,610 515,680 540,760 L640,760 L640,0 Z"/>
    <path class="map__waves" d="M140,0 C150,60 120,110 170,140 C220,170 250,230 300,245 C330,252 345,240 360,215 C380,175 400,140 450,128 C510,115 575,140 585,175 C595,210 560,240 515,250 C470,260 440,270 430,300 C425,380 440,470 465,540 C490,610 515,680 540,760 L640,760 L640,0 Z" fill="url(#dsWaves)"/>
    <path class="map__coast" d="M140,0 C150,60 120,110 170,140 C220,170 250,230 300,245 C330,252 345,240 360,215 C380,175 400,140 450,128 C510,115 575,140 585,175 C595,210 560,240 515,250 C470,260 440,270 430,300 C425,380 440,470 465,540 C490,610 515,680 540,760"/>
    <path class="map__river" d="M300,246 C290,290 300,330 286,380 C276,420 290,470 300,520 C312,580 380,640 505,700"/>
    <g class="map__hills">
      <path d="M40,420 l28,-46 l18,28 l16,-22 l30,40 z"/>
      <path d="M62,104 l22,-38 l16,24 l14,-18 l26,32 z"/>
      <path d="M462,226 l20,-30 l14,18 l12,-14 l20,26 z"/>
      <path d="M448,540 l8,-20 l8,20 z M462,540 l7,-16 l7,16 z"/>
    </g>
    <text class="map__sea-label" x="560" y="430"><?php echo $t('map_sea'); ?></text>
    <text class="map__river-label" x="262" y="452" transform="rotate(-78 262 452)"><?php echo $t('map_river'); ?></text>

    <g class="map__routes">
      <?php foreach ($places as $p) : ?>
        <path d="M300,300 L<?php echo (int) $p[0]; ?>,<?php echo (int) $p[1]; ?>"/>
      <?php endforeach; ?>
      <path d="M150,128 L52,36"/>
    </g>

    <g class="map__place map__place--hue">
      <text x="44" y="26" text-anchor="start"><?php echo $t('pl_hue'); ?> <tspan class="map__time">2 <?php echo $hr; ?></tspan></text>
    </g>

    <?php foreach ($places as $p) : ?>
      <g class="map__place">
        <circle cx="<?php echo (int) $p[0]; ?>" cy="<?php echo (int) $p[1]; ?>" r="6"/>
        <text x="<?php echo (int) ($p[0] + $p[5]); ?>" y="<?php echo (int) ($p[1] + $p[6]); ?>" text-anchor="<?php echo esc_attr($p[4]); ?>"><?php echo $t($p[2]); ?><tspan class="map__time" x="<?php echo (int) ($p[0] + $p[5]); ?>" dy="18"><?php echo esc_html($p[3]); ?></tspan></text>
      </g>
    <?php endforeach; ?>

    <g class="map__centre">
      <circle cx="300" cy="300" r="16" class="map__halo"/>
      <circle cx="300" cy="300" r="7"/>
      <text x="316" y="292"><?php echo $t('map_centre'); ?></text>
    </g>

    <g class="map__compass" transform="translate(588 64)">
      <circle r="20"/><path d="M0,-14 L5,4 L0,0 L-5,4 Z"/><text y="38" text-anchor="middle">N</text>
    </g>
  </svg>
</figure>
<?php
    return ob_get_clean();
}

/** Typical daytime highs (°C) and season for each month. */
function ds_climate()
{
    return [
        [25, 'good'], [26, 'best'], [28, 'best'], [30, 'best'], [33, 'best'], [34, 'good'],
        [34, 'good'], [34, 'good'], [32, 'rain'], [29, 'rain'], [27, 'rain'], [25, 'rain'],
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
