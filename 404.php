<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Easy_Blog
 */

get_header();
?>

<main id="primary" class="site-main">

	<section class="error-404">
		<div class="error-404-inner">
			<span class="error-code">404</span>

			<h1>Page Not Found</h1>

			<p>
				The page you’re looking for doesn’t exist or may have been moved.
			</p>

			<div class="error-actions">
				<a href="<?php echo esc_url(home_url('/')); ?>" class="btn-primary">
					Back to Homepage
				</a>

				<form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="error-search">
					<input type="search" name="s" placeholder="Search articles..." required>
					<button type="submit">Search</button>
				</form>
			</div>
		</div>
	</section>

</main><!-- #main -->

<?php
get_footer();
