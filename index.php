<?php get_header(); ?>

<!-- Tpm Blog and news Area Start -->
<section class="blog-and-news-are tmp-section-gap">
    <div class="container">
        <div class="section-head mb--50">
            <div class="section-sub-title center-title tmp-scroll-trigger tmp-fade-in animation-order-1">
                <span class="subtitle">Latest Blog</span>
            </div>
            <h2 class="title split-collab tmp-scroll-trigger tmp-fade-in animation-order-2">
                Transforming Ideas into Exceptional <br> the man can Creations
            </h2>
        </div>
        <div class="row">
            <?php
            // WordPress loop to get blog posts
            if ( have_posts() ) :
                while ( have_posts() ) : the_post();
            ?>
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="blog-card-style-two tmponhover image-box-hover tmp-scroll-trigger tmp-fade-in animation-order-3">
                        <div class="blog-card-img">                             
                            <div class="img-box">                                 
                                <a href="<?php the_permalink(); ?>">
                                    <?php
                                    // Display post thumbnail if it exists, otherwise show placeholder
                                    if ( has_post_thumbnail() ) {
                                        the_post_thumbnail('full', ['class' => 'w-100']);
                                    } else {
                                        echo '<img src="' . get_template_directory_uri() . '/assets/images/placeholders/no-post.jpg" class="w-100" alt="No image available">';
                                    }
                                    ?>
                                </a>                             
                            </div>                             
                            <span><?php the_date('d M'); ?></span>                         
                        </div>                         
                        <div class="blog-content-wrap">                             
                            <div class="blog-tags">                                 
                                <ul>                                     
                                    <li><a href="#"><i class="fa-regular fa-user"></i><?php the_author(); ?></a></li>                                     
                                    <li><a href="#"><i class="fa-regular fa-comments"></i>Comments (<?php comments_number( '0', '1', '%' ); ?>)</a></li>                                 
                                </ul>                             
                            </div>                             
                            <h3 class="blog-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>                              
                            <div class="read-more-btn">                                 
                                <a class="tmp-btn hover-icon-reverse radius-round btn-border btn-md" href="<?php the_permalink(); ?>">                                     
                                    <span class="icon-reverse-wrapper">                                         
                                        <span class="btn-text">Read More</span>                                         
                                        <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>                                         
                                        <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>                                     
                                    </span>                                 
                                </a>                             
                            </div>                         
                        </div>                     
                    </div>
                </div>
            <?php
                endwhile;
            else :
                echo '<p>No posts found</p>';
            endif;
            ?>
        </div>
    </div>
</section>
<!-- Tpm Blog and news Area End -->

<?php get_footer(); ?>
