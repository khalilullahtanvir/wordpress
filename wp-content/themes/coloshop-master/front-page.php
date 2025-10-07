<?php
/**
 * Main Template File
 */
get_header();
?>

<!-- Slider -->
<div class="main_slider" style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/slider_1.jpg)">
    <div class="container fill_height">
        <div class="row align-items-center fill_height">
            <div class="col">
                <div class="main_slider_content">
                    <h6><?php _e('Spring / Summer Collection 2023', 'coloshop'); ?></h6>
                    <h1><?php _e('Get up to 30% Off New Arrivals', 'coloshop'); ?></h1>
                    <div class="red_button shop_now_button"><a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"><?php _e('Shop Now', 'coloshop'); ?></a></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Banner -->
<div class="banner">
    <div class="container">
        <div class="row">
            <?php
            $categories = get_terms(array(
                'taxonomy' => 'product_cat',
                'hide_empty' => false,
                'number' => 3,
            ));
            foreach ($categories as $category) :
                $thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
                $image = wp_get_attachment_url($thumbnail_id) ?: get_template_directory_uri() . '/images/banner_' . ($category->term_id % 3 + 1) . '.jpg';
            ?>
                <div class="col-md-4">
                    <div class="banner_item align-items-center" style="background-image:url(<?php echo esc_url($image); ?>)">
                        <div class="banner_category">
                            <a href="<?php echo esc_url(get_term_link($category)); ?>"><?php echo esc_html($category->name); ?></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- New Arrivals -->
<div class="new_arrivals">
    <div class="container">
        <div class="row">
            <div class="col text-center">
                <div class="section_title new_arrivals_title">
                    <h2><?php _e('New Arrivals', 'coloshop'); ?></h2>
                </div>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col text-center">
                <div class="new_arrivals_sorting">
                    <ul class="arrivals_grid_sorting clearfix button-group filters-button-group">
                        <li class="grid_sorting_button button d-flex flex-column justify-content-center align-items-center active is-checked" data-filter="*"><?php _e('All', 'coloshop'); ?></li>
                        <?php
                        foreach ($categories as $category) :
                        ?>
                            <li class="grid_sorting_button button d-flex flex-column justify-content-center align-items-center" data-filter=".<?php echo esc_attr($category->slug); ?>"><?php echo esc_html($category->name); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="product-grid" data-isotope='{ "itemSelector": ".product-item", "layoutMode": "fitRows" }'>
                    <?php
                    $args = array(
                        'post_type' => 'product',
                        'posts_per_page' => 10,
                    );
                    $products = new WP_Query($args);
                    if ($products->have_posts()) :
                        while ($products->have_posts()) : $products->the_post();
                            global $product;
                            $terms = get_the_terms(get_the_ID(), 'product_cat');
                            $category_classes = '';
                            if ($terms) {
                                foreach ($terms as $term) {
                                    $category_classes .= $term->slug . ' ';
                                }
                            }
                            ?>
                            <div class="product-item <?php echo esc_attr($category_classes); ?>">
                                <div class="product product_filter">
                                    <div class="product_image">
                                        <?php echo woocommerce_get_product_thumbnail(); ?>
                                    </div>
                                    <div class="favorite"></div>
                                    <?php if ($product->is_on_sale()) : ?>
                                        <div class="product_bubble product_bubble_right product_bubble_red d-flex flex-column align-items-center"><span><?php _e('Sale', 'coloshop'); ?></span></div>
                                    <?php endif; ?>
                                    <div class="product_info">
                                        <h6 class="product_name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h6>
                                        <div class="product_price"><?php echo $product->get_price_html(); ?></div>
                                    </div>
                                </div>
                                <div class="red_button add_to_cart_button"><?php woocommerce_template_loop_add_to_cart(); ?></div>
                            </div>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Deal of the Week -->
<div class="deal_ofthe_week">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="deal_ofthe_week_img">
                    <?php
                    $deal_product = wc_get_product(get_theme_mod('coloshop_deal_product_id', 0));
                    if ($deal_product) :
                        echo wp_get_attachment_image($deal_product->get_image_id(), 'full');
                    else :
                    ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/deal_ofthe_week.png" alt="">
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6 text-right deal_ofthe_week_col">
                <div class="deal_ofthe_week_content d-flex flex-column align-items-center float-right">
                    <div class="section_title">
                        <h2><?php _e('Deal Of The Week', 'coloshop'); ?></h2>
                    </div>
                    <ul class="timer">
                        <li class="d-inline-flex flex-column justify-content-center align-items-center">
                            <div id="day" class="timer_num">03</div>
                            <div class="timer_unit"><?php _e('Day', 'coloshop'); ?></div>
                        </li>
                        <li class="d-inline-flex flex-column justify-content-center align-items-center">
                            <div id="hour" class="timer_num">15</div>
                            <div class="timer_unit"><?php _e('Hours', 'coloshop'); ?></div>
                        </li>
                        <li class="d-inline-flex flex-column justify-content-center align-items-center">
                            <div id="minute" class="timer_num">45</div>
                            <div class="timer_unit"><?php _e('Mins', 'coloshop'); ?></div>
                        </li>
                        <li class="d-inline-flex flex-column justify-content-center align-items-center">
                            <div id="second" class="timer_num">23</div>
                            <div class="timer_unit"><?php _e('Sec', 'coloshop'); ?></div>
                        </li>
                    </ul>
                    <div class="red_button deal_ofthe_week_button"><a href="<?php echo $deal_product ? esc_url($deal_product->get_permalink()) : '#'; ?>"><?php _e('Shop Now', 'coloshop'); ?></a></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Best Sellers -->
