<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Easy_Blog
 */

?>

<footer id="colophon" class="site-footer">
	<div class="footer-info">
		<div class="footer-logo">
			<?php the_custom_logo(); ?>
			<?php bloginfo('name'); ?>
		</div>
		<?php bloginfo('description'); ?>
	</div>
	<div class="footer-categories">
		<h6 class="footer-section-title">
			CATEGORIES	
		</h6>	
		<?php wp_nav_menu(array(
			'theme_location' => 'footer-categories'
		)); ?>
	</div>
	<div class="footer-company-pages">
		<h6 class="footer-section-title">
			COMPANY	
		</h6>	
		<?php wp_nav_menu(array(
			'theme_location' => 'footer-company'
		)); ?>
		</div>
	<div class="footer-legal-pages">
		<h6 class="footer-section-title">
			LEGAL	
		</h6>	
		<?php wp_nav_menu(array(
			'theme_location' => 'footer-legal'
		)); ?>
		</div>
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>