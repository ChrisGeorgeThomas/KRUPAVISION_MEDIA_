<?php
/**
 * Single Video Page (Override)
 */
?>
<div class="aiovg aiovg-single-video bg-[#0a0a0a] text-white">
    <!-- Player -->
    <div class="aiovg-player-container rounded-xl overflow-hidden shadow-2xl border border-white/10">
        <?php the_aiovg_player( $post->ID ); ?>
    </div>

    <!-- Description -->
    <div class="aiovg-description mt-8 text-white/70 leading-relaxed">
        <?php echo apply_filters( 'aiovg_the_content', $content, $post->ID ); ?>
    </div>
    
    <!-- Meta informations -->
    <?php    
    $views_count = get_post_meta( get_the_ID(), 'views', true );
    $views_count = is_numeric($views_count) ? (float)$views_count : 0;
    ?>

    <div class="flex items-center space-x-6 mt-6 text-sm text-white/50 border-t border-white/5 pt-6">
        <span class="flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" width="16" height="16" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mr-2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
            <?php echo number_format_i18n( $views_count ); ?> Views
        </span>
        <span><?php echo get_the_date(); ?></span>
    </div>
    </div>
    
    <!-- Video Resume Script (Vimeo + Cookies) -->
    <script src="https://player.vimeo.com/api/player.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var playerContainer = document.querySelector('.aiovg-player-container');
        var iframe = playerContainer ? playerContainer.querySelector('iframe') : null;
        
        if (iframe && iframe.src.indexOf('vimeo.com') !== -1) {
            var player = new Vimeo.Player(iframe);
            var videoId = <?php echo (int) $post->ID; ?>;
            var cookieName = 'cl_resume_time_' + videoId;
            
            // Function to get cookie
            function getCookie(name) {
                var value = "; " + document.cookie;
                var parts = value.split("; " + name + "=");
                if (parts.length === 2) return parts.pop().split(";").shift();
                return null;
            }
            
            // Function to set cookie (expires in 30 days)
            function setCookie(name, value) {
                var exdate = new Date();
                exdate.setDate(exdate.getDate() + 30);
                document.cookie = name + "=" + value + "; path=/; expires=" + exdate.toUTCString();
            }

            // Check if there is a saved time
            var savedTime = getCookie(cookieName);
            if (savedTime) {
                savedTime = parseFloat(savedTime);
                if (savedTime > 2) { // Only ask if past the first 2 seconds
                    setTimeout(function() {
                        if (confirm('Would you like to resume this video from where you left off?')) {
                            player.setCurrentTime(savedTime).then(function() {
                                player.play(); // Auto-play if they clicked yes
                            }).catch(function(error) {
                                console.log("Error seeking:", error);
                            });
                        } else {
                            // If they decline, remove the cookie to start fresh
                            document.cookie = cookieName + "=; path=/; expires=Thu, 01 Jan 1970 00:00:01 GMT";
                        }
                    }, 500); // slight delay to ensure UI is ready
                }
            }
            
            // Save time periodically
            player.on('timeupdate', function(data) {
                setCookie(cookieName, data.seconds);
            });

            // Clear time on finish
            player.on('ended', function() {
                document.cookie = cookieName + "=; path=/; expires=Thu, 01 Jan 1970 00:00:01 GMT";
            });
        }
    });
    </script>
</div>
