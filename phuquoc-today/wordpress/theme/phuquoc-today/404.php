<?php get_header(); ?>
<header class="page-head">
  <div class="wrap">
    <span class="kicker">404</span>
    <h1><?php echo esc_html(ds_text('not_found_title')); ?></h1>
    <p><?php echo esc_html(ds_text('not_found_body')); ?></p>
    <p style="margin-top:32px"><a class="btn btn--dark" href="<?php echo esc_url(ds_home()); ?>">Phú Quốc Today <?php echo ds_icon('arrow'); // phpcs:ignore ?></a></p>
  </div>
</header>
<?php get_footer();
