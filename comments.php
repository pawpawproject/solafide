<?php
/**
 * Template untuk menampilkan seluruh area komentar, termasuk daftar dan form.
 *
 * @package Your_Theme_Name
 */

// Jangan jalankan jika post dilindungi password.
if (post_password_required()) {
    return;
}
?>

<section id="respond">

<div id="comments" class="comments-area">

    <!-- ====================================================== -->
    <!-- BAGIAN 1: TAMPILAN DAFTAR KOMENTAR                     -->
    <!-- ====================================================== -->
    <?php if (have_comments()) : ?>
    
        <div class="comment-area-main-wrapper mt--30 XX">
            <h3 class="title">
                <?php
                // Judul dinamis: "Comment (1)" atau "Comments (5)"
                $comment_count = get_comments_number();
                printf(
                    /* translators: 1: number of comments. */
                    esc_html(_nx('Comment (%1$s)', 'Comments (%1$s)', $comment_count, 'comments title', 'slfd')),
                    esc_html(number_format_i18n($comment_count))
                );
                ?>
            </h3>

            <?php
            // Memulai perulangan untuk menampilkan setiap komentar
            wp_list_comments(array(
                'style'       => 'div', // Menggunakan <div>, bukan <ul> atau <ol>
                'short_ping'  => true,
                'avatar_size' => 60,   // Ukuran avatar dalam pixel
                'callback'    => 'my_theme_custom_comment' // Panggil fungsi yang kita buat di functions.php
            ));
            ?>

    <?php
        // Tampilkan navigasi komentar jika diperlukan
        the_comments_navigation();

        // Tampilkan pesan jika komentar ditutup tapi sudah ada komentar.
        if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) :
    ?>
        <p class="no-comments"><?php esc_html_e('Comments are closed.', 'slfd'); ?></p>
    <?php
        endif;

    endif; // Akhir dari if (have_comments()).
    ?>


    <!-- ====================================================== -->
    <!-- BAGIAN 2: TAMPILAN FORM KOMENTAR                       -->
    <!-- ====================================================== -->
    <?php
    // Hanya tampilkan form jika komentar diizinkan (terbuka)
    if (comments_open()) :

        $commenter = wp_get_current_commenter();
        $req       = get_option('require_name_email');
        $aria_req  = ($req ? " aria-required='true'" : '');

        // Argumen untuk mengkustomisasi form komentar
        $comment_form_args = array(
            'class_form'           => 'blog-details-form',
            'title_reply'          => esc_html__('Share Your Thoughts', 'slfd'),
            'title_reply_before'   => '<h4 class="title">',
            'title_reply_after'    => '</h4>',
            'comment_notes_before' => '<div class="single-input"><span class="subtitle">' . esc_html__('We’d love to hear your perspective. Leave a comment and join the conversation.', 'slfd') . '</span></div>',
            'comment_notes_after'  => '',

            // Mengatur ulang urutan field: Name, Email, lalu Message
            'fields' => array(
                'author' => '<div class="single-input"><label for="author">' . esc_html__('Your Name', 'slfd') . '</label><input id="author" name="author" type="text" placeholder="' . esc_attr__('Name', 'slfd') . '" value="' . esc_attr($commenter['comment_author']) . '"' . $aria_req . ' /></div>',
                'email'  => '<div class="single-input"><label for="email">' . esc_html__('Your Email', 'slfd') . '</label><input id="email" name="email" type="email" placeholder="' . esc_attr__('Email', 'slfd') . '" value="' . esc_attr($commenter['comment_author_email']) . '"' . $aria_req . ' /></div>',
            ),
            'comment_field' => '<label for="comment">' . esc_html_x('Message', 'noun', 'slfd') . '</label><textarea id="comment" name="comment" placeholder="' . esc_attr__('Message here..', 'slfd') . '" aria-required="true"></textarea>',
            
            // Mengganti tombol submit dengan struktur <a> kustom
            'submit_button' => '
                <a class="tmp-btn hover-icon-reverse radius-round w-100" href="#" onclick="event.preventDefault(); this.closest(\'form\').submit();">
                    <span class="icon-reverse-wrapper">
                        <span class="btn-text">' . esc_html__('Submit Now', 'slfd') . '</span>
                        <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                        <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                    </span>
                </a>',
            'submit_field'  => '<div class="blog-submit-btn mt--40"><div class="tmp-button-here">%1$s %2$s</div></div>',
        );
        ?>

        <!-- Wrapper utama untuk form -->
        <div class="blog-details-form-wrapper tmponhover FF">
            <?php comment_form($comment_form_args); ?>
        </div>

    <?php endif; // Akhir dari if (comments_open()) ?>

</div><!-- #comments -->

<section>