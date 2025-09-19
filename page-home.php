<?php
/**
 * Template Name: Home Page
 * Description: Custom template for the homepage.
 *
 * @package _s
 */

get_header();
?>

            <!-- tmp banner area start -->
            <div class="rpp-banner-two-area" id="solafide-intro">
                <div class="container">
                    <div class="banner-two-main-wrapper">
                        <div class="row align-items-center">
                            <div class="col-lg-6 order-lg-2">
                                <div class="banner-right-content">
                                    <div class="main-img">
                                        <?php
                                            $hero_image = get_theme_mod('home_hero_image');
                                            ?>
                                            <img src="<?php echo esc_url( $hero_image ? $hero_image : get_template_directory_uri() . '/assets/images/banner/banner-user-image-two-red-bg.png' ); ?>" alt="Hero Image">
                                        <h2 class="banner-big-text-1 up-down-2">Certified Coach</h2>
                                        <h2 class="banner-big-text-2 up-down">Certified Coach</h2>
                                        <div class="benner-two-bg-red-img">
                                            <?php
                                            $hero_image = get_theme_mod('home_hero_image');
                                            ?>
                                            <img src="<?php echo esc_url( $hero_image ? $hero_image : get_template_directory_uri() . '/assets/images/banner/banner-user-image-two-red-bg.png' ); ?>" alt="Hero Image">
                                        </div>
                                        <div class="logo-under-img-wrap">
                                            <div class="logo-under-img">
                                                <img src="https://jimmysudirgo.com/wp-content/uploads/2025/07/home-inspire-growth-since-2018-alt-v2.png" alt="Red Image">
                                            </div>
                                            <div class="logo-under-img-2">
                                                <img src="https://jimmysudirgo.com/wp-content/uploads/2025/04/cropped-favicon-solafide-300x300.png" width="48" height="48" alt="Red Image">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 order-lg-1">
                                <div class="inner">
                                    <span class="sub-title tmp-scroll-trigger tmp-fade-in animation-order-1">Hello, I am</span>
                                    <h1 class="title tmp-scroll-trigger tmp-fade-in animation-order-2">
                                        Jimmy Sudirgo <br>
                                        <!-- A Passionate <br> -->
                                        <span class="header-caption">
                                            <span class="cd-headline clip is-full-width">
                                                <span class="cd-words-wrapper">
                                                    <b class="is-visible theme-gradient">OKR Master Coach & Facilitator</b>
                                                    <b class="is-hidden theme-gradient">Corporate University Consultant </b>
                                                    <b class="is-hidden theme-gradient">ICF Professional Certified Coach</b>
                                                    <b class="is-hidden theme-gradient">C-IQ Leadership & Sales Coach</b>
                                                </span>
                                        </span>
                                        </span>
                                    </h1>
                                   <p class="disc tmp-scroll-trigger <?php echo wp_is_mobile() ? '' : 'tmp-title-split'; ?> tmp-fade-in animation-order-3">
    I help <span>transform your leadership</span> approach, cultivate <span>high-performance teams</span>, and foster a <span>strategy-focused organizational culture</span>. Partner with us to elevate your business to new heights.
