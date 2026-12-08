<?php
get_header();
while (have_posts()) :
    the_post(); ?>
<header class="page-head">
  <div class="wrap"><h1><?php the_title(); ?></h1></div>
</header>
<section class="section">
  <div class="narrow prose"><?php the_content(); ?></div>
</section>
<?php endwhile;
get_footer();
