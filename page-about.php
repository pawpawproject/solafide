<?php
/**
 * Template Name: About Template
 * Description: Custom template for the about page
 * @package _s
 */

get_header();
?>

    <!-- tmp banner area start -->
    <div class="tmp-banner-one-area style-4" id="home">
        <div class="container">
            <div class="banner-one-main-wrapper">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <div class="inner text-center">

                            <?php
                            // Ambil URL gambar dari Customizer
                            $about_us_hero_image = get_theme_mod('slfd_about_us_hero_image');

                            // Cek jika diatur
                            if ($about_us_hero_image) :
                            ?>
                                <div class="thumbnail-author">
                                    <img src="<?php echo esc_url($about_us_hero_image); ?>" alt="personal-logo">
                                </div>
                            <?php endif; ?>
                            <h1 class="title  tmp-scroll-trigger tmp-fade-in animation-order-2">I’m
                                Jimmy Sudirgo<br />
                                <span class="header-caption">
                                    <span class="cd-headline clip is-full-width">
                                        <span class="cd-words-wrapper">
                                            <b class="is-visible theme-gradient">OKR Master Coach & Facilitator</b>
                                            <b class="is-hidden theme-gradient">Corporate University Consultant</b>
                                            <b class="is-hidden theme-gradient">ICF Professional Certified Coach</b>
                                            <b class="is-hidden theme-gradient">C-IQ Leadership & Sales Coach</b>
                                        </span>
                                </span>
                                </span>
                            </h1>

                            <div class="button-area-banner-one tmp-scroll-trigger tmp-fade-in animation-order-4 mt--30 mt_sm--20">
                                <a class="tmp-btn hover-icon-reverse radius-round" href="#js-quote">
                                    <span class="icon-reverse-wrapper">
                                        <span class="btn-text">Read My Profile</span>
                                    <span class="btn-icon"><i class="fa-solid fa-regular fa-arrow-down"></i></span>
                                    <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-down"></i></span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="galaxy"></div>
        <div class="loader-bg-pattern-wrapper">
            <div class="loader-bg-pattern">
                <div class="box">
                    <div class="logo">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 94 94" class="svg">
                            <path d="M38.0481 4.82927C38.0481 2.16214 40.018 0 42.4481 0H51.2391C53.6692 0 55.6391 2.16214 55.6391 4.82927V40.1401C55.6391 48.8912 53.2343 55.6657 48.4248 60.4636C43.6153 65.2277 36.7304 67.6098 27.7701 67.6098C18.8099 67.6098 11.925 65.2953 7.11548 60.6663C2.37183 56.0036 3.8147e-06 49.2967 3.8147e-06 40.5456V4.82927C3.8147e-06 2.16213 1.96995 0 4.4 0H13.2405C15.6705 0 17.6405 2.16214 17.6405 4.82927V39.1265C17.6405 43.7892 18.4805 47.2018 20.1605 49.3642C21.8735 51.5267 24.4759 52.6079 27.9678 52.6079C31.4596 52.6079 34.0127 51.5436 35.6268 49.4149C37.241 47.2863 38.0481 43.8399 38.0481 39.0758V4.82927Z"></path>
                            <path d="M86.9 61.8682C86.9 64.5353 84.9301 66.6975 82.5 66.6975H73.6595C71.2295 66.6975 69.2595 64.5353 69.2595 61.8682V4.82927C69.2595 2.16214 71.2295 0 73.6595 0H82.5C84.9301 0 86.9 2.16214 86.9 4.82927V61.8682Z"></path>
                            <path d="M2.86102e-06 83.2195C2.86102e-06 80.5524 1.96995 78.3902 4.4 78.3902H83.6C86.0301 78.3902 88 80.5524 88 83.2195V89.1707C88 91.8379 86.0301 94 83.6 94H4.4C1.96995 94 0 91.8379 0 89.1707L2.86102e-06 83.2195Z"></path>
                        </svg>
                    </div>
                </div>
                <div class="box"></div>
                <div class="box"></div>
                <div class="box"></div>
                <div class="box"></div>
            </div>
        </div>
        <div id="particles-js"></div>
    </div>
    <!-- tmp banner area end -->



    
    <!-- tmp text para start -->
    <section id="js-quote">
        <div class="tmp-about-content tmp-section-gapTop">
            <div class="container">
                <div class="text-para-doc-wrap tmp-scroll-trigger tmp-fade-in animation-order-1">
                    <h2 class="text-para-documents inv-title-animation-wrap">
                    Live as if you were to <span>die tomorrow</span> <br />
                    Learn as if you were to <span>live forever</span>
                    </h2>
                    <div class="right-bg-text-para">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/banner/right-bg-text-para-doc.png" alt="Custom Line" />
                    </div>
                    <div class="left-bg-text-para">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/banner/left-bg-text-para-doc.png" alt="Custom Line" />
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- tmp text para end -->

    <!-- tmp banner area start -->
    <div class="banner-right-thumbnail-area tmp-section-gap" id="home">
        <div class="container">
            <div class="row align-items-center pt--50">
                <div class="col-lg-7">
                    <div class="banner-right-thumb-left-content">
                        <span class="pre-title">About Me</span>
                      <!--   <h1 class="title">I’m
                            Jane Cooper <br> A
                            <span class="header-caption">
                                <span class="cd-headline clip is-full-width">
                                    <span class="cd-words-wrapper">
                                        <b class="is-visible theme-gradient">Teacher</b>
                                        <b class="is-hidden theme-gradient">Instructor</b>
                                        <b class="is-hidden theme-gradient">Content Writer</b>
                                        <b class="is-hidden theme-gradient">Influencer</b>
                                    </span>
                            </span>
                            </span>
                        </h1> -->
                        <div class="disc"> 
                            <p>Jimmy has made significant contributions to the field of <strong>corporate learning</strong>, particularly through his work in <strong>developing corporate universities aligned with company strategy</strong>. These efforts have earned numerous accolades, including the &ldquo;<strong>Indonesia Best Practices of Corporate University</strong>&rdquo; award in 2018, among others.</p>
