<?php
// diag.php
require_once 'c:/xampp/htdocs/wordpress/wp-load.php';

echo "--- AIOVG VIDEOS DUMP ---\n";
$videos = new WP_Query(array(
    'post_type' => 'aiovg_videos',
    'posts_per_page' => -1,
    'post_status' => 'any',
));

if ($videos->have_posts()) {
    while ($videos->have_posts()) {
        $videos->the_post();
        $id = get_the_ID();
        $title = get_the_title();
        $vimeo = get_post_meta($id, 'vimeo', true);
        echo "ID: $id | Title: $title | Vimeo: $vimeo\n";
    }
} else {
    echo "No videos found.\n";
}
?>
