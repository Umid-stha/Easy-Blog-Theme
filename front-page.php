<?php
/**
 * The template for displaying front page. 
 *
 * @package Easy_Blog
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php
    $featured_post_query = new WP_Query(array(
        'posts_per_page' => 1,
        'category_name' => 'featured',
    ));
    if ($featured_post_query->have_posts()):
        while ($featured_post_query->have_posts()):
            $featured_post_query->the_post();
            ?>
            <section class="featured-post">
                <?php if (has_post_thumbnail()) {
                    the_post_thumbnail();
                } ?>
                <div class="featured-post-content">
                    <span class="featured-post-tag">
                        FEATURED STORY
                    </span>
                    <?php the_title('<h2 class="featured-post-title">', "</h2>", true); ?>
                    <?php the_excerpt(); ?>
                    <button class="primary-btn">
                        <a href="<?php the_permalink() ?>">Read the Full Article</a>
                    </button>
                </div>
            </section>
            <?php
        endwhile;
    endif;
    wp_reset_postdata();
    ?>
    <h2>Recent Stories</h2>
    <?php
    $front_page_query = new WP_Query(array(
        'post_type' => 'post',
        'posts_per_page' => 5,
        'order_by' => 'date',
        'order' => 'DESC'
    ));
    if ($front_page_query->have_posts()):
        echo '<section class="recent-posts">';
        while ($front_page_query->have_posts()):
            $front_page_query->the_post();
            ?>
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

                    <div class="post-excerpt">
                        <?php the_excerpt(); ?>
                    </div>
                </div>
            </div>

            <?php
        endwhile; // End of the loop.
        ?>

        </section>
        <div class="recent-posts-navigation">
            <button class="secondary-btn">
                <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>">
                    Load More Stories
                </a>
            </button>
            <?php echo get_posts_nav_link(array(
                'prelabel' => '<< Previous Posts',
                'nxtlabel' => 'Next Posts >>',
            )); ?>
        </div>
        <?
    else:
        echo '<p>No Stories Yet...</p>';
    endif;
    ?>

</main><!-- #main -->

<?php
get_footer();
