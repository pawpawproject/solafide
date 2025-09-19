<?php
/**
 * functions.php - Solafide (rapih)
 */

// -----------------------------------------------------------------------------
// Includes
// -----------------------------------------------------------------------------
require get_template_directory() . '/inc/admin.php';
require get_template_directory() . '/inc/shortcode.php';
require get_template_directory() . '/inc/wp-admin.php';
require get_template_directory() . '/inc/hook/wp-head.php';
require get_template_directory() . '/inc/forms/back-end.php';

// -----------------------------------------------------------------------------
// Theme setup: Solafide
// -----------------------------------------------------------------------------
function solafide_theme_setup() {
    // RSS feed
    add_theme_support('automatic-feed-links');

    // Title-tag (jika diinginkan, aktifkan kembali)
//  add_theme_support('title-tag');

    // Featured images
    add_theme_support('post-thumbnails');

    // Custom image size
    add_image_size('solafide-blog-grid', 410, 294, true);

    // Register sidebar
    register_sidebar(array(
        'name'          => __('Main Sidebar', 'solafide'),
        'id'            => 'solafide-sidebar-1',
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));

    // Post formats
    add_theme_support('post-formats', array('image', 'video', 'gallery'));

    // HTML5 support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    // Textdomain
    load_theme_textdomain('solafide', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'solafide_theme_setup');

// -----------------------------------------------------------------------------
// Enqueue styles
// -----------------------------------------------------------------------------
function solafide_enqueue_styles() {
    // Fonts / libraries
    wp_enqueue_style('solafide-fontawesome', get_template_directory_uri() . '/assets/fonts/fontawesome.css');
    wp_enqueue_style('solafide-swiper', get_template_directory_uri() . '/assets/css/swiper.css');
    wp_enqueue_style('solafide-odometer', get_template_directory_uri() . '/assets/css/odometer.css');
    wp_enqueue_style('solafide-animate', get_template_directory_uri() . '/assets/css/animate.min.css');
    wp_enqueue_style('solafide-bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css');

    // Blog & theme styles
    wp_enqueue_style('solafide-blog', get_template_directory_uri() . '/assets/css/blog.css');
    wp_enqueue_style('solafide-style', get_template_directory_uri() . '/assets/css/solafide.css');

    // Custom / customizer
    wp_enqueue_style('solafide-custom', get_template_directory_uri() . '/assets/css/custom.css');
    wp_enqueue_style('solafide-customizer-css', get_template_directory_uri() . '/assets/css/slfd.css');
}
add_action('wp_enqueue_scripts', 'solafide_enqueue_styles');

// -----------------------------------------------------------------------------
// Enqueue scripts
// -----------------------------------------------------------------------------
function solafide_enqueue_scripts() {
    // Core / vendor
    wp_enqueue_script('solafide-jquery', get_template_directory_uri() . '/assets/js/jquery.js', array(), null, true);
    wp_enqueue_script('solafide-jquery-ui', get_template_directory_uri() . '/assets/js/jquery-ui.min.js', array('solafide-jquery'), null, true);
    wp_enqueue_script('solafide-waypoints', get_template_directory_uri() . '/assets/js/waypoints.min.js', array('solafide-jquery'), null, true);
    wp_enqueue_script('solafide-appear', get_template_directory_uri() . '/assets/js/appear.js', array('solafide-jquery'), null, true);
    wp_enqueue_script('solafide-one-page-nav', get_template_directory_uri() . '/assets/js/jquery-one-page-nav.js', array('solafide-jquery'), null, true);
    wp_enqueue_script('solafide-bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('solafide-jquery'), null, true);

    // Theme scripts
    wp_enqueue_script('solafide-waw', get_template_directory_uri() . '/assets/js/waw.js', array('solafide-jquery'), null, true);
    wp_enqueue_script('solafide-backtop', get_template_directory_uri() . '/assets/js/backtop.js', array('solafide-jquery'), null, true);

    // Plugins
    wp_enqueue_script('solafide-odometer', get_template_directory_uri() . '/assets/js/odometer.js', array('solafide-jquery'), null, true);
    wp_enqueue_script('solafide-swiper', get_template_directory_uri() . '/assets/js/swiper.js', array('solafide-jquery'), null, true);
    wp_enqueue_script('solafide-gsap', get_template_directory_uri() . '/assets/js/gsap.js', array(), null, true);
    wp_enqueue_script('solafide-splittext', get_template_directory_uri() . '/assets/js/splittext.js', array('solafide-gsap'), null, true);
    wp_enqueue_script('solafide-scrolltigger', get_template_directory_uri() . '/assets/js/scrolltigger.js', array(), null, true);
    wp_enqueue_script('solafide-scrolltoplugins', get_template_directory_uri() . '/assets/js/scrolltoplugins.js', array(), null, true);
    wp_enqueue_script('solafide-smoothscroll', get_template_directory_uri() . '/assets/js/smoothscroll.js', array(), null, true);
    wp_enqueue_script('solafide-isotope', get_template_directory_uri() . '/assets/js/isotop.js', array(), null, true);
    wp_enqueue_script('solafide-animation', get_template_directory_uri() . '/assets/js/animation.js', array(), null, true);
    wp_enqueue_script('solafide-contact-form', get_template_directory_uri() . '/assets/js/contact.form.js', array(), null, true);
    wp_enqueue_script('solafide-text-type', get_template_directory_uri() . '/assets/js/text-type.js', array(), null, true);

    // Additional features
    wp_enqueue_script('solafide-floating-menu', get_template_directory_uri() . '/assets/js/home-floating-menu.js', array(), null, true);
    wp_enqueue_script('solafide-whatsapp-chat', get_template_directory_uri() . '/assets/js/whatsapp-chat-new.js', array(), null, true);

    // Main (last)
    wp_enqueue_script('solafide-main', get_template_directory_uri() . '/assets/js/main.js', array(), null, true);
}
add_action('wp_enqueue_scripts', 'solafide_enqueue_scripts');

// -----------------------------------------------------------------------------
// _s (starter) theme compatibility / setup (kept as-is)
// -----------------------------------------------------------------------------
if (!defined('_S_VERSION')) {
    define('_S_VERSION', '1.0.0');
}

function _s_setup() {
    load_theme_textdomain('slfd', get_template_directory() . '/languages');

    add_theme_support('automatic-feed-links');
    add_theme_support('post-thumbnails');

    register_nav_menus(array(
        'menu-1' => esc_html__('Primary', 'slfd'),
        'menu-footer-c2' => esc_html__('Footer Column 2', 'slfd'),
        'menu-footer' => esc_html__('Footer', 'slfd'),
    ));

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    add_theme_support('custom-background', apply_filters('_s_custom_background_args', array(
        'default-color' => 'ffffff',
        'default-image' => '',
    )));

    add_theme_support('customize-selective-refresh-widgets');

    add_theme_support('custom-logo', array(
        'height'      => 250,
        'width'       => 250,
        'flex-width'  => true,
        'flex-height' => true,
    ));
}
add_action('after_setup_theme', '_s_setup');

function _s_content_width() {
    $GLOBALS['content_width'] = apply_filters('_s_content_width', 640);
}
add_action('after_setup_theme', '_s_content_width', 0);

function _s_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'slfd'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here.', '_s'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
}
add_action('widgets_init', '_s_widgets_init');

// -----------------------------------------------------------------------------
// Require other theme files
// -----------------------------------------------------------------------------
require get_template_directory() . '/inc/custom-header.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/customizer.php';

if (defined('JETPACK__VERSION')) {
    require get_template_directory() . '/inc/jetpack.php';
}

if (class_exists('WooCommerce')) {
    require get_template_directory() . '/inc/woocommerce.php';
}

require get_template_directory() . '/inc/custom-post-type.php';

// ACF PRO (bundled inside theme)
define('MY_ACF_PATH', get_stylesheet_directory() . '/inc/advanced-custom-fields-pro/');
define('MY_ACF_URL', get_stylesheet_directory_uri() . '/inc/advanced-custom-fields-pro/');
include_once MY_ACF_PATH . 'acf.php';

// ACF path/dir filters
add_filter('acf/settings/path', function($path) {
    return MY_ACF_PATH;
});
add_filter('acf/settings/dir', function($dir) {
    return MY_ACF_URL;
});

include_once get_template_directory() . '/inc/acf-config.php';

// Disable ACF auto updates notice if desired
add_filter('acf/settings/show_updates', '__return_false');

// Additional CPT / options
require get_template_directory() . '/inc/ff-page-option.php';

// -----------------------------------------------------------------------------
// Admin color override
//
    // --primary: #F51363;
    // --primaryOpaque: #EB8FB0;
    // --primaryDark: #D61157;
    // --secondary: #2FF3BC;
    // --graphite: #343131;
    // --black: #000000;
    // --white: #FFFFFF;
    // --grey: #F5F5F5;
// -----------------------------------------------------------------------------
function custom_admin_color_override() {
    echo '<style>
        :root {
            --wp-admin-theme-color: #F51363 !important;
            --wp-admin-theme-color--rgb: 245, 19, 99 !important;
            --wp-admin-theme-color-darker-10: #dc1159 !important;
            --wp-admin-theme-color-darker-10--rgb: 220, 17, 89 !important;
            --wp-admin-theme-color-darker-20: #c3104f !important;
            --wp-admin-theme-color-darker-20--rgb: 195, 16, 79 !important;
            --wp-block-synced-color: #F51363 !important;
            --wp-block-synced-color--rgb: 245, 19, 99 !important;
            --wp-bound-block-color: #F51363 !important;
        }
        a { color: #343131; }
        #adminmenu .wp-has-current-submenu .wp-submenu .wp-submenu-head,
        #adminmenu li.current a.menu-top,
        #adminmenu li.wp-has-current-submenu a.wp-has-current-submenu {
            background: #F51363;
            color: #fff;
        }
        #adminmenu .wp-submenu a:focus,
        #adminmenu .wp-submenu a:hover,
        #adminmenu a:hover,
        #adminmenu li.menu-top>a:focus {
            color: #EB8FB0;
        }
        #adminmenu li.menu-top:hover,
        #adminmenu li.opensub>a.menu-top,
        #adminmenu li>a.menu-top:focus {
            color: #EB8FB0;
        }
        #wpadminbar .ab-top-menu>li.hover>.ab-item, #wpadminbar.nojq .quicklinks .ab-top-menu>li>.ab-item:focus, #wpadminbar:not(.mobile) .ab-top-menu>li:hover>.ab-item, #wpadminbar:not(.mobile) .ab-top-menu>li>.ab-item:focus {
            
            color: #EB8FB0;
        }
        #wpadminbar .quicklinks .ab-sub-wrapper .menupop.hover>a, #wpadminbar .quicklinks .menupop ul li a:focus, #wpadminbar .quicklinks .menupop ul li a:focus strong, #wpadminbar .quicklinks .menupop ul li a:hover, #wpadminbar .quicklinks .menupop ul li a:hover strong, #wpadminbar .quicklinks .menupop.hover ul li a:focus, #wpadminbar .quicklinks .menupop.hover ul li a:hover, #wpadminbar .quicklinks .menupop.hover ul li div[tabindex]:focus, #wpadminbar .quicklinks .menupop.hover ul li div[tabindex]:hover, #wpadminbar li #adminbarsearch.adminbar-focused:before, #wpadminbar li .ab-item:focus .ab-icon:before, #wpadminbar li .ab-item:focus:before, #wpadminbar li a:focus .ab-icon:before, #wpadminbar li.hover .ab-icon:before, #wpadminbar li.hover .ab-item:before, #wpadminbar li:hover #adminbarsearch:before, #wpadminbar li:hover .ab-icon:before, #wpadminbar li:hover .ab-item:before, #wpadminbar.nojs .quicklinks .menupop:hover ul li a:focus, #wpadminbar.nojs .quicklinks .menupop:hover ul li a:hover {
            color: #EB8FB0;
        }
        .wrap .add-new-h2, .wrap .add-new-h2:active, .wrap .page-title-action, .wrap .page-title-action:active {
            border: 1px solid #D61157;
            color: #D61157;
        }
        .wp-core-ui .button, .wp-core-ui .button-secondary {
            color:#D61157;
            border-color: #D61157;
        }
    </style>';
}
add_action('admin_head', 'custom_admin_color_override');

