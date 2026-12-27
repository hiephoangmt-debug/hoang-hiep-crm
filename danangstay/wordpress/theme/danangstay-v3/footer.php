</main>
<?php $c = ds_contact(); ?>
<?php if (is_front_page()) { echo ds_wave_svg('ds-wave--foot'); } // phpcs:ignore ?>
<footer class="site-footer">
  <div class="wrap">
    <div class="footer-top">
      <div>
        <a class="brand" href="<?php echo esc_url(ds_home()); ?>"><?php get_template_part('parts/logo'); ?><span class="brand__word" translate="no">Danang<i>Stay</i></span></a>
        <p><?php echo esc_html(ds_text('footer_about')); ?></p>
      </div>
      <div>
        <h4><?php echo esc_html(ds_text('footer_explore')); ?></h4>
        <ul>
          <li><a href="<?php echo esc_url(ds_cat_link('culture')); ?>"><?php echo esc_html(ds_text('nav_culture')); ?></a></li>
          <li><a href="<?php echo esc_url(ds_cat_link('food')); ?>"><?php echo esc_html(ds_text('nav_food')); ?></a></li>
          <li><a href="<?php echo esc_url(ds_cat_link('places')); ?>"><?php echo esc_html(ds_text('nav_places')); ?></a></li>
          <li><a href="<?php echo esc_url(ds_cat_link('plan')); ?>"><?php echo esc_html(ds_text('nav_plan')); ?></a></li>
          <li><a href="<?php echo esc_url(ds_article_link('wheretostay')); ?>"><?php echo esc_html(ds_text('areas_kicker')); ?></a></li>
          <li><a href="<?php echo esc_url(ds_stays_url()); ?>"><?php echo esc_html(ds_stay_t('nav')); ?></a></li>
          <li><a href="<?php echo esc_url(ds_flights_url()); ?>"><?php echo esc_html(ds_flight_t('nav')); ?> · <?php echo esc_html(ds_pretty_phone(ds_flight_phone())); ?></a></li>
          <li><a href="<?php echo esc_url(ds_route_url('events')); ?>"><?php echo esc_html(ds_sec_t('m_events')); ?></a></li>
          <li><a href="<?php echo esc_url(ds_cat_link('news')); ?>"><?php echo esc_html(ds_sec_t('m_news')); ?></a></li>
          <li><a href="<?php echo esc_url(ds_cat_link('realestate')); ?>"><?php echo esc_html(ds_sec_t('m_realestate')); ?></a></li>
          <li><a href="<?php echo esc_url(ds_partner_url()); ?>" target="_blank" rel="noopener">hiephoangmt.com ↗</a></li>
        </ul>
      </div>
      <div>
        <h4><?php echo esc_html(ds_text('footer_lang')); ?></h4>
        <ul>
          <?php foreach (ds_switcher() as $slug => $l) : ?>
            <li><a href="<?php echo esc_url($l['url']); ?>" hreflang="<?php echo esc_attr(ds_langs()[$slug][3]); ?>"><?php echo esc_html($l['name']); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h4><?php echo esc_html(ds_text('footer_contact')); ?></h4>
        <ul>
          <?php if ($c['phone']) : ?><li><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $c['phone'])); ?>"><?php echo esc_html(ds_pretty_phone($c['phone'])); ?></a></li><?php endif; ?>
          <?php if ($c['whatsapp']) : ?><li><a href="https://wa.me/<?php echo esc_attr($c['whatsapp']); ?>" rel="noopener" target="_blank">WhatsApp</a></li><?php endif; ?>
          <?php if ($c['zalo']) : ?><li><a href="<?php echo esc_url(preg_match('#^https?://#', $c['zalo']) ? $c['zalo'] : 'https://zalo.me/' . $c['zalo']); ?>" rel="noopener" target="_blank">Zalo</a></li><?php endif; ?>
          <?php if ($c['kakao']) : ?><li><a href="<?php echo esc_url($c['kakao']); ?>" rel="noopener" target="_blank">KakaoTalk</a></li><?php endif; ?>
          <?php if ($c['email']) : ?><li><a href="mailto:<?php echo esc_attr($c['email']); ?>"><?php echo esc_html($c['email']); ?></a></li><?php endif; ?>
          <?php if ($c['address']) : ?><li><?php echo esc_html($c['address']); ?></li><?php endif; ?>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?php echo esc_html(gmdate('Y')); ?> DanangStay. <?php echo esc_html(ds_text('footer_rights')); ?></span>
      <span><?php echo esc_html(ds_text('photos_note')); ?></span>
    </div>
  </div>
</footer>
<a class="float-cta" href="<?php echo esc_url(ds_home() . '#reserve'); ?>"><?php echo esc_html(ds_text('reserve')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
<?php wp_footer(); ?>
</body>
</html>