<?php
/**
 * Template Name: Solution Template
 * Description: Custom template for the solution page
 * @package _s
 */

get_header();
?>

    <!-- tmp banner area start -->
    <div class="tmp-banner-one-area model-style-banner with-instructor style-2" id="home" data-black-overlay="5">
        <div class="container">
            <div class="banner-one-main-wrapper">
                <div class="row align-items-center">
                    <div class="col-lg-12 ">
                        <div class="inner banner-model-15">
                            <h1 class="title tmp-fade-in">
                               TURNING CONCEPTS<br />INTO ACTIONS
                            </h1>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
      
        <div class="hero-bg-video">
            <video autoplay muted loop id="myVideo">
    <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/video-c-iq.mp4" type="video/mp4">
</video>
        </div>
    </div>
    <!-- tmp banner area end -->

    <!-- 001 ->

        <!-- Tpm My Expertise Area start -->
    <section class="my-expertise-area tpm-custom-box-bg" id="solafide-unique-approach">
        <div class="container">
            <div class="section-head mb--60">
                <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                    MY UNIQUE APPROACH
                </div>
                <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2 warna-merah"> What sets this program apart from others? </h2>
                <!-- <p class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3">What sets this program apart from others?</p> -->
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="service-card-v1 tmp-scroll-trigger tmp-fade-in animation-order-1 tmp-link-animation">
                        <div class="service-card-icon">
                            <img src="https://jimmysudirgo.com/wp-content/uploads/2025/04/solafide-icon-approach-01.png" />
                        </div>
                        <h4 class="service-title"><a href="#">Practical Solutions, Real Impact</a></h4>
                        <p class="service-para">Specifically designed <span class="highlight">for practitioners</span>, <br />with a focus on <span class="highlight">impact</span></p>
                          <style>
                            /*.highlight {
                                background-color: #2e3381;
                                color: #fff;
                                display: inline-block;
                                position: relative;
                            }
                            .highlight:before {
                                /*content: "";
                                position: absolute;
                                top: 50%;
                                left: 0;
                                width: 100%;
                                height: 2px; 
                                background-color: #2e3381;
                                transform: translateY(-50%);*/
                            }*/
                        </style>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="service-card-v1 tmp-scroll-trigger tmp-fade-in animation-order-2 tmp-link-animation">
                        <div class="service-card-icon">
                            <img src="https://jimmysudirgo.com/wp-content/uploads/2025/04/solafide-icon-approach-02.png" />
                        </div>
                        <h4 class="service-title"><a href="#">Active Learning and Fun</a></h4>
                        <p class="service-para">Interactive learning process, fun and enjoyable</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="service-card-v1 tmp-scroll-trigger tmp-fade-in animation-order-3 tmp-link-animation">
                        <div class="service-card-icon">
                            <img src="https://jimmysudirgo.com/wp-content/uploads/2025/04/solafide-icon-approach-03.png" />
                        </div>
                        <h4 class="service-title"><a href="#">Adopting C-IQ</a></h4>
                        <p class="service-para">Adopting C-IQ (Conversational Intelligence) as one of the Top 5 Biggest Business Trends</p>
                    </div>
                </div>
            </div>
    <!-- Tpm Service Area End -->

    <section class="latest-portfolio-area custom-column-grid tmp-section-gap" id="solafide-program">
        <div class="container">
            <div class="section-head mb--60">
                <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                   MY SIGNATURE PROGRAM
                </div>
                  <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2 warna-merah"> Transforming ideas into impact </h2>
                <p class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3">Designed to meet your specific needs, our program offers tailored solutions through comprehensive needs analysis and clear objectives</p>
            </div>
            <div class="latest-portfolio-tabs-area">
                <nav>
                    <ul class="nav nav-tabs" id="nav-tab" role="tablist">
                        <li>
                            <button class="nav-link active" id="nav-all-tab" data-bs-toggle="tab" data-bs-target="#nav-all"
                                type="button" role="tab" aria-controls="nav-all" aria-selected="true">All</button>
                        </li>

                        <?php
                        $terms = get_terms(array(
                            'taxonomy' => 'program_type',
                            'hide_empty' => true, // Only show terms with posts
                        ));

                        if ($terms && !is_wp_error($terms)) {
                            foreach ($terms as $term) {
                                $term_slug = esc_attr($term->slug); // Sanitize for use in HTML attributes
                                $term_name = esc_html($term->name); // Sanitize for display
                                $term_id = esc_attr($term->term_id);

                                echo '<li>';
                                echo '<button class="nav-link" id="nav-' . $term_slug . '-tab" data-bs-toggle="tab" data-bs-target="#nav-' . $term_slug . '" type="button" role="tab" aria-controls="nav-' . $term_slug . '" aria-selected="false">' . $term_name . '</button>';
                                echo '</li>';
                            }
                        } else {
                            echo '<p>No Program Types found.</p>'; // Or handle the error more gracefully
                        }
                        ?>
                    </ul>
                </nav>
                <div class="tab-content bg-blur-style-one" id="nav-tabContent">

                    <!-- All Tab -->
                    <div class="tab-pane fade show active" id="nav-all" role="tabpanel" aria-labelledby="nav-all-tab"
                        tabindex="0">
                        <div class="row">
                            <?php
                            $all_posts = get_posts(array(
                                'post_type' => 'program',
                                'posts_per_page' => -1
                            ));
                            if ($all_posts) {
                                foreach ($all_posts as $post) {
                                    setup_postdata($post);
                                    ?><div class="col-lg-6"><?php
                                   
                                   get_template_part('template-parts/content-portfolio-grid', null, ['post' => $post]); //  Ensure content-post is suitable for "program" post type
                                    ?></div><?php
                                }
                                wp_reset_postdata();
                            } else {
                              echo '<p>No Programs found.</p>'; // Or handle the case where there are no posts
                            }
                            ?>
                        </div>
                    </div>

                    <?php
                    if ($terms && !is_wp_error($terms)) {
                        foreach ($terms as $term) {
                            $term_slug = esc_attr($term->slug);
                            $term_name = esc_html($term->name);

                            echo '<div class="tab-pane fade" id="nav-' . $term_slug . '" role="tabpanel" aria-labelledby="nav-' . $term_slug . '-tab" tabindex="0">';
                            echo '<div class="row">';

                            $term_posts = get_posts(array(
                                'post_type' => 'program',
                                'posts_per_page' => -1,
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => 'program_type',
                                        'field'    => 'slug',
                                        'terms'    => $term_slug,
                                    ),
                                ),
                            ));

                            if ($term_posts) {
                                foreach ($term_posts as $post) {
                                    setup_postdata($post);
                                        ?><div class="col-lg-6"><?php
                                        get_template_part('template-parts/content-portfolio-grid', null, ['post' => $post]); // Ensure content-post is suitable for "program" post type
                                        ?></div><?php
                                }
                                wp_reset_postdata();
                            } else {
                                echo '<p>No Programs found in ' . $term_name . '.</p>'; // Or handle the case where there are no posts in this term.
                            }

                            echo '</div>';
                            echo '</div>';
                        }
                    }
                    ?>

                </div>
            </div>
        </div>
    </section>

    <!-- Tpm Get In touch start -->
    <section class="get-in-touch-area tmp-section-gap" id="solafide-contact">
        <div class="container">
            <div class="get-in-touch-wrapper tmponhover">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5">
                        <div class="contact-inner">
                            <div class="section-head section-head-one-side text-align-left tmp-scroll-trigger tmp-fade-in animation-order-1">
                                <span class="title-left">Not Sure What You Need?</span>
                                <p class="description tmp-scroll-trigger tmp-fade-in animation-order-3">We understand that determining your education and training needs can be challenging.</p>
                                <p class="description tmp-scroll-trigger tmp-fade-in animation-order-3">
                                Please consult with our Program Advisor: 
                                </p>
                            </div>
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
                                <span class="title">GET IN TOUCH</span>
                            </div>
                            <?php require get_template_directory() . '/inc/forms/front-end.php'; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Tpm Get In touch End -->

<?php 
get_footer();