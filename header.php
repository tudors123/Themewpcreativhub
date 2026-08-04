<!DOCTYPE html>
<html <?php language_attributes(); ?> class="dark">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-[#09090C] text-[#F4F4F4] antialiased selection:bg-[#8B5CFF] selection:text-white' ); ?>>
<?php wp_body_open(); ?>

<!-- Outer Frame Container -->
<div class="relative min-h-screen bg-[#09090C] text-[#F4F4F4] overflow-x-hidden flex flex-col items-center justify-between py-6 md:py-12 px-2 sm:px-4 md:px-8 select-none">
    
    <!-- Subtle Vignette Background Overlay -->
    <div aria-hidden="true" class="fixed inset-0 vignette-overlay pointer-events-none z-0"></div>

    <!-- Top Giant Decorative Typography -->
    <div aria-hidden="true" class="w-full text-center leading-none tracking-tighter pointer-events-none select-none z-0 mb-[-1.5rem] sm:mb-[-3rem] md:mb-[-5rem] overflow-hidden opacity-90">
        <span class="font-display font-extrabold text-[15vw] lg:text-[18vw] text-gradient-purple-pink inline-block transform scale-y-110">
            MARKETING
        </span>
    </div>

    <!-- Left Vertical Side Text & Rail -->
    <div aria-hidden="true" class="hidden xl:flex fixed left-4 top-1/2 -translate-y-1/2 flex-col items-center gap-8 pointer-events-none z-20 text-[#A5A5AE]/40">
        <div class="w-[1px] h-16 bg-gradient-to-b from-transparent via-[#8B5CFF]/40 to-transparent"></div>
        <span class="-rotate-90 uppercase text-[10px] tracking-[0.4em] font-mono whitespace-nowrap origin-center">
            LANDING PAGE FOR MARKETING AGENCY
        </span>
        <div class="w-[1px] h-16 bg-gradient-to-b from-transparent via-[#FF4E9C]/40 to-transparent"></div>
    </div>

    <!-- Right Vertical Side Text & Rail -->
    <div aria-hidden="true" class="hidden xl:flex fixed right-4 top-1/2 -translate-y-1/2 flex-col items-center gap-8 pointer-events-none z-20 text-[#A5A5AE]/40">
        <div class="w-[1px] h-16 bg-gradient-to-b from-transparent via-[#8B5CFF]/40 to-transparent"></div>
        <span class="rotate-90 uppercase text-[10px] tracking-[0.4em] font-mono whitespace-nowrap origin-center">
            LANDING PAGE FOR MARKETING AGENCY
        </span>
        <div class="w-[1px] h-16 bg-gradient-to-b from-transparent via-[#FF4E9C]/40 to-transparent"></div>
    </div>

    <!-- Centered Main Website Canvas -->
    <main class="relative z-10 w-full max-w-[1440px] bg-[#0C0914]/90 backdrop-blur-sm rounded-lg md:rounded-xl border border-[rgba(139,92,255,0.35)] shadow-[0_0_60px_rgba(139,92,255,0.18)] overflow-hidden transition-all duration-300">
        
        <!-- Header Navigation Bar -->
        <header class="w-full border-b border-[#2A233A]/60 bg-[#0C0914]/90 backdrop-blur-md sticky top-0 z-50 px-6 sm:px-8 lg:px-12 py-4 flex items-center justify-between">
            
            <!-- Brand Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2 group cursor-pointer focus:outline-none">
                <div class="w-7 h-7 bg-gradient-purple-pink rounded flex items-center justify-center font-display font-black text-xs text-black shadow-[0_0_12px_rgba(139,92,255,0.5)] transition-transform duration-300 group-hover:scale-110">
                    DP
                </div>
                <div class="flex flex-col">
                    <span class="font-display font-extrabold text-lg sm:text-xl tracking-tight text-[#F4F4F4] group-hover:text-[#C8A6FF] transition-colors">
                        <?php bloginfo( 'name' ); ?><span class="text-[#FF4E9C]">°</span>
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => 'nav',
                    'container_class'=> 'hidden md:flex items-center gap-8 text-xs font-medium tracking-wider text-[#A5A5AE]',
                    'menu_class'     => 'flex gap-8 uppercase',
                    'fallback_cb'    => 'digitalpro_default_menu',
                ) );
            } else {
                digitalpro_default_menu();
            }
            ?>

            <!-- Header Action Controls -->
            <div class="flex items-center gap-3">
                <!-- Sound Ambient Toggle Button -->
                <button type="button" id="btn-sound-toggle" title="Toggle Ambient Audio" class="hidden sm:flex items-center justify-center w-8 h-8 rounded border border-[#2A233A] text-[#A5A5AE] hover:text-white hover:border-[#8B5CFF] transition-colors cursor-pointer">
                    <i data-lucide="volume-x" id="sound-icon-off" class="w-4 h-4"></i>
                    <i data-lucide="volume-2" id="sound-icon-on" class="w-4 h-4 text-[#FF4E9C] hidden"></i>
                </button>

                <!-- Primary Header CTA Button -->
                <button type="button" id="btn-header-contact" class="btn-trigger-contact relative inline-flex items-center justify-center px-4 py-2 text-xs font-semibold tracking-wider text-white uppercase bg-[#140F24] border border-[rgba(255,0,255,0.4)] rounded transition-all duration-300 hover:border-[#FF4E9C] hover:bg-[#1C1433] hover:shadow-[0_0_20px_rgba(255,78,156,0.3)] active:scale-95 cursor-pointer group">
                    <span class="flex items-center gap-1.5">
                        GET STARTED
                        <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 text-[#C8A6FF]"></i>
                    </span>
                </button>

                <!-- Mobile Menu Button -->
                <button type="button" id="btn-mobile-toggle" class="md:hidden p-2 text-[#A5A5AE] hover:text-white cursor-pointer focus:outline-none" aria-label="Toggle Navigation">
                    <i data-lucide="menu" id="mobile-menu-icon" class="w-6 h-6"></i>
                    <i data-lucide="x" id="mobile-close-icon" class="w-6 h-6 hidden"></i>
                </button>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div id="mobile-drawer" class="hidden md:hidden absolute top-full left-0 w-full bg-[#0C0914] border-b border-[#2A233A] p-6 flex-col gap-4 text-sm font-medium tracking-wider shadow-2xl z-50">
                <a href="#about" class="mobile-nav-link text-left text-[#A5A5AE] hover:text-white py-2 border-b border-[#1F1930] block">EXPERTISE</a>
                <a href="#services" class="mobile-nav-link text-left text-[#A5A5AE] hover:text-white py-2 border-b border-[#1F1930] block">SERVICES</a>
                <a href="#cases" class="mobile-nav-link text-left text-[#A5A5AE] hover:text-white py-2 border-b border-[#1F1930] block">CASES</a>
                <button type="button" id="btn-open-calculator-mobile" class="text-left text-[#C8A6FF] hover:text-white py-2 flex items-center justify-between border-b border-[#1F1930] w-full">
                    <span>ROI ESTIMATOR</span>
                    <i data-lucide="sparkles" class="w-4 h-4 text-[#FF4E9C]"></i>
                </button>
                <button type="button" class="btn-trigger-contact w-full mt-2 py-3 bg-gradient-purple-pink text-white font-bold text-xs uppercase tracking-widest rounded text-center">
                    GET STARTED NOW
                </button>
            </div>

        </header>
