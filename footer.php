    <?php
    $instagram_link = get_theme_mod( 'instagram_link' );
    $twitter_link = get_theme_mod( 'twitter_link' );
    ?>

    <!-- Start Footer Area  -->
    <footer class="footer-area footer-style-two-wrapper bg-color-footer bg_images tmp-section-gap">
        <div class="container">
            <div class="footer-main footer-style-two">
                <div class="row g-5">
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="single-footer-wrapper border-right mr--20">
                        <?php
                        $site_icon_id = get_option( 'site_icon' );
                        if ( $site_icon_id ) {
                            $site_icon_url = wp_get_attachment_url( $site_icon_id );
                            echo '<div class="logo">';
                            echo '<img src="' . esc_url( $site_icon_url ) . '" alt="' . get_bloginfo( 'name' ) . '">';
                            echo '</div>';
                        }
                        ?>
                        <h5 class="ft-title"><?php bloginfo('name'); ?></h5>
                            <p class="description"><?php echo get_bloginfo('description'); ?></p>
                            <div class="social-link footer">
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
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <div class="quick-link-wrap">
                            <h5 class="ft-title">Quick Link</h5>
                                <?php
                                wp_nav_menu(array(
                                    'theme_location'  => 'menu-footer-c2',
                                    'menu_class'      => 'ft-link tmp-scroll-trigger animation-order-1 tmp-link-animation', // <ul> akan pakai class ini
                                    'container'       => false, // Supaya tidak dibungkus <div> atau <nav>
                                ));
                                ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="single-footer-wrapper contact-wrap">
                            <h5 class="ft-title">Contact </h5>
                            <ul class="ft-link tmp-scroll-trigger animation-order-1 tmp-link-animation">
                                <li><span class="ft-icon"><i class="fab fa-whatsapp"></i></span><a href="#">+628135 7722 731</a></li>
                                <li><span class="ft-icon"><i class="fa-solid fa-envelope"></i></span><a href="#">coach@jimmysudirgo.com</a></li>
                            </ul>
                        </div>
                    </div>
                    <!-- Column 4 -->
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="newslatter tmp-scroll-trigger animation-order-1">
                            <h3 class="title">Stay Aligned. Stay Inspired.</h3>
                            <p class="para">Join our newsletter and get actionable insights on OKR strategies, goal-setting best practices, and leadership tips — straight to your inbox.</p>
                            <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="newsletter-form-1">
                                <input type="email" name="newsletter_email" placeholder="Your e-mail" required>
                                <input type="hidden" name="action" value="save_newsletter_email">
                                <input type="hidden" name="redirect_to" value="<?php echo home_url('/thank-you-newsletter/'); ?>">
                                <button type="submit" class="form-icon"><i class="fa-solid fa-arrow-right"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <div class="copyright-area-one">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="main-wrapper tmp-scroll-trigger animation-order-1">
                        <p class="copy-right-para">
                             <?php echo esc_html( get_theme_mod( 'footer_copyright_text', '© 2025 My Company. All rights reserved.' ) ); ?>
                        </p>
                        
                        <?php
                            wp_nav_menu(array(
                                'theme_location' => 'menu-footer',
                                'container' => false,
                                'menu_class' => 'tmp-link-animation',
                                'fallback_cb' => false,
                                'depth' => 1, // hanya 1 level
                            ));
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Footer Area  -->


    <!-- ready chatting option via email -->
    <div class="ready-chatting-option tmp-ready-chat">
        <input type="checkbox" id="click">
        <label for="click">
            <i class="fab fa-whatsapp"></i>
            <i class="fas fa-times"></i>
        </label>
        <div class="wrapper">
            <div class="head-text">
                Let's chat with me? - Online
            </div>
            <div class="chat-box">
                <div class="desc-text">
                    Please fill out the form below to start chatting with me directly.
                </div>
                <form id="whatsapp-form" class="tmp-dynamic-form" action="#">
                    <div class="field">
                        <input class="input-field" name="name" placeholder="Your Name" type="text" required>
                    </div>
                    <div class="field">
                        <input class="input-field" name="email" placeholder="Your Email" type="email" required>
                    </div>
                    <div class="field textarea">
                        <textarea class="input-field" placeholder="Your Message" name="message" required></textarea>
                    </div>
                    <div class="field">
                        <button name="submit" type="submit">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- ready chatting option via email end -->
    <!-- progress area start -->
    <div class="scrollToTop">
        <div class="arrowUp">
            <i class="fa-light fa-arrow-up"></i>
        </div>
        <div class="water">
            <svg viewBox="0 0 560 20" class="water_wave water_wave_back">
                <use xlink:href="#wave"></use>
            </svg>
            <svg viewBox="0 0 560 20" class="water_wave water_wave_front">
                <use xlink:href="#wave"></use>
            </svg>
            <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 560 20" style="display: none;">
                <symbol id="wave">
                    <path d="M420,20c21.5-0.4,38.8-2.5,51.1-4.5c13.4-2.2,26.5-5.2,27.3-5.4C514,6.5,518,4.7,528.5,2.7c7.1-1.3,17.9-2.8,31.5-2.7c0,0,0,0,0,0v20H420z" fill="#"></path>
                    <path d="M420,20c-21.5-0.4-38.8-2.5-51.1-4.5c-13.4-2.2-26.5-5.2-27.3-5.4C326,6.5,322,4.7,311.5,2.7C304.3,1.4,293.6-0.1,280,0c0,0,0,0,0,0v20H420z" fill="#"></path>
                    <path d="M140,20c21.5-0.4,38.8-2.5,51.1-4.5c13.4-2.2,26.5-5.2,27.3-5.4C234,6.5,238,4.7,248.5,2.7c7.1-1.3,17.9-2.8,31.5-2.7c0,0,0,0,0,0v20H140z" fill="#"></path>
                    <path d="M140,20c-21.5-0.4-38.8-2.5-51.1-4.5c-13.4-2.2-26.5-5.2-27.3-5.4C46,6.5,42,4.7,31.5,2.7C24.3,1.4,13.6-0.1,0,0c0,0,0,0,0,0l0,20H140z" fill="#"></path>
                </symbol>
            </svg>

        </div>
    </div>



   <?php wp_footer(); ?>

        <?php
    if (is_singular('program')) {
    // Kode ini hanya akan dijalankan jika sedang membuka single post dari CPT 'program'
    // Contoh: tampilkan console log atau panggil fungsi
    ?>
    </div><!-- Closing -->
    <?php
    }
    ?>
</body>
</html>