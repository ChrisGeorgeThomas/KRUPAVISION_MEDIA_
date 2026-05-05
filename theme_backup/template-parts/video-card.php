<article class="group cursor-pointer">
    <div class="relative aspect-video rounded-md overflow-hidden bg-surface mb-3 ring-1 ring-white/10 group-hover:ring-accent group-hover:scale-105 transition-all duration-300">
        <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover' ) ); ?>
        <?php else: ?>
            <div class="w-full h-full flex items-center justify-center bg-surface-alt">
                <svg class="w-12 h-12 text-white/10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
            </div>
        <?php endif; ?>
        <!-- Play Overlay -->
        <a href="<?php the_permalink(); ?>" class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
            <div class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm border border-white/40 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            </div>
        </a>
        
        <!-- Watch Later Button -->
        <button class="cl-watch-later-btn absolute top-2 right-2 p-2 bg-black/60 hover:bg-accent rounded-full text-white opacity-0 group-hover:opacity-100 transition-all z-10" data-video-id="<?php echo get_the_ID(); ?>" title="Watch Later">
            <svg class="w-4 h-4 icon-add" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <svg class="w-4 h-4 icon-check hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </button>

        <!-- Duration Badge -->
        <div class="absolute bottom-2 right-2 px-1.5 py-0.5 bg-black/80 text-[10px] font-bold text-white rounded pointer-events-none">
            <?php echo get_post_meta( get_the_ID(), 'duration', true ) ?: '04:20'; ?>
        </div>
    </div>
    <div class="flex flex-col">
        <h3 class="text-base font-bold text-white group-hover:text-accent transition-colors line-clamp-2 leading-snug"><?php the_title(); ?></h3>
        <?php
        $terms = get_the_terms( get_the_ID(), 'aiovg_categories' );
        $cat_name = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Video';
        ?>
        <p class="text-[13px] text-white/50 mt-1.5"><?php echo get_the_date('M j, Y'); ?> • <?php echo esc_html( $cat_name ); ?></p>
    </div>
</article>
