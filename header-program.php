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
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php 
    if ( function_exists('slfd_acf_seo_meta') ) {
        slfd_acf_seo_meta();
    }
    ?>
    <?php wp_head(); ?>
<body <?php body_class( 'class-name' ); ?>>
    <div class="d-none d-xl-block header-style-2">
        <header class="tmp-header-area d-flex align-items-start flex-column header-left-sticky">
            <div class="inner-wrapper">
                <div class="logo-area">
                    <a href="<?php echo home_url(); ?>">
                        <div class="gradient-border-circle">
                        <?php
                        $sidebar_logo = get_theme_mod('sldf_logo_sidebar');
                        if ($sidebar_logo) {
                            echo '<img src="' . esc_url($sidebar_logo) . '" alt="Logo Sidebar">';
                        } else {
                            echo '<img src="https://pawpawproject.com/demo/solafide/wp-content/uploads/2025/04/foto-js-single-program.jpg" alt="Reeni - Personal Portfolio HTML Template for developers and freelancers">';
                        }
                        ?>
                        </div>
                    </a>
                   
                </div>
                <nav id="sideNavs" class="mainmenu-nav navbar-example2 onepagenav">
                    <ul class="primary-menu nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link smoth-animation" href="#single-program-01"> 
                                <i class="fa-solid fa-chart-pie-simple"></i> 01. Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link smoth-animation" href="#single-program-02"> 
                                <i class="fa-solid fa-bullseye-pointer"></i> 02. Goals
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link smoth-animation" href="#single-program-03"> 
                                <i class="fa-solid fa-hands-holding-heart"></i> 03. Benefits
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link smoth-animation" href="#single-program-04"> 
                                <i class="fa-solid fa-gem"></i> 04. Uniqueness
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link smoth-animation" href="#single-program-05"> 
                                <i class="fa-solid fa-border-all"></i> 05. Outlines
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link smoth-animation" href="#single-program-06"> 
                                <i class="fa-solid fa-project-diagram"></i> 06. Methods
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link smoth-animation" href="#single-program-07"> 
                                <i class="fa-solid fa-diagram-lean-canvas"></i> 07. Facilities
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link smoth-animation" href="#single-program-08"> 
                                <i class="fa-solid fa-people-simple"></i> 08. Participants
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link smoth-animation" href="#single-program-09"> 
                                <i class="fa-solid fa-chalkboard-teacher"></i> 09. Facilitator
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link smoth-animation" href="#single-program-10"> 
                                <i class="fa-solid fa-messages-question"></i> 10. Contact
                            </a>
                        </li>
                    </ul>
                </nav>
                <style type="text/css">
                    .header-left-sticky .mainmenu-nav .primary-menu li a i {
                        height: 18px;
                        width: 18px;
                        margin-right: 8px;
                        color: var(--color-primary);
                        top: -1px;
                        position: relative;
                        opacity: 0.6;
                }
                .gradient-border-circle {
  --color1: #2e3381;
  --color2: #b6262b;
  display: inline-block;
  border-radius: 100%;
  padding: 5px; /* Ketebalan border */
  background: linear-gradient(to right, var(--color1), var(--color2));
  /* Sesuaikan ukuran jika perlu */
}

