<?php
/**
 * DigitalPro Agency Footer Template
 *
 * @package DigitalPro
 */
?>

        <!-- Footer Section -->
        <footer class="w-full border-t border-[#2A233A]/60 px-6 sm:px-8 lg:px-12 py-8 bg-[#0C0914] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-mono text-[#A5A5AE]">
            
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-[#8B5CFF]"></div>
                <span class="font-display font-bold text-white tracking-widest uppercase">
                    <?php bloginfo( 'name' ); ?>°
                </span>
                <span class="text-[#A5A5AE]/60">© <?php echo date( 'Y' ); ?> ALL RIGHTS RESERVED</span>
            </div>

            <div class="flex items-center gap-6">
                <a href="#about" class="hover:text-white transition-colors">EXPERTISE</a>
                <a href="#services" class="hover:text-white transition-colors">SERVICES</a>
                <a href="#cases" class="hover:text-white transition-colors">CASES</a>
            </div>

            <div class="text-[10px] tracking-widest text-[#A5A5AE]/50 uppercase">
                SWISS EDITORIAL // LUXURY MINIMALISM
            </div>

        </footer>

    </main><!-- /#main canvas -->

    <!-- Bottom Giant Decorative Typography -->
    <div aria-hidden="true" class="w-full text-center leading-none tracking-tighter pointer-events-none select-none z-0 mt-[-1.5rem] sm:mt-[-3rem] md:mt-[-5rem] overflow-hidden opacity-90">
        <span class="font-display font-extrabold text-[15vw] lg:text-[18vw] text-gradient-purple-pink inline-block transform scale-y-110">
            AGENCY
        </span>
    </div>

</div><!-- /.relative outer frame -->

<!-- ==========================================================================
     INTERACTIVE MODALS
     ========================================================================== -->

<!-- Contact Inquiry Modal -->
<div id="contact-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/80 backdrop-blur-md">
    <div class="relative w-full max-w-2xl bg-[#0C0914] border border-[rgba(255,0,255,0.4)] rounded-xl p-6 sm:p-10 shadow-[0_0_60px_rgba(139,92,255,0.3)] overflow-hidden">
        
        <!-- Close Button -->
        <button type="button" id="btn-close-contact-modal" class="absolute top-4 right-4 p-2 text-[#A5A5AE] hover:text-white rounded-full hover:bg-[#1F1930] transition-colors cursor-pointer">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <!-- Form View -->
        <div id="contact-form-wrapper">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded bg-[#161026] border border-[#2A233A] mb-4 text-[11px] font-mono text-[#C8A6FF]">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#FF4E9C]"></i>
                <span>DIRECT INQUIRY // DIGITALPRO</span>
            </div>

            <h3 class="font-display font-extrabold text-2xl sm:text-4xl text-white uppercase tracking-tight mb-2">
                LET'S BEGIN COOPERATION
            </h3>

            <p class="text-xs sm:text-sm text-[#A5A5AE] mb-8">
                Please contact us for cooperation and service details.
            </p>

            <form id="digitalpro-contact-form" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-mono text-[#A5A5AE] uppercase mb-1">Your Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Alex Mercer" class="w-full bg-[#140F24] border border-[#2A233A] focus:border-[#FF4E9C] focus:outline-none rounded px-4 py-2.5 text-xs text-white placeholder-[#5A5568]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono text-[#A5A5AE] uppercase mb-1">Work Email *</label>
                        <input type="email" name="email" required placeholder="alex@company.com" class="w-full bg-[#140F24] border border-[#2A233A] focus:border-[#FF4E9C] focus:outline-none rounded px-4 py-2.5 text-xs text-white placeholder-[#5A5568]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-mono text-[#A5A5AE] uppercase mb-1">Company / Brand Name</label>
                        <input type="text" name="company" placeholder="e.g. Acme Corp" class="w-full bg-[#140F24] border border-[#2A233A] focus:border-[#FF4E9C] focus:outline-none rounded px-4 py-2.5 text-xs text-white placeholder-[#5A5568]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono text-[#A5A5AE] uppercase mb-1">Primary Service</label>
                        <select name="service" id="modal-service-select" class="w-full bg-[#140F24] border border-[#2A233A] focus:border-[#FF4E9C] focus:outline-none rounded px-4 py-2.5 text-xs text-white">
                            <option value="PROMOTING YOUR PERSONAL BRAND">PROMOTING YOUR PERSONAL BRAND</option>
                            <option value="PROMOTION ON SOCIAL MEDIA">PROMOTION ON SOCIAL MEDIA</option>
                            <option value="BUSINESS PROMOTION ON GOOGLE">BUSINESS PROMOTION ON GOOGLE</option>
                            <option value="FULL-STACK GROWTH STRATEGY">FULL-STACK GROWTH STRATEGY</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-mono text-[#A5A5AE] uppercase mb-2">Monthly Marketing Budget</label>
                    <input type="hidden" name="budget" id="input-selected-budget" value="$5k - $15k / mo">
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" data-budget="$5k - $15k" class="btn-budget-option py-2 px-3 rounded text-[11px] font-mono transition-colors cursor-pointer border bg-[#1C1433] border-[#FF4E9C] text-white font-bold">$5k - $15k</button>
                        <button type="button" data-budget="$15k - $50k" class="btn-budget-option py-2 px-3 rounded text-[11px] font-mono transition-colors cursor-pointer border bg-[#140F24] border-[#2A233A] text-[#A5A5AE] hover:text-white">$15k - $50k</button>
                        <button type="button" data-budget="$50k+" class="btn-budget-option py-2 px-3 rounded text-[11px] font-mono transition-colors cursor-pointer border bg-[#140F24] border-[#2A233A] text-[#A5A5AE] hover:text-white">$50k+</button>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-mono text-[#A5A5AE] uppercase mb-1">Project Details / Goals</label>
                    <textarea name="message" rows="3" placeholder="Tell us about your brand goals, target timeline, or existing baseline metrics..." class="w-full bg-[#140F24] border border-[#2A233A] focus:border-[#FF4E9C] focus:outline-none rounded px-4 py-2.5 text-xs text-white placeholder-[#5A5568] resize-none"></textarea>
                </div>

                <button type="submit" id="btn-submit-inquiry" class="w-full py-3.5 bg-gradient-purple-pink text-white font-bold text-xs tracking-widest uppercase rounded shadow-[0_0_20px_rgba(255,78,156,0.4)] hover:opacity-95 transition-opacity flex items-center justify-center gap-2 cursor-pointer">
                    <span>SUBMIT COOPERATION INQUIRY</span>
                    <i data-lucide="send" class="w-3.5 h-3.5"></i>
                </button>
            </form>
        </div>

        <!-- Success Screen (Hidden by default) -->
        <div id="contact-success-wrapper" class="hidden py-12 text-center flex flex-col items-center">
            <div class="w-16 h-16 rounded-full bg-[#160E2A] border border-[#FF4E9C] flex items-center justify-center mb-6 shadow-[0_0_30px_rgba(255,78,156,0.3)]">
                <i data-lucide="check-circle" class="w-8 h-8 text-[#FF4E9C]"></i>
            </div>
            <h3 class="font-display font-extrabold text-3xl text-white uppercase mb-2">PROPOSAL REQUEST RECEIVED</h3>
            <p class="text-sm text-[#A5A5AE] max-w-md leading-relaxed mb-8">
                Thank you! Our growth strategy team will review your project requirements and get back to you within 24 hours.
            </p>
            <button type="button" id="btn-close-success" class="px-8 py-3 bg-[#140F24] border border-[rgba(255,0,255,0.4)] text-white text-xs font-bold tracking-widest uppercase rounded hover:border-[#FF4E9C] transition-colors cursor-pointer">
                CLOSE WINDOW
            </button>
        </div>

    </div>
</div>

<!-- Strategy ROI Estimator Calculator Modal -->
<div id="calculator-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/85 backdrop-blur-md">
    <div class="relative w-full max-w-3xl bg-[#0C0914] border border-[rgba(255,0,255,0.4)] rounded-xl p-6 sm:p-10 shadow-[0_0_60px_rgba(139,92,255,0.3)] max-h-[90vh] overflow-y-auto">
        
        <button type="button" id="btn-close-calculator-modal" class="absolute top-4 right-4 p-2 text-[#A5A5AE] hover:text-white rounded-full hover:bg-[#1F1930] transition-colors cursor-pointer">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <div class="inline-flex items-center gap-2 px-3 py-1 rounded bg-[#161026] border border-[#2A233A] mb-3 text-[11px] font-mono text-[#C8A6FF]">
            <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#FF4E9C]"></i>
            <span>INTERACTIVE ROI ESTIMATOR</span>
        </div>

        <h3 class="font-display font-extrabold text-2xl sm:text-3xl text-white uppercase tracking-tight mb-2">
            PROJECT YOUR DIGITAL GROWTH
        </h3>

        <p class="text-xs sm:text-sm text-[#A5A5AE] mb-8">
            Configure your budget & targets to simulate performance outcomes with DigitalPro's strategy models.
        </p>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Controls Column -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Budget Slider -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="text-xs font-mono text-[#A5A5AE] uppercase">Monthly Ad / Growth Spend:</label>
                        <span id="calc-budget-display" class="font-display font-bold text-lg text-white">$15,000</span>
                    </div>
                    <input type="range" id="calc-budget-range" min="3000" max="100000" step="1000" value="15000" class="w-full h-2 bg-[#1C1433] rounded-lg appearance-none cursor-pointer accent-[#FF4E9C]">
                    <div class="flex justify-between text-[10px] text-[#A5A5AE] font-mono mt-1">
                        <span>$3,000</span>
                        <span>$50,000</span>
                        <span>$100,000+</span>
                    </div>
                </div>

                <!-- Objective Selection -->
                <div>
                    <label class="block text-xs font-mono text-[#A5A5AE] uppercase mb-2">Primary Campaign Objective:</label>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" data-obj="leads" class="btn-calc-obj p-3 rounded border text-left transition-all cursor-pointer bg-[#18102B] border-[#FF4E9C] text-white">
                            <div class="text-xs font-bold uppercase">Lead Gen</div>
                            <div class="text-[10px] text-[#A5A5AE] mt-0.5">High-Intent B2B</div>
                        </button>
                        <button type="button" data-obj="sales" class="btn-calc-obj p-3 rounded border text-left transition-all cursor-pointer bg-[#140F24] border-[#2A233A] text-[#A5A5AE] hover:text-white">
                            <div class="text-xs font-bold uppercase">E-Commerce</div>
                            <div class="text-[10px] text-[#A5A5AE] mt-0.5">ROAS & Checkout</div>
                        </button>
                        <button type="button" data-obj="brand" class="btn-calc-obj p-3 rounded border text-left transition-all cursor-pointer bg-[#140F24] border-[#2A233A] text-[#A5A5AE] hover:text-white">
                            <div class="text-xs font-bold uppercase">Personal Brand</div>
                            <div class="text-[10px] text-[#A5A5AE] mt-0.5">Authority & Reach</div>
                        </button>
                    </div>
                </div>

                <!-- Growth Channels Selection -->
                <div>
                    <label class="block text-xs font-mono text-[#A5A5AE] uppercase mb-2">Growth Channels:</label>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" data-channel="google" class="btn-calc-ch py-2 px-3 rounded border text-xs font-medium text-left flex items-center justify-between transition-colors cursor-pointer bg-[#1C1433] border-[#8B5CFF] text-white">
                            <span>Google Search & PMax</span>
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#FF4E9C]"></i>
                        </button>
                        <button type="button" data-channel="social" class="btn-calc-ch py-2 px-3 rounded border text-xs font-medium text-left flex items-center justify-between transition-colors cursor-pointer bg-[#1C1433] border-[#8B5CFF] text-white">
                            <span>Social Media & Reels</span>
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#FF4E9C]"></i>
                        </button>
                        <button type="button" data-channel="brand" class="btn-calc-ch py-2 px-3 rounded border text-xs font-medium text-left flex items-center justify-between transition-colors cursor-pointer bg-[#140F24] border-[#2A233A] text-[#A5A5AE]">
                            <span>Personal Brand Authority</span>
                        </button>
                        <button type="button" data-channel="seo" class="btn-calc-ch py-2 px-3 rounded border text-xs font-medium text-left flex items-center justify-between transition-colors cursor-pointer bg-[#140F24] border-[#2A233A] text-[#A5A5AE]">
                            <span>Technical Editorial SEO</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Simulated Metrics Column -->
            <div class="lg:col-span-5 bg-[#140F24] rounded-xl border border-[rgba(255,0,255,0.3)] p-6 flex flex-col justify-between shadow-[inset_0_0_20px_rgba(139,92,255,0.1)]">
                <div>
                    <div class="text-xs font-mono text-[#C8A6FF] uppercase mb-4 pb-2 border-b border-[#2A233A] flex items-center gap-2">
                        <i data-lucide="trending-up" class="w-4 h-4 text-[#FF4E9C]"></i>
                        SIMULATED METRICS
                    </div>

                    <div class="space-y-5">
                        <div>
                            <span class="text-[10px] text-[#A5A5AE] uppercase tracking-wider block">Estimated Monthly Reach</span>
                            <div class="font-display font-extrabold text-2xl text-white">
                                <span id="calc-reach-display">626,250</span>+ <span class="text-xs text-[#A5A5AE] font-normal">impressions</span>
                            </div>
                        </div>

                        <div>
                            <span class="text-[10px] text-[#A5A5AE] uppercase tracking-wider block">Projected High-Intent Conversions</span>
                            <div class="font-display font-extrabold text-2xl text-[#FF4E9C]">
                                ~<span id="calc-leads-display">363</span> <span class="text-xs text-[#A5A5AE] font-normal">qualified leads/mo</span>
                            </div>
                        </div>

                        <div>
                            <span class="text-[10px] text-[#A5A5AE] uppercase tracking-wider block">Target ROAS Multiplier</span>
                            <div class="font-display font-extrabold text-3xl text-gradient-purple-pink">
                                <span id="calc-roas-display">3.3</span>x
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-[#2A233A] mt-6">
                    <button type="button" id="btn-lock-strategy" class="w-full py-3 bg-gradient-purple-pink text-white font-bold text-xs tracking-widest uppercase rounded shadow-lg hover:opacity-95 transition-opacity flex items-center justify-center gap-2 cursor-pointer">
                        <span>LOCK IN THIS STRATEGY</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

        </div>

    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