<p>Jimmy is an <strong>ICF Professional Certified Coach</strong>, recognized as <strong>Indonesia's #1 Authority in C-IQ OKR Training</strong>. He is the first to integrate OKR (Objectives &amp; Key Results) with the Conversational Intelligence (C-IQ) approach, <strong>adopting the latest discoveries in neuroscience</strong>. This method effectively accelerates the development of an <strong>OKR culture to achieve outstanding results</strong>.</p>
<p>He <strong>holds the copyright for the C-IQ-based OKR</strong> training and certification program, which is registered as Intellectual Property (HKI) in Indonesia.</p>
<p>Jimmy is&nbsp;<strong>passionate about helping</strong> leaders and teams enhance their <strong>performance</strong> and achieve their <strong>goals</strong>. His training programs are known for their <strong>interactive</strong> and <strong>practical approach</strong>, focusing on real-world applications and <strong>experiential learning</strong>.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="">
                        <div class="thumbnail-right-inner-main-image tmponhover">
                            <?php
                            // Ambil URL gambar dari Customizer
                            $slfd_about_us_image = get_theme_mod('slfd_about_us_image');

                            // Cek jika diatur
                            if ($slfd_about_us_image) :
                            ?>
                                
                                    <img src="<?php echo esc_url($slfd_about_us_image); ?>" alt="">
                               
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- tmp text para start -->
    <div class="tmp-about-content tmp-section-gapTop">
        <div class="container">
            <div class="text-para-doc-wrap tmp-scroll-trigger tmp-fade-in animation-order-1">
                <h2 class="text-para-documents inv-title-animation-wrap">All because of <span>His grace</span>, and life is meant to make an impact</h2>
                <div class="right-bg-text-para">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/banner/right-bg-text-para-doc.png" alt="Custom Line" />
                </div>
                <div class="left-bg-text-para">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/banner/left-bg-text-para-doc.png" alt="Custom Line" />
                </div>
            </div>
        </div>
    </div>
    <!-- tmp text para end -->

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

    <!-- Tpm Counter Area Start -->
    <section class="counter-area tmp-section-gapTop">
        <div class="container">
            <div class="row g-5">
                <div class="col-12 col-lg-6 col-xl-6 col-xxl-6">
                    <div class="year-of-expariance-wrapper bg-blur-style-one tmp-scroll-trigger tmp-fade-in animation-order-1">
                        <div class="year-expariance-wrap">
                            <!-- <h2 class="year-number"><span class="counter">25 </span> </h2> -->
                            <h2 class="counter year-number"><span class="odometer" data-count="20">00</span>+
                            </h2>
                            <h3 class="year-title">Years Of <br> experience</h3>
                        </div>
                        <p class="year-para">Touching hearts and changing lives through impactful leadership and strategic learning initiatives, and pioneering training programs that have earned national recognition</p>
                    </div>
                </div>
                <div class="col-12 col-lg-6 col-xl-6 col-xxl-6">
                    <div class="counter-area-right-content">
                        <div class="row g-5">
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="counter-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-1">
                                    <h3 class="counter counter-title"><span class="odometer" data-count="10">00</span>+
                                    </h3>
                                    <p class="counter-para">Our Flagship Courses</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="counter-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-2">
                                    <h3 class="counter counter-title"><span class="odometer" data-count="200">00</span>k+
                                    </h3>
                                    <p class="counter-para">OKR Certification Students</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="counter-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-3">
                                    <h3 class="counter counter-title"><span class="odometer" data-count="1000">00</span>+
                                    </h3>
                                    <p class="counter-para">Our Coaching Hours</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="counter-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-4">
                                    <h3 class="counter counter-title"><span class="odometer" data-count="3000">+</span>+
                                    </h3>
                                    <p class="counter-para">Our Delighted Learners</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Tpm Counter Area End -->

    <!-- Tpm Education Experience Area Start -->
    <section class="education-experience tmp-section-gap">
        <div class="container">
            <h2 class="custom-title mb-32 tmp-scroll-trigger tmp-fade-in animation-order-1"><?php _e('Education','sldf'); ?><span><img src="<?php echo get_template_directory_uri(); ?>/assets/images/custom-line/custom-line.png" alt="Custom Line" /></span>
            </h2>
            <div class="row g-5">
                <div class="solafide-item-education col-lg-6 col-sm-6">
                    <div class="education-experience-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-1">
                        <h2 class="edu-title">2023</h2>
                        <h4 class="edu-sub-title">Cardano Blockchain Certified Associate (CBCA)</h4>
                        <p class="edu-para">Cardano Blockchain Education Alpha Program</p>
                    </div>
                </div>
                <div class="solafide-item-education col-lg-6 col-sm-6">
                    <div class="education-experience-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-2">
                        <h2 class="edu-title">2021</h2>
                        <h4 class="edu-sub-title">Certificate in Applied Neuroscience</h4>
                        <p class="edu-para">The Neuroscience School - Canada</p>
                    </div>
                </div>
                <div class="solafide-item-education col-lg-6 col-sm-6">
                    <div class="education-experience-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-3">
                        <h2 class="edu-title">2020</h2>
                        <h4 class="edu-sub-title">Professional Scrum Master</h4>
                        <p class="edu-para">Scrum.org, founded by Scrum co-creator Ken Schwaber - USA</p>
                    </div>
                </div>
                <div class="solafide-item-education col-lg-6 col-sm-6">
                    <div class="education-experience-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-4">
                        <h2 class="edu-title">2019</h2>
                        <h4 class="edu-sub-title">Professional Certified Coach (PCC)</h4>
                        <p class="edu-para">International Coach Federation (ICF) - USA</p>
                    </div>
                </div>
                <div class="solafide-item-education col-lg-6 col-sm-6">
                    <div class="education-experience-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-5">
                        <h2 class="edu-title">2019</h2>
                        <h4 class="edu-sub-title">Certified OKR Professional</h4>
                        <p class="edu-para">The KPI Institute</p>
                    </div>
                </div>
                <div class="solafide-item-education col-lg-6 col-sm-6">
                    <div class="education-experience-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-6">
                        <h2 class="edu-title">2019</h2>
                        <h4 class="edu-sub-title">Certificate of Competence in Supply Chain Manager</h4>
                        <p class="edu-para">Badan Nasional Sertifikat Profesi (BNSP) – LSP PPM</p>
                    </div>
                </div>
                <div class="solafide-item-education col-lg-6 col-sm-6">
                    <div class="education-experience-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-7">
                        <h2 class="edu-title">2018</h2>
                        <h4 class="edu-sub-title">Certificate of Competence in Training Methodology</h4>
                        <p class="edu-para">Badan Nasional Sertifikat Profesi (BNSP) - Indonesia</p>
                    </div>
                </div>
                <div class="solafide-item-education col-lg-6 col-sm-6">
                    <div class="education-experience-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-8">
                        <h2 class="edu-title">2017</h2>
                        <h4 class="edu-sub-title">Conversational Intelligence Practitioner Coach</h4>
                        <p class="edu-para">The CreatingWe Institure & WBECS - USA</p>
                    </div>
                </div>
                <div class="solafide-item-education col-lg-6 col-sm-6">
                    <div class="education-experience-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-9">
                        <h2 class="edu-title">2016</h2>
                        <h4 class="edu-sub-title">Certified Professional Marketer (CPM-Asia)</h4>
                        <p class="edu-para">Asia Marketing Federation - Singapore</p>
                    </div>
                </div>
                <div class="solafide-item-education col-lg-6 col-sm-6">
                    <div class="education-experience-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-10">
                        <h2 class="edu-title">2014</h2>
                        <h4 class="edu-sub-title">Certified Practitioner of NLP</h4>
                        <p class="edu-para">NLP University, USA and Global NLP Training & Consulting Community</p>
                    </div>
                </div>
                <div class="solafide-item-education col-lg-6 col-sm-6">
                    <div class="education-experience-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-11">
                        <h2 class="edu-title">2002 - 2003</h2>
                        <h4 class="edu-sub-title">Master of Business Administration, with Cum laude</h4>
                        <p class="edu-para">Airlangga University</p>
                    </div>
                </div>
                <div class="solafide-item-education col-lg-6 col-sm-6">
                    <div class="education-experience-card tmponhover tmp-scroll-trigger tmp-fade-in animation-order-12">
                        <h2 class="edu-title">1996 - 2000</h2>
                        <h4 class="edu-sub-title">Bachelor Degree in Information Technology, with Cum laude</h4>
                        <p class="edu-para">Sekolah Tinggi Teknik Surabaya</p>
                    </div>
                </div>
            </div>
            <div class="experiences-wrapper v2">
                <div class="row">
                     <h2 class="custom-title mb-32 tmp-scroll-trigger tmp-fade-in animation-order-1"><?php _e('My Working Experience','sldf'); ?> <span><img src="<?php echo get_template_directory_uri(); ?>/assets/images/custom-line/custom-line.png" alt="Custom Line" /></span>
                    </h2>
                    <div class="col-lg-6">
                        <div class="experiences-wrap-right-content">
                            <?php
                                // Ambil URL gambar Experience dari Customizer
                                $experience_image_url = get_theme_mod('slfd_experience_image');

                                // Periksa apakah gambar ada
                                if ($experience_image_url) {
                                    echo '<div class="experience-image">';
                                    echo '<img class="tmp-scroll-trigger tmp-zoom-in animation-order-1" src="' . esc_url($experience_image_url) . '" alt="Experience Image">';
                                    echo '</div>';
                                } else {
                                    echo '<p>' . __('Tidak ada gambar yang diunggah untuk Experience.', 'sldf') . '</p>';
                                }
                                ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="experiences-wrap-left-content">
                           <div class="experience-content tmp-scroll-trigger tmp-fade-in animation-order-1">
                            <h2 class="ex-name">2016 – Present</h2>
                            <h3 class="ex-title">Head of Corporate University</h3>
                            </div>

                        <div class="experience-content tmp-scroll-trigger tmp-fade-in animation-order-2">
                            <h2 class="ex-name">2012 – 2016</h2>
                            <h3 class="ex-title">Head of Strategy Management Office</h3>
                        </div>

                        <div class="experience-content tmp-scroll-trigger tmp-fade-in animation-order-3">
                            <h2 class="ex-name">2007 – 2012</h2>
                            <h3 class="ex-title">General Manager</h3>
                        </div>

                        <div class="experience-content tmp-scroll-trigger tmp-fade-in animation-order-4">
                            <h2 class="ex-name">2005 – 2007</h2>
                            <h3 class="ex-title">Finance Accounting Manager</h3>
                        </div>

                        <div class="experience-content tmp-scroll-trigger tmp-fade-in animation-order-5">
                            <h2 class="ex-name">2001 – 2005</h2>
                            <h3 class="ex-title">Business System Development</h3>
                        </div>

                        <div class="experience-content tmp-scroll-trigger tmp-fade-in animation-order-6">
                            <h2 class="ex-name">2000 – 2001</h2>
                            <h3 class="ex-title">System Analyst &amp; Programmer</h3>
                        </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Tpm Education Experience Area End -->

    <!-- Tpm Get In touch start -->
    <section class="get-in-touch-area tmp-section-gapBottom">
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

<?php 
get_footer();