</p>


                                    <div class="button-area-banner-two tmp-scroll-trigger tmp-fade-in animation-order-4">
                                        <a class="tmp-btn hover-icon-reverse radius-round" href="https://jimmysudirgo.com/about/">
                                            <span class="icon-reverse-wrapper">
                                                <span class="btn-text">More About Us</span>
                                            <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                            </span>
                                        </a>
                                    </div>
                                    <!-- <div class="find-me-on tmp-scroll-trigger tmp-fade-in animation-order-5">
                                        <h2 class="find-me-on-title">Find me on</h2>
                                        <div class="social-link banner">
                                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                                            <a href="#"><i class="fa-brands fa-twitter"></i></a>
                                            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                                        </div>
                                    </div> -->
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="banner-shape-two">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/banner/banner-shape-two.png" alt="Red Image">
                </div>
            </div>            
            <!-- tmp banner area end -->
            <!-- tmp text para start -->
            <div class="about-content-area">
                <div class="container tmp-section-gap">
                    <div class="text-para-doc-wrap">
                        <h2 class="text-para-documents tmp-scroll-trigger tmp-fade-in animation-order-1 inv-title-animation-wrap">
                            <span>People</span> first, <span>Processes</span> and <span>Technology</span> Next.
                        </h2>
                        <h2 class="text-para-documents tmp-scroll-trigger tmp-fade-in animation-order-1 inv-title-animation-wrap">
                            The key to execution is people. It takes a team to <span>win.</span>
                        </h2>
                        <div class="right-bg-text-para">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/banner/right-bg-text-para-doc.png" alt="">

                        </div>
                        <div class="left-bg-text-para">
                           <img src="<?php echo get_template_directory_uri(); ?>/assets/images/banner/left-bg-text-para-doc.png" alt="">

                        </div>
                    </div>
                </div>
            </div>
            <!-- tmp text para end -->
                <!-- tmp Latest Portfolio Start -->
    <section class="latest-portfolio-area custom-column-grid tmp-section-gap" id="solafide-program">
        <div class="container">
            <div class="section-head mb--60">
                <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                    <span class="subtitle">MY SIGNATURE PROGRAM</span>
                </div>
                <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2"> Transforming Ideas into<br />
                  Action </h2>
                <p class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3"></p>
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
                                'posts_per_page' => 4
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

            <div class="row">
                <div class="col-md-12">
                    <div class="more-solution-wrapper">
                        <div class="button-area-banner-two tmp-scroll-trigger tmp-fade-in animation-order-4">
                                        <a class="tmp-btn hover-icon-reverse radius-round" href="https://jimmysudirgo.com/solution/">
                                            <span class="icon-reverse-wrapper">
                                                <span class="btn-text">More Solution</span>
                                            <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                            </span>
                                        </a>
                    </div>
                 </div>
            </div>
        </div>
    </section>
    <!-- tmp Latest Portfolio end -->

    <!-- Tpm My Expertise Area start -->
    <section class="my-expertise-area tpm-custom-box-bg" id="solafide-unique-approach">
        <div class="container">
            <div class="section-head mb--60">
                <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                    <span class="subtitle">My Unique Approach</span>
                </div>
                <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2"> What sets this program apart from others?</h2>
                <p class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3">Believe in Adding Fun to Learning<br />
                    creating the best educational experience possible.</p>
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

        </div>
    </section>
    <!-- Tpm My Expertise Area End -->

    <!-- tmp About Me Start -->
    <section class="about-us-area tmp-section-gap" id="solafide-about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-us-left-content-wrap bg-vactor-one">
                        <div class="years-of-experience-card tmp-scroll-trigger tmp-fade-in animation-order-1">
                            <h2 class="counter card-title"><span class="odometer" data-count="20">20</span>+
                            </h2>
                            <p class="card-para">years of experience</p>
                        </div>
                        <div class="design-card tmp-scroll-trigger tmp-fade-in animation-order-2">
                            <div class="design-card-img">
                                <div class="icon"> <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/icon-number-1.png" alt="" width="64" height="64"></div>
                            </div>
                            <div class="card-info">
                                <h3 class="card-title">#1 Authority in C-IQ OKR Training</h3>
                                <p class="card-para">241 Projects</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-us-right-content-wrap">
                        <div class="section-head text-align-left mb--50">
                            <div class="section-sub-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                                <span class="subtitle">About Me</span>
                            </div>
                            <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2">Boost Business Transformation<br /> with Us</h2>
                                <p class="description tmp-scroll-trigger tmp-fade-in animation-order-3">Jimmy has made significant contributions to the field of <strong>corporate learning</strong>, particularly through his work in <strong>developing corporate universities aligned with company strategy</strong>. These efforts have earned numerous accolades, including the &ldquo;<strong>Indonesia Best Practices of Corporate University</strong>&rdquo; award in 2018, among others.</p>
                                <p class="description tmp-scroll-trigger tmp-fade-in animation-order-3">Jimmy is an <strong>ICF Professional Certified Coach</strong>, recognized as <strong>Indonesia's #1 Authority in C-IQ OKR Training</strong>. He is the first to integrate OKR (Objectives &amp; Key Results) with the Conversational Intelligence (C-IQ) approach, adopting the latest discoveries in neuroscience. This method effectively accelerates the development of an <strong>OKR culture to achieve outstanding results</strong>.</p>
                                <p class="description tmp-scroll-trigger tmp-fade-in animation-order-3">He <strong>holds the copyright for the C-IQ-based OKR</strong> training and certification program, which is registered as Intellectual Property (HKI) in Indonesia.</p>
                        </div>
                        <div class="about-us-section-card row g-5">

                            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="about-us-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-4">
                                    <div class="card-head">
                                        <div class="logo-img">
                                             <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/icon-okr.png" alt="" width="32" height="32">
                                        </div>
                                        <h3 class="card-title">C-IQ-Based OKR Expert</h3>
                                    </div>
                                    <p class="card-para">Pioneering OKR with neuroscience and conversational intelligence approach.
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="about-us-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-5">
                                    <div class="card-head">
                                        <div class="logo-img">
                                             <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/icon-strategist.png" alt="" width="32" height="32">
                                        </div>
                                        <h3 class="card-title">Corporate University Strategist</h3>
                                    </div>
                                    <p class="card-para">Award-winning expert aligning learning with business strategy.
                                    </p>
                                </div>
                            </div>

                        </div>
                        <div class="about-btn mt--40 tmp-scroll-trigger tmp-fade-in animation-order-6">
                            <a class="tmp-btn hover-icon-reverse radius-round" href="https://jimmysudirgo.com/about/">
                                <span class="icon-reverse-wrapper">
                        <span class="btn-text">Read More About Me</span>
                                <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- tmp About Me end -->

    <!-- tmp skill area start -->
    <div class="tmp-skill-area tmp-section-gapTop" id="solafide-expertise">
        <div class="container">
            <div class="section-head text-align-left mb--50">
                <div class="section-sub-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                    <span class="subtitle">My Expertise</span>
                </div>
            </div>
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="progress-wrapper">
                        <div class="content">
                            <h2 class="custom-title mb--30 tmp-scroll-trigger tmp-fade-in animation-order-1">
                                Strategy Management Areas <span><img src="<?php echo get_template_directory_uri(); ?>/assets/images/custom-line/custom-line.png" alt="Custom Line"></span>
                            </h2>
                            <!-- Start Single Progress Charts -->
                            <div class="progress-charts">
                                <h6 class="heading heading-h6">
                                    OKR Management Implementation</h6>
                                <div class="progress">
                                    <div class="progress-bar wow fadeInLeft" data-wow-duration="0.5s" data-wow-delay=".3s" role="progressbar" style="width: 95%; visibility: visible; animation-duration: 0.5s; animation-delay: 0.3s; animation-name: fadeInLeft;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="95">
                                        <span class="percent-label">95%</span>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Progress Charts -->

                            <!-- Start Single Progress Charts -->
                            <div class="progress-charts">
                                <h6 class="heading heading-h6">
                                    Balanced Scorecard Implementation</h6>
                                <div class="progress">
                                    <div class="progress-bar wow fadeInLeft" data-wow-duration="0.6s" data-wow-delay=".4s" role="progressbar" style="width: 90%; visibility: visible; animation-duration: 0.6s; animation-delay: 0.4s; animation-name: fadeInLeft;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="90">
                                        <span class="percent-label">90%</span>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Progress Charts -->

                            <!-- Start Single Progress Charts -->
                            <div class="progress-charts">
                                <h6 class="heading heading-h6">
                                    Corporate University Development</h6>
                                <div class="progress">
                                    <div class="progress-bar wow fadeInLeft" data-wow-duration="0.7s" data-wow-delay=".5s" role="progressbar" style="width: 95%; visibility: visible; animation-duration: 0.7s; animation-delay: 0.5s; animation-name: fadeInLeft;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="95">
                                        <span class="percent-label">95%</span>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Progress Charts -->

                            <!-- Start Single Progress Charts -->
                            <div class="progress-charts">
                                <h6 class="heading heading-h6">
                                    Executive & Business Coaching</h6>
                                <div class="progress">
                                    <div class="progress-bar wow fadeInLeft" data-wow-duration="0.8s" data-wow-delay=".6s" role="progressbar" style="width: 85%; visibility: visible; animation-duration: 0.8s; animation-delay: 0.6s; animation-name: fadeInLeft;" aria-valuenow="85" aria-valuemin="0" aria-valuemax="85">
                                        <span class="percent-label">85%</span>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Progress Charts -->

                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="progress-wrapper">
                        <div class="content">
                            <h2 class="custom-title mb--30 tmp-scroll-trigger tmp-fade-in animation-order-1">
                                Corporate Learning Areas  <span><img src="<?php echo get_template_directory_uri(); ?>/assets/images/custom-line/custom-line.png" alt="Custom Line"></span></span>
                            </h2>
                            <!-- Start Single Progress Charts -->
                            <div class="progress-charts">
                                <h6 class="heading heading-h6">
                                    Leadership Development Program</h6>
                                <div class="progress">
                                    <div class="progress-bar wow fadeInLeft" data-wow-duration="0.5s" data-wow-delay=".3s" role="progressbar" style="width: 95%; visibility: visible; animation-duration: 0.5s; animation-delay: 0.3s; animation-name: fadeInLeft;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                                        <span class="percent-label">95%</span>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Progress Charts -->

                            <!-- Start Single Progress Charts -->
                            <div class="progress-charts">
                                <h6 class="heading heading-h6">
                                    Sales Coaching Program  </h6>
                                <div class="progress">
                                    <div class="progress-bar wow fadeInLeft" data-wow-duration="0.5s" data-wow-delay=".3s" role="progressbar" style="width: 80%; visibility: visible; animation-duration: 0.5s; animation-delay: 0.3s; animation-name: fadeInLeft;" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100">
                                        <span class="percent-label">80%</span>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Progress Charts -->

                            <!-- Start Single Progress Charts -->
                            <div class="progress-charts">
                                <h6 class="heading heading-h6">
                                    Instructional Design & Development  </h6>
                                <div class="progress">
                                    <div class="progress-bar wow fadeInLeft" data-wow-duration="0.5s" data-wow-delay=".3s" role="progressbar" style="width: 90%; visibility: visible; animation-duration: 0.5s; animation-delay: 0.3s; animation-name: fadeInLeft;" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100">
                                        <span class="percent-label">90%</span>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Progress Charts -->


                            <!-- Start Single Progress Charts -->
                            <div class="progress-charts">
                                <h6 class="heading heading-h6">
                                   C-IQ Coaching </h6>
                                <div class="progress">
                                    <div class="progress-bar wow fadeInLeft" data-wow-duration="0.5s" data-wow-delay=".3s" role="progressbar" style="width: 85%; visibility: visible; animation-duration: 0.5s; animation-delay: 0.3s; animation-name: fadeInLeft;" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">
                                        <span class="percent-label">85%</span>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Progress Charts -->


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- tmp skill area end -->

    <!-- tmp Clients Testimonial Start -->
    <section class="clients-testimonial-area tmp-section-gapTop" id="solafide-testimonial">
        <div class="section-head mb--50">
            <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                <span class="subtitle">Clients Testimonial</span>
            </div>
            <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2">Our Delighted Learners</h2>
            <!-- <p class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3">Business consulting
                consultants provide expert advice and guida businesses
                to <br> help them improve their performance, efficiency, and organizational</p> -->
        </div>
        <div class="client-testimonial-swiper position-relative">
            <div class="swiper testimonial-swiper-v2">
                <div class="swiper-wrapper">
                    <?php
                    $args = array(
                        'post_type' => 'testimonial',
                        'posts_per_page' => -1,
                    );

                    $testimonial_query = new WP_Query($args);

                    if ($testimonial_query->have_posts()) :
                        while ($testimonial_query->have_posts()) : $testimonial_query->the_post();
                            $client_name = get_field('client_name');
                            $client_position = get_field('client_position');
                            $client_image = get_field('client_image'); // ACF field: Image
                            $rating = get_field('rating'); // ACF field: Number (1–5)
                            $testimonial_text = get_field('testimonial_text');
                            ?>
                            <div class="swiper-slide">
                                <div class="client-testimonial-card-wrap">
                                    <div class="client-card-head">
                                        <div class="client-info">
                                            <div class="client-img">
                                                <img src="<?php echo esc_url($client_image['url']); ?>" alt="<?php echo esc_attr($client_name); ?>">
                                            </div>
                                            <div class="client-details">
                                                <h3 class="client-title"><?php echo esc_html($client_name); ?></h3>
                                                <p class="client-para"><?php echo esc_html($client_position); ?></p>
                                            </div>
                                        </div>
                                        <div class="tmp-star">
                                            <ul>
                                                <?php for ($i = 0; $i < 5; $i++) : ?>
                                                    <li>
                                                        <i class="fa-solid fa-star<?php echo ($i < $rating) ? '' : '-o'; ?>"></i>
                                                    </li>
                                                <?php endfor; ?>
                                            </ul>
                                        </div>
                                    </div>
                                    <p class="client-para"><?php echo esc_html($testimonial_text); ?></p>
                                    <div class="quat-logo">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/quat-logo.svg" alt="quat-logo">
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
            <div class="tmp-swiper-pagination tmp-swiper-pagination-01"></div>
        </div>
    </section>
    <!-- tmp Clients Testimonial End -->
            <!-- Tpm Our Supported Company Area Start -->
        <div class="our-supported-company-area tmp-section-gapTop" id="clients">
            <div class="container">
                <div class="row justify-content-center">
                    <?php