.gradient-border-circle img {
  display: block;
  border-radius: 100%;
  width: 100%; /* atau set width fixed jika mau */
  height: auto;
  display: block;
}
.header-left-sticky .logo-area a img {
    border: none !important;
}
                </style>
                <div class="footer">
                    <div class="social-share-style-1">
                        <span class="title">Share This Program</span>
                        <div class="social-link">
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                            <a href="#"><i class="fa-brands fa-twitter"></i></a>
                            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
    </div>




    <!-- Header Mobile Bar  -->
    <div class="tmp-responsive-header-style d-block d-xl-none header--sticky">
        <div class="row align-items-center">
            <div class="col-6">
                <?php
                // Get the URL of the light logo from the Customizer
                $logo_light_url = get_theme_mod( 'sldf_logo_header_light' );

                // Get the site name for the alt text
                $site_name = get_bloginfo( 'name' );

                // Get the home URL for the link
                $home_url = home_url( '/' );

                // Default fallback logo (optional, if you want one when no logo is set in Customizer)
                // Make sure this path is correct relative to your theme directory
                $default_logo_light_url = get_template_directory_uri() . '/assets/images/logo/logo-white.png';

                // Use the Customizer logo if it's set, otherwise use the default (or nothing if no default)
                $logo_to_display = ! empty( $logo_light_url ) ? esc_url( $logo_light_url ) : esc_url( $default_logo_light_url );
                $alt_text = ! empty( $logo_light_url ) ? esc_attr( $site_name . ' - Light Logo' ) : 'Reeni - Personal Portfolio HTML Template for developers and freelancers'; // Or a more generic alt for default

                // If you ONLY want to show the logo if it's set in the customizer, and nothing otherwise:
                // if ( ! empty( $logo_light_url ) ) {
                //    $logo_to_display = esc_url( $logo_light_url );
                //    $alt_text = esc_attr( $site_name . ' - Light Logo' );
                // } else {
                //    $logo_to_display = ''; // Or some other handling
                // }

                ?>

                <div class="logo">
                    <a href="<?php echo esc_url( $home_url ); ?>">
                        <?php if ( ! empty( $logo_to_display ) ) : ?>
                            <img src="<?php echo $logo_to_display; ?>" alt="<?php echo $alt_text; ?>">
                        <?php else : ?>
                            <!-- Optional: Display site name as text if no logo is available at all -->
                            <span class="site-title-text"><?php echo esc_html( $site_name ); ?></span>
                        <?php endif; ?>
                     </a>
                </div>
            </div>
            <div class="col-6">
                <div class="header-right text-end">
                    <div class="tmp-side-collups-area d-flex justify-content-end">
                        <button class="tmp-menu-bars humberger_menu_active"><i class="fa-regular fa-bars-staggered"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Header Mobile Bar  -->


    <div class="tmp-popup-mobile-menu">
        <div class="inner">
            <div class="header-top">
                <?php
                    // Get the URLs of the logos from the Customizer
                    $logo_for_light_bg_url = get_theme_mod( 'sldf_logo_header_light' ); // This should be a DARK logo image
                    $logo_for_dark_bg_url  = get_theme_mod( 'sldf_logo_header_dark' );  // This should be a LIGHT/WHITE logo image

                    // Get the site name for the alt text
                    $site_name = get_bloginfo( 'name' );

                    // Get the home URL for the link
                    $home_url = home_url( '/' );

                    // Default fallback logos (make sure these paths are correct relative to your theme directory)
                    $default_dark_logo_src  = get_template_directory_uri() . '/assets/images/logo/white-logo-reeni.png'; // Static src for logo-dark
                    $default_light_logo_src = get_template_directory_uri() . '/assets/images/logo/logo-white.png';       // Static src for logo-white

                    // Determine which logo URLs to use (Customizer or default)
                    $dark_logo_to_display  = ! empty( $logo_for_light_bg_url ) ? esc_url( $logo_for_light_bg_url ) : esc_url( $default_dark_logo_src );
                    $light_logo_to_display = ! empty( $logo_for_dark_bg_url ) ? esc_url( $logo_for_dark_bg_url ) : esc_url( $default_light_logo_src );

                    // Alt texts
                    $alt_text_dark_logo  = ! empty( $logo_for_light_bg_url ) ? esc_attr( $site_name . ' - Logo' ) : 'Reeni - Personal Portfolio HTML Template for developers and freelancers';
                    $alt_text_light_logo = ! empty( $logo_for_dark_bg_url ) ? esc_attr( $site_name . ' - Light Logo' ) : 'Reeni - Personal Portfolio HTML Template for developers and freelancers';

                    ?>

                    <div class="logo">
                        <a href="<?php echo esc_url( $home_url ); ?>" class="logo-area">
                            <?php if ( ! empty( $dark_logo_to_display ) ) : ?>
                                <img class="logo-dark" src="<?php echo $dark_logo_to_display; ?>" alt="<?php echo $alt_text_dark_logo; ?>">
                            <?php endif; ?>

                            <?php if ( ! empty( $light_logo_to_display ) ) : ?>
                                <img class="logo-white" src="<?php echo $light_logo_to_display; ?>" alt="<?php echo $alt_text_light_logo; ?>">
                            <?php endif; ?>

                            <?php // If NEITHER logo is available (neither customizer nor default), you might want a text fallback:
                            if ( empty( $dark_logo_to_display ) && empty( $light_logo_to_display ) ) : ?>
                                <span class="site-title-text"><?php echo esc_html( $site_name ); ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                <div class="close-menu">
                    <button class="close-button tmp-round-action-btn">
                        <i class="fa-sharp fa-light fa-xmark"></i>
                    </button>
                </div>
            </div>

            <ul class="tmp-mainmenu onepagenav-click">
              <li><a class="smoth-animation" href="#single-program-01">01. Overview</a></li>
              <li><a class="smoth-animation" href="#single-program-02">02. Goals</a></li>
              <li><a class="smoth-animation" href="#single-program-03">03. Benefits</a></li>
              <li><a class="smoth-animation" href="#single-program-04">04. Uniqueness</a></li>
              <li><a class="smoth-animation" href="#single-program-05">05. Outlines</a></li>
              <li><a class="smoth-animation" href="#single-program-06">06. Methods</a></li>
              <li><a class="smoth-animation" href="#single-program-07">07. Facilities</a></li>
              <li><a class="smoth-animation" href="#single-program-08">08. Participants</a></li>
              <li><a class="smoth-animation" href="#single-program-09">09. Facilitator</a></li>
              <li><a class="smoth-animation" href="#single-program-10">10. Contact</a></li>
            </ul>

            <div class="social-share-style-1 mt--40">
                <span class="title">find with me</span>
                <div class="social-link">
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                </div>
            </div>

        </div>
    </div>

    <div class="page-with-left-header">