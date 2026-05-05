<?php
/**
 * CAZE LABS — Front Page Template
 */

get_header(); ?>

<main id="cl-main" class="cl-main min-h-screen bg-[#0a0a0a]">
    
    <!-- Hero Banner (Netflix Style) -->
    <?php
    $hero_video = new WP_Query( array(
        'post_type'      => 'aiovg_videos',
        'posts_per_page' => 1,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ) );
    if ( $hero_video->have_posts() ) : $hero_video->the_post();
    $hero_post_id = get_the_ID();
    ?>
        <section class="relative h-[80vh] w-full overflow-hidden mb-12">
            <!-- Background Image/Overlay -->
            <div class="absolute inset-0 z-0">
                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'full', array( 'class' => 'w-full h-full object-cover' ) ); ?>
                <?php endif; ?>
                <div class="absolute inset-0 bg-gradient-to-r from-black via-black/60 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a] via-transparent to-transparent"></div>
            </div>

            <!-- Content Area -->
            <div class="relative z-10 w-full px-4 md:px-8 lg:px-12 xl:px-16 h-full flex flex-col justify-center pt-20">
                <div class="max-w-3xl lg:max-w-4xl">
                    <div class="flex items-center space-x-2 text-accent font-black uppercase tracking-widest text-xs mb-4">
                        <span class="w-1.5 h-1.5 bg-accent rounded-full animate-pulse"></span>
                        <span>Most Recent Upload</span>
                    </div>
                    <h1 class="text-3xl md:text-5xl font-extrabold text-white mb-4 drop-shadow-2xl leading-[1.1]"><?php the_title(); ?></h1>
                    <div class="text-base text-white/70 mb-6 line-clamp-2 drop-shadow max-w-2xl">
                        <?php the_excerpt(); ?>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="<?php the_permalink(); ?>" class="bg-white text-black px-8 py-3 rounded font-bold flex items-center hover:bg-white/80 transition-all text-lg">
                            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Play
                        </a>
                        <a href="<?php the_permalink(); ?>" class="bg-white/20 backdrop-blur-md text-white px-8 py-3 rounded font-bold flex items-center hover:bg-white/30 transition-all text-lg">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> More Info
                        </a>
                    </div>
                </div>
            </div>
        </section>
    <?php wp_reset_postdata(); endif; ?>

    <!-- Divine Dashboard (Tabs) -->
    <div class="w-full px-4 md:px-8 lg:px-12 xl:px-16 pb-24 pt-4">
        <?php 
        $current_lang = isset($_COOKIE['user_lang']) && $_COOKIE['user_lang'] === 'ml' ? 'ml' : 'en'; 
        $lang_keyword = $current_lang === 'ml' ? 'MALAYALAM' : 'ENGLISH';
        ?>
        <div class="mb-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8">
                <h2 class="text-3xl font-black text-white tracking-tight flex items-center mb-4 md:mb-0">
                    <span class="w-2 h-8 bg-accent mr-4"></span>
                    Divine Dashboard
                </h2>
                
                <!-- Language Selector -->
                <div class="flex bg-white/5 rounded p-1 mb-2 md:mb-0 border border-white/10">
                    <button onclick="setUserLanguage('en')" class="px-5 py-2 text-sm font-bold uppercase tracking-widest rounded transition-all <?php echo $current_lang === 'en' ? 'bg-accent text-white shadow-lg' : 'text-white/40 hover:text-white'; ?>">
                        English
                    </button>
                    <button onclick="setUserLanguage('ml')" class="px-5 py-2 text-sm font-bold uppercase tracking-widest rounded transition-all <?php echo $current_lang === 'ml' ? 'bg-accent text-white shadow-lg' : 'text-white/40 hover:text-white'; ?>">
                        Malayalam
                    </button>
                </div>
            </div>
            
            <!-- Tabs Navigation -->
            <div class="flex space-x-8 border-b border-white/10 mb-8 overflow-x-auto no-scrollbar">
                <button onclick="switchTab('all')" id="tab-all" class="tab-btn pb-4 text-sm font-bold uppercase tracking-widest text-white border-b-2 border-accent transition-all whitespace-nowrap">
                    All Offerings
                </button>
                <button onclick="switchTab('daily')" id="tab-daily" class="tab-btn pb-4 text-sm font-bold uppercase tracking-widest text-white/40 border-b-2 border-transparent hover:text-white transition-all whitespace-nowrap">
                    Daily Breads
                </button>
                <button onclick="switchTab('trending')" id="tab-trending" class="tab-btn pb-4 text-sm font-bold uppercase tracking-widest text-white/40 border-b-2 border-transparent hover:text-white transition-all whitespace-nowrap">
                    Trending
                </button>
                <button onclick="switchTab('watch-later')" id="tab-watch-later" class="tab-btn pb-4 text-sm font-bold uppercase tracking-widest text-white/40 border-b-2 border-transparent hover:text-white transition-all whitespace-nowrap">
                    Watch Later
                </button>
            </div>

            <!-- Tab Content: All Offerings -->
            <div id="content-all" class="tab-content grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php
                $all_videos = new WP_Query( array(
                    'post_type'      => 'aiovg_videos',
                    'posts_per_page' => 12,
                    's'              => $lang_keyword,
                    'post__not_in'   => array( $hero_post_id ),
                ) );
                if ( $all_videos->have_posts() ) :
                    while ( $all_videos->have_posts() ) : $all_videos->the_post();
                        include locate_template( 'template-parts/video-card.php' );
                    endwhile;
                    wp_reset_postdata();
                else : ?>
                    <p class="text-white/40 italic py-12 text-center col-span-full">No <?php echo ucfirst(strtolower($lang_keyword)); ?> offerings available.</p>
                <?php endif; ?>
            </div>

            <!-- Tab Content: Daily Breads -->
            <div id="content-daily" class="tab-content hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php
                $daily_videos = new WP_Query( array(
                    'post_type'      => 'aiovg_videos',
                    'posts_per_page' => 12,
                    'tax_query'      => array(
                        array(
                            'taxonomy' => 'aiovg_categories',
                            'field'    => 'slug',
                            'terms'    => 'daily-breads',
                        ),
                    ),
                ) );
                if ( $daily_videos->have_posts() ) :
                    while ( $daily_videos->have_posts() ) : $daily_videos->the_post();
                        include locate_template( 'template-parts/video-card.php' );
                    endwhile;
                    wp_reset_postdata();
                else : ?>
                    <p class="text-white/40 italic py-12 text-center col-span-full">No Daily Breads available today. Join us tomorrow.</p>
                <?php endif; ?>
            </div>

            <!-- Tab Content: Trending -->
            <div id="content-trending" class="tab-content hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php
                $trending_videos = new WP_Query( array(
                    'post_type'      => 'aiovg_videos',
                    'posts_per_page' => 4,
                    'orderby'        => 'comment_count',
                    's'              => $lang_keyword,
                    'post__not_in'   => array( $hero_post_id ),
                ) );
                if ( $trending_videos->have_posts() ) :
                    while ( $trending_videos->have_posts() ) : $trending_videos->the_post();
                        include locate_template( 'template-parts/video-card.php' );
                    endwhile;
                    wp_reset_postdata();
                else : ?>
                    <p class="text-white/40 italic py-12 text-center col-span-full">No trending <?php echo ucfirst(strtolower($lang_keyword)); ?> videos yet.</p>
                <?php endif; ?>
            </div>

            <!-- Tab Content: Watch Later -->
            <div id="content-watch-later" class="tab-content hidden">
                <div id="watch-later-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <!-- Populated by JS via local storage -->
                </div>
                <div id="watch-later-empty" class="hidden text-white/40 italic py-12 text-center col-span-full">
                    You haven't added any videos to watch later yet. Click the + button on any video.
                </div>
            </div>
        </div>
    </div>

    <script>
    function setUserLanguage(lang) {
        document.cookie = "user_lang=" + lang + "; path=/; max-age=" + (60*60*24*365);
        window.location.reload();
    }
    
    function switchTab(tab) {
        // Hide all content
        document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
        // Show selected content
        document.getElementById('content-' + tab).classList.remove('hidden');
        
        // Update tab buttons
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('text-white', 'border-accent');
            b.classList.add('text-white/40', 'border-transparent');
        });
        const activeBtn = document.getElementById('tab-' + tab);
        activeBtn.classList.add('text-white', 'border-accent');
        activeBtn.classList.remove('text-white/40', 'border-transparent');
    }
    </script>

</main>

<?php get_footer(); ?>
