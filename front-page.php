<?php
/**
 * Template Name: Front Page Template
 * Description: High-converting luxury agency front page template.
 *
 * @package DigitalPro
 */

get_header();
?>

<!-- ==========================================================================
     HERO SECTION
     ========================================================================== -->
<section class="relative px-6 sm:px-8 lg:px-12 py-12 md:py-20 lg:py-24 border-b border-[#2A233A]/60 overflow-hidden">
    
    <!-- Background Radial Glows -->
    <div aria-hidden="true" class="absolute top-1/4 right-1/4 w-96 h-96 bg-[#8B5CFF]/10 rounded-full blur-3xl pointer-events-none"></div>
    <div aria-hidden="true" class="absolute bottom-10 left-10 w-80 h-80 bg-[#FF4E9C]/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
        
        <!-- Left Column: Copy & CTA -->
        <div class="lg:col-span-7 flex flex-col items-start z-10">
            
            <!-- Active Clients Badge -->
            <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-[#161026] border border-[rgba(255,0,255,0.3)] mb-8 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-[#FF4E9C] animate-ping"></span>
                <span class="font-display text-[11px] font-bold tracking-widest text-[#C8A6FF] uppercase">
                    45+ ACTIVE CLIENTS IN 07 COUNTRIES
                </span>
            </div>

            <!-- Headline -->
            <h1 class="font-display font-extrabold text-4xl sm:text-6xl xl:text-7xl tracking-tight leading-[0.92] text-[#F4F4F4] uppercase mb-8">
                <span class="block">EFFICIENT</span>
                <span class="block text-gradient-purple-pink my-1">MARKETING</span>
                <span class="block">SOLUTIONS</span>
            </h1>

            <!-- Description -->
            <p class="text-base sm:text-lg text-[#A5A5AE] max-w-xl leading-relaxed mb-10 font-normal">
                We help businesses and personal brands to find their way in the digital space by creating efficient strategies and increasing their online influence.
            </p>

            <!-- Action Buttons Row -->
            <div class="flex flex-wrap items-center gap-4 w-full sm:w-auto">
                <button type="button" class="btn-trigger-contact w-full sm:w-auto px-8 py-4 bg-[#140F24] border border-[rgba(255,0,255,0.4)] text-white text-xs font-bold tracking-widest uppercase rounded hover:border-[#FF4E9C] hover:bg-[#1D1436] transition-all duration-300 shadow-[0_0_20px_rgba(139,92,255,0.2)] hover:shadow-[0_0_30px_rgba(255,78,156,0.4)] flex items-center justify-center gap-3 cursor-pointer group">
                    <span>CONTACT US</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-[#C8A6FF] transition-transform duration-300 group-hover:translate-x-1"></i>
                </button>

                <button type="button" id="btn-open-calculator-hero" class="w-full sm:w-auto px-6 py-4 bg-transparent border border-[#2A233A] text-[#A5A5AE] hover:text-white text-xs font-semibold tracking-wider uppercase rounded hover:border-[#8B5CFF] transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer">
                    <i data-lucide="sparkles" class="w-4 h-4 text-[#FF4E9C]"></i>
                    <span>ESTIMATE ROI</span>
                </button>
            </div>

            <!-- Key Trust Signals -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 mt-14 pt-8 border-t border-[#2A233A]/50 w-full">
                <div>
                    <div class="font-display font-extrabold text-2xl text-white flex items-center gap-1">
                        2.8x
                        <i data-lucide="trending-up" class="w-4 h-4 text-[#FF4E9C]"></i>
                    </div>
                    <div class="text-xs text-[#A5A5AE] uppercase tracking-wider mt-1">Avg. ROAS</div>
                </div>
                <div>
                    <div class="font-display font-extrabold text-2xl text-white">
                        98%
                    </div>
                    <div class="text-xs text-[#A5A5AE] uppercase tracking-wider mt-1">Client Retention</div>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <div class="font-display font-extrabold text-2xl text-white flex items-center gap-1">
                        Full Scope
                        <i data-lucide="shield-check" class="w-4 h-4 text-[#C8A6FF]"></i>
                    </div>
                    <div class="text-xs text-[#A5A5AE] uppercase tracking-wider mt-1">Growth Partner</div>
                </div>
            </div>

        </div>

        <!-- Right Column: Interactive 3D Render Sculpture -->
        <div class="lg:col-span-5 flex justify-center items-center relative hero-3d-wrapper">
            <div id="hero-3d-card" class="relative w-full max-w-md lg:max-w-none aspect-square rounded-2xl p-2 bg-gradient-to-b from-[#1C1433] to-[#0C0914] border border-[rgba(255,0,255,0.25)] shadow-[0_0_60px_rgba(139,92,255,0.2)] transition-transform duration-200 ease-out overflow-hidden group cursor-pointer">
                <!-- Glossy Overlay Frame -->
                <div class="absolute inset-0 bg-gradient-to-tr from-[#8B5CFF]/10 via-transparent to-[#FF4E9C]/10 pointer-events-none rounded-2xl z-10"></div>
                
                <img 
                    src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero_3d_sculpture_1785883049758.jpg' ); ?>" 
                    alt="<?php esc_attr_e( 'DigitalPro 3D Sculpture', 'digitalpro' ); ?>"
                    class="w-full h-full object-cover rounded-xl transition-transform duration-700 group-hover:scale-105"
                />

                <!-- Corner Tech Badges -->
                <div class="absolute top-4 left-4 z-20 px-3 py-1 bg-[#0C0914]/80 backdrop-blur-md rounded border border-[#2A233A] text-[10px] font-mono tracking-widest text-[#C8A6FF]">
                    3D SCULPTURE // 01
                </div>

                <div class="absolute bottom-4 right-4 z-20 px-3 py-1 bg-[#0C0914]/80 backdrop-blur-md rounded border border-[#2A233A] text-[10px] font-mono tracking-widest text-[#A5A5AE] uppercase flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#8B5CFF] animate-pulse"></span>
                    CINEMA 4D RENDER
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ==========================================================================
     ABOUT / PHILOSOPHY SECTION
     ========================================================================== -->
<section id="about" class="px-6 sm:px-8 lg:px-12 py-16 lg:py-24 border-b border-[#2A233A]/60 relative">
    
    <!-- Section Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-4">
        <div>
            <span class="text-xs font-mono tracking-[0.25em] text-[#C8A6FF] uppercase mb-2 block">
                // OUR PHILOSOPHY & VALUES
            </span>
            <h2 class="font-display font-extrabold text-3xl sm:text-5xl lg:text-6xl text-white uppercase tracking-tight">
                DIGITAL<span class="text-gradient-purple-pink"> PRO</span>
            </h2>
        </div>
        <p class="text-xs text-[#A5A5AE] uppercase tracking-widest max-w-xs leading-relaxed">
            Driven by data precision, creative courage, and transparent growth metrics.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        
        <!-- Left Column: Numbered Feature List -->
        <div class="lg:col-span-7 grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="p-6 bg-[#100C1B] rounded-lg border border-[#2A233A] hover:border-[#8B5CFF]/60 transition-all duration-300 group hover:shadow-[0_0_20px_rgba(139,92,255,0.1)] flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-display font-extrabold text-xl text-gradient-purple-pink">01</span>
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#8B5CFF]/40 group-hover:text-[#FF4E9C] transition-colors"></i>
                    </div>
                    <h3 class="font-display font-bold text-lg text-white mb-3 uppercase tracking-wider group-hover:text-[#C8A6FF] transition-colors">
                        EXPERTISE
                    </h3>
                    <p class="text-xs text-[#A5A5AE] leading-relaxed">
                        Our team consists of professionals who have many years of experience in the field of online marketing. We understand all the subtleties and trends of this rapidly changing world.
                    </p>
                </div>
            </div>

            <div class="p-6 bg-[#100C1B] rounded-lg border border-[#2A233A] hover:border-[#8B5CFF]/60 transition-all duration-300 group hover:shadow-[0_0_20px_rgba(139,92,255,0.1)] flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-display font-extrabold text-xl text-gradient-purple-pink">02</span>
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#8B5CFF]/40 group-hover:text-[#FF4E9C] transition-colors"></i>
                    </div>
                    <h3 class="font-display font-bold text-lg text-white mb-3 uppercase tracking-wider group-hover:text-[#C8A6FF] transition-colors">
                        RANGE OF SERVICES
                    </h3>
                    <p class="text-xs text-[#A5A5AE] leading-relaxed">
                        DigitalPro offers a full range of online advertising services so you can find everything you need in one place.
                    </p>
                </div>
            </div>

            <div class="p-6 bg-[#100C1B] rounded-lg border border-[#2A233A] hover:border-[#8B5CFF]/60 transition-all duration-300 group hover:shadow-[0_0_20px_rgba(139,92,255,0.1)] flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-display font-extrabold text-xl text-gradient-purple-pink">03</span>
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#8B5CFF]/40 group-hover:text-[#FF4E9C] transition-colors"></i>
                    </div>
                    <h3 class="font-display font-bold text-lg text-white mb-3 uppercase tracking-wider group-hover:text-[#C8A6FF] transition-colors">
                        EFFECTIVENESS
                    </h3>
                    <p class="text-xs text-[#A5A5AE] leading-relaxed">
                        Our goal is not just to advertise, but to achieve concrete results. We work for your success and are confident in achieving your goals.
                    </p>
                </div>
            </div>

            <div class="p-6 bg-[#100C1B] rounded-lg border border-[#2A233A] hover:border-[#8B5CFF]/60 transition-all duration-300 group hover:shadow-[0_0_20px_rgba(139,92,255,0.1)] flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-display font-extrabold text-xl text-gradient-purple-pink">04</span>
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#8B5CFF]/40 group-hover:text-[#FF4E9C] transition-colors"></i>
                    </div>
                    <h3 class="font-display font-bold text-lg text-white mb-3 uppercase tracking-wider group-hover:text-[#C8A6FF] transition-colors">
                        COMMUNITY OF CLIENTS
                    </h3>
                    <p class="text-xs text-[#A5A5AE] leading-relaxed">
                        We are creating a true community of clients, where the exchange of experience and knowledge contributes to mutual growth and development.
                    </p>
                </div>
            </div>

        </div>

        <!-- Right Column: 3D Torus Sculpture -->
        <div class="lg:col-span-5 flex justify-center items-center">
            <div class="relative w-full max-w-md aspect-square rounded-2xl p-2 bg-gradient-to-b from-[#18112A] to-[#0C0914] border border-[rgba(255,0,255,0.25)] shadow-[0_0_40px_rgba(139,92,255,0.15)] overflow-hidden group">
                <img 
                    src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/about_3d_torus_1785883064467.jpg' ); ?>" 
                    alt="<?php esc_attr_e( 'DigitalPro Torus Sculpture', 'digitalpro' ); ?>"
                    class="w-full h-full object-cover rounded-xl transition-transform duration-700 group-hover:scale-105"
                />
                <div class="absolute bottom-4 left-4 z-20 px-3 py-1 bg-[#0C0914]/80 backdrop-blur-md rounded border border-[#2A233A] text-[10px] font-mono tracking-widest text-[#C8A6FF] uppercase">
                    EXPERTISE CORE // TORUS
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ==========================================================================
     SERVICES SECTION
     ========================================================================== -->
<section id="services" class="px-6 sm:px-8 lg:px-12 py-16 lg:py-24 border-b border-[#2A233A]/60 relative">
    
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-4">
        <div>
            <span class="text-xs font-mono tracking-[0.25em] text-[#C8A6FF] uppercase mb-2 block">
                // CORE CAPABILITIES
            </span>
            <h2 class="font-display font-extrabold text-3xl sm:text-5xl lg:text-6xl text-white uppercase tracking-tight">
                SERVICES
            </h2>
        </div>
        <p class="text-xs text-[#A5A5AE] uppercase tracking-widest max-w-xs leading-relaxed">
            Customized growth engines for high-ambition brands, leaders, and enterprise SaaS.
        </p>
    </div>

    <!-- 3 Equal-Width Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
        
        <!-- Service Card 01 -->
        <div class="group relative bg-[#100C1B] rounded-xl border border-[#2A233A] hover:border-[rgba(255,0,255,0.4)] p-8 flex flex-col justify-between transition-all duration-300 hover:shadow-[0_0_30px_rgba(139,92,255,0.2)] hover:-translate-y-1">
            <div>
                <div class="flex items-start justify-between mb-6">
                    <span class="font-mono text-xs text-[#A5A5AE] uppercase tracking-widest">01</span>
                    <div class="font-display font-black text-6xl lg:text-7xl text-gradient-purple-pink opacity-80 group-hover:scale-110 transition-transform duration-300 leading-none">A</div>
                </div>

                <h3 class="font-display font-extrabold text-xl text-white uppercase mb-4 tracking-tight leading-snug group-hover:text-[#C8A6FF] transition-colors">
                    PROMOTING YOUR PERSONAL BRAND
                </h3>

                <p class="text-xs text-[#A5A5AE] leading-relaxed mb-6 font-normal">
                    We will help you become a recognized authority in your field. Our strategy is based on the fact that your personal brand is built in the most real way, creating a positive reputation and audience trust.
                </p>

                <div class="space-y-2 mb-8 pt-4 border-t border-[#1F1930]">
                    <div class="flex items-center gap-2 text-[11px] text-[#C8A6FF]">
                        <i data-lucide="check" class="w-3 h-3 text-[#FF4E9C] flex-shrink-0"></i>
                        <span>Executive Positioning & Media Strategy</span>
                    </div>
                    <div class="flex items-center gap-2 text-[11px] text-[#C8A6FF]">
                        <i data-lucide="check" class="w-3 h-3 text-[#FF4E9C] flex-shrink-0"></i>
                        <span>Content Architecture & Thought Leadership</span>
                    </div>
                </div>
            </div>

            <div class="space-y-3 pt-4 border-t border-[#1F1930]">
                <button type="button" data-service="PROMOTING YOUR PERSONAL BRAND" class="btn-trigger-service-contact w-full py-3 px-4 bg-[#140F24] border border-[rgba(255,0,255,0.35)] rounded text-xs font-bold tracking-widest uppercase text-white hover:bg-[#1D1436] hover:border-[#FF4E9C] transition-all duration-300 flex items-center justify-between cursor-pointer group/btn">
                    <span>GET STARTED</span>
                    <i data-lucide="arrow-up-right" class="w-4 h-4 text-[#C8A6FF] transition-transform group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5"></i>
                </button>
            </div>
        </div>

        <!-- Service Card 02 -->
        <div class="group relative bg-[#100C1B] rounded-xl border border-[#2A233A] hover:border-[rgba(255,0,255,0.4)] p-8 flex flex-col justify-between transition-all duration-300 hover:shadow-[0_0_30px_rgba(139,92,255,0.2)] hover:-translate-y-1">
            <div>
                <div class="flex items-start justify-between mb-6">
                    <span class="font-mono text-xs text-[#A5A5AE] uppercase tracking-widest">02</span>
                    <div class="font-display font-black text-6xl lg:text-7xl text-gradient-purple-pink opacity-80 group-hover:scale-110 transition-transform duration-300 leading-none">B</div>
                </div>

                <h3 class="font-display font-extrabold text-xl text-white uppercase mb-4 tracking-tight leading-snug group-hover:text-[#C8A6FF] transition-colors">
                    PROMOTION ON SOCIAL MEDIA
                </h3>

                <p class="text-xs text-[#A5A5AE] leading-relaxed mb-6 font-normal">
                    We create advertising strategies that will help your business stand out on social media platforms like Instagram, TikTok, and Facebook, building a community of fans and attracting new clients.
                </p>

                <div class="space-y-2 mb-8 pt-4 border-t border-[#1F1930]">
                    <div class="flex items-center gap-2 text-[11px] text-[#C8A6FF]">
                        <i data-lucide="check" class="w-3 h-3 text-[#FF4E9C] flex-shrink-0"></i>
                        <span>Viral Video & Reel Content Strategy</span>
                    </div>
                    <div class="flex items-center gap-2 text-[11px] text-[#C8A6FF]">
                        <i data-lucide="check" class="w-3 h-3 text-[#FF4E9C] flex-shrink-0"></i>
                        <span>Targeted Meta & TikTok Ad Campaigns</span>
                    </div>
                </div>
            </div>

            <div class="space-y-3 pt-4 border-t border-[#1F1930]">
                <button type="button" data-service="PROMOTION ON SOCIAL MEDIA" class="btn-trigger-service-contact w-full py-3 px-4 bg-[#140F24] border border-[rgba(255,0,255,0.35)] rounded text-xs font-bold tracking-widest uppercase text-white hover:bg-[#1D1436] hover:border-[#FF4E9C] transition-all duration-300 flex items-center justify-between cursor-pointer group/btn">
                    <span>GET STARTED</span>
                    <i data-lucide="arrow-up-right" class="w-4 h-4 text-[#C8A6FF] transition-transform group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5"></i>
                </button>
            </div>
        </div>

        <!-- Service Card 03 -->
        <div class="group relative bg-[#100C1B] rounded-xl border border-[#2A233A] hover:border-[rgba(255,0,255,0.4)] p-8 flex flex-col justify-between transition-all duration-300 hover:shadow-[0_0_30px_rgba(139,92,255,0.2)] hover:-translate-y-1">
            <div>
                <div class="flex items-start justify-between mb-6">
                    <span class="font-mono text-xs text-[#A5A5AE] uppercase tracking-widest">03</span>
                    <div class="font-display font-black text-6xl lg:text-7xl text-gradient-purple-pink opacity-80 group-hover:scale-110 transition-transform duration-300 leading-none">G</div>
                </div>

                <h3 class="font-display font-extrabold text-xl text-white uppercase mb-4 tracking-tight leading-snug group-hover:text-[#C8A6FF] transition-colors">
                    BUSINESS PROMOTION ON GOOGLE
                </h3>

                <p class="text-xs text-[#A5A5AE] leading-relaxed mb-6 font-normal">
                    Ensure your business is visible at the top of Google search results. We run targeted campaigns to attract your target audience and boost your search engine rankings.
                </p>

                <div class="space-y-2 mb-8 pt-4 border-t border-[#1F1930]">
                    <div class="flex items-center gap-2 text-[11px] text-[#C8A6FF]">
                        <i data-lucide="check" class="w-3 h-3 text-[#FF4E9C] flex-shrink-0"></i>
                        <span>High-Intent Google Search & PMax Ads</span>
                    </div>
                    <div class="flex items-center gap-2 text-[11px] text-[#C8A6FF]">
                        <i data-lucide="check" class="w-3 h-3 text-[#FF4E9C] flex-shrink-0"></i>
                        <span>Technical & Editorial SEO Dominance</span>
                    </div>
                </div>
            </div>

            <div class="space-y-3 pt-4 border-t border-[#1F1930]">
                <button type="button" data-service="BUSINESS PROMOTION ON GOOGLE" class="btn-trigger-service-contact w-full py-3 px-4 bg-[#140F24] border border-[rgba(255,0,255,0.35)] rounded text-xs font-bold tracking-widest uppercase text-white hover:bg-[#1D1436] hover:border-[#FF4E9C] transition-all duration-300 flex items-center justify-between cursor-pointer group/btn">
                    <span>GET STARTED</span>
                    <i data-lucide="arrow-up-right" class="w-4 h-4 text-[#C8A6FF] transition-transform group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5"></i>
                </button>
            </div>
        </div>

    </div>
</section>

<!-- ==========================================================================
     CASES CAROUSEL SECTION
     ========================================================================== -->
<section id="cases" class="px-6 sm:px-8 lg:px-12 py-16 lg:py-24 border-b border-[#2A233A]/60 relative">
    
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded bg-[#161026] border border-[#2A233A] mb-3 text-[11px] font-mono text-[#C8A6FF]">
                <i data-lucide="trending-up" class="w-3.5 h-3.5 text-[#FF4E9C]"></i>
                <span>10% OF CLIENTS BECOME REGULAR PARTNERS</span>
            </div>
            <h2 class="font-display font-extrabold text-3xl sm:text-5xl lg:text-6xl text-white uppercase tracking-tight">
                CASES
            </h2>
        </div>

        <!-- Carousel Nav Controls -->
        <div class="flex items-center gap-3">
            <span id="case-counter-display" class="font-mono text-xs text-[#A5A5AE] mr-2">01 / 03</span>
            <button type="button" id="btn-prev-case" class="p-3 bg-[#100C1B] border border-[#2A233A] rounded hover:border-[#8B5CFF] text-[#A5A5AE] hover:text-white transition-colors cursor-pointer" aria-label="Previous Case">
                <i data-lucide="chevron-left" class="w-5 h-5"></i>
            </button>
            <button type="button" id="btn-next-case" class="p-3 bg-[#100C1B] border border-[#2A233A] rounded hover:border-[#8B5CFF] text-[#A5A5AE] hover:text-white transition-colors cursor-pointer" aria-label="Next Case">
                <i data-lucide="chevron-right" class="w-5 h-5"></i>
            </button>
        </div>
    </div>

    <!-- Active Case Container Card -->
    <div id="case-active-card" class="bg-[#100C1B] rounded-xl border border-[rgba(255,0,255,0.35)] p-8 lg:p-12 shadow-[0_0_40px_rgba(139,92,255,0.15)] transition-all duration-500">
        
        <div class="flex flex-wrap items-center justify-between gap-4 pb-8 mb-8 border-b border-[#1F1930]">
            <div>
                <h3 id="case-client-title" class="font-display font-black text-3xl sm:text-4xl text-white uppercase tracking-wider">
                    ECOLINE
                </h3>
                <p id="case-client-category" class="text-xs text-[#A5A5AE] uppercase tracking-widest mt-1">
                    Online store of ecological goods
                </p>
            </div>
            <div id="case-tags-container" class="flex flex-wrap gap-2">
                <span class="px-3 py-1 bg-[#1A132C] border border-[#2A233A] text-[10px] font-mono tracking-wider text-[#C8A6FF] rounded">E-Commerce</span>
                <span class="px-3 py-1 bg-[#1A132C] border border-[#2A233A] text-[10px] font-mono tracking-wider text-[#C8A6FF] rounded">SEO</span>
                <span class="px-3 py-1 bg-[#1A132C] border border-[#2A233A] text-[10px] font-mono tracking-wider text-[#C8A6FF] rounded">Paid Media</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            <!-- Before Card -->
            <div class="p-6 bg-[#0C0914] rounded-lg border border-[#2A233A]">
                <span class="text-[10px] font-mono uppercase tracking-widest text-[#A5A5AE] block mb-2">// BEFORE</span>
                <p id="case-before-text" class="text-sm text-[#A5A5AE] leading-relaxed">
                    Minimal online visibility and stagnant organic sales
                </p>
            </div>

            <!-- After Card -->
            <div class="p-6 bg-[#160E2A] rounded-lg border border-[rgba(255,0,255,0.4)] shadow-[inset_0_0_20px_rgba(139,92,255,0.15)]">
                <span class="text-[10px] font-mono uppercase tracking-widest text-[#FF4E9C] block mb-2 flex items-center gap-1.5">
                    <i data-lucide="bar-chart-2" class="w-3.5 h-3.5"></i> AFTER IMPACT
                </span>
                <p id="case-after-text" class="text-sm font-semibold text-white leading-relaxed mb-4">
                    Increased website traffic by 120%, increased conversion rate by 80%
                </p>

                <div class="flex gap-4">
                    <div id="case-traffic-badge" class="px-3 py-1.5 bg-[#8B5CFF]/20 border border-[#8B5CFF]/50 rounded text-xs font-bold text-[#C8A6FF]">
                        TRAFFIC: +120%
                    </div>
                    <div id="case-conv-badge" class="px-3 py-1.5 bg-[#FF4E9C]/20 border border-[#FF4E9C]/50 rounded text-xs font-bold text-[#FF4E9C]">
                        CONVERSION: +80%
                    </div>
                </div>
            </div>
        </div>

        <!-- Testimonial Quote -->
        <div class="relative pt-6 border-t border-[#1F1930] flex flex-col sm:flex-row items-start gap-4">
            <i data-lucide="quote" class="w-8 h-8 text-[#8B5CFF]/40 flex-shrink-0"></i>
            <div>
                <p id="case-quote-text" class="text-sm sm:text-base text-[#F4F4F4] italic leading-relaxed mb-3">
                    "Cooperation with DigitalPro has taken our business to a new level. Now we don't just sell products, but also support an eco-friendly trend."
                </p>
                <div id="case-author-text" class="text-xs font-bold text-[#C8A6FF] uppercase tracking-wider">
                    — Iryna Nikitina, <span class="text-[#A5A5AE] font-normal">CEO, Ecoline</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Case Selector Thumbnails -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8">
        <button type="button" data-case-index="0" class="btn-select-case p-4 rounded-lg border text-left transition-all cursor-pointer bg-[#18102B] border-[#FF4E9C] shadow-[0_0_15px_rgba(255,78,156,0.2)]">
            <div class="text-[10px] font-mono text-[#A5A5AE] uppercase mb-1">CASE 01</div>
            <div class="font-display font-bold text-sm text-white uppercase">ECOLINE</div>
            <div class="text-[11px] text-[#A5A5AE] truncate mt-0.5">Online store of ecological goods</div>
        </button>

        <button type="button" data-case-index="1" class="btn-select-case p-4 rounded-lg border text-left transition-all cursor-pointer bg-[#100C1B] border-[#2A233A] hover:border-[#8B5CFF]/50">
            <div class="text-[10px] font-mono text-[#A5A5AE] uppercase mb-1">CASE 02</div>
            <div class="font-display font-bold text-sm text-white uppercase">NEOM TECH</div>
            <div class="text-[11px] text-[#A5A5AE] truncate mt-0.5">AI SaaS Platform for Enterprise</div>
        </button>

        <button type="button" data-case-index="2" class="btn-select-case p-4 rounded-lg border text-left transition-all cursor-pointer bg-[#100C1B] border-[#2A233A] hover:border-[#8B5CFF]/50">
            <div class="text-[10px] font-mono text-[#A5A5AE] uppercase mb-1">CASE 03</div>
            <div class="font-display font-bold text-sm text-white uppercase">VELO AUDIO</div>
            <div class="text-[11px] text-[#A5A5AE] truncate mt-0.5">Luxury Acoustic Tech Brand</div>
        </button>
    </div>

</section>

<!-- ==========================================================================
     CONTACT CTA SECTION
     ========================================================================== -->
<section class="px-6 sm:px-8 lg:px-12 py-20 lg:py-28 relative">
    <div class="bg-[#100C1B] rounded-2xl border border-[rgba(255,0,255,0.4)] p-8 sm:p-14 lg:p-20 text-center relative overflow-hidden shadow-[0_0_60px_rgba(139,92,255,0.2)]">
        
        <div aria-hidden="true" class="absolute -top-24 left-1/2 -translate-x-1/2 w-96 h-96 bg-[#8B5CFF]/15 rounded-full blur-3xl pointer-events-none"></div>
        <div aria-hidden="true" class="absolute -bottom-24 left-1/2 -translate-x-1/2 w-96 h-96 bg-[#FF4E9C]/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-3xl mx-auto flex flex-col items-center">
            
            <span class="text-xs font-mono tracking-[0.3em] text-[#C8A6FF] uppercase mb-4 block">
                // READY TO SCALE YOUR BRAND?
            </span>

            <h2 class="font-display font-black text-3xl sm:text-5xl lg:text-6xl text-white uppercase tracking-tight leading-[0.95] mb-6">
                LET'S BEGIN <span class="text-gradient-purple-pink">COOPERATION</span>
            </h2>

            <p class="text-sm sm:text-base text-[#A5A5AE] max-w-xl leading-relaxed mb-10 font-normal">
                Please contact us for cooperation and service details. Our growth strategy team is ready to analyze your brand position and engineer a custom path to market dominance.
            </p>

            <button type="button" class="btn-trigger-contact px-10 py-5 bg-[#140F24] border border-[rgba(255,0,255,0.5)] text-white text-xs font-bold tracking-widest uppercase rounded hover:border-[#FF4E9C] hover:bg-[#1C1433] transition-all duration-300 shadow-[0_0_30px_rgba(139,92,255,0.3)] hover:shadow-[0_0_40px_rgba(255,78,156,0.5)] flex items-center justify-center gap-3 cursor-pointer group scale-105">
                <span>CONTACT US</span>
                <i data-lucide="arrow-right" class="w-4 h-4 text-[#C8A6FF] transition-transform duration-300 group-hover:translate-x-1.5"></i>
            </button>

            <!-- Contact Direct Metadata Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-16 pt-10 border-t border-[#2A233A]/60 w-full text-xs text-[#A5A5AE]">
                <div class="flex items-center justify-center gap-2">
                    <i data-lucide="mail" class="w-4 h-4 text-[#8B5CFF]"></i>
                    <span>cooperation@digitalpro.agency</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                    <i data-lucide="phone" class="w-4 h-4 text-[#FF4E9C]"></i>
                    <span>+1 (800) 492-7019</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                    <i data-lucide="map-pin" class="w-4 h-4 text-[#C8A6FF]"></i>
                    <span>London / Zurich / New York</span>
                </div>
            </div>

        </div>

    </div>
</section>

<?php
get_footer();
