<?php
/**
 * Trang chủ 2027 – gọn, chuyên nghiệp (02/01/2027).
 *
 * - Dự án: 3 nhóm (Tổ hợp / Cao tầng / Thấp tầng) gom vào 1 khối có tab, thẻ dự án rút gọn (ảnh, trạng thái, tên, khu vực, giá).
 * - Nhà đất bán / cho thuê: 1 khối có tab, mỗi tab 1 hàng 4 tin.
 * - Về Hiệp + quy trình làm việc: 1 khối.
 * - Bảng giá thị trường + khu vực: 1 khối.
 * - Điện thoại: thẻ trượt ngang thay vì xếp dọc dài.
 */

$hh27_tab = static function ( $group, $tabs ) {
	if ( count( $tabs ) < 2 ) {
		return;
	}
	echo '<div class="h27-tabs" role="tablist" data-h27-tabs="' . esc_attr( $group ) . '">';
	$first = true;
	foreach ( $tabs as $key => $label ) {
		printf(
			'<button type="button" role="tab" id="h27-tab-%1$s" aria-controls="h27-panel-%1$s" aria-selected="%2$s"%3$s>%4$s</button>',
			esc_attr( $key ),
			$first ? 'true' : 'false',
			$first ? '' : ' tabindex="-1"',
			esc_html( $label )
		);
		$first = false;
	}
	echo '</div>';
};

// 1. Dự án nổi bật (tab theo nhóm).
$hh27_groups = array(
	'to-hop'    => 'Tổ hợp dự án',
	'cao-tang'  => 'Cao tầng',
	'thap-tang' => 'Thấp tầng',
);
$hh27_projects = array();
foreach ( $hh27_groups as $slug => $label ) {
	$group = get_term_by( 'slug', $slug, 'loai-du-an' );
	if ( ! $group ) {
		continue;
	}
	$q = hh_hot_query( 'du-an', array( 'limit' => 6, 'type_term' => $group->term_id ) );
	if ( $q->have_posts() ) {
		$hh27_projects[ $slug ] = array( $label, $q, get_term_link( $group ) );
	}
}
if ( ! $hh27_projects ) {
	$q = new WP_Query( array( 'post_type' => 'du-an', 'posts_per_page' => 6 ) );
	if ( $q->have_posts() ) {
		$hh27_projects['du-an'] = array( 'Dự án', $q, get_post_type_archive_link( 'du-an' ) );
	}
}
?>
<div class="home-2027">

