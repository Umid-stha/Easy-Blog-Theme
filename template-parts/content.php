<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Easy_Blog
 */

?>

<article id="post-<?php the_ID(); ?>" class="blog-post-card">

	<div class="blog-post-image">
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
		<h5 class="recent-post-title">
			<a href="<?php the_permalink(); ?>">
				<?php the_title(); ?>
			</a>
		</h5>

		<div class="post-meta">
			<?php
			easy_blog_posted_on();
			echo ' . ';
			easy_blog_posted_by();
			?>
		</div>

		<div class="post-categories-tags">
		<?php easy_blog_entry_footer(); ?>
</div>

		<div class="post-excerpt">
			<?php the_excerpt(); ?>
		</div>
	</div>

</article><!-- #post-<?php the_ID(); ?> -->