$gallery = get_theme_mod('custom_gallery');
if ($gallery) {
    $gallery_ids = explode(',', $gallery);
    ?>
    <!-- Swiper Container -->
    <div class="swiper-container custom-gallery-slider">
        <div class="swiper-wrapper">
            <?php foreach ($gallery_ids as $id): 
                $img_url = wp_get_attachment_url($id);
                ?>
                <div class="swiper-slide">
                    <img src="<?php echo esc_url($img_url); ?>" alt="Gallery Image" style="width:100%; height:auto;">
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Add Pagination -->
        <div class="swiper-pagination"></div>

        <!-- Add Navigation -->
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
    <?php
}
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  new Swiper('.custom-gallery-slider', {
    loop: true,
    slidesPerView: 4,
    spaceBetween: 20,
    speed: 5000, // makin tinggi makin pelan
    autoplay: {
      delay: 0,
      disableOnInteraction: false,
    },
    freeMode: true,
    freeModeMomentum: false,
    grabCursor: false,
    allowTouchMove: false, // opsional: biar nggak bisa digeser manual
  });
});

</script>
<style type="text/css">
    .swiper-container {
  width: 100%;
  max-width: 1200px;
  margin: auto;
  padding: 20px 0;
}
.swiper-slide img {
  border-radius: 10px;
  width: 100%;
  height: auto;
  object-fit: cover;
}

