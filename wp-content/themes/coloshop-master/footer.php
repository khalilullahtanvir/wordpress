<?php
/**
 * Footer Template
 */
?>
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="footer_nav_container d-flex flex-sm-row flex-column align-items-center justify-content-lg-start justify-content-center text-center">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'main-menu',
                        'menu_class' => 'footer_nav',
                        'container' => false,
                        'items_wrap' => '<ul class="%2$s">%3$s</ul>',
                        'fallback_cb' => false,
                    ));
                    ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="footer_social d-flex flex-row align-items-center justify-content-lg-end justify-content-center">

                                            <?php if ( is_active_sidebar( 'new-widget-area' ) ) : ?>
                                                <figure class="footer-payments">
                                                    <?php dynamic_sidebar( 'new-widget-area' ); ?>
                                                </figure><!-- End .footer-payments -->
                                            <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="footer_nav_container">
                    <div class="cr"><?php _e('©2018 All Rights Reserved.'); ?> <i class="fa fa-heart-o" aria-hidden="true"></i> <?php _e('by', 'coloshop'); ?> <a href="#">Colorlib</a> & <?php _e('distributed by', 'coloshop'); ?> <a href="https://themewagon.com">ThemeWagon</a></div>
                </div>
            </div>
        </div>
    </div>
    <?php echo do_shortcode('[youtube_footer id="dQw4w9WgXcQ"]'); ?>
    
</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>