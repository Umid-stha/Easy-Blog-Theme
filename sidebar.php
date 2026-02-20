<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Easy_Blog
 */

?>

<aside id="secondary" class="widget-area">
	<section class="browse-categories">
		<h6>
			BROWSE CATEGORIES
		</h6>
		<?php
		$args = array(
			'taxonomy' => 'category',
			'orderby' => 'count',
			'order' => 'DESC',
			'hide_empty' => true,
			'number' => 6
		);
		if (is_category()) {
			$args['exclude'] = get_queried_object_id();
		}
		$categories = get_categories($args);
		foreach ($categories as $category) {
			?>
			<span class="sidebar-term-name">
				<a href="<?php echo esc_url(get_category_link($category)); ?>">
					<?php echo esc_html($category->name); ?>
				</a>
				<?php echo esc_html($category->count); ?>
			</span>
			<?php
		}
		?>
	</section>

	<section class="trending-now">
		<h6>
			TRENDING NOW
		</h6>
		<?php
		$args = array(
			'post_type' => 'post',
			'orderby' => 'comment_count',
			'order' => 'DESC',
			'posts_per_page' => 3
		);
		$query = new WP_Query($args);
		if ($query->have_posts()):
			while ($query->have_posts()):
				$query->the_post();
				?>
				<div class="sidebar-post-card">
					<?php if (has_post_thumbnail()): ?>
						<?php the_post_thumbnail('sidebar-post-image'); ?>
					<?php else: ?>
						<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/default.jpg'); ?>"
							alt="<?php the_title_attribute(); ?>" />
					<?php endif; ?>
					<p>
						<a href="<?php the_permalink(); ?>">
							<?php the_title(); ?>
						</a>
					</p>
				</div>
				<?php
			endwhile;
		endif;
		wp_reset_postdata();
		?>
	</section>

	<section class="popular-tags">
		<h6>
			POPULAR TAGS
		</h6>
		<?php
		$args = array(
			'taxonomy' => 'post_tag',
			'orderby' => 'count',
			'order' => 'DESC',
			'hide_empty' => true,
			'number' => 9
		);
		if (is_tag()) {
			$args['exclude'] = get_queried_object_id();
		}
		$tags = get_terms($args);
		foreach ($tags as $tag) {
			?>
			<span class="sidebar-term-name">
				<a href="<?php echo esc_url(get_tag_link($tag)); ?>">
					#<?php echo esc_html($tag->name); ?>
				</a>
				<?php echo esc_html($tag->count); ?>
			</span>
			<?php
		}
		?>
	</section>

</aside><!-- #secondary -->