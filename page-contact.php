<?php
/**
 * Template Name: Contact Template
 * Description: Custom template for the homepage.
 *
 * @package _s
 */

get_header();
?>

    <!-- Breadcrumb Area Start -->
    <div class="breadcrumb-area breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-inner text-center">
                        <h1 class="title split-collab">Contact</h1>
                        <ul class="page-list">
                            <li class="tmp-breadcrumb-item"><a href="/">Home</a></li>
                            <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                            <li class="tmp-breadcrumb-item active">Contact</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End -->
    <div class="contact-area-wrapper tmp-section-gap">
        <div class="container">
            <div class="contact-info-wrap">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="contact-info tmp-scroll-trigger tmponhover tmp-fade-in animation-order-1">
                            <div class="contact-icon">
                                <i class="fa-solid fa-building"></i>
                            </div>
                            <?php 
                                $address = get_theme_mod('sldf_contact_address', '');
                                $maps_link = get_theme_mod('sldf_contact_maps_link', '');

                                if ($address && $maps_link): ?>
                                    <h3 class="title">Address</h3>
                                    <p class="para">
                                        <a target="_blank" href="<?php echo esc_url($maps_link); ?>" target="_blank">
                                            <?php echo nl2br(esc_html($address)); ?>
                                        </a>
                                    </p>
                                    <a target="_blank" class="tmp-btn hover-icon-reverse radius-round btn-border btn-md js-button-action" href="<?php echo esc_url($maps_link); ?>">
                                        <span class="icon-reverse-wrapper">
                                        <span class="btn-text">Get Direction</span>
                                        <span class="btn-icon"><i class="fa-sharp fa-solid fa-arrow-up-right"></i></span>
                                        <span class="btn-icon"><i class="fa-sharp fa-solid fa-arrow-up-right"></i></span>
                                        </span>
                                    </a>
                                <?php elseif ($address): ?>
                                    <h3 class="title">Address</h3>
                                    <p class="para"><?php echo nl2br(esc_html($address)); ?></p>
                                    <a target="_blank" class="tmp-btn hover-icon-reverse radius-round btn-border btn-md js-button-action" href="<?php echo esc_url($maps_link); ?>">
                                        <span class="icon-reverse-wrapper">
                                        <span class="btn-text">Get Direction</span>
                                        <span class="btn-icon"><i class="fa-sharp fa-solid fa-arrow-up-right"></i></span>
                                        <span class="btn-icon"><i class="fa-sharp fa-solid fa-arrow-up-right"></i></span>
                                        </span>
                                    </a>
                                <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="contact-info tmp-scroll-trigger tmponhover tmp-fade-in animation-order-2">
                            <div class="contact-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <?php 
                            $email = get_theme_mod('sldf_contact_email', '');

                            if ($email): ?>
                                <h3 class="title">Email</h3>
                                <p class="para">
                                    <a target="_blank" href="mailto:<?php echo esc_attr($email); ?>">
                                        <?php echo esc_html($email); ?>
                                    </a>
                                </p>
                                <a target="_blank" class="tmp-btn hover-icon-reverse radius-round btn-border btn-md js-button-action" href="mailto:<?php echo esc_attr($email); ?>">
                                    <span class="icon-reverse-wrapper">
                                    <span class="btn-text">Send An Email</span>
                                    <span class="btn-icon"><i class="fa-sharp fa-solid fa-arrow-up-right"></i></span>
                                    <span class="btn-icon"><i class="fa-sharp fa-solid fa-arrow-up-right"></i></span>
                                    </span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="contact-info tmp-scroll-trigger tmponhover tmp-fade-in animation-order-3">
                            <div class="contact-icon">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <?php 
                            $whatsapp = get_theme_mod('sldf_contact_whatsapp', '');

                            if ($whatsapp): 
                                // Bersihkan nomor untuk format URL
                                $wa_cleaned = preg_replace('/[^0-9]/', '', $whatsapp); 
                            ?>
                                <h3 class="title">Whatsapp</h3>
                                <p class="para">
                                    <a href="https://wa.me/<?php echo esc_attr($wa_cleaned); ?>" target="_blank" rel="noopener">
                                        <?php echo esc_html($whatsapp); ?>
                                    </a>
                                </p>
                                        <a class="tmp-btn hover-icon-reverse radius-round btn-border btn-md js-button-action" href="https://wa.me/<?php echo esc_attr($wa_cleaned); ?>">
                                            <span class="icon-reverse-wrapper">
                                                <span class="btn-text">Start A Chat</span>
                                            <span class="btn-icon"><i class="fa-sharp fa-solid fa-arrow-up-right"></i></span>
                                            <span class="btn-icon"><i class="fa-sharp fa-solid fa-arrow-up-right"></i></span>
                                            </span>
                                        </a>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Tpm Get In touch start -->
    <section class="get-in-touch-area tmp-section-gapTop">
        <div class="container">
            <div class="get-in-touch-wrapper tmponhover">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5">
                        <div class="contact-inner">
                            <div class="section-head section-head-one-side text-align-left tmp-scroll-trigger tmp-fade-in animation-order-1">
                                <span class="title-left">Feel Free To Contact</span>
                            </div>
                            <p class="description tmp-scroll-trigger tmp-fade-in animation-order-3">
                                If you have any questions, would like to discuss, share, or explore potential collaboration opportunities, please feel free to reach out to us.
                            </p>
                            <p class="description tmp-scroll-trigger tmp-fade-in animation-order-3">
                                We will be happy to respond as quickly as possible.
                            </p>
                            <ul class="ft-link v2">
                                <li class="tmp-scroll-trigger tmp-fade-in animation-order-1 tmp-link-animation">
                                    <span class="ft-icon"><i class="fa-solid fa-person-dress"></i></span>
                                    <div class="ft-link-wrap">
                                        <h4 class="link-title">Program Advisor:</h4>
                                        <a href="#">Mrs. Ivon</a>
                                    </div>
                                </li>
                                <li class="tmp-scroll-trigger tmp-fade-in animation-order-2">
                                    <span class="ft-icon"><i class="fa-brands fa-whatsapp"></i></span>
                                    <div class="ft-link-wrap">
                                        <h4 class="link-title">WhatsApp:</h4>
                                        <div>+628135 7722 731</div>
                                    </div>
                                </li>
                                <li class="tmp-scroll-trigger tmp-fade-in animation-order-3 tmp-link-animation">
                                    <span class="ft-icon"><i class="fa-solid fa-envelope""></i></span>
                                    <div class="ft-link-wrap">
                                        <h4 class="link-title">Email:</h4>
                                        <a href="#">coach@jimmysudirgo.com</a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="contact-inner">
                            <div class="section-head section-head-one-side text-align-left tmp-scroll-trigger tmp-fade-in animation-order-1">
                                <span class="title"><?php _e('GET IN TOUCH','slfd'); ?></span>
                            </div>
                            <?php require get_template_directory() . '/inc/forms/front-end.php'; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Tpm Get In touch End -->
    </div>
        
<?php
get_footer();