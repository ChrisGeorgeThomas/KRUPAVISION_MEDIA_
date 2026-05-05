<?php
/**
 * CAZE LABS — Main Template File
 */

get_header(); ?>

<main id="cl-main" class="cl-main pt-8 min-h-screen bg-[#0a0a0a]">
    <div class="container mx-auto px-4">
        
        <?php if ( is_home() || is_front_page() ) : ?>
            <header class="mb-12">
                <h1 class="text-3xl font-extrabold tracking-tight text-white mb-2"><?php esc_html_e( 'Latest Releases', 'caze-labs' ); ?></h1>
                <p class="text-white/50 text-sm italic"><?php esc_html_e( 'Handpicked content for KRUPAVISION', 'caze-labs' ); ?></p>
            </header>
        <?php endif; ?>

        <?php if ( have_posts() ) : ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'group relative bg-surface border border-white/5 rounded-xl overflow-hidden hover:scale-[1.02] transition-all duration-300 shadow-2xl' ); ?>>
                        
                        <!-- Thumbnail Area -->
                        <div class="aspect-video bg-black relative">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover group-hover:opacity-60 transition-opacity' ) ); ?>
                            <?php else : ?>
                                <div class="w-full h-full flex items-center justify-center text-white/10 italic text-xs">
                                    <?php esc_html_e( 'No Thumbnail', 'caze-labs' ); ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Play Overlay -->
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                                <div class="w-12 h-12 rounded-full bg-accent flex items-center justify-center shadow-lg transform translate-y-2 group-hover:translate-y-0 transition-transform">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Content Area -->
                        <div class="p-4">
                            <h2 class="text-lg font-bold text-white mb-2 group-hover:text-accent transition-colors truncate">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            
                            <div class="flex items-center text-xs text-white/40 space-x-3 mb-3">
                                <span><?php echo get_the_date(); ?></span>
                                <span class="w-1 h-1 rounded-full bg-white/20"></span>
                                <span><?php echo get_post_type(); ?></span>
                            </div>

                            <div class="text-sm text-white/50 line-clamp-2 mb-4">
                                <?php the_excerpt(); ?>
                            </div>
                        </div>

                        <!-- Hover Background Effect -->
                        <div class="absolute inset-0 border-2 border-accent rounded-xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="mt-12 py-8 border-t border-white/5">
                <?php the_posts_pagination( array(
                    'prev_text' => '<span class="px-4 py-2 bg-surface rounded-full hover:bg-surface-alt transition-colors">&larr; Previous</span>',
                    'next_text' => '<span class="px-4 py-2 bg-surface rounded-full hover:bg-surface-alt transition-colors">Next &rarr;</span>',
                ) ); ?>
            </div>

        <?php else : ?>
            <section class="cl-no-results py-24 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-surface mb-6">
                    <svg class="w-8 h-8 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                </div>
                <h1 class="text-2xl font-bold text-white mb-2"><?php esc_html_e( 'No Videos Found', 'caze-labs' ); ?></h1>
                <p class="text-white/40 max-w-sm mx-auto"><?php esc_html_e( 'We couldn\'t find any videos matching your criteria. Try uploading new content to get started.', 'caze-labs' ); ?></p>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