// -----------------------------------------------------------------------------
// WhatsApp script enqueue + localize
// -----------------------------------------------------------------------------
function slfd_enqueue_whatsapp_script() {
    wp_enqueue_script('whatsapp-js', get_template_directory_uri() . '/js/whatsapp.js', array(), '1.0', true);

    $whatsapp_number = get_theme_mod('whatsapp_number', '6281357722731');

    wp_localize_script('whatsapp-js', 'whatsappSettings', array(
        'phone' => $whatsapp_number,
    ));
}
add_action('wp_enqueue_scripts', 'slfd_enqueue_whatsapp_script');

// -----------------------------------------------------------------------------
// Dark / Light mode enqueue (perbaikan path ganda)
// -----------------------------------------------------------------------------
function enqueue_dark_light_mode_script() {
    wp_enqueue_style('dark-light-style', get_template_directory_uri() . '/assets/css/dark-light.css');
    wp_enqueue_script('dark-light-switcher', get_template_directory_uri() . '/assets/js/dark-light.js', array(), false, true);
}
add_action('wp_enqueue_scripts', 'enqueue_dark_light_mode_script');

// -----------------------------------------------------------------------------
// Post views helper
// -----------------------------------------------------------------------------
if (!function_exists('set_post_views')) {
    function set_post_views($postID) {
        $count_key = 'post_views_count';
        $count = get_post_meta($postID, $count_key, true);

        if ($count == '') {
            delete_post_meta($postID, $count_key);
            add_post_meta($postID, $count_key, '1');
        } else {
            $count++;
            update_post_meta($postID, $count_key, $count);
        }
    }
}

