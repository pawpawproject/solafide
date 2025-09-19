<!-- 
  _________      .__          _____.__    .___       _________                            .__   __  .__                 .___            .___                          .__        
 /   _____/ ____ |  | _____ _/ ____\__| __| _/____   \_   ___ \  ____   ____   ________ __|  |_/  |_|__| ____    ____   |   | ____    __| _/____   ____   ____   _____|__|____   
 \_____  \ /  _ \|  | \__  \\   __\|  |/ __ |/ __ \  /    \  \/ /  _ \ /    \ /  ___/  |  \  |\   __\  |/    \  / ___\  |   |/    \  / __ |/  _ \ /    \_/ __ \ /  ___/  \__  \  
 /        (  <_> )  |__/ __ \|  |  |  / /_/ \  ___/  \     \___(  <_> )   |  \\___ \|  |  /  |_|  | |  |   |  \/ /_/  > |   |   |  \/ /_/ (  <_> )   |  \  ___/ \___ \|  |/ __ \_
/_______  /\____/|____(____  /__|  |__\____ |\___  >  \______  /\____/|___|  /____  >____/|____/__| |__|___|  /\___  /  |___|___|  /\____ |\____/|___|  /\___  >____  >__(____  /
        \/                 \/              \/    \/          \/            \/     \/                        \//_____/            \/      \/           \/     \/     \/        \/ 
-->
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php 
    if ( function_exists('slfd_acf_seo_meta') ) {
        slfd_acf_seo_meta();
    }
    ?>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    <header class="tmp-header-area-start header-one header--sticky header--transparent">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-content">
                        <div class="logo">
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                                <?php
                                $logo_dark  = get_theme_mod('sldf_logo_header_dark');
                                $logo_light = get_theme_mod('sldf_logo_header_light');
                                ?>

                                <?php if ($logo_dark): ?>
                                    <img class="logo-dark" src="<?php echo esc_url($logo_dark); ?>" alt="<?php bloginfo('name'); ?>">
                                <?php endif; ?>

                                <?php if ($logo_light): ?>
                                    <img class="logo-white" src="<?php echo esc_url($logo_light); ?>" alt="<?php bloginfo('name'); ?>">
                                <?php endif; ?>
                            </a>
                        </div>
                        <nav class="tmp-mainmenu-nav d-none d-xl-block">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'menu-1',         // Lokasi menu di theme
                                'menu_class'     => 'tmp-mainmenu',    // Kelas <ul>
                                'container'      => false              // Hindari pembungkus <div>
                            ));
                            ?>
                        </nav>
                        <div class="tmp-header-right">
                            <div class="actions-area">
                                <div class="tmp-side-collups-area d-none d-xl-block">
                                    <button class="tmp-menu-bars tmp_button_active"><i class="fa-regular fa-bars-staggered"></i></button>
                                </div>
                                <div class="tmp-side-collups-area d-block d-xl-none">
                                    <button class="tmp-menu-bars humberger_menu_active"><i class="fa-regular fa-bars-staggered"></i></button>
                                </div>
                                <div class="theme-switch">
                                    <input type="checkbox" class="checkbox" id="checkbox" />
                                    <label for="checkbox" class="label">
                                        <svg class="moon" width="24" height="24" stroke-width="1.5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M3 11.5066C3 16.7497 7.25034 21 12.4934 21C16.2209 21 19.4466 18.8518 21 15.7259C12.4934 15.7259 8.27411 11.5066 8.27411 3C5.14821 4.55344 3 7.77915 3 11.5066Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <svg class="sun" width="24" height="24" stroke-width="1.5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 18C15.3137 18 18 15.3137 18 12C18 8.68629 15.3137 6 12 6C8.68629 6 6 8.68629 6 12C6 15.3137 8.68629 18 12 18Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                          <path d="M22 12L23 12" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                          <path d="M12 2V1" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                          <path d="M12 23V22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                          <path d="M20 20L19 19" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                          <path d="M20 4L19 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                          <path d="M4 20L5 19" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                          <path d="M4 4L5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                          <path d="M1 12L2 12" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <div class="ball"></div>
                                      </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="d-none d-xl-block">
        <div class="tmp-sidebar-area tmp_side_bar">
            <div class="inner">
                <div class="top-area">
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                            <?php
                            $logo_dark  = get_theme_mod('sldf_logo_header_dark');
                            $logo_light = get_theme_mod('sldf_logo_header_light');
                            ?>

                            <?php if ($logo_dark): ?>
                                <img class="logo-dark" src="<?php echo esc_url($logo_dark); ?>" alt="<?php bloginfo('name'); ?>">
                            <?php endif; ?>

                            <?php if ($logo_light): ?>
                                <img class="logo-white" src="<?php echo esc_url($logo_light); ?>" alt="<?php bloginfo('name'); ?>">
                            <?php endif; ?>
                        </a>
                    <div class="close-icon-area">
                        <button class="tmp-round-action-btn close_side_menu_active">
                            <i class="fa-sharp fa-light fa-xmark"></i>
                        </button>
                    </div>
                </div>
                <div class="content-wrapper">

                    <!-- <div class="image-area-feature">
                        <a href="<?php // echo get_home_url(); ?>">
                               <?php  // if ( get_theme_mod('slfd_sidebar_hero_image') ) : ?>
                                    <img src="<?php //echo esc_url(get_theme_mod('slfd_sidebar_hero_image')); ?>" alt="Sidebar Hero">
                            <?php // endif; ?>
                        </a>
                    </div> -->
             
                    <h5 class="title mt--30"><?php echo esc_html(get_theme_mod('slfd_sidebar_hero_title')); ?></h5>
                    <p class="disc"><?php echo wp_kses_post(get_theme_mod('slfd_sidebar_hero_desc')); ?></p>
                    </p>
                    <div class="short-contact-area">
                        <!-- single contact information -->
                        <div class="single-contact">
                            <i class="fa-brands fa-whatsapp"></i>
                            <div class="information tmp-link-animation">
                                <span>Call Now</span>
                                <a href="tel:<?php echo esc_attr(get_theme_mod('sldf_contact_whatsapp')); ?>" class="number">
                                    <?php echo esc_html(get_theme_mod('sldf_contact_whatsapp')); ?>
                                </a>
                            </div>
                        </div>
                        <!-- single contact information end -->

                        <!-- single contact information -->
                        <div class="single-contact">
                            <i class="fa-regular fa-envelope"></i>
                            <div class="information tmp-link-animation">
                                <span>Mail Us</span>
                                <a href="mailto:<?php echo esc_attr(get_theme_mod('sldf_contact_email')); ?>" class="number">
                                    <?php echo esc_html(get_theme_mod('sldf_contact_email')); ?>
                                </a>
                            </div>
                        </div>
                        <!-- single contact information end -->

                        <!-- single contact information -->
                        <div class="single-contact">
                            <i class="fa-regular fa-building"></i>
                            <div class="information tmp-link-animation">
                                <span><?php _e('My Address', 'slfd'); ?></span>
                                <span class="number">
                                    <?php echo esc_html(get_theme_mod('sldf_contact_email')); ?>
                                </span>
                            </div>
                        </div>
                        <!-- single contact information end -->

                    </div>
                    <!-- social area start -->
                    <div class="social-wrapper mt--20">
                        <span class="subtitle"><?php _e('Follow Us','slfd');?></span>
                        <div class="social-link">
                            <?php
                            $instagram = get_theme_mod('instagram_link');
                            $linkedin  = get_theme_mod('linkedin_link');

                            if ( $instagram ) : ?>
                                <a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram" data-balloon-pos="up">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                            <?php endif; ?>

                            <?php if ( $linkedin ) : ?>
                                <a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-linkedin-in"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- social area end -->
                </div>
            </div>
        </div>
        <a class="overlay_close_side_menu close_side_menu_active" href="javascript:void(0);"></a>
    </div>

    <!-- MOBILE MENU -->
      <div class="d-block d-xl-none">
        <div class="tmp-popup-mobile-menu">
            <div class="inner">
                <div class="header-top">
                    <div class="logo">
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                                <?php
                                $logo_dark  = get_theme_mod('sldf_logo_header_dark');
                                $logo_light = get_theme_mod('sldf_logo_header_light');
                                ?>

                                <?php if ($logo_dark): ?>
                                    <img class="logo-dark" src="<?php echo esc_url($logo_dark); ?>" alt="<?php bloginfo('name'); ?>">
                                <?php endif; ?>

                                <?php if ($logo_light): ?>
                                    <img class="logo-white" src="<?php echo esc_url($logo_light); ?>" alt="<?php bloginfo('name'); ?>">
                                <?php endif; ?>
                            </a>
                        </div>
                    <div class="close-menu">
                        <button class="close-button tmp-round-action-btn">
                            <i class="fa-sharp fa-light fa-xmark"></i>
                        </button>
                    </div>
                </div>
                <?php
                            wp_nav_menu(array(
                                'theme_location' => 'menu-1',         // Lokasi menu di theme
                                'menu_class'     => 'tmp-mainmenu',    // Kelas <ul>
                                'container'      => false              // Hindari pembungkus <div>
                            ));
                ?>


                <div class="social-wrapper mt--40">
                    <span class="subtitle"><?php _e('Follow Us','slfd');?></span>
                    <div class="social-link">
                            <?php
                            $instagram = get_theme_mod('instagram_link');
                            $linkedin  = get_theme_mod('linkedin_link');

                            if ( $instagram ) : ?>
                                <a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                            <?php endif; ?>

                            <?php if ( $linkedin ) : ?>
                                <a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-linkedin-in"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                </div>
                <!-- social area end -->

            </div>
        </div>
    </div>