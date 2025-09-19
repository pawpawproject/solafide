<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package _s
 */

get_header();
?>

	<main id="primary" class="site-main">

			<!-- Breadcrumb Area Start -->
		    <div class="breadcrumb-area breadcrumb-bg">
		        <div class="container">
		            <div class="row">
		                <div class="col-lg-12">
		                    <div class="breadcrumb-inner text-center">
		                        <h1 class="title split-collab page-title"><?php
									/* translators: %s: search query. */
									printf( esc_html__( 'Search Results for: %s', '_s' ), '<span>' . get_search_query() . '</span>' );
									?>
								</h1>
		                        <ul class="page-list">
		                            <li class="tmp-breadcrumb-item"><a href="/">Home</a></li>
		                            <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
		                            <li class="tmp-breadcrumb-item active">Blog Details</li>
		                        </ul>
		                        <!-- <div class="circle-1"></div> -->
		                    </div>
		                </div>
		            </div>
		        </div>
		    </div>
    		<!-- Breadcrumb Area End -->

			<div class="blog-classic-area-wrapper tmp-section-gap">

				<div class="container">

					<?php if ( have_posts() ) : ?>

					<div class="row">

						<?php
						/* Start the Loop */
						while ( have_posts() ) :
							the_post();

							/**
							 * Run the loop for the search to output the results.
							 * If you want to overload this in a child theme then include a file
							 * called content-search.php and that will be used instead.
							 */
							?><div class="col-lg-4 col-md-6 col-12"><?php
							get_template_part( 'template-parts/content-post', 'search' );
							?></div><?php

						endwhile;

						the_posts_navigation();

						?></div><?php

						else :

						get_template_part( 'template-parts/content', 'none' );

						endif;
						?>

				</div>

			</div>

	</main><!-- #main -->

<?php
//get_sidebar();
get_footer();