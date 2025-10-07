/* JS Document */

/******************************

[Table of Contents]

1. Vars and Inits
2. Set Header
3. Init Menu
4. Init Timer
5. Init Favorite
6. Init Slider
7. Init Isotope Filtering

******************************/

jQuery(document).ready(function($) {
    "use strict";

    /* 

    1. Vars and Inits

    */

    var header = $('.header');
    var topNav = $('.top_nav');
    var mainSlider = $('.main_slider');
    var hamburger = $('.hamburger_container');
    var menu = $('.hamburger_menu');
    var menuActive = false;
    var hamburgerClose = $('.hamburger_close');
    var fsOverlay = $('.fs_menu_overlay');

    setHeader();

    $(window).on('resize', function() {
        setHeader();
    });

    $(document).on('scroll', function() {
        setHeader();
    });

    initMenu();
    initTimer();
    initFavorite();
    initSlider();
    initIsotopeFiltering();

    /* 

    2. Set Header

    */

    function setHeader() {
        if (window.innerWidth < 992) {
            if ($(window).scrollTop() > 100) {
                header.css({'top': "0"});
            } else {
                header.css({'top': "0"});
            }
        } else {
            if ($(window).scrollTop() > 100) {
                header.css({'top': "-50px"});
            } else {
                header.css({'top': "0"});
            }
        }
        if (window.innerWidth > 991 && menuActive) {
            closeMenu();
        }
    }

    /* 

    3. Init Menu

    */

    function initMenu() {
        if (hamburger.length) {
            hamburger.on('click', function() {
                if (!menuActive) {
                    openMenu();
                }
            });
        }

        if (fsOverlay.length) {
            fsOverlay.on('click', function() {
                if (menuActive) {
                    closeMenu();
                }
            });
        }

        if (hamburgerClose.length) {
            hamburgerClose.on('click', function() {
                if (menuActive) {
                    closeMenu();
                }
            });
        }

        if ($('.menu_item').length) {
            var items = document.getElementsByClassName('menu_item');
            var i;

            for (i = 0; i < items.length; i++) {
                if (items[i].classList.contains("has-children")) {
                    items[i].onclick = function() {
                        this.classList.toggle("active");
                        var panel = this.children[1];
                        if (panel.style.maxHeight) {
                            panel.style.maxHeight = null;
                        } else {
                            panel.style.maxHeight = panel.scrollHeight + "px";
                        }
                    }
                }    
            }
        }
    }

    function openMenu() {
        menu.addClass('active');
        fsOverlay.css('pointer-events', "auto");
        menuActive = true;
    }

    function closeMenu() {
        menu.removeClass('active');
        fsOverlay.css('pointer-events', "none");
        menuActive = false;
    }

    /* 

    4. Init Timer

    */

    function initTimer() {
        if ($('.timer').length) {
            var date = new Date();
            date.setDate(date.getDate() + 3);
            var target_date = date.getTime();

            var days, hours, minutes, seconds;

            var d = $('#day');
            var h = $('#hour');
            var m = $('#minute');
            var s = $('#second');

            setInterval(function() {
                var current_date = new Date().getTime();
                var seconds_left = (target_date - current_date) / 1000;

                days = parseInt(seconds_left / 86400);
                seconds_left = seconds_left % 86400;

                hours = parseInt(seconds_left / 3600);
                seconds_left = seconds_left % 3600;

                minutes = parseInt(seconds_left / 60);
                seconds = parseInt(seconds_left % 60);

                d.text(days);
                h.text(hours);
                m.text(minutes);
                s.text(seconds);
            }, 1000);
        }    
    }

    /* 

    5. Init Favorite

    */

    function initFavorite() {
        if ($('.favorite').length) {
            var favs = $('.favorite');

            favs.each(function() {
                var fav = $(this);
                var active = false;
                if (fav.hasClass('active')) {
                    active = true;
                }

                fav.on('click', function() {
                    if (active) {
                        fav.removeClass('active');
                        active = false;
                    } else {
                        fav.addClass('active');
                        active = true;
                    }
                });
            });
        }
    }

    /* 

    6. Init Slider

    */

    function initSlider() {
        if ($('.product_slider').length) {
            var slider1 = $('.product_slider');

            slider1.owlCarousel({
                loop: false,
                dots: false,
                nav: false,
                responsive: {
                    0: {items: 1},
                    480: {items: 2},
                    768: {items: 3},
                    991: {items: 4},
                    1280: {items: 5},
                    1440: {items: 5}
                }
            });

            if ($('.product_slider_nav_left').length) {
                $('.product_slider_nav_left').on('click', function() {
                    slider1.trigger('prev.owl.carousel');
                });
            }

            if ($('.product_slider_nav_right').length) {
                $('.product_slider_nav_right').on('click', function() {
                    slider1.trigger('next.owl.carousel');
                });
            }
        }
    }

    /* 

    7. Init Isotope Filtering

    */

    function initIsotopeFiltering() {
        if ($('.grid_sorting_button').length) {
            var $grid = $('.product-grid').isotope({
                itemSelector: '.product-item',
                layoutMode: 'fitRows'
            });

            $('.grid_sorting_button').on('click', function() {
                var $this = $(this);
                if (!$this.hasClass('active')) {
                    $('.grid_sorting_button').removeClass('active');
                    $this.addClass('active');

                    var filterValue = $this.attr('data-filter');
                    $grid.isotope({ filter: filterValue });
                }
                return false;
            });

            // Reinitialize Isotope when WooCommerce updates the grid (e.g., via AJAX)
            $(document).on('woocommerce_ajax_success', function() {
                $grid.isotope('reloadItems').isotope({ filter: '*' });
            });
        }
    }
});