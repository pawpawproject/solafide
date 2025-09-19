<?php
/**
 * The template for displaying program single post
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package _slfd
 */

get_header('program');
?>

    <?php while ( have_posts() ) : the_post(); ?>

        <!-- tmp banner area start -->
        <?php
            $featured_img_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
        ?>

        <?php
        // Ambil URL hero image
            $hero_image = get_field('hero_image');
        ?>
        
        <div class="tmp-banner-one-area banner-twelve-area with-bg-image style-3" id="home" data-black-overlay="2">
            <div class="container">
                <div class="banner-one-main-wrapper">
                    <div class="row align-items-center">
                        <div class="col-lg-12">
                            <div class="inner text-center">
                                
                                <?php
                                $hero_title = get_field('hero_title');

                                if ($hero_title) {
                                    echo '<h1 class="title tmp-scroll-trigger tmp-fade-in animation-order-2 mb--30 sci-title">' . esc_html($hero_title) . '</h1>';
                                } else {
                                    echo '<div class="alert alert-warning" role="alert">
                                    This is a warning alert—check it out!
                                </div>';
                                }
                                ?>
                                
                                <?php
                                $hero_subtitle = get_field('hero_subtitle');

                                if ($hero_title) {
                                    echo '<p class="disc sci-subtitle">' . esc_html($hero_subtitle) . '</p>';
                                } else {
                                    echo '<div class="alert alert-warning" role="alert">
                                    This is a warning alert—check it out!
                                </div>';
                                }
                                ?>
                           
                                <div class="button-wrapper sci-button">
                                     <a class="tmp-btn hover-icon-reverse radius-round" href="#single-program-01">
                                        <span class="icon-reverse-wrapper">
                                        <span class="btn-text">LEARN MORE</span>
                                        <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-down"></i></span>
                                        <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-down"></i></span>
                                        </span>
                                    </a>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="particles-js"><canvas class="particles-js-canvas-el" width="1615" height="540"></canvas></div>
        </div>

        <style type="text/css">
            body.tmp-white-version .banner-twelve-area.with-bg-image,
            .banner-twelve-area.with-bg-image {
                background-image: url(<?php echo esc_url($featured_img_url); ?>) !important;
            }
        </style>

        <!-- 01 -->

        <!-- Tpm Latest Service Area Start -->
        <section class="latest-service-area tmp-section-gap" id="single-program-01">
            <div class="container">
                <div class="section-head mb--50">
                    <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                        <span class="subtitle"><?php _e('PROGRAM OVERVIEW','slfd'); ?></span>
                    </div>
                    <?php
                                $program_overview_title = get_field('program_overview_title');

                                if ($program_overview_title) {
                                    echo '<h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2">' . esc_html($program_overview_title) . '</h2>';
                                } else {
                                    echo '<div class="alert alert-warning" role="alert">
                                    This is a warning alert—check it out!
                                </div>';
                                }
                                ?>
                    
                    <p class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3"><?php the_field('program_overview_subtitle'); ?></p>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <?php if (get_field('program_overview')) : ?>
                            <div class="sp-program-overview">
                            <?php echo wp_kses_post(get_field('program_overview')); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-6">
                            <div class="profile-image-1-personal-left-fixed">
                                <?php
                                $program_image = get_field('program_overview_image'); // url karena return_format 'url'
                                ?>

                                <?php if ($program_image) : ?>
                                    <div class="program-image">
                                        <img src="<?php echo esc_url($program_image); ?>" alt="<?php echo esc_attr($program_title); ?>" />
                                    </div>
                                <?php endif; ?>
                    </div>

                           
                </div>
            </div>
        </section>
        <!-- Tpm Latest Service Area End -->

        <!-- 02 -->

        <!-- Tpm Service Area Start -->
        <section class="service-area tmp-section-gap my-expertise-area bg-light-fdfdfd" id="single-program-02">
            <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section-head mb--50">
                                <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                                    <span class="subtitle"><?php _e('LEARNING GOALS','slfd'); ?></span>
                                </div>
                                <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2">Tujuan Pembelajaran</h2>
                                <p class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3"><?php the_field('program_goal_subtitle'); ?>
                                
                            </p>
                            </div>
                        </div>
                    </div>

                <div class="experiences-wrapper">
                    <div class="row">
                        <div class="col-md-2">
                            <!-- Bisa kosong atau isi sesuai kebutuhan -->
                        </div>
                        <div class="col-lg-8">
                              <div class="services-widget v4">
                <div class="service-item current tmp-scroll-trigger tmp-fade-in animation-order-1">
                    <div class="my-expertise-card-wrap">
                        <div class="expertise-card-left">
                           <img src="<?php echo get_template_directory_uri(); ?>/assets/images/image-tujuan-pembelajaran-no-text.png" alt="Gambar">
                           
                        </div>
                       
                        <?php
                                $goal_description = wp_strip_all_tags(get_field('program_goal_description'));
                                $goal_image = get_field('program_goal_image');
                            ?>
                        <p class="para"> <?php if ($goal_description) : ?>
                                        <?php echo $goal_description; ?>
                                  <?php else : ?>
                                    <div class="alert alert-warning" role="alert">
                                      Program Goal Description belum diisi—harap lengkapi bagian ini!
                                    </div>
                                  <?php endif; ?></p>
                    </div>
                    <button class="service-link modal-popup"></button>
                </div>
                            <?php
                                $goal_description = get_field('program_goal_description');
                                $goal_image = get_field('program_goal_image');
                            ?>
                            <div class="experiences-wrap-left-content">
                                   <?php if ($goal_description) : ?>
                                        <?php //echo $goal_description; ?>
                                  <?php else : ?>
                                    <div class="alert alert-warning" role="alert">
                                      Program Goal Description belum diisi—harap lengkapi bagian ini!
                                    </div>
                                  <?php endif; ?>
                                  <div class="check-box">
                           
                        </div>
                            </div>
                        </div>
                        <div class="col-md-2">
      <!-- Bisa kosong atau isi sesuai kebutuhan -->
    </div>
                        <!-- <div class="col-lg-6">
                            <div class="experiences-wrap-right-content">
                                
                                <?php // if ($goal_image) : ?>
    
                                <div class="latest-portfolio-card-style-two tmponhover tmp-scroll-trigger tmp-fade-in animation-order-1"> <div class="portfoli-card-img"> <div class="img-box v2"> <a href="project-details-white.html"> 
                                <img class="tmp-scroll-trigger tmp-zoom-in animation-order-1" src="<?php echo esc_url($goal_image['url']); ?>" alt="<?php echo esc_attr($goal_image['alt']); ?>" class="img-fluid"> </a> </div> </div> <div class="portfolio-card-content-wrap"> <div class="content-left"> <h3 class="portfolio-card-title"><a href="project-details-white.html">SAAS website design</a> </h3> <div class="tag-items"> <ul> <li> <a href="#" class="tag-item">Figma</a> </li> <li> <a href="#" class="tag-item">Framer</a> </li> </ul> </div> </div> <div class="tmp-button-here"> <a class="tmp-btn hover-icon-reverse radius-round btn-border btn-md" href="project-details-white.html"> <span class="icon-reverse-wrapper"> <span class="btn-text">View Design</span> <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span> <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span> </span> </a> </div> </div> </div>
                              <?php // else : ?>
                                <div class="alert alert-warning" role="alert">
                                  Program Goal Image belum diunggah—harap lengkapi bagian ini!
                                </div>
                              <?php // endif; ?>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </section>
        <!-- Tpm Service Area End -->

        <!-- 03 -->

        <!-- Tpm Service Area Start -->
        <section class="service-area tmp-section-gap" id="single-program-03">
            <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section-head mb--50">
                                <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                                    <span class="subtitle"><?php _e('BENEFITS','slfd'); ?></span>
                                </div>
                                <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2">TOP 3 MANFAAT UTAMA</h2>
                                <p class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3"></p>
                            </div>
                        </div>
                    </div>
                
                <?php if( have_rows('benefits') ): ?>
                <div class="row justify-content-center">
                        <?php 
                        $animation_order = 1; // buat urutan animasi, bisa dinaikkan tiap item
                        while( have_rows('benefits') ): the_row(); 
                            $title = get_sub_field('benefit_title');
                            $image = get_sub_field('benefit_image');
                        ?>
                            
                                    <div class="col-lg-4 col-md-4 col-sm-6">
                                        <div class="service-card-v1 tmp-scroll-trigger tmp-fade-in animation-order-<?php echo $animation_order; ?> tmp-link-animation">
                                            <div class="service-card-icon">
                                                <?php if ($image): ?>
                                                    <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?>" />
                                                <?php else: ?>
                                                    <img src="https://jimmysudirgo.com/staging/wp-content/uploads/2025/04/SOLAFIDE-tanpa-name.png" alt="Placeholder" />
                                                <?php endif; ?>
                                            </div><!-- .service-card-icon-->
                                            <h4 class="service-title"><a href="#"><?php echo esc_html($title); ?></a></h4>
                                        </div><!-- .service-card-v1.tmp-scroll-trigger.tmp-fade-in.animation-order-2.tmp-link-animation -->
                                    </div><!-- .col-lg-3.col-md-4.col-sm-6 -->

                        <?php 
                        $animation_order++;
                        endwhile; 
                        ?>
                    </div><!-- .row.justify-content-center -->
                <?php else: ?>
                    <p><em>Belum ada benefits yang ditambahkan.</em></p>
                <?php endif; ?>
                </div>
        </section>
        <!-- Tpm Service Area End -->

        <!-- 04 -->

        <!-- tmp service area start -->
        <div class="tmp-service-area tmp-section-gap bg-light-fdfdfd" id="single-program-04">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-head mb--50">
                            <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                                <span class="subtitle"><?php _e('WHAT DIFFERENTIATES US','slfd'); ?></span>
                            </div>
                            <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2">TOP 3 KEUNIKAN PELATIHAN</h2>
                            <p class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3"></p>
                        </div>
                    </div>
                </div>
                <div class="about-us-section-card row g-5">
                   <?php if( have_rows('uniqueness') ): ?>
                    <div class="row">
                        <?php while( have_rows('uniqueness') ): the_row(); 
                            $title = get_sub_field('uniqueness_title');
                            $image = get_sub_field('uniqueness_image');
                        ?>
                                    <div class="col-lg-4 col-md-4 col-sm-6">
                                        <div class="service-card-v1 tmp-scroll-trigger tmp-fade-in animation-order-<?php echo $animation_order; ?> tmp-link-animation">
                                            <div class="service-card-icon">
                                                <?php if ($image): ?>
                                                    <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?>" />
                                                <?php else: ?>
                                                    <img src="https://jimmysudirgo.com/staging/wp-content/uploads/2025/04/SOLAFIDE-tanpa-name.png" alt="Placeholder" />
                                                <?php endif; ?>
                                            </div><!-- .service-card-icon-->
                                            <h4 class="service-title"><a href="#"><?php echo esc_html($title); ?></a></h4>
                                        </div><!-- .service-card-v1.tmp-scroll-trigger.tmp-fade-in.animation-order-2.tmp-link-animation -->
                                    </div><!-- .col-lg-3.col-md-4.col-sm-6 -->
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                        <p><em>Belum ada uniqueness yang ditambahkan.</em></p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <!-- tmp service area ends -->

        <!-- 05. Outlines -->

        <!-- Tpm Latest Portfolio Area Start -->
        <div class="latest-portfolio-area custom-column-grid tmp-section-gap" id="single-program-05">
            <div class="container">
                <div class="section-head mb--60">
                    <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                        <span class="subtitle"><?php _e('COURSE OUTLINE','slfd'); ?></span>
                    </div>
                    <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2">
                        OUTLINE MATERI
                    </h2>
                </div>

                    <div class="sp-outline-desc sp-outline-content-top">

                    <?php if (get_field('outline_description')) : ?>
                        <?php echo wp_kses_post(get_field('outline_description')); ?>
                    <?php endif; ?>

                    </div>

                    <?php if( have_rows('outline') ): ?>
                      <div class="accordion" id="cscAccordion">
                        <?php $i = 1; while( have_rows('outline') ): the_row();
                          $title = get_sub_field('outline_title');
                          $description = get_sub_field('outline_description');
                        ?>
                        <div class="accordion-item">
                          <h2 class="accordion-header" id="modul<?php echo $i; ?>">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $i; ?>">
                              Modul #<?php echo $i; ?> – <?php echo esc_html($title); ?>
                            </button>
                          </h2>
                          <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse" data-bs-parent="#cscAccordion">
                            <div class="accordion-body">
                              <?php echo $description; ?>
                            </div>
                          </div>
                        </div>
                        <?php $i++; endwhile; ?>
                      </div>
                    <?php endif; ?>

                    <div class="sp-outline-note sp-outline-content-bottom">

                    <?php if (get_field('outline_note')) : ?>
                      <div class="alert alert-info" role="alert">
                        <?php echo wp_kses_post(get_field('outline_note')); ?>
                      </div>
                    <?php endif; ?>

                    </div>

                </section>

            </div>
        </div>
        <!-- Tpm Latest Portfolio Area End -->

        <!-- 06. Methods -->

        <!-- Tpm Education Experience Area Start -->
        <section class="education-experience tmp-section-gap bg-light-fdfdfd" id="single-program-06">
            <div class="container">
                <div class="section-head mb--50">
                    <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                        <span class="subtitle"><?php _e('TRAINING METHODS','slfd'); ?></span>
                    </div>
                    <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2">
                        Metode<br> Pelatihan
                    </h2>
                    
                    <?php
                    $methods_description = get_field('methods_description');
                    if ($methods_description) {
                        echo '<div class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3">' . $methods_description . '</div>';
                    } else {
                        echo '<div class="alert alert-warning" role="alert">This is a warning alert—check it out!</div>';
                    }
                    ?>
                </div>

                <div class="about-us-section-card row g-5">
                <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                    <div class="about-us-card tmp-scroll-trigger tmponhover tmp-fade-in animation-order-4" style="--x: 376px; --y: 188px;">
                        <div class="card-head">
                            <div class="logo-img">
                                <i class="fa-regular fa-timer"></i>
                            </div>
                            <h3 class="card-title"><?php _e('Learning Hours','slfd'); ?></h3>
                        </div>
                         <p class="card-para">
                                    <?php
                                        $learning_hours = get_field('learning_hours');
                                        if ($learning_hours) {
                                            echo '<p class="ex-para">' . esc_html($learning_hours) . '</p>';
                                        } else {
                                            echo '<div class="alert alert-warning" role="alert">This is a warning alert—check it out!</div>';
                                        }
                                    ?>
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                    <div class="about-us-card tmp-scroll-trigger tmponhover tmp-fade-in animation-order-5" style="--x: 193px; --y: 152px;">
                        <div class="card-head">
                            <div class="logo-img">
                                <i class="fa-solid fa-flag"></i>
                            </div>
                            <h3 class="card-title"><h3 class="card-title"><?php _e('Course Language','slfd'); ?></h3></h3>
                        </div>
                        <p class="card-para"><?php
                                        $course_language = get_field('course_language');
                                        if ($course_language) {
                                            echo '<p class="ex-para">' . esc_html($course_language) . '</p>';
                                        } else {
                                            echo '<div class="alert alert-warning" role="alert">This is a warning alert—check it out!</div>';
                                        }
                                        ?>

                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                    <div class="about-us-card tmp-scroll-trigger tmponhover tmp-fade-in animation-order-4" style="--x: 359px; --y: 26px;">
                        <div class="card-head">
                            <div class="logo-img">
                                <i class="fa-solid fa-certificate"></i>
                            </div>
                            <h3 class="card-title">Certification Earned</h3>
                        </div>
                        <p class="card-para"><?php
                                    $certification_earned = get_field('certification_earned');
                                    if ($certification_earned) {
                                        echo '<p class="ex-para">' . $certification_earned . '</p>';
                                    } else {
                                        echo '<div class="alert alert-warning" role="alert">This is a warning alert—check it out!</div>';
                                    }
                                    ?>

                        </p>
                    </div>
                </div>
               
            </div>
            </div>
        </section>
        <!-- Tpm Education Experience Area End -->


        <!-- 07. Faciities -->


        <section class="service-area tmp-section-gap" id="single-program-07">
            <div class="section-head mb--60">
                <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                    <span class="subtitle"><?php _e('TRAINING FACILITIES','slfd'); ?></span>
                </div>
                <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2">FASILITAS PELATIHAN</h2>
                <p class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3"></p>
                </div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 offset-md-3">
                        <div class="price-plan-card tmponhover blur-style-two">
                        <span class="price-sub-title"></span>
                        <h3 class="main-price"></h3>
                        <p class="per-month">Untuk mendukung pembelajaran yang efektif dan mendalam, kami menyediakan berbagai fasilitas pelatihan yang dirancang agar peserta dapat langsung menerapkan pengetahuan yang didapat. Berikut fasilitas yang akan Anda peroleh:</p>
                            <div class="check-box">
                            <ul>
                            <?php if( have_rows('facilities') ): ?>
                                <?php while( have_rows('facilities') ): the_row(); 
                                    $title = get_sub_field('facility_title');
                                    $image = get_sub_field('facility_image');
                                    $image_url = $image ? $image['url'] : '';
                                    $image_alt = $image ? $image['alt'] : $title;
                                ?>
                                <li>
                                    <div class="check-box-item">
                                        <div class="box-icon">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </div>
                                        <p class="box-para"><?php echo esc_html($title); ?></p>
                                    </div>
                                </li>
                                <?php endwhile; ?>
                            <?php endif; ?>
                            </ul>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </section>

        <!-- 08 -->

        <!-- Tpm Service Area Start -->
        <section class="service-area tmp-section-gap bg-light-fdfdfd" id="single-program-08">
            <div class="section-head mb--60">
                <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                    <span class="subtitle"><?php _e('TRAINING PARTICIPANTS','slfd'); ?></span>
                </div>
                <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2">Peserta Pelatihan</h2>
                <p class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3"></p>
                </div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 offset-md-3">
                        <div class="price-plan-card tmponhover blur-style-two">
                        <span class="price-sub-title"></span>
                        <h3 class="main-price"></h3>
                        <p class="per-month">Siapa saja yang perlu ikut program ini?</p>
                            <div class="check-box">
                            <ul>
                            <?php if( have_rows('participants') ): ?>
                                <?php while( have_rows('participants') ): the_row(); 
                                    $title = get_sub_field('participant_title');
                                    $image = get_sub_field('participant_image');
                                    $image_url = is_array($image) ? $image['url'] : ''; // jika return_format = array
                                ?>
                                <li>
                                    <div class="check-box-item">
                                        <div class="box-icon">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </div>
                                        <p class="box-para"><?php echo $title; ?></p>
                                    </div>
                                </li>
                                <?php endwhile; ?>
                            <?php endif; ?>
                            </ul>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Tpm Service Area End -->

        <!-- 09. Facilitator -->
        <section class="latest-service-area tmp-section-gapTop" id="single-program-09">
            <div class="container">
                <div class="section-head mb--60">
                    <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                        <span class="subtitle">Fasilitator</span>
                    </div>
                    <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2">Jimmy Sudirgo</h2>
                    <p class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3"></p>
                </div>
                <div class="row">
                    <div class="col-lg-6 mx-auto">
                        <?php if( have_rows('facilitators') ): ?>
                        <?php 
                        $i = 1; 
                        while( have_rows('facilitators') ): the_row(); 
                            $title = get_sub_field('facilitator_title'); 
                        ?>
                            <div class="service-card-v2 tmponhover tmp-scroll-trigger tmp-fade-in animation-order-<?php echo esc_attr($i); ?>">
                                <h2 class="service-card-num">
                                    <span><?php echo sprintf("%02d.", $i); ?></span>
                                    <?php echo esc_html($title); ?>
                                </h2>
                            </div>
                        <?php 
                            $i++; 
                        endwhile; 
                        ?>
                        <?php endif; ?>
                    </div>
                    <!-- <div class="col-lg-6">
                        <div class="service-card-user-image">
                            <img src="<?php //echo get_template_directory_uri(); ?>/assets/images/banner/single-program-facilitator-image.jpg" alt="Red Image">
                        </div>
                    </div> -->
                </div>
            </div>
        </section>

        <!-- 10 -->

        <!-- Tpm Get In touch start -->
        <section class="get-in-touch-area tmp-section-gap" id="single-program-10">
            <div class="container">
                <div class="contact-get-in-touch-wrap">
                    <div class="get-in-touch-wrapper tmponhover">
                        <div class="row g-5 align-items-center">
                            <div class="col-lg-5">
                                <div class="section-head text-align-left">
                                    <div class="section-sub-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                                        <span class="subtitle">Masih Ragu Untuk Memulai?</span>
                                    </div>
                                    <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2">Not Sure What You Need?</h2>
                                    <p class="description tmp-scroll-trigger tmp-fade-in animation-order-3">We understand that determining your education and training needs can be challenging.</p>
                                    <p class="description tmp-scroll-trigger tmp-fade-in animation-order-3">Please consult with our Program Advisor: </p>
                                    <ul class="ft-link v2">
                                        <li class="tmp-scroll-trigger tmp-fade-in animation-order-1 tmp-link-animation">
                                            <span class="ft-icon"><i class="fa-solid fa-user"></i></span>
                                            <div class="ft-link-wrap">
                                                <h4 class="link-title">Program Advisor:</h4>
                                                <a href="#">Mrs. Ivon</a>
                                            </div>
                                        </li>
                                        <li class="tmp-scroll-trigger tmp-fade-in animation-order-1 tmp-link-animation">
                                            <span class="ft-icon"><i class="fab fa-whatsapp"></i></span>
                                            <div class="ft-link-wrap">
                                                <h4 class="link-title">Chat:</h4>
                                                <a href="#">+628135 7722 731</a>
                                            </div>
                                        </li>
                                        <li class="tmp-scroll-trigger tmp-fade-in animation-order-2">
                                            <span class="ft-icon"><i class="fa-solid fa-location-dot"></i></span>
                                            <div class="ft-link-wrap">
                                                <h4 class="link-title">Email:</h4>
                                                <div>coach@jimmysudirgo.com</div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="contact-inner">
                                    <div class="contact-form">
                                        <div id="form-messages" class="error"></div>
                                        <?php if (isset($_GET['form_status']) && $_GET['form_status'] === 'success') : ?>
                                            <div class="alert alert-success" style="color: green; margin-bottom: 20px;">
                                                Pesan Anda berhasil dikirim. Terima kasih!
                                            </div>
                                        <?php endif; ?>
                                            <form class="tmp-dynamic-form" id="contact-form" method="POST" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                                <input type="hidden" name="action" value="submit_custom_form">
                                                <div class="contact-form-wrapper row">
                                                    <!-- Name -->
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <input class="input-field" name="js-name" placeholder="Your Name" type="text" required>
                                                        </div>
                                                    </div>
                                                    <!-- Phone -->
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <input class="input-field" name="js-whatsapp" placeholder="Phone Number" type="number" required>
                                                        </div>
                                                    </div>
                                                    <!-- Email -->
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <input class="input-field" name="js-email" placeholder="Your Email" type="email" required>
                                                        </div>
                                                    </div>
                                                    <!-- Subject -->
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <input class="input-field" name="js-subject" placeholder="Subject" type="text">
                                                        </div>
                                                    </div>
                                                    <!-- Message -->
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <textarea class="input-field" placeholder="Your Message" name="js-message" required></textarea>
                                                        </div>
                                                    </div>
                                                    <!-- Submit -->
                                                    <div class="col-lg-12">
                                                        <div class="tmp-button-here">
                                                            <button class="tmp-btn hover-icon-reverse radius-round w-100" type="submit">
                                                                <span class="icon-reverse-wrapper">
                                                                    <span class="btn-text">Appointment Now</span>
                                                                    <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                                                    <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                                                </span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Tpm Get In touch End -->

        <style type="text/css">
            h1.sci-title {
    line-height: 120% ! Important;
}

            p.disc.sci-subtitle {
    color: #fff !important;
    padding-bottom: 40px;
}
        </style>

    <?php endwhile; ?>

<?php
get_footer();