<?php if ( $hh27_projects ) : ?>
	<section class="section h27-block">
		<div class="container">
			<div class="h27-head">
				<div>
					<p class="eyebrow">Dự án</p>
					<h2 class="section-head__title">Dự án nổi bật tại Đà Nẵng</h2>
				</div>
				<?php $hh27_tab( 'du-an', array_map( static fn( $p ) => $p[0], $hh27_projects ) ); ?>
			</div>
			<?php $first = true; ?>
			<?php foreach ( $hh27_projects as $key => list( $label, $q, $link ) ) : ?>
				<div class="h27-panel" role="tabpanel" id="h27-panel-<?php echo esc_attr( $key ); ?>" aria-labelledby="h27-tab-<?php echo esc_attr( $key ); ?>"<?php echo $first ? '' : ' hidden'; ?>>
					<div class="grid grid--3 h27-cards">
						<?php
						while ( $q->have_posts() ) :
							$q->the_post();
							get_template_part( 'template-parts/project-card' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
					<p class="h27-more"><a class="btn btn--outline" href="<?php echo esc_url( $link ); ?>">Xem tất cả <?php echo esc_html( hh_lcfirst( $label ) ); ?> <?php echo hh_icon( 'arrow' ); // phpcs:ignore ?></a></p>
				</div>
				<?php $first = false; ?>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>


<?php
// 2. Nhà đất bán / cho thuê (tab).
$hh27_deals = array();
foreach ( array( 'ban' => 'Nhà đất bán', 'thue' => 'Cho thuê' ) as $deal => $label ) {
	$q = hh_hot_query( 'bat-dong-san', array( 'limit' => 4, 'deal' => $deal ) );
	if ( $q->have_posts() ) {
		$hh27_deals[ 'nha-' . $deal ] = array( $label, $q, hh_deal_url( $deal ) );
	}
}
?>
<?php if ( $hh27_deals ) : ?>
	<section class="section section--tint h27-block">
		<div class="container">
			<div class="h27-head">
				<div>
					<p class="eyebrow">Nhà đất</p>
					<h2 class="section-head__title">Nhà đất hot mới</h2>
				</div>
				<?php $hh27_tab( 'nha-dat', array_map( static fn( $p ) => $p[0], $hh27_deals ) ); ?>
			</div>
			<?php $first = true; ?>
			<?php foreach ( $hh27_deals as $key => list( $label, $q, $link ) ) : ?>
				<div class="h27-panel" role="tabpanel" id="h27-panel-<?php echo esc_attr( $key ); ?>" aria-labelledby="h27-tab-<?php echo esc_attr( $key ); ?>"<?php echo $first ? '' : ' hidden'; ?>>
					<div class="grid grid--4 h27-cards">
						<?php
						while ( $q->have_posts() ) :
							$q->the_post();
							get_template_part( 'template-parts/listing-card' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
					<p class="h27-more"><a class="btn btn--outline" href="<?php echo esc_url( $link ); ?>">Xem tất cả tin <?php echo esc_html( hh_lcfirst( $label ) ); ?> <?php echo hh_icon( 'arrow' ); // phpcs:ignore ?></a></p>
				</div>
				<?php $first = false; ?>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

	<section class="section about-home h27-about">
		<div class="container about-home__grid">
			<div class="about-home__photo">
				<img src="<?php echo esc_url( hoanghiep_photo( 'portrait' ) ); ?>" alt="<?php echo esc_attr( hoanghiep_opt( 'hh_person_name' ) . ' – ' . hoanghiep_opt( 'hh_person_title' ) ); ?>" loading="lazy" width="900" height="1125">
				<p class="about-home__badge"><?php echo esc_html( hoanghiep_opt( 'hh_person_slogan' ) ); ?></p>
			</div>
			<div class="about-home__text">
				<p class="eyebrow">Về <?php echo esc_html( hoanghiep_opt( 'hh_person_name' ) ); ?></p>
				<h2 class="display">Hơn 15 năm đồng hành cùng thị trường Đà Nẵng – miền Trung</h2>
				<p class="lead"><?php echo esc_html( hoanghiep_opt( 'hh_person_bio' ) ); ?></p>
				<?php $stats = hoanghiep_stats(); ?>
				<?php if ( $stats ) : ?>
					<dl class="stats">
						<?php foreach ( $stats as list( $num, $label ) ) : ?>
							<div><dt><?php echo esc_html( $num ); ?></dt><dd><?php echo esc_html( $label ); ?></dd></div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
				<ol class="h27-steps">
					<li><strong>Lắng nghe nhu cầu</strong><span>Ngân sách, khu vực, ở hay đầu tư.</span></li>
					<li><strong>Chọn lọc &amp; dẫn xem</strong><span>Danh sách phù hợp, xem thực tế.</span></li>
					<li><strong>Đàm phán &amp; pháp lý</strong><span>Thương lượng giá, kiểm tra giấy tờ.</span></li>
					<li><strong>Công chứng &amp; bàn giao</strong><span>Hỗ trợ vay, sang tên, nhận nhà.</span></li>
				</ol>
				<div class="about-home__actions">
					<a class="btn btn--navy" href="<?php echo esc_url( home_url( '/gioi-thieu/' ) ); ?>">Tìm hiểu thêm</a>
					<a class="btn btn--outline" href="tel:<?php echo esc_attr( hoanghiep_tel() ); ?>"><?php echo hh_icon( 'phone' ); // phpcs:ignore ?> <?php echo esc_html( hoanghiep_opt( 'hh_phone' ) ); ?></a>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--tint h27-block">
		<div class="container">
			<?php hh_section_head( 'Thị trường', 'Bảng giá & khu vực Đà Nẵng', hh_deal_url( 'ban' ), 'Xem trang Mua bán' ); ?>
			<?php hh_market_cards(); ?>
			<?php
			$areas = get_terms( array( 'taxonomy' => 'khu-vuc', 'hide_empty' => true, 'number' => 8, 'orderby' => 'count', 'order' => 'DESC' ) );
			if ( $areas && ! is_wp_error( $areas ) ) :
				?>
				<nav class="h27-areas" aria-label="Bất động sản theo khu vực Đà Nẵng">
					<span class="h27-areas__label">Theo khu vực</span>
					<?php foreach ( $areas as $t ) : ?>
						<a href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?> <span><?php echo (int) $t->count; ?></span></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>
	</section>

<?php
// 4. Tin tức: 1 bài lớn + 4 bài nhỏ.
$news = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 5, 'ignore_sticky_posts' => true ) );
if ( $news->have_posts() ) :
	?>
	<section class="section h27-block">
		<div class="container">
			<?php hh_section_head( 'Tin tức', 'Tin tức mới nhất', get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : '' ); ?>
			<div class="news-layout">
				<?php
				$n = 0;
				while ( $news->have_posts() ) :
					$news->the_post();
					if ( 0 === $n ) :
						?>
						<article class="news-lead">
							<a class="news-lead__media" href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<span class="media-placeholder"><?php echo hh_icon( 'file' ); // phpcs:ignore ?></span>
								<?php endif; ?>
							</a>
							<div class="news-lead__body">
								<p class="post-card__date"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?><?php $cat = get_the_category(); echo $cat ? ' · ' . esc_html( $cat[0]->name ) : ''; ?></p>
								<h3 class="news-lead__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							</div>
						</article>
						<ul class="news-list">
					<?php else : ?>
						<li>
							<a class="news-list__media" href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<span class="media-placeholder"><?php echo hh_icon( 'file' ); // phpcs:ignore ?></span>
								<?php endif; ?>
							</a>
							<div>
								<p class="post-card__date"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></p>
								<a class="news-list__title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</div>
						</li>
						<?php
					endif;
					++$n;
				endwhile;
				wp_reset_postdata();
				?>
				</ul>
			</div>
		</div>
	</section>
<?php endif; ?>

</div>
