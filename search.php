<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Easy_Blog
 */

get_header();
?>

<main id="primary" class="site-main">
    <section class="entry-header">
        <div>
            <?php easy_blog_breadcrumb(); ?>
			<h1>Search</h1>
            <p>Showing Search Results for "<?php echo esc_html($_GET['s']);?>".</p>
        </div>
        <span class="post-count-tag">
            <?php  
            global $wp_query;
            echo esc_html($wp_query->found_posts) . ' Articles';
            ?>
        </span>
    </section>

    <div class="content-layout">
        <div>
            <?php
            if (have_posts()):
                echo '<section class="blog-posts">';
                while (have_posts()):
                    the_post();
                    get_template_part('template-parts/content');
                endwhile; // End of the loop.
                ?>
                <div class="pagination-section">
                    <?php echo paginate_links(); ?>
                </div>
            </div>
            <?php
            else:
                echo '<p>No Stories Yet...</p>';
            endif;
            ?>


        <?php
        get_sidebar();
        ?>
    </div>

</main><!-- #main -->

<?php
get_sidebar();
get_footer();
