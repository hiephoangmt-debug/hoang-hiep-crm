<?php
$c = ds_contact();
$vias = ['WhatsApp', 'Zalo', 'KakaoTalk', 'LINE', 'WeChat', 'Telegram', 'Email', 'Phone'];
$default_via = ['ja' => 'LINE', 'ko' => 'KakaoTalk', 'zh' => 'WeChat', 'ru' => 'Telegram', 'vi' => 'Zalo'][ds_lang()] ?? 'WhatsApp';
?>
<section class="concierge section" id="reserve">
  <div class="concierge__bg"><?php echo ds_img('hoian_river', '', '100vw'); // phpcs:ignore ?></div>
  <div class="wrap concierge__grid">
    <div class="reveal">
      <span class="kicker"><?php echo esc_html(ds_text('concierge_kicker')); ?></span>
      <h2><?php ds_e('concierge_title'); ?></h2>
      <p class="lede" style="color:inherit"><?php echo esc_html(ds_text('concierge_body')); ?></p>
      <ol class="steps">
        <?php for ($i = 1; $i <= 4; $i++) : ?>
          <li><b><?php echo (int) $i; ?></b><span><?php echo esc_html(ds_text('how_' . $i)); ?></span></li>
        <?php endfor; ?>
      </ol>
      <ul class="promise">
        <?php for ($i = 1; $i <= 3; $i++) : ?>
          <li><?php echo ds_icon('check'); // phpcs:ignore ?><span><?php echo esc_html(ds_text('promise' . $i)); ?></span></li>
        <?php endfor; ?>
      </ul>
    </div>

    <div class="form reveal">
      <form id="stayForm" novalidate>
        <h3><?php echo esc_html(ds_text('form_title')); ?></h3>
        <p class="form__note"><?php echo esc_html(ds_text('form_note')); ?></p>
        <div class="grid-2">
          <div class="field"><label for="f-in"><?php echo esc_html(ds_text('f_checkin')); ?></label><input id="f-in" type="date" name="checkin"></div>
          <div class="field"><label for="f-out"><?php echo esc_html(ds_text('f_checkout')); ?></label><input id="f-out" type="date" name="checkout"></div>
        </div>
        <div class="grid-3">
          <div class="field"><label for="f-g"><?php echo esc_html(ds_text('f_guests')); ?></label>
            <select id="f-g" name="guests"><?php foreach (['1', '2', '3', '4', '5–8', '9+'] as $i => $g) : ?><option<?php selected($i, 1); ?>><?php echo esc_html($g); ?></option><?php endforeach; ?></select></div>
          <div class="field"><label for="f-r"><?php echo esc_html(ds_text('f_rooms')); ?></label>
            <select id="f-r" name="rooms"><?php foreach (['1', '2', '3', '4+'] as $r) : ?><option><?php echo esc_html($r); ?></option><?php endforeach; ?></select></div>
          <div class="field"><label for="f-b"><?php echo esc_html(ds_text('f_budget')); ?></label>
            <select id="f-b" name="budget"><?php for ($i = 1; $i <= 4; $i++) : ?><option<?php selected($i, 2); ?>><?php echo esc_html(ds_text('f_budget_' . $i)); ?></option><?php endfor; ?></select></div>
        </div>
        <fieldset class="field">
          <legend><?php echo esc_html(ds_text('f_area')); ?></legend>
          <div class="chips">
            <?php foreach (['beach', 'river', 'hoian', 'sontra', 'any'] as $i => $a) : ?>
              <label><input type="radio" name="area" value="<?php echo esc_attr(ds_text('f_area_' . $a)); ?>"<?php checked($i, 0); ?>><span><?php echo esc_html(ds_text('f_area_' . $a)); ?></span></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <div class="grid-2">
          <div class="field"><label for="f-n"><?php echo esc_html(ds_text('f_name')); ?></label><input id="f-n" name="name" autocomplete="name" required></div>
          <div class="field"><label for="f-c"><?php echo esc_html(ds_text('f_contact')); ?></label><input id="f-c" name="contact" autocomplete="email" required></div>
        </div>
        <fieldset class="field">
          <legend><?php echo esc_html(ds_text('f_via')); ?></legend>
          <div class="chips">
            <?php foreach ($vias as $v) : ?>
              <label><input type="radio" name="via" value="<?php echo esc_attr($v); ?>"<?php checked($v, $default_via); ?>><span><?php echo esc_html($v); ?></span></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <div class="field"><label for="f-m"><?php echo esc_html(ds_text('f_msg')); ?></label><textarea id="f-m" name="msg" rows="3" placeholder="<?php echo esc_attr(ds_text('f_msg_ph')); ?>"></textarea></div>
        <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <button class="btn btn--solid" type="submit"><?php echo esc_html(ds_text('f_send')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></button>
        <p class="form__error" role="alert"></p>
        <p class="form__fine"><?php echo esc_html(ds_text('f_fine')); ?></p>
      </form>
      <div id="stayDone" class="form__done" hidden>
        <h3><?php echo esc_html(ds_text('done_title')); ?></h3>
        <p><?php echo esc_html(ds_text('done_body')); ?></p>
        <p class="done__links">
          <?php if ($c['whatsapp']) : ?><a class="btn btn--dark" href="https://wa.me/<?php echo esc_attr($c['whatsapp']); ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?>
          <?php if ($c['zalo']) : ?><a class="btn btn--dark" href="<?php echo esc_url(preg_match('#^https?://#', $c['zalo']) ? $c['zalo'] : 'https://zalo.me/' . $c['zalo']); ?>" target="_blank" rel="noopener">Zalo</a><?php endif; ?>
          <?php if ($c['kakao']) : ?><a class="btn btn--dark" href="<?php echo esc_url($c['kakao']); ?>" target="_blank" rel="noopener">KakaoTalk</a><?php endif; ?>
          <?php if ($c['phone']) : ?><a class="btn btn--dark" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $c['phone'])); ?>"><?php echo esc_html($c['phone']); ?></a><?php endif; ?>
          <?php if ($c['email']) : ?><a class="btn btn--dark" href="mailto:<?php echo esc_attr($c['email']); ?>">Email</a><?php endif; ?>
        </p>
      </div>
    </div>
  </div>
</section>
