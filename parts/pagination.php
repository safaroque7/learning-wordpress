<?php
// ============================
// Bootstrap 4 styled pagination
// ============================

global $wp_query;

// যদি only one page আছে, কিছু করার দরকার নেই
if ( $wp_query->max_num_pages <= 1 ) {
    return;
}

$big = 999999999; // need an unlikely integer

$pages = paginate_links( array(
    'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
    'format'    => '?paged=%#%',
    'current'   => max( 1, get_query_var( 'paged' ) ),
    'total'     => $wp_query->max_num_pages,
    'type'      => 'array', // array তে পেতে হবে যাতে আমরা প্রতিটি আইটেম কাস্টম করে পারি
    'prev_text' => '&laquo; আগের',
    'next_text' => 'পরের &raquo;',
    'mid_size'  => 1,
) );

if ( is_array( $pages ) ) {
    echo '<nav aria-label="Page navigation">';
    // আপনি চাইলে justify-content-center সরাতে পারেন
    echo '<ul class="pagination justify-content-center">';

    foreach ( $pages as $page ) {
        // current পেজ চিহ্নিত করা (WP paginate links এ current ক্লাস থাকে 'current' ক্লাস হিসেবে)
        $is_current = strpos( $page, 'current' ) !== false;

        // dots (যেগুলো সাধারণত ... হিসেবে আসে) সনাক্ত করতে পারেন
        $is_dots = strpos( $page, 'dots' ) !== false || strpos( $page, '…' ) !== false;

        // WP এর default ক্লাস 'page-numbers' কে 'page-link' এ রূপান্তর
        // (এভাবে <a class="page-link" href="...">...</a>)
        $page = str_replace( 'page-numbers', 'page-link', $page );

        // যদি <span class="page-link">...</span> থাকে (non-link current) এটাও একইভাবে রেখে দিন
        $page = str_replace( '<span class="page-link current">', '<a class="page-link current" href="#">', $page );
        $page = str_replace( '</span>', '</a>', $page );

        // LI ক্লাস সেট করুন
        $li_class = 'page-item';
        if ( $is_current ) {
            $li_class .= ' active';
        }
        if ( $is_dots ) {
            $li_class .= ' disabled';
            // dots এর ক্ষেত্রে anchor ট্যাগ না থাকলে আমরা <a class="page-link">…</a> বানাবো
            if ( strpos( $page, '<a' ) === false ) {
                $page = '<a class="page-link" href="#">' . trim( strip_tags( $page ) ) . '</a>';
            }
        }

        echo '<li class="' . esc_attr( $li_class ) . '">' . $page . '</li>';
    }

    echo '</ul>';
    echo '</nav>';
}