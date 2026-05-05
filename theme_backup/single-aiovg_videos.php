<?php
/**
 * The template for displaying single video (AIOVG)
 */

get_header(); ?>

<main id="cl-main" class="cl-main pb-24 min-h-screen bg-[#0a0a0a]">
    <?php while ( have_posts() ) : the_post(); ?>
        
        <!-- Video Player Section -->
        <div class="bg-black py-8 border-b border-white/5">
            <div class="w-full px-4 md:px-8 lg:px-12 xl:px-16">
                <div class="aspect-video w-full max-w-[1600px] mx-auto rounded-xl overflow-hidden shadow-2xl border border-white/10">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>

        <!-- Video Info Section -->
        <div class="w-full px-4 md:px-8 lg:px-12 xl:px-16 mt-12">
            <div class="max-w-[1600px] mx-auto grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <!-- Left Column: Primary Info -->
                <div class="lg:col-span-2">
                    <header class="mb-8">
                        <div class="flex items-center space-x-3 text-accent text-xs font-bold uppercase tracking-widest mb-4">
                            <span>Video Feature</span>
                            <?php 
                            $categories = get_the_terms( get_the_ID(), 'aiovg_categories' );
                            if ( $categories && ! is_wp_error( $categories ) ) : 
                                foreach ( $categories as $category ) : ?>
                                    <span class="px-2 py-0.5 bg-accent/10 border border-accent/20 rounded-md"><?php echo esc_html( $category->name ); ?></span>
                                <?php endforeach;
                            endif; ?>
                        </div>
                        <h1 class="text-4xl lg:text-5xl font-extrabold tracking-tight text-white mb-4"><?php the_title(); ?></h1>
                        
                        <div class="flex items-center space-x-6 text-sm text-white/50">
                            <?php 
                            $views = get_post_meta( get_the_ID(), 'views', true );
                            $views = is_numeric($views) ? (float)$views : 0;
                            ?>
                            <span class="flex items-center"><svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg> <?php echo number_format_i18n( $views ); ?> Views</span>
                            <span><?php echo get_the_date( 'M j, Y' ); ?></span>
                        </div>
                    </header>

                    <div class="prose prose-invert max-w-none text-white/70 leading-relaxed">
                        <?php 
                        // In case the player is injected via the_content, we might want to filter it or show excerpt
                        $excerpt = get_the_excerpt();
                        if ( $excerpt ) {
                            echo wp_kses_post( wpautop( $excerpt ) );
                        }
                        ?>
                    </div>
                    
                    <!-- Comments/Interactions -->
                    <div class="mt-12 pt-8 border-t border-white/5">
                        <div class="flex items-center space-x-4">
                            <?php 
                            $like_count = get_post_meta( get_the_ID(), 'cl_like_count', true ) ?: 0;
                            ?>
                            <button class="cl-like-btn bg-surface hover:bg-surface-alt border border-white/10 px-6 py-2.5 rounded-full text-sm font-bold flex items-center transition-colors" data-video-id="<?php echo get_the_ID(); ?>">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.757c1.27 0 2.053 1.373 1.341 2.454l-11 16c-.633.921-2.072.473-2.072-.644V14H2.243c-1.27 0-2.053-1.373-1.341-2.454l11-16c.633-.921 2.072-.473 2.072.644V10z"></path></svg> 
                                Like <span class="ml-2 bg-white/10 px-2 py-0.5 rounded text-xs cl-like-count"><?php echo esc_html( $like_count ); ?></span>
                            </button>
                            <button class="cl-watch-later-btn single-btn bg-surface hover:bg-surface-alt border border-white/10 px-6 py-2.5 rounded-full text-sm font-bold flex items-center transition-colors hover:text-accent" data-video-id="<?php echo get_the_ID(); ?>">
                                <svg class="w-4 h-4 mr-2 icon-add" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                <svg class="w-4 h-4 mr-2 icon-check hidden text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span class="btn-text">Watch Later</span>
                            </button>
                            
                            <!-- Language Selector Dropdown -->
                            <div class="relative group">
                                <button class="bg-surface hover:bg-surface-alt border border-white/10 px-6 py-2.5 rounded-full text-sm font-bold flex items-center transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path></svg>
                                    <span class="cl-active-lang" id="cl-active-lang-<?php echo get_the_ID(); ?>">English</span>
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                <div class="absolute bottom-full mb-2 left-0 w-48 bg-[#141414] border border-white/10 rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 overflow-hidden">
                                    <div class="p-2 space-y-1">
                                        <button class="w-full text-left px-4 py-2 hover:bg-white/10 rounded-lg text-sm text-white/70 hover:text-white transition-colors" onclick="document.getElementById('cl-active-lang-<?php echo get_the_ID(); ?>').innerText='English'">English (Original)</button>
                                        <button class="w-full text-left px-4 py-2 hover:bg-white/10 rounded-lg text-sm text-white/70 hover:text-white transition-colors" onclick="document.getElementById('cl-active-lang-<?php echo get_the_ID(); ?>').innerText='Hindi'">Hindi (हिंदी)</button>
                                        <button class="w-full text-left px-4 py-2 hover:bg-white/10 rounded-lg text-sm text-white/70 hover:text-white transition-colors" onclick="document.getElementById('cl-active-lang-<?php echo get_the_ID(); ?>').innerText='Malayalam'">Malayalam (മലയാളം)</button>
                                        <button class="w-full text-left px-4 py-2 hover:bg-white/10 rounded-lg text-sm text-white/70 hover:text-white transition-colors" onclick="document.getElementById('cl-active-lang-<?php echo get_the_ID(); ?>').innerText='Tamil'">Tamil (தமிழ்)</button>
                                        <button class="w-full text-left px-4 py-2 hover:bg-white/10 rounded-lg text-sm text-white/70 hover:text-white transition-colors" onclick="document.getElementById('cl-active-lang-<?php echo get_the_ID(); ?>').innerText='Telugu'">Telugu (తెలుగు)</button>
                                    </div>
                                </div>
                            </div>
                            
                            <button class="bg-surface hover:bg-surface-alt border border-white/10 px-6 py-2.5 rounded-full text-sm font-bold flex items-center transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg> Share
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Sidebar / Related -->
                <div class="space-y-8">
                    <section>
                        <h3 class="text-sm font-bold text-white uppercase tracking-widest mb-6 px-1 border-l-2 border-accent ml-[-1px]">&nbsp;&nbsp;Up Next</h3>
                        <div class="space-y-4">
                            <?php
                            $related = new WP_Query( array(
                                'post_type'      => 'aiovg_videos',
                                'posts_per_page' => 4,
                                'post__not_in'   => array( get_the_ID() ),
                                'orderby'        => 'rand',
                            ) );
                            if ( $related->have_posts() ) :
                                while ( $related->have_posts() ) : $related->the_post(); ?>
                                    <a href="<?php the_permalink(); ?>" class="group flex gap-4">
                                        <div class="w-32 aspect-video bg-surface rounded overflow-hidden flex-shrink-0">
                                            <?php the_post_thumbnail( 'medium', array( 'class' => 'w-full h-full object-cover group-hover:scale-110 transition-transform' ) ); ?>
                                        </div>
                                        <div class="flex-grow min-w-0">
                                            <h4 class="text-sm font-bold text-white group-hover:text-accent transition-colors line-clamp-2 mb-1"><?php the_title(); ?></h4>
                                            <div class="text-[10px] text-white/40 uppercase tracking-tight"><?php echo get_the_date( 'M j' ); ?></div>
                                        </div>
                                    </a>
                                <?php endwhile;
                                wp_reset_postdata();
                            endif; ?>
                        </div>
                    </section>
                </div>

            </div>
        </div>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
