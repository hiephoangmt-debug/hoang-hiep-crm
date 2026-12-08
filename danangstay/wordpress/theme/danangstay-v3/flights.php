<?php
/**
 * Flight ticket desk: hotline, direct routes and a fare request form.
 */
get_header();
$phone = ds_flight_phone();
$tel = preg_replace('/[^0-9+]/', '', $phone);
$pretty = trim(preg_replace('/^(\d{4})(\d{3})(\d{3})$/', '$1 $2 $3', $tel));
?>
<section class="flight-hero">
  <div class="flight-hero__bg"><?php echo ds_img('sontra_bay', '', '100vw', ['loading' => 'eager', 'fetchpriority' => 'high']); // phpcs:ignore ?></div>
  <div class="wrap flight-hero__grid">
    <div>
      <span class="kicker"><?php echo esc_html(ds_flight_t('kicker')); ?></span>
      <h1><?php echo wp_kses(ds_flight_t('title'), ['em' => []]); ?></h1>
      <p class="lede"><?php echo esc_html(ds_flight_t('intro')); ?></p>
      <div class="flight-call">
        <small><?php echo esc_html(ds_flight_t('call')); ?></small>
        <a class="flight-call__num" href="tel:<?php echo esc_attr($tel); ?>"><?php echo esc_html($pretty); ?></a>
        <div class="flight-call__btns">
          <a class="btn btn--solid" href="tel:<?php echo esc_attr($tel); ?>"><?php echo ds_icon('chat'); // phpcs:ignore ?> <?php echo esc_html($pretty); ?></a>
          <a class="btn btn--light" href="https://zalo.me/<?php echo esc_attr(ltrim($tel, '+')); ?>" target="_blank" rel="noopener">Zalo</a>
          <a class="btn btn--light" href="https://wa.me/84<?php echo esc_attr(ltrim($tel, '0+')); ?>" target="_blank" rel="noopener">WhatsApp</a>
        </div>
      </div>
      <ul class="promise">
        <?php for ($i = 1; $i <= 3; $i++) : ?><li><?php echo ds_icon('check'); // phpcs:ignore ?><span><?php echo esc_html(ds_flight_t('why' . $i)); ?></span></li><?php endfor; ?>
      </ul>
    </div>

    <div class="form" id="flight">
      <form id="flightForm" novalidate>
        <h3><?php echo esc_html(ds_flight_t('form_title')); ?></h3>
        <p class="form__note"><?php echo esc_html(ds_text('form_note')); ?></p>
        <div class="chips" style="margin-bottom:18px">
          <label><input type="radio" name="trip" value="round" checked><span><?php echo esc_html(ds_flight_t('round')); ?></span></label>
          <label><input type="radio" name="trip" value="oneway"><span><?php echo esc_html(ds_flight_t('oneway')); ?></span></label>
        </div>
        <div class="grid-2">
          <div class="field"><label for="fl-from"><?php echo esc_html(ds_flight_t('from')); ?></label><input id="fl-from" name="from" placeholder="<?php echo esc_attr(ds_flight_t('from_ph')); ?>" required></div>
          <div class="field"><label for="fl-to"><?php echo esc_html(ds_flight_t('to')); ?></label><input id="fl-to" name="to" value="Da Nang (DAD)"></div>
        </div>
        <div class="grid-2">
          <div class="field"><label for="fl-d"><?php echo esc_html(ds_flight_t('depart')); ?></label><input id="fl-d" type="date" name="depart"></div>
          <div class="field" data-return><label for="fl-r"><?php echo esc_html(ds_flight_t('return')); ?></label><input id="fl-r" type="date" name="return"></div>
        </div>
        <div class="grid-3">
          <div class="field"><label for="fl-a"><?php echo esc_html(ds_flight_t('adults')); ?></label><select id="fl-a" name="adults"><?php for ($i = 1; $i <= 9; $i++) : ?><option<?php selected($i, 2); ?>><?php echo (int) $i; ?></option><?php endfor; ?></select></div>
          <div class="field"><label for="fl-c"><?php echo esc_html(ds_flight_t('children')); ?></label><select id="fl-c" name="children"><?php for ($i = 0; $i <= 6; $i++) : ?><option><?php echo (int) $i; ?></option><?php endfor; ?></select></div>
          <div class="field"><label for="fl-i"><?php echo esc_html(ds_flight_t('infants')); ?></label><select id="fl-i" name="infants"><?php for ($i = 0; $i <= 3; $i++) : ?><option><?php echo (int) $i; ?></option><?php endfor; ?></select></div>
        </div>
        <div class="field"><label for="fl-cab"><?php echo esc_html(ds_flight_t('cabin')); ?></label><select id="fl-cab" name="cabin"><option><?php echo esc_html(ds_flight_t('economy')); ?></option><option><?php echo esc_html(ds_flight_t('business')); ?></option></select></div>
        <div class="grid-2">
          <div class="field"><label for="fl-n"><?php echo esc_html(ds_text('f_name')); ?></label><input id="fl-n" name="name" autocomplete="name" required></div>
          <div class="field"><label for="fl-ct"><?php echo esc_html(ds_text('f_contact')); ?></label><input id="fl-ct" name="contact" autocomplete="email" required></div>
        </div>
        <label class="check"><input type="checkbox" name="hotel" value="1"> <?php echo esc_html(ds_flight_t('also_hotel')); ?></label>
        <div class="field"><label for="fl-m"><?php echo esc_html(ds_text('f_msg')); ?></label><textarea id="fl-m" name="msg" rows="2"></textarea></div>
        <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <button class="btn btn--solid" type="submit"><?php echo esc_html(ds_text('f_send')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></button>
        <p class="form__error" role="alert"></p>
        <p class="form__fine"><?php echo esc_html(ds_text('f_fine')); ?></p>
      </form>
      <div id="flightDone" class="form__done" hidden>
        <h3><?php echo esc_html(ds_text('done_title')); ?></h3>
        <p><?php echo esc_html(ds_text('done_body')); ?></p>
        <p class="done__links"><a class="btn btn--dark" href="tel:<?php echo esc_attr($tel); ?>"><?php echo esc_html($pretty); ?></a><a class="btn btn--dark" href="https://zalo.me/<?php echo esc_attr(ltrim($tel, '+')); ?>" target="_blank" rel="noopener">Zalo</a></p>
      </div>
    </div>
  </div>
</section>

<section class="section section--ivory">
  <div class="wrap">
    <div class="section-head"><div><span class="kicker">DAD</span><h2><?php echo esc_html(ds_flight_t('routes')); ?></h2></div></div>
    <ul class="routes">
      <?php $times = ds_flight_times(); foreach (ds_flight_routes() as $r) : ?>
        <li><b><?php echo esc_html($r[1]); ?></b><span><?php echo esc_html($r[0]); ?></span><i>→ DAD<?php if (!empty($times[$r[1]])) : ?> · <?php echo esc_html(ds_x_t('fx_dur') . ' ' . ds_duration($times[$r[1]])); ?><?php endif; ?></i></li>
      <?php endforeach; ?>
    </ul>
    <p class="airlines"><small><?php echo esc_html(ds_x_t('fx_airlines')); ?></small><?php foreach (ds_flight_airlines() as $a) : ?><span><?php echo esc_html($a); ?></span><?php endforeach; ?></p>
    <p class="routes__note"><?php echo esc_html(ds_flight_t('routes_note')); ?></p>
  </div>
</section>

<?php ds_flight_extras(); ?>

<script>window.DSFLIGHT = <?php echo wp_json_encode(['phone' => $phone]); ?>;</script>
<?php get_footer();