<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-[#0a0a0a] text-[#e5e5e5]' ); ?>>
<?php wp_body_open(); ?>

<header class="bg-black/90 backdrop-blur-md sticky top-0 z-50 border-b border-white/10">
    <div class="w-full px-4 md:px-8 lg:px-12 xl:px-16 py-3 flex items-center justify-between gap-6">
        <!-- Site Title / Logo -->
        <div class="flex-shrink-0">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-2xl font-bold tracking-tighter text-accent uppercase whitespace-nowrap">
                <?php bloginfo( 'name' ); ?>
            </a>
        </div>

        <!-- Navigation Menu -->
        <nav class="hidden md:flex items-center space-x-6 flex-grow">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'flex space-x-6 text-sm font-medium',
                'fallback_cb'    => '__return_false',
                'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
            ) );
            ?>
        </nav>

        <!-- Search & Actions -->
        <div class="flex items-center space-x-6 shrink-0">
            <!-- New Features: Aligned Right & Smaller Font -->
            <nav class="hidden sm:flex items-center space-x-6 text-[12px] font-bold uppercase tracking-widest text-white/70">
                <a href="<?php echo esc_url( home_url( '/#watch-later' ) ); ?>" class="hover:text-accent transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Watch Later
                </a>
                <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="hover:text-accent transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    About Us
                </a>

                <!-- Authentication UI -->
                <?php if ( is_user_logged_in() ) : ?>
                    <?php if ( current_user_can( 'manage_options' ) ) : ?>
                        <a href="<?php echo esc_url( admin_url() ); ?>" class="text-accent hover:text-white transition-colors flex items-center">
                            Admin Panel
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="hover:text-accent transition-colors flex items-center">
                        Logout
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url( wp_login_url() ); ?>" class="hover:text-accent transition-colors flex items-center">
                        Sign In
                    </a>
                <?php endif; ?>
            </nav>

            <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative">
                <input type="search" 
                       class="bg-surface border border-white/20 rounded-full px-5 py-2 text-sm focus:outline-none focus:border-accent transition-all w-48 lg:w-72 text-white placeholder-white/40" 
                       placeholder="Search KRUPAVISION..." 
                       value="<?php echo get_search_query(); ?>" 
                       name="s">
                <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-white/40 hover:text-accent transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </form>
        </div>
    </div>
</header>