</style>
                </div>
            </div>
        </div>
        <!-- Tpm Our Supported Company Area End -->
                <!-- tmp text para start -->
            <div class="about-content-area">
                <div class="container tmp-section-gap">
                    <div class="text-para-doc-wrap">
                        <h2 class="text-para-documents tmp-scroll-trigger tmp-fade-in animation-order-1 inv-title-animation-wrap">
                            Thank you for taking the time to learn about my journey and approach. 
                        </h2>
                        <h2 class="text-para-documents tmp-scroll-trigger tmp-fade-in animation-order-1 inv-title-animation-wrap">
                            I look forward to the opportunity to help you and your team achieve extraordinary results.
                        </h2>
                        <h2 class="text-para-documents tmp-scroll-trigger tmp-fade-in animation-order-1 inv-title-animation-wrap">
                            Let's transform your leadership and organizational culture together.
                        </h2>
                        <div class="right-bg-text-para">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/banner/right-bg-text-para-doc.png" alt="">

                        </div>
                        <div class="left-bg-text-para">
                           <img src="<?php echo get_template_directory_uri(); ?>/assets/images/banner/left-bg-text-para-doc.png" alt="">

                        </div>
                    </div>
                </div>
            </div>
            <!-- tmp text para end -->
    <!-- Tpm Get In touch start -->
    <section class="get-in-touch-area tmp-section-gap" id="solafide-contact">
        <div class="container">
            <div class="get-in-touch-wrapper tmponhover">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5">
                        <div class="contact-inner">
                            <div class="section-head section-head-one-side text-align-left tmp-scroll-trigger tmp-fade-in animation-order-1">
                                <span class="title-left">Get Ready to Elevate  Your Business to New Heights</span>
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
     
<?php
get_footer();
