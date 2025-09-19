<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package _sldf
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
	                        <header class="page-header">
								<h1 class="page-title title split-collab"><?php _e( 'Oops! That page can&rsquo;t be found.', 'sldf' ); ?></h1>
							</header><!-- .page-header -->
	                        <ul class="page-list">
	                            <li class="tmp-breadcrumb-item"><a href="/"><?php _e('Home','sldf'); ?></a></li>
	                            <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
	                            <li class="tmp-breadcrumb-item active"><?php _e('ERROR 404','sldf'); ?></li>
	                        </ul>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>
	    <!-- Breadcrumb Area End -->

		<section class="error-404 not-found service-area tmp-section-gap">

			<div class="page-content container">
				<div class="row">
					<div class="col-md-8">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/error-404.jpg" />
						<p><?php _e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', '_sldf' ); ?></p>
					</div><!-- .col-md-8 -->
					                <!--SIDEBAR -->
                <div class="col-lg-4 js-single-post-sidebar">
                    <div class="tmp-sidebar">
                        <div class="signle-side-bar search-area tmponhover">
                            <div class="body">
                                <form role="search" method="get" class="search-area" action="<?php echo esc_url(home_url('/')); ?>">
                                    <input type="text" name="s" placeholder="Type here" required="">
                                    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                                </form>
                            </div>
                        </div>

                        <div class="signle-side-bar recent-post-area tmponhover">
                            <div class="header">
                                <h3 class="title">All Categories</h3>
                            </div>
                            <div class="body">
                                <?php
                                        $categories = get_categories();
                                    if ( ! empty( $categories ) ) :
                                        foreach ( $categories as $category ) :
                                            $category_link = get_category_link( $category->term_id );
                                            ?>
                                            <a href="<?php echo esc_url( $category_link ); ?>" class="single-post">
                                                <span class="single-post-left">
                                                    <i class="fa-solid fa-arrow-right"></i>
                                                    <span class="post-title"><?php echo esc_html( $category->name ); ?></span>
                                                </span>
                                                <span class="post-num">(<?php echo esc_html( $category->count ); ?>)</span>
                                            </a>
                                            <?php
                                        endforeach;
                                    else :
                                        echo '<p>No categories found.</p>';
                                    endif;
                                ?>
                            </div>
                        </div>

                        <div class="signle-side-bar recent-post-area tmponhover">
                            <div class="header">
                                <h3 class="title">Recent Post</h3>
                            </div>
                            <div class="body">
                                <?php
                                $recent_posts = new WP_Query(array(
                                    'post_type'      => 'post',
                                    'posts_per_page' => 3,
                                ));

                                if ($recent_posts->have_posts()) :
                                    while ($recent_posts->have_posts()) : $recent_posts->the_post();
                                        $categories = get_the_category();
                                        $category_name = !empty($categories) ? esc_html($categories[0]->name) : 'Uncategorized';
                                ?>
                                        <div class="single-post-card tmp-hover-link">
                                            <div class="single-post-card-img">
                                                <?php if (has_post_thumbnail()) : ?>
                                                    <?php the_post_thumbnail('medium'); ?>
                                                <?php else : ?>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/blog/default-thumbnail.png" alt="No image">
                                                <?php endif; ?>
                                            </div>
                                            <div class="single-post-right">
                                                <div class="single-post-top">
                                                    <i class="fa-regular fa-folder-open"></i>
                                                    <p class="post-title"><?php echo $category_name; ?></p>
                                                </div>
                                                <h3 class="post-title">
                                                    <a class="link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                                </h3>
                                            </div>
                                        </div>
                                <?php
                                    endwhile;
                                    wp_reset_postdata();
                                else :
                                    echo '<p>No recent posts found.</p>';
                                endif;
                                ?>
                            </div>
                        </div>

                        <div class="signle-side-bar tmponhover">
                            <div class="header">
                                <h3 class="title">Tags</h3>
                            </div>
                            <div class="body">
                                <div class="tags-wrapper">
                                    <?php
                                    $tags = get_tags();
                                    if ($tags) {
                                        foreach ($tags as $tag) {
                                            $tag_link = get_tag_link($tag->term_id);
                                            echo '<a href="' . esc_url($tag_link) . '" class="tag-link">' . esc_html($tag->name) . '</a>';
                                        }
                                    } else {
                                        echo '<p>No tags found.</p>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                    </div>
                </div><!-- // end .js-single-post-sidebar -->
				</div><!-- .row -->
			</div><!-- .page-content -->
		</section><!-- .error-404 -->

	</main><!-- #main -->

<?php
get_footer();