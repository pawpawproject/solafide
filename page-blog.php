<?php
/**
 * Template Name: Blog Template
 * Description: Custom template for the blog page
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
                    <h1 class="title split-collab"><?php the_title(); ?></h1>
                        <ul class="page-list">
                            <li class="tmp-breadcrumb-item"><a href="<?php echo home_url(); ?>">Home</a></li>
                            <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                            <li class="tmp-breadcrumb-item active"><?php the_title(); ?></li>
                        </ul>
                 </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Area End -->   
<!-- tmp Latest Portfolio Start -->
<section class="latest-portfolio-area custom-column-grid tmp-section-gap">
    <div class="container">
<!--         <div class="section-head mb--60">
            <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                <span class="subtitle">Latest Portfolio</span>
            </div>
            <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2"> Transforming Ideas into
                Exceptional </h2>
            <p class="description section-sm tmp-scroll-trigger tmp-fade-in animation-order-3">Business consulting
                consultants provide expert advice and guida
                businesses to help them improve their performance, efficiency, and organizational</p>
        </div> -->
        <div class="latest-portfolio-tabs-area">
            <nav>
                <ul class="nav nav-tabs" id="nav-tab" role="tablist">
                    <li>
                        <button class="nav-link active" id="nav-all-tab" data-bs-toggle="tab" data-bs-target="#nav-all"
                            type="button" role="tab" aria-controls="nav-all" aria-selected="true">All</button>
                    </li>

                    <?php
                    $categories = get_categories(array(
                        'orderby' => 'name',
                        'order'   => 'ASC',
                        'hide_empty' => true // Only show categories with posts
                    ));

                    foreach ($categories as $category) {
                        $category_slug = esc_attr($category->slug); // Sanitize for use in HTML attributes
                        $category_name = esc_html($category->name); // Sanitize for display
                        $category_id = esc_attr($category->term_id);

                        echo '<li>';
                        echo '<button class="nav-link" id="nav-' . $category_slug . '-tab" data-bs-toggle="tab" data-bs-target="#nav-' . $category_slug . '" type="button" role="tab" aria-controls="nav-' . $category_slug . '" aria-selected="false">' . $category_name . '</button>';
                        echo '</li>';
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
                        $all_posts = get_posts(array('posts_per_page' => -1));
                        foreach ($all_posts as $post) {
                            setup_postdata($post);
                            ?><div class="col-lg-4 col-md-6 col-12"><?php
                            get_template_part('template-parts/content-post', null, ['post' => $post]);
                            ?></div><?php
                        }
                        wp_reset_postdata();
                        ?>
                    </div>
                </div>

                <?php
                foreach ($categories as $category) {
                    $category_slug = esc_attr($category->slug);
                    $category_name = esc_html($category->name);

                    echo '<div class="tab-pane fade" id="nav-' . $category_slug . '" role="tabpanel" aria-labelledby="nav-' . $category_slug . '-tab" tabindex="0">';
                    echo '<div class="row">';

                    $category_posts = get_posts(array(
                        'posts_per_page' => -1,
                        'category_name' => $category_slug
                    ));

                    foreach ($category_posts as $post) {
                        setup_postdata($post);
                            ?><div class="col-lg-4 col-md-6 col-12"><?php
                            get_template_part('template-parts/content-post', null, ['post' => $post]);
                            ?></div><?php
                    }
                    wp_reset_postdata();

                    echo '</div>';
                    echo '</div>';
                }
                ?>

            </div>
        </div>
    </div>
</section>

<?php 
get_footer();
