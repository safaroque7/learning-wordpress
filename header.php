<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon.png" type="image/x-icon">

    <!-- keywords dynamic -->
    <meta name="keywords"
        content="<?php echo get_theme_mod('npa_meta_keywords_setting', 'bangla news, current News, bangla newspaper, bangladesh newspaper, online paper, bangladeshi newspaper, bangla news paper, bangladesh newspapers, newspaper, all bangla news paper, bd news paper, news paper, bangladesh news paper, daily, bangla newspaper, daily news paper, bangladeshi news paper, bangla paper, all bangla newspaper, bangladesh news, daily newspaper, অনলাইন, পত্রিকা, বাংলাদেশ, আজকের পত্রিকা, আন্তর্জাতিক, অর্থনীতি, খেলা, বিনোদন, ফিচার, বিজ্ঞান ও প্রযুক্তি, চলচ্চিত্র, ঢালিউড, বলিউড, হলিউড, বাংলা গান, মঞ্চ, টেলিভিশন, অটোমোবাইল, মহাকাশ, গেমস, মাল্টিমিডিয়া, রাজনীতি, সরকার, অপরাধ, দুর্নীতি, আইন ও বিচার, পরিবেশ, দুর্ঘটনা, সংসদ, রাজধানী, শেয়ার বাজার, বাণিজ্য, পোশাক শিল্প, ক্রিকেট, ফুটবল, লাইভ স্কোর'); ?>">


    <?php wp_head(); ?>

    <style>
        /*menu active color*/
        .page-numbers:hover,
        .next.page-numbers:hover,
        .page-numbers.current,
        .current-menu-parent>a,
        .bx-wrapper .bx-pager.bx-default-pager a:hover,
        .bx-wrapper .bx-pager.bx-default-pager a.active,
        .current-menu-item>a,
        #faroqueId li a:hover {
            background: <?php echo get_theme_mod('npa_menubar_active_background_setting', '#FF0000') . ' '; ?> none repeat scroll 0 0 !important;
        }




        .for_mobile_version_title a:hover,
        .title_for_hover a:hover,
        h6>a.text-dark:hover,
        .mitulTitle>h6>a:hover,
        a h6:hover,
        a>h5:hover,
        h6>a:hover,
        .h6>a:hover {
            color: <?php //echo get_theme_mod('npa_menubar_active_text_setting', '#FFFFFF') . ' '; 
                    ?> !important;
        }

        .tagTopics a.text-dark:hover {
            color: white !important;
        }

        /*menu and category title text color*/
        .tagClass ul li a:hover,
        .more_read_section h2,
        .breadcrumbs,
        .widget h2,
        .moreNolink h2,
        .archive_heading>a,
        .archive_heading,
        .archiveBox h2,
        .video h2,
        .writeup>h2>a,
        .namaz_title>h2,
        .category>h2>a,
        .last_part>h2,
        .main_menu ul li a {
            color: <?php //echo ot_get_option('menu_font__color_id');
                    ?>;
        }

        .main_menu ul li ul li a:hover {
            background: <?php //echo ot_get_option('header_bg_3');
                        ?>;
        }

        /*menu ul li border right*/
        #faroqueId li {
            border-right: 1px solid <?php echo get_theme_mod('npa_menu_left_border', '#2a8587'); ?>;
            border-left: 1px solid <?php echo get_theme_mod('npa_menu_right_border', '#36bcbf'); ?>;
        }

        #faroqueId li ul li,
        .menu-top-menu>.menu>li {
            border-bottom: 1px solid <?php echo get_theme_mod('npa_menu_left_border', '#2a8587'); ?>;
            border-top: 1px solid <?php echo get_theme_mod('npa_menu_right_border', '#36bcbf'); ?>;
        }

        .main_menu_box,
        .main_menu_box {
            border-bottom: 5px solid <?php //echo ot_get_option('menu_active_color_id');
                                        ?>;
        }

        .eNewsSticker {
            border-bottom: 1px solid <?php //echo ot_get_option('theme_color_id');
                                        ?>;
        }

        .eNewsSticker>h2 {
            border-right: 1px solid <?php //echo ot_get_option('theme_color_id');
                                    ?>
        }


        .position_name h1 {
            border-bottom: 1px solid <?php //echo ot_get_option('theme_color_id');
                                        ?>
        }

        .single_category_body p a,
        .per_category_list_title ul li span,
        .per_category_list_title ul li a:hover,
        .per_category_image_title h2 a:hover,
        .usa_category_title>p>a:hover,
        .usa_category_title h2 a:hover,
        .has-post,
        .q_icon a,
        .media_list ul li a:hover,
        .media_list ul li:before,
        #webticker>li,
        .qaomisongbad_news_list ul li,
        #webticker>li>a:hover,
        .archive_category_title h2 a:hover,
        .per_category_body>p>a:hover,
        .writeup_title>p>a:hover,
        .caption a:hover,
        .caption>h2>a:hover,
        .per_category_image_title_body h2 a:hover,
        .qaomisongbad_news_list ul li a:hover,
        .writeup_title>h2>a:hover,
        .down_arrow:hover,
        .namaz_title>h2:hover,
        .category_title h2 a:hover,
        .category_inner_right_title>h2>a:hover,
        .main_slider .bx-wrapper .bx-viewport .bxslider li .caption h2 a:hover,
        .last_part ul li a:hover,
        .latest_news ul li a:hover {
            color: <?php //echo ot_get_option('theme_color_id');
                    ?>
        }

        .epaper_single {
            border: 1px solid <?php //echo ot_get_option('theme_color_id');
                                ?>;
        }

        #epaper_slides,
        .archiveBox {
            border: 2px solid <?php //echo ot_get_option('theme_color_id');
                                ?>;
        }

        .bg-calendar h3,
        #my-calendar thead tr th,
        .notday,
        #my_year,
        #my_month,
        .page-numbers,
        .page-numbers.current {
            border: 1px solid <?php echo get_theme_mod('npa_menubar_bg_color_setting', '#000000');
                                ?>
        }


        .bg-calendar {
            background: <?php echo get_theme_mod('npa_archive_bg_color_setting', '#888888'); ?>;
            color: <?php echo get_theme_mod('npa_archive_text_color_setting', '#FFFFFF'); ?>;
            display: block;
            font-size: 16px;
            padding: 5px 10px;
        }

        .border-calendar-color {
            border: 1px solid <?php echo get_theme_mod('npa_archive_bg_color_setting', '#888888'); ?>;
        }

        .header_bg_1 {
            background: <?php echo get_theme_mod('date_and_search_bar_background_setting', '#2cb2bc') . ' '; ?> none repeat scroll 0 0 !important;
            color: <?php echo get_theme_mod('date_and_search_bar_color_setting', '#FFFFFF') . ' '; ?> !important;
        }

        .medialink a {
            color: <?php echo get_theme_mod('date_and_search_bar_color_setting', '#FFFFFF') . ' '; ?> !important;
        }

        .medialink {
            border-color: <?php echo get_theme_mod('date_and_search_bar_color_setting', '#FFFFFF') . ' '; ?> !important;
        }

        .header_bg_2 {
            background: <?php //echo ot_get_option('header_bg_2') . ' '; 
                        ?>none repeat scroll 0 0 !important;
        }

        ul.dropdown-menu.show,
        .header_bg_3 {
            background: <?php echo get_theme_mod('npa_menubar_bg_color_setting', '#2cb2bc') . ' '; ?>none repeat scroll 0 0 !important;
        }

        #faroqueId li a {
            color: <?php echo get_theme_mod('npa_menubar_text_color_setting', '#ffffff') . ' '; ?> !important;
        }


        #faroqueId li a:hover,
        #faroqueId .current-menu-item>a {
            color: <?php echo get_theme_mod('npa_menubar_active_text_setting', '#FFFFFF') . ' ' ?> !important;
            background: <?php echo get_theme_mod('npa_menubar_active_background_setting', '#FF0000') . ' '; ?> none repeat scroll 0 0 !important;
        }


        .footer1_color_id,
        .footer1_color_id p a {
            background: <?php echo get_theme_mod('npa_footer_2_background_setting', '#D5D5D5') . ' '; ?> none repeat scroll 0 0 !important;
            color: <?php echo get_theme_mod('npa_footer_2_text_color_setting', '#000000') . ' '; ?> !important;
        }

        .footer1_color_id .border-secondary {
            border-color: <?php echo get_theme_mod('npa_footer_2_text_color_setting', '#000000') . ' '; ?> !important;
        }

        .breaking {
            display: <?php //echo ot_get_option('breaking_on_of_id');
                        ?>;
        }

        .footer-2-color-id {
            background: <?php echo get_theme_mod('npa_footer_dd_background_setting', '#2cb2bc') ?> none repeat scroll 0 0 !important;

        }

        .footer-2-color-id,
        .footer-text-color {
            color: <?php echo get_theme_mod('npa_footer_dd_text_setting', '#FFFFFF') ?> !important;
        }

        .border-color-npa {
            border-color: <?php echo get_theme_mod('npa_footer_dd_text_setting', '#FFFFFF') ?> !important;
        }

        .footer-2-color-id p a {
            color: <?php echo get_theme_mod('npa_footer_dd_text_setting', '#FFFFFF') ?>;
        }


        /* category background color stat */
        /*bg-ticker*/
        .bg-cat1 {
            background: <?php echo get_theme_mod('npa_category_bg_id_1', '#FF0000'); ?>;
        }

        /*headLinetextColor*/
        .text-color-ticker,
        #webticker2 .text-color-ticker a,
        #webticker .text-color-ticker a {
            color: <?php echo get_theme_mod('npa_category_text_id_1', '#FFFFFF'); ?>;
        }

        ul#webticker2>li,
        ul#webticker>li {
            list-style: square !important;
            color: <?php echo get_theme_mod('npa_scroll_text_color', '#FFFFFF'); ?>;
        }

        <?php for ($i = 2; $i < 38; $i++) {

            echo '.bg-cat' . $i . ' ' ?>h2 a {
            background: <?php echo get_theme_mod("npa_category_bg_id_{$i}", "#2cb2bc") ?>;
            color: <?php echo get_theme_mod("npa_category_text_id_{$i}", "#ffffff") ?>;
            display: block;
            font-size: 16px;
            padding: 5px 10px;
        }

        <?php echo '.bg-cat' . $i . ' ' ?>h2 a:after {
            border-top: 31px solid <?php echo get_theme_mod("npa_category_bg_id_{$i}", "#2cb2bc");
                                    ?>;
        }

        <?php
        }

        ?>.bg-cat3 {
            background: <?php echo get_theme_mod("npa_category_bg_id_3", "#2cb2bc") ?> !important;
            color: <?php echo get_theme_mod("npa_category_text_id_3", "#ffffff") ?> !important;
        }

        .most-read>a {
            color: <?php echo get_theme_mod("npa_category_text_id_3", "#ffffff") ?> !important;
        }

        .bg-calendar {
            background: <?php //echo ot_get_option('bg-calendar') 
                        ?>
        }


        /* category background color end */

        /* Mobile Layout: 320px.*/
        @media only screen and (max-width: 767px) {

            .main_menu ul li {
                border-bottom: 1px solid <?php //echo ot_get_option('menu_ul_li_right_border_id');
                                            ?>;
                border-top: 1px solid <?php //echo ot_get_option('menu_ul_li_left_border_id');
                                        ?>;
            }

            #fixedheadertop {
                display: none !important;
            }
        }

        nav.navbar {
            padding: 0;
        }

        ul#faroqueId li {
            margin-bottom: 0;
        }

        .editorAdvisorEditor {
            border-bottom: 5px solid <?php echo get_theme_mod("npa_category_bg_id_5", "#2cb2bc") ?>;
        }

        .main-logo-0 img {
            width: <?php echo get_theme_mod('npa_main_logo_size', 348) . 'px'; ?>;
        }


        .e-paper h2 a {
            background-color: <?php echo esc_attr(get_theme_mod('npa_epaper_bg_color', '#2cb2bc')); ?>;
            color: <?php echo esc_attr(get_theme_mod('npa_epaper_text_color', '#00000')); ?>;
        }
    </style>

    </style>