<div class="best_sellers">
    <div class="container">
        <div class="row">
            <div class="col text-center">
                <div class="section_title new_arrivals_title">
                    <h2><?php _e('Best Sellers', 'coloshop'); ?></h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="product_slider_container">
                    <div class="owl-carousel owl-theme product_slider">
                        <?php
                        $args = array(
                            'post_type' => 'product',
                            'posts_per_page' => 10,
                            'meta_key' => 'total_sales',
                            'orderby' => 'meta_value_num',
                        );
                        $best_sellers = new WP_Query($args);
                        if ($best_sellers->have_posts()) :
                            while ($best_sellers->have_posts()) : $best_sellers->the_post();
                                global $product;
                                ?>
                                <div class="owl-item product_slider_item">
                                    <div class="product-item">
                                        <div class="product">
                                            <div class="product_image">
                                                <?php echo woocommerce_get_product_thumbnail(); ?>
                                            </div>
                                            <div class="favorite"></div>
                                            <?php if ($product->is_on_sale()) : ?>
                                                <div class="product_bubble product_bubble_right product_bubble_red d-flex flex-column align-items-center"><span><?php _e('Sale', 'coloshop'); ?></span></div>
                                            <?php endif; ?>
                                            <div class="product_info">
                                                <h6 class="product_name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h6>
                                                <div class="product_price"><?php echo $product->get_price_html(); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                    <div class="product_slider_nav_left product_slider_nav d-flex align-items-center justify-content-center flex-column">
                        <i class="fa fa-chevron-left" aria-hidden="true"></i>
                    </div>
                    <div class="product_slider_nav_right product_slider_nav d-flex align-items-center justify-content-center flex-column">
                        <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Benefit -->
<div class="benefit">
    <div class="container">
        <div class="row benefit_row">
            <div class="col-lg-3 benefit_col">
                <div class="benefit_item d-flex flex-row align-items-center">
                    <div class="benefit_icon"><i class="fa fa-truck" aria-hidden="true"></i></div>
                    <div class="benefit_content">
                        <h6><?php _e('Free Shipping', 'coloshop'); ?></h6>
                        <p><?php _e('Suffered Alteration in Some Form', 'coloshop'); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 benefit_col">
                <div class="benefit_item d-flex flex-row align-items-center">
                    <div class="benefit_icon"><i class="fa fa-money" aria-hidden="true"></i></div>
                    <div class="benefit_content">
                        <h6><?php _e('Cash on Delivery', 'coloshop'); ?></h6>
                        <p><?php _e('The Internet Tend To Repeat', 'coloshop'); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 benefit_col">
                <div class="benefit_item d-flex flex-row align-items-center">
                    <div class="benefit_icon"><i class="fa fa-undo" aria-hidden="true"></i></div>
                    <div class="benefit_content">
                        <h6><?php _e('45 Days Return', 'coloshop'); ?></h6>
                        <p><?php _e('Making it Look Like Readable', 'coloshop'); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 benefit_col">
                <div class="benefit_item d-flex flex-row align-items-center">
                    <div class="benefit_icon"><i class="fa fa-clock-o" aria-hidden="true"></i></div>
                    <div class="benefit_content">
                        <h6><?php _e('Opening All Week', 'coloshop'); ?></h6>
                        <p><?php _e('8AM - 09PM', 'coloshop'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Blogs -->
<div class="blogs">
    <div class="container">
        <div class="row">
            <div class="col text-center">
                <div class="section_title">
                    <h2><?php _e('Latest Blogs', 'coloshop'); ?></h2>
                </div>
            </div>
        </div>
        <div class="row blogs_container">
            <?php
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => 3,
            );
            $blogs = new WP_Query($args);
            if ($blogs->have_posts()) :
                while ($blogs->have_posts()) : $blogs->the_post();
                    ?>
                    <div class="col-lg-4 blog_item_col">
                        <div class="blog_item">
                            <div class="blog_background" style="background-image:url(<?php echo get_the_post_thumbnail_url() ?: get_template_directory_uri() . '/images/blog_' . (get_the_ID() % 3 + 1) . '.jpg'; ?>)"></div>
                            <div class="blog_content d-flex flex-column align-items-center justify-content-center text-center">
                                <h4 class="blog_title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                <span class="blog_meta"><?php echo __('by', 'coloshop') . ' ' . get_the_author() . ' | ' . get_the_date('M d, Y'); ?></span>
                                <a class="blog_more" href="<?php the_permalink(); ?>"><?php _e('Read More', 'coloshop'); ?></a>
                            </div>
                        </div>
                    </div>
                    <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</div>

<!-- Newsletter -->
<div class="newsletter">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="newsletter_text d-flex flex-column justify-content-center align-items-lg-start align-items-md-center text-center">
                    <h4>Newsletter</h4>
                    <p>Subscribe to our newsletter and get 20% off your first purchase</p>
                </div>
            </div>
            <div class="col-lg-6">
                <form action="post">
                    <div class="newsletter_form d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-end justify-content-center">
                        <input id="newsletter_email" type="email" placeholder="Your email" required="required" data-error="Valid email is required.">
                        <button id="newsletter_submit" type="submit" class="newsletter_submit_btn trans_300" value="Submit">subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>