if (!function_exists('get_post_views')) {
    function get_post_views($postID) {
        $count_key = 'post_views_count';
        $count = get_post_meta($postID, $count_key, true);
        if ($count == '') {
            return "0 View";
        }
        return $count . ' Views';
    }
}

// Show column di post list
add_filter('manage_post_posts_columns', function($columns) {
    $columns['post_views_count'] = 'Post Views';
    return $columns;
});

add_action('manage_post_posts_custom_column', function($column, $post_id) {
    if ($column == 'post_views_count') {
        $views = get_post_meta($post_id, 'post_views_count', true);
        echo esc_html($views);
    }
}, 10, 2);

// Quick edit field
add_action('quick_edit_custom_box', function($column_name, $post_type) {
    if ($column_name != 'post_views_count') return;
    ?>
    <fieldset class="inline-edit-col-right">
        <div class="inline-edit-col">
            <label>
                <span class="title">Post Views</span>
                <span class="input-text-wrap">
                    <input type="number" name="post_views_count" class="post_views_count" value="">
                </span>
            </label>
        </div>
    </fieldset>
    <?php
}, 10, 2);

add_action('save_post', function($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (isset($_POST['post_views_count'])) {
        update_post_meta($post_id, 'post_views_count', intval($_POST['post_views_count']));
    }
});