</head>

<body>
    <!--start faceboo head code-->
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous"
        src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v7.0&appId=545795329643149&autoLogAppEvents=1"
        nonce="O9JPBwU7"></script>

    <section class="headerearnnlive mb-md-4 mb-2 d-none d-md-block">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <?php get_template_part('parts/special-ad'); ?>
                </div>
            </div>
        </div>

        <div class="container-fluid date-social-icon-searchbar-text-color wow slideInDown header_bg_1 mb-md-4 mb-3">
            <!--start for_search-->
            <div class="container">
                <div class="row py-1">
                    <!--.end main_logo_add-->

                    <div class="col-md-5 h6 mb-0 py-1 footerPrintCenter">
                        <p class="mb-0 pt-2">
                            <?php echo do_shortcode('[bangla_day]'); ?> <?php echo do_shortcode('[english_date]'); ?> |
                            <?php echo do_shortcode('[bangla_date]'); ?>
                        </p>
                    </div>
                    <!--.end date_and_time-->

                    <span class="col-4 py-1 ">
                        <?php echo get_template_part('parts/aboutusMedialinkContact');
                        ?>
                    </span>

                    <!--start top_search-->
                    <div class="col-md-3">
                        <?php get_search_form(); ?>
                    </div>
                    <!--.end top_search-->
                </div>
            </div>
        </div>
        <!--.end for_search-->

        <!--start main_logo_add-->
        <div class="container-fluid bg-white header_bg_2 py-2 mb-md-4 mb-3">
            <div class="container">
                <div class="row d-flex justify-content-between align-items-center wow slideInDown">
                    <div class="col-md-4">
                        <?php echo get_template_part('parts/main-logo'); ?>
                    </div>
                    <div class="col-md-8 fPOff">
                        <div class="overflow-hidden">
                            <?php get_template_part('parts/advertisement/ad-1'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!--start main_menu_box-->
    <div class="container-fluid sticky-top bg-el mb-md-4 mb-3 header_bg_3 fPOff d-none d-md-block" id="mainMenuW">
        <!--start main_menu-->
        <div class="container mainMenuF wow flipInX">
            <nav class="navbar navbar-expand-lg d-flex">
                <div class="collapse navbar-collapse navbar-right navbar-main-collapse" id="navbarNav">
                    <?php
                    wp_nav_menu(array(
                        'theme_location'    => __('topMenu'),
                        'menu_class'        => 'nav navbar-nav',
                        'menu_id'           => 'faroqueId',
                        'container'         =>  '',
                        'add_li_class'      =>  'nav-item mb-0 text-white mb-0',
                        'walker'            =>  new wp_bootstrap_navwalker()
                    ));
                    ?>
                </div>
            </nav>
        </div>
        <!--.end main_menu-->
    </div>
    <!--.end main_menu_box-->

    <div class="mb-md-4 mb-2 d-none d-md-block">
        <?php get_template_part('parts/ticker'); ?>
    </div>
    <!-- mobile version start -->
    <section class="mobileVersion d-block d-md-none fPOff">
        <div class="container-fluid">
            <div class="row d-flex justify-content-center header_bg_1 py-1 mb-3">
                <?php echo get_template_part('parts/aboutusMedialinkContact');
                ?>
            </div>

            <div class="row d-flex align-items-center justify-content-between mb-3">
                <div class="col-2 text-center" data-target="#searchBoxM" data-toggle="collapse" aria-expanded="true">
                    <i class="fa fa-search border border-dark rounded p-2" aria-hidden="true"></i>
                </div>
                <div class="col-8">
                    <?php echo get_template_part('parts/main-logo'); ?>
                </div>
                <div class="col-2 text-center" data-target="#mainMenuResponsive" data-toggle="collapse"
                    aria-expanded="true">
                    <i class="fa fa-bars border border-dark rounded p-2" aria-hidden="true"></i>
                </div>
            </div>

            <div class="mb-3">
                <?php get_template_part('parts/ticker-2'); ?>
            </div>

            <div class="row m-auto header_bg_1 mb-3 collapse" id="searchBoxM">
                <?php get_search_form(); ?>
            </div>

            <div class="row mx-auto mb-3 collapse" id="mainMenuResponsive">
                <div class="for_cross_sign position-relative">
                    <!--start main_menu-->

                    <?php
                    wp_nav_menu(array(
                        'theme_location'    => __('topMenu'),
                        'menu_class'        => 'nav navbar-nav',
                        'menu_id'           => 'faroqueId',
                        'container'         =>  '',
                        'add_li_class'      =>  'nav-item mb-0 text-white mb-0',
                        'walker'            =>  new wp_bootstrap_navwalker()
                    ));
                    ?>

                    <!--.end main_menu-->
                    <div class="btn position-absolute cancel_button"> <i class="fa fa-times" aria-hidden="true"></i>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 mb-3">
                    <div class="overflow-hidden">
                        <?php get_template_part('parts/advertisement/ad-1'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- mobile version end -->