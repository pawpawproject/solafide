<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package _s
 */

get_header();
?>

	<div class="breadcrumb-area breadcrumb-bg">
	    <div class="container">
	        <div class="row">
	            <div class="col-lg-12">
	                <div class="breadcrumb-inner text-center">
	                    <h1 class="title split-collab">
	                        <?php 
	                        if ( is_category() ) {
	                            single_cat_title();
	                        } elseif ( is_tag() ) {
	                            single_tag_title();
	                        } elseif ( is_author() ) {
	                            the_author();
	                        } else {
	                            the_archive_title();
	                        }
	                        ?>
	                    </h1>
	                    <ul class="page-list">
	                        <li class="tmp-breadcrumb-item"><a href="<?php echo home_url(); ?>">Home</a></li>
	                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
	                        <li class="tmp-breadcrumb-item active">
	                            <?php 
	                            if ( is_category() ) {
	                                single_cat_title();
	                            } else {
	                                the_archive_title();
	                            }
	                            ?>
	                        </li>
	                    </ul>
	                </div>
	            </div>
	        </div>
	    </div>
	</div>


	<main id="primary" class="site-main">

		<section class="blog-and-news-are tmp-section-gap">

	        <div class="container">
				<?php if ( have_posts() ) : ?>
				
				<div class="blog-classic-area-wrapper tmp-section-gap">
        			<div class="container">
            			<div class="row">

							<?php
							/* Start the Loop */
							while ( have_posts() ) :

								?>    

								<div <?php post_class('col-lg-4 col-md-6 col-12'); ?>>

									<?php

								the_post();

								/*
								 * Include the Post-Type-specific template for the content.
								 * If you want to override this in a child theme, then include a file
								 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
								 */
								get_template_part( 'template-parts/content', get_post_type() );

								?></div><?php

							endwhile;

							the_posts_navigation();

						else :

							get_template_part( 'template-parts/content', 'none' );

						endif;
						?>

						</div><!-- /.row-->
					</div><!-- /.container-->
				</div><!-- /.blog-classic-area-wrapper.tmp-section-gap-->

			</div>

		</section><!-- section -->

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();