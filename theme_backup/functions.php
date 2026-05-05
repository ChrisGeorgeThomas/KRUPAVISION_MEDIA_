<?php
/**
 * CAZE LABS functions and definitions
 */

/**
 * Vimeo Auto-Sync Engine
 */
class CL_Vimeo_Sync {
    private $access_token = '85352415d76e1e78abdc909d9a16e641';
    private $user_id      = 'user257363321';
    
    public function __construct() {
        add_action( 'init', array( $this, 'maybe_sync_on_load' ) );
    }

    public function maybe_sync_on_load() {
        if ( is_admin() || wp_doing_ajax() ) return;
        
        // Very short cache to avoid hammering Vimeo on spam-refresh
        if ( get_transient('cl_vimeo_sync_last_run') ) return;
        set_transient('cl_vimeo_sync_last_run', true, 5); // 5 seconds

        $this->sync_videos();
    }

    public function sync_videos( $echo = false ) {
        if ( empty( $this->access_token ) || strpos($this->access_token, 'XXXX') !== false ) {
            if ($echo) error_log("Vimeo Sync: Invalid token.");
            return;
        }

        $url = "https://api.vimeo.com/users/{$this->user_id}/videos";
        $response = wp_remote_get( $url, array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $this->access_token,
            )
        ) );

        if ( is_wp_error( $response ) ) {
            if ($echo) error_log("Vimeo API Error: " . $response->get_error_message());
            return;
        }

        $body = wp_remote_retrieve_body( $response );
        $data = json_decode( $body );
        
        if ( ! isset( $data->data ) ) return;

        foreach ( $data->data as $video ) {
            $this->import_video( $video );
        }
    }

    private function import_video( $vimeo_video ) {
        $vimeo_url = rtrim( $vimeo_video->link, '/' );
        
        $existing = new WP_Query( array(
            'post_type'        => 'aiovg_videos',
            'post_status'      => 'any',
            'posts_per_page'   => 1,
            'suppress_filters' => true, // Crucial: Bypass language filters
            'meta_query'       => array(
                array(
                    'key'     => 'vimeo',
                    'value'   => array( $vimeo_url, $vimeo_url . '/' ),
                    'compare' => 'IN',
                )
            )
        ) );

        if ( $existing->have_posts() ) {
            $existing->the_post();
            $post_id = get_the_ID();
            
            wp_update_post( array(
                'ID'           => $post_id,
                'post_title'   => $vimeo_video->name,
                'post_content' => $vimeo_video->description,
            ) );
            
            if ( ! empty( $vimeo_video->pictures->sizes ) ) {
                $image_url = end( $vimeo_video->pictures->sizes )->link;
                update_post_meta( $post_id, 'image', $image_url );
            }
            wp_reset_postdata();
            return;
        }

        $post_id = wp_insert_post( array(
            'post_title'   => $vimeo_video->name,
            'post_content' => $vimeo_video->description,
            'post_status'  => 'publish',
            'post_type'    => 'aiovg_videos',
        ) );

        if ( $post_id ) {
            update_post_meta( $post_id, 'type', 'vimeo' );
            update_post_meta( $post_id, 'vimeo', $vimeo_url );
            if ( ! empty( $vimeo_video->pictures->sizes ) ) {
                $image_url = end( $vimeo_video->pictures->sizes )->link;
                update_post_meta( $post_id, 'image', $image_url );
            }
        }
    }
}

// Theme Setup
function caze_labs_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
    
    register_nav_menus( array(
        'primary' => 'Primary Menu',
    ) );
}
add_action( 'after_setup_theme', 'caze_labs_setup' );

function caze_labs_scripts() {
    wp_enqueue_script( 'tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false );
    wp_enqueue_style( 'caze-labs-style', get_stylesheet_uri(), array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'caze_labs_scripts' );

function caze_labs_add_tailwind_config() {
    ?>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              accent: '#e50914',
              surface: '#141414',
              'surface-alt': '#1f1f1f',
            }
          }
        }
      }
    </script>
    <?php
}
add_action( 'wp_head', 'caze_labs_add_tailwind_config' );

/**
 * AIOVG Template Override
 */
function cl_aiovg_load_template($template) {
    if (strpos($template, 'single-video.php') !== false) {
        $theme_template = get_template_directory() . '/all-in-one-video-gallery/single-video.php';
        if (file_exists($theme_template)) {
            return $theme_template;
        }
    }
    return $template;
}
add_filter('aiovg_load_template', 'cl_aiovg_load_template');

new CL_Vimeo_Sync();

/**
 * Handle Watch Later AJAX request
 */
add_action( 'wp_ajax_get_watch_later_videos', 'cl_get_watch_later_videos' );
add_action( 'wp_ajax_nopriv_get_watch_later_videos', 'cl_get_watch_later_videos' );

function cl_get_watch_later_videos() {
    $ids = isset($_POST['video_ids']) ? array_map('intval', $_POST['video_ids']) : array();
    
    if ( empty( $ids ) ) {
        wp_die();
    }

    // The 'pre_get_posts' filter cl_apply_language_cookie_filter 
    // will automatically handle language filtering for this query.
    $wl_query = new WP_Query( array(
        'post_type'      => 'aiovg_videos',
        'post__in'       => $ids,
        'orderby'        => 'post__in', 
        'posts_per_page' => -1,
    ) );

    if ( $wl_query->have_posts() ) {
        while ( $wl_query->have_posts() ) {
            $wl_query->the_post();
            include locate_template( 'template-parts/video-card.php' );
        }
        wp_reset_postdata();
    }
    
    wp_die();
}

/**
 * Handle Like AJAX request
 */
add_action( 'wp_ajax_cl_toggle_like', 'cl_toggle_like' );
add_action( 'wp_ajax_nopriv_cl_toggle_like', 'cl_toggle_like' );

function cl_toggle_like() {
    $video_id = isset($_POST['video_id']) ? intval($_POST['video_id']) : 0;
    $type = isset($_POST['type']) ? sanitize_text_field($_POST['type']) : 'like';

    if ( $video_id ) {
        $count = (int) get_post_meta($video_id, 'cl_like_count', true);
        if ($type === 'like') {
            $count++;
        } else {
            $count = max(0, $count - 1);
        }
        update_post_meta($video_id, 'cl_like_count', $count);
        echo $count;
    }
    wp_die();
}

/**
 * Global Language Filtering based on Cookie
 */
function cl_filter_by_title_language_global( $where, $wp_query ) {
    global $wpdb;
    $lang = $wp_query->get( 'cl_lang_filter' );
    if ( $lang ) {
        $where .= " AND " . $wpdb->posts . ".post_title LIKE '%" . esc_sql( $wpdb->esc_like( $lang ) ) . "%'";
    }
    return $where;
}
add_filter( 'posts_where', 'cl_filter_by_title_language_global', 10, 2 );

function cl_apply_language_cookie_filter( $query ) {
    if ( ! is_admin() && $query->get('post_type') === 'aiovg_videos' ) {
        $current_lang = isset($_COOKIE['user_lang']) && $_COOKIE['user_lang'] === 'ml' ? 'ml' : 'en';
        $lang_keyword = $current_lang === 'ml' ? 'MALAYALAM' : 'ENGLISH';
        $query->set('cl_lang_filter', $lang_keyword);
    }
}
add_action( 'pre_get_posts', 'cl_apply_language_cookie_filter' );
