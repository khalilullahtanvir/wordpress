<?php get_header(); ?>

       
    <section class="section-slide">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(" py-5"); ?>>
                <h2 class="entry-title pt-5 text-center"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div class="entry-content">
                    <?php the_excerpt(); ?>
                </div>
            </article>
        <?php endwhile;

        // Pagination (if needed)
        the_posts_navigation();

    else :
        echo '<p>No posts found.</p>';
    endif;
    ?>
</section>
   <?php get_footer(); ?> 