add_action('admin_footer', function() {
    global $current_screen;
    if ($current_screen->post_type != 'post') return;
    ?>
    <script>
    jQuery(function($) {
        // Tambahkan value ke quick edit
        $('a.editinline').on('click', function() {
            var post_id = $(this).closest('tr').attr('id').replace("post-", "");
            var views = $('#post-' + post_id).find('td.post_views_count').text().trim();
            $('input[name="post_views_count"]').val(views);
        });
    });
    </script>
    <?php
});

// -----------------------------------------------------------------------------
// Menu tweaks (add classes / icons / submenu class)
// -----------------------------------------------------------------------------
function tambah_class_has_dropdown($classes, $item, $args, $depth) {
    if (in_array('menu-item-has-children', $classes)) {
        $classes[] = 'has-dropdown';
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'tambah_class_has_dropdown', 10, 4);

function tambah_class_pada_submenu_ul($classes, $args, $depth) {
    $classes[] = 'submenu';
    return $classes;
}
add_filter('nav_menu_submenu_css_class', 'tambah_class_pada_submenu_ul', 10, 3);

function tambah_icon_dropdown_pada_menu($item_output, $item, $depth, $args) {
    if (in_array('menu-item-has-children', $item->classes)) {
        $icon = ' <i class="fa-regular fa-chevron-down"></i>';
        $item_output = preg_replace('/(<a[^>]*>.*?)(<\/a>)/', '$1' . $icon . '$2', $item_output);
    }
    return $item_output;
}
add_filter('walker_nav_menu_start_el', 'tambah_icon_dropdown_pada_menu', 10, 4);

// -----------------------------------------------------------------------------
// Custom comments callback
// -----------------------------------------------------------------------------
function my_theme_custom_comment($comment, $args, $depth) {
    $is_reply = $depth > 1;
    ?>
    <div <?php comment_class($is_reply ? 'single-comment-audience pl--100' : 'single-comment-audience'); ?> id="div-comment-<?php comment_ID(); ?>">
        <div class="author-image">
            <?php
            if (0 != $args['avatar_size']) {
                echo get_avatar($comment, $args['avatar_size'], '', 'Corporate_business');
            }
            ?>
        </div>

        <div class="right-area-commnet">
            <div class="top-area-comment">
                <div class="left">
                    <h6 class="title"><?php echo get_comment_author_link(); ?></h6>
                    <span><?php echo get_comment_date(); ?></span>
                </div>
                <div class="social-link-inner">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>

            <?php if ('0' == $comment->comment_approved) : ?>
                <p class="comment-awaiting-moderation"><?php esc_html_e('Your comment is awaiting moderation.', 'your-theme-text-domain'); ?></p>
            <?php endif; ?>

            <p class="disc"><?php comment_text(); ?></p>

            <?php
            comment_reply_link(array_merge($args, array(
                'add_below'  => 'div-comment',
                'depth'      => $depth,
                'max_depth'  => $args['max_depth'],
                'reply_text' => 'reply',
                'before'     => '',
                'after'      => '',
                'class'      => 'reply-btn'
            )));
            ?>
        </div>
    </div>
    <?php
}

// -----------------------------------------------------------------------------
// Newsletter capture (save to option) + admin page
// -----------------------------------------------------------------------------
function slfd_save_newsletter_email() {
    if (isset($_POST['newsletter_email']) && is_email($_POST['newsletter_email'])) {
        $email = sanitize_email($_POST['newsletter_email']);
        $stored_emails = get_option('slfd_newsletter_list', array());

        if (!in_array($email, $stored_emails)) {
            $stored_emails[] = $email;
            update_option('slfd_newsletter_list', $stored_emails);
        }
    }

    $redirect = isset($_POST['redirect_to']) ? esc_url_raw($_POST['redirect_to']) : home_url('/');
    wp_redirect($redirect);
    exit;
}
add_action('admin_post_nopriv_save_newsletter_email', 'slfd_save_newsletter_email');
add_action('admin_post_save_newsletter_email', 'slfd_save_newsletter_email');

function slfd_newsletter_menu() {
    add_menu_page(
        'Newsletter List',
        'Newsletter List',
        'manage_options',
        'slfd-newsletter-list',
        'slfd_render_newsletter_page',
        'dashicons-email',
        26
    );
}
add_action('admin_menu', 'slfd_newsletter_menu');

function slfd_render_newsletter_page() {
    $emails = get_option('slfd_newsletter_list', array());
    ?>
    <div class="wrap">
        <h1>Newsletter List</h1>
        <?php if (!empty($emails)) : ?>
            <table class="widefat fixed">
                <thead>
                    <tr>
                        <th>Email Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($emails as $email) : ?>
                        <tr>
                            <td><?php echo esc_html($email); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <p>No emails yet.</p>
        <?php endif; ?>
    </div>
    <?php
}

// -----------------------------------------------------------------------------
// Body class helper
// -----------------------------------------------------------------------------
function custom_body_class($classes) {
    if (is_page(10)) {
        $classes[] = 'custom-about-page';
    }
    if (is_page('solution')) {
        $classes[] = 'custom-solution-page';
    }
    return $classes;
}
add_filter('body_class', 'custom_body_class');

// -----------------------------------------------------------------------------
// Google Analytics (Looker Studio) dashboard widget
// -----------------------------------------------------------------------------
add_action('wp_dashboard_setup', 'custom_ga_dashboard_widget');

function custom_ga_dashboard_widget() {
    wp_add_dashboard_widget('custom_ga_dashboard', 'Google Analytics (Looker Studio)', 'custom_ga_dashboard_display');

    // Try to move widget to normal (full-width) if placed in side
    global $wp_meta_boxes;
    if (isset($wp_meta_boxes['dashboard']['side']['core']['custom_ga_dashboard'])) {
        $wp_meta_boxes['dashboard']['normal']['core']['custom_ga_dashboard'] = $wp_meta_boxes['dashboard']['side']['core']['custom_ga_dashboard'];
        unset($wp_meta_boxes['dashboard']['side']['core']['custom_ga_dashboard']);
    }
}

function custom_ga_dashboard_display() {
    ?>
    <div class="ga-dashboard-wrapper">
        <iframe width="600" height="450" src="https://lookerstudio.google.com/embed/reporting/46ba31bf-8261-471d-a926-790514fb3f41/page/1jCYF" frameborder="0" style="border:0" allowfullscreen sandbox="allow-storage-access-by-user-activation allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox"></iframe>
        <p class="ga-dashboard-note">Data diambil dari Google Data Studio (Looker Studio).</p>
    </div>
    <style>
        .ga-dashboard-wrapper iframe { width: 100% !important; height: 800px; border: 0; }
        .ga-dashboard-wrapper { min-height: 820px; }
        .ga-dashboard-note { font-size: 12px; color: #666; margin-top: 10px; }
    </style>
    <?php
}

// Remove unnecessary menus from WordPress Dashboard
function sf_remove_menus() {
    // Hide Comments menu
    //remove_menu_page( 'edit-comments.php' );

    // Hide Tools menu
    remove_menu_page( 'tools.php' );

    // Hide Background submenu under Appearance
    remove_menu_page( 'themes.php?page=custom-background' );

    // Hide Header submenu under Appearance (if supported by theme)
    remove_menu_page( 'themes.php?page=custom-header' );

    // Optional: Hide Block Patterns (Reusable blocks) if not used
    // remove_submenu_page( 'themes.php', 'edit.php?post_type=wp_block' );

    // Optional: Hide Theme Editor under Appearance
    // remove_submenu_page( 'themes.php', 'theme-editor.php' );
}
add_action( 'admin_menu', 'sf_remove_menus', 999 );

