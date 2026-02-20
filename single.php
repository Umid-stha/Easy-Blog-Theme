<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Easy_Blog
 */

get_header();
?>

<main id="primary" class="site-main">

	<div class="blog-container">

		<?php
		while (have_posts()):
			the_post();

			get_template_part('template-parts/content', get_post_type());

			the_post_navigation(
				array(
					'prev_text' => '<span class="nav-subtitle">' . esc_html__('Previous:', 'easy-blog') . '</span> <span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">' . esc_html__('Next:', 'easy-blog') . '</span> <span class="nav-title">%title</span>',
				)
			);

			// If comments are open or we have at least one comment, load up the comment template.
			if (comments_open() || get_comments_number()):
				comments_template();
			endif;

		endwhile; // End of the loop.
		?>

	</div>

	<?php
	$categories = get_the_category();

	if ($categories) {

		$category_ids = array();

		foreach ($categories as $category) {
			$category_ids[] = $category->term_id;
		}

		$related_args = array(
			'post_type' => 'post',
			'posts_per_page' => 3,
			'post__not_in' => array(get_the_ID()),
			'category__in' => $category_ids,
			'ignore_sticky_posts' => 1
		);

		$related_query = new WP_Query($related_args);

		if ($related_query->have_posts()):
			?>

			<h3>Related Posts</h3>
			<section class="related-posts">

				<?php while ($related_query->have_posts()):
					$related_query->the_post(); ?>
					<div class="recent-post-card">

						<div class="recent-post-image">
							<?php if (has_post_thumbnail()): ?>

								<?php the_post_thumbnail('recent-post-thumb'); ?>

							<?php else: ?>

								<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/default.jpg'); ?>"
									alt="<?php the_title_attribute(); ?>" />

							<?php endif; ?>

							<?php
							$categories = get_the_category();
							if (!empty($categories)) {
								$first_category = $categories[0];
								echo '<span class="post-category">';
								echo esc_html($first_category->name);
								echo '</span>';
							}
							?>
						</div>

						<div class="recent-post-content">
							<h6 class="recent-post-title">
								<a href="<?php the_permalink(); ?>">
									<?php the_title(); ?>
								</a>
							</h6>

							<div class="post-meta">
								<?php
								easy_blog_posted_on();
								echo ' . ';
								easy_blog_posted_by();
								?>
							</div>

							<div class="post-excerpt">
								<?php the_excerpt(); ?>
							</div>
						</div>
					</div>
					<?php endwhile; ?>

			</section>

			<?php
		endif;
		wp_reset_postdata();
	}
	?>

</main><!-- #main -->

<?php
get_footer();
