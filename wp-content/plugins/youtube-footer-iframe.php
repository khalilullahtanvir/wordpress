<?php
/*
Plugin Name: YouTube Footer Iframe
Description: Adds a YouTube video in the footer using a shortcode.
Version: 1.0
Author: Khalilullah
*/

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class YouTubeFooterIframe {

    private $video_id = '';

    public function __construct() {
        add_shortcode('youtube_footer', [$this, 'handle_shortcode']);
        add_action('wp_footer', [$this, 'render_iframe']);
    }

    public function handle_shortcode($atts) {
        $atts = shortcode_atts([
            'id' => '',
        ], $atts, 'youtube_footer');

        // Clean and store the video ID
        $this->video_id = esc_attr($atts['id']);

        return ''; // Shortcode outputs nothing immediately
    }

    public function render_iframe() {
        if ($this->video_id) {
            echo 
            '<div class="row">
                <div class="col-lg-12">
                    <div class="footer_nav_container" style="text-align:center; margin-top:20px;">
                        <iframe width="1000" height="315" 
                            src="https://www.youtube.com/embed/yw1sAP_nKZQ?si=4N_uhcnWYrjVV3es"  
                            title="YouTube video player" frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>';
        }
    }
}

new YouTubeFooterIframe();


