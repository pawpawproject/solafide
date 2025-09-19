<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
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
                        <h1 class="title split-collab"><?php the_title(); ?></h1>
                        <ul class="page-list">
                            <li class="tmp-breadcrumb-item"><a href="<?php echo home_url(); ?>">Home</a></li>
                            <li class="icon"><i class="fa-solid fa-angle-right"></i></li>

                            <?php
                            $categories = get_the_category();
                            if ( ! empty( $categories ) ) {
                                // Ambil kategori pertama
                                $category = $categories[0];
                                echo '<li class="tmp-breadcrumb-item"><a href="' . esc_url( get_category_link( $category->term_id ) ) . '">' . esc_html( $category->name ) . '</a></li>';
                                echo '<li class="icon"><i class="fa-solid fa-angle-right"></i></li>';
                            }
                            ?>

                            <li class="tmp-breadcrumb-item active"><?php the_title(); ?></li>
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
            <div class="row">
                <!-- CONTENT -->
                <div class="col-lg-8 js-single-post-content">
                    <div class="blog-details-left-area">
                        <div class="thumbnail-top">
                            <?php 
                                if ( has_post_thumbnail() ) {
                                  the_post_thumbnail(); 
                                } else {
                                  echo '<img src="' . get_template_directory_uri() . '/assets/images/placeholders/post.jpg" alt="No Featured Image" />';
                                }
                            ?>
                        </div>

<div class="blog-details-discription">
    <div class="blog-classic-tag">
        <h4 class="title">
            <?php _e('By','slfd'); ?>
            <?php
                $author_id = get_post_field('post_author', get_the_ID());
                $first = get_the_author_meta('first_name', $author_id);
                $last  = get_the_author_meta('last_name', $author_id);
                $author_name = $first || $last ? trim("$first $last") : get_the_author_meta('display_name', $author_id);
            ?>
            <a href="<?php echo esc_url( get_author_posts_url($author_id) ); ?>">
                <?php echo esc_html($author_name); ?>
            </a>
        </h4>
        <ul>
            <li>
                <div class="tag-wrap">
                    <i class="fa-solid fa-tag"></i>
                    <h4 class="tag-title">
                        <?php
                        $categories = get_the_category();
                        if ( ! empty( $categories ) ) {
                            $cat_link = get_category_link( $categories[0]->term_id );
                            ?>
                            <a href="<?php echo esc_url($cat_link); ?>">
                                <?php echo esc_html( $categories[0]->name ); ?>
                            </a>
                            <?php
                        }
                        ?>
                    </h4>
                </div>
            </li>
            <li>
                <div class="tag-wrap">
                    <i class="fa-solid fa-comments"></i>
                    <h4 class="tag-title">
                        <a href="<?php echo esc_url( get_comments_link() ); ?>">
                            Comments (<?php echo get_comments_number(); ?>)
                        </a>
                    </h4>
                </div>
            </li>
            <li>
                <div class="tag-wrap">
                    <i class="fa-solid fa-eye"></i>
                    <h4 class="tag-title">
                        <a href="<?php the_permalink(); ?>">
                            Views (<?php echo get_post_views(get_the_ID()); ?>)
                        </a>
                    </h4>
                </div>
            </li>
            <li>
                <div class="tag-wrap">
                    <i class="fa-solid fa-book-open-reader"></i>
                    <h4 class="tag-title">
                        <?php
                        // Hitung reading time
                        $content = get_post_field('post_content', get_the_ID());
                        $word_count = str_word_count( strip_tags( $content ) );
                        $reading_time = ceil( $word_count / 200 ); // 200 kata per menit
                        echo esc_html( $reading_time . ' min read' );
                        ?>
                    </h4>
                </div>
            </li>
        </ul>
    </div>

    <h3 class="title split-collab"><?php the_title(); ?></h3>
    <p class="disc"><?php // the_excerpt(); ?></p>
    <?php
    if (function_exists('set_post_views')) {
        set_post_views(get_the_ID());
    }
    ?>
    <p class="disc"><?php the_content(); ?></p>
</div><!-- // end .blog-details-discription-->



                        <div class="blog-details-navigation">
                                <div class="navigation-tags">
                                    <h3 class="tag-title">Tag:</h3>
                                    <ul>
                                        <?php
                                        $tags = get_the_tags();
                                        if ($tags) {
                                            foreach ($tags as $tag) {
                                                echo '<li><p class="tag"><a href="' . esc_url(get_tag_link($tag->term_id)) . '">' . esc_html($tag->name) . '</a></p></li>';
                                            }
                                        } else {
                                            echo '<li><p class="tag">No tags available</p></li>';
                                        }
                                        ?>
                                    </ul>
                                </div>
                        </div><!-- // end .blog-details-navigation-->

                        <div class="blog-details-navigation">
                                <div class="navigation-tags">
                                    <h3 class="tag-title">Share:</h3>
                                </div>
                                
                                <div class="social-link footer">
                                    <a href="https://www.instagram.com/share?url=<?php echo urlencode(get_permalink()); ?>" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(get_permalink()); ?>" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" target="_blank"><i class="fa-brands fa-twitter"></i></a>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                                </div>
                        </div><!-- // end .blog-details-navigation-->

                        <?php
                            if (comments_open() || get_comments_number()) :
                                comments_template();
                             else :
                                 echo '<p>Comments are closed.</p>';
                            endif;
                        ?>
                    </div><!-- // end .blog-details-left-area-->
                </div><!-- // end .js-single-post-content-->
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
            </div><!-- // end .row -->
        </div><!-- // end .container -->
    </div><!-- // end .blog-classic-area-wrapper -->

<?php
get_footer();