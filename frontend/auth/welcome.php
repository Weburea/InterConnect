<?php
declare(strict_types=1);
/**
 * Page: Welcome Screen (After Login/Registration)
 * @var string $name Name of the user
 */
?>
<div class="w-full min-h-screen flex flex-col bg-white font-sans">
    <!-- Header -->
    <header class="w-full flex items-center justify-between px-8 py-4 border-b border-gray-100 flex-shrink-0">
        <!-- Logo -->
        <a href="<?= url('/') ?>" class="flex-shrink-0 flex items-center">
            <img src="<?= asset('assets/images/logos/logo_color_name.svg') ?>" alt="InternConnect" class="h-6 w-auto">
        </a>
        
        <!-- Stepper (Done page highlighted) -->
        <div class="hidden md:flex items-center gap-12 text-[14px] font-medium tracking-wide">
            <div class="flex items-center gap-2 text-[#464555]">
                <span class="w-5 h-5 flex items-center justify-center rounded-full bg-gray-100 text-[11px] font-bold">1</span>
                <span>Plan Selected</span>
            </div>
            <div class="flex items-center gap-2 text-[#464555]">
                <span class="w-5 h-5 flex items-center justify-center rounded-full bg-gray-100 text-[11px] font-bold">2</span>
                <span>Payment</span>
            </div>
            <div class="flex items-center gap-2 text-primary font-semibold border-b-2 border-primary pb-1">
                <span class="w-5 h-5 flex items-center justify-center rounded-full bg-primary/10 text-primary text-[11px] font-bold">3</span>
                <span>Done</span>
            </div>
        </div>

        <!-- Auth action buttons -->
        <div class="flex items-center gap-4 text-[14px]">
            <a href="<?= url('/login') ?>" class="text-[#464555] font-medium hover:text-[#191C1D]">Log In</a>
            <a href="<?= url('/register') ?>" class="bg-primary text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-hover transition-colors shadow-sm">Sign Up</a>
        </div>
    </header>

    <!-- Main Welcome Content -->
    <div class="flex-1 flex items-center justify-center p-6 md:p-12 lg:p-16">
        <div class="w-full max-w-[1100px] flex flex-col md:flex-row items-center justify-between gap-12 lg:gap-20">
            
            <!-- Left Card: Blended Image & Quote -->
            <div class="relative overflow-hidden flex flex-col justify-end p-8 shadow-lg group flex-shrink-0"
                 style="width: 400px; height: 500px; max-width: 100%; border-radius: 24px;">
                <!-- Premium Blended Background Gradient (HSL curated color scheme) -->
                <div class="absolute inset-0 bg-gradient-to-tr from-[#E0E7FF] via-[#F5F3FF] to-[#FFFBEB] z-0"></div>
                <!-- Backdrop pattern overlay -->
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5 mix-blend-overlay z-0"></div>
                <!-- Yellow/Orange abstract circles for visual branding from image -->
                <div class="absolute -top-12 -left-12 w-48 h-48 rounded-full bg-amber-400/20 blur-2xl z-0"></div>
                <div class="absolute bottom-16 -right-12 w-64 h-64 rounded-full bg-primary/10 blur-3xl z-0"></div>
                
                <!-- Curated image placement, styled to blend seamlessly -->
                <img src="<?= asset('assets/images/welcome_smiling_woman.png') ?>" 
                     alt="Welcome Illustration" 
                     class="absolute inset-0 w-full h-full object-contain object-bottom mix-blend-multiply opacity-95 transition-transform duration-700 ease-out group-hover:scale-105 z-10">
                
                <!-- Bottom text overlay and accent bar -->
                <div class="relative z-20 bg-white/85 backdrop-blur-md p-6 rounded-2xl border border-white/50 shadow-sm">
                    <h3 class="text-[20px] font-bold text-[#191C1D] leading-[26px]">
                        The next chapter of your career starts here.
                    </h3>
                    <div class="w-12 h-1 bg-primary mt-3 rounded-full"></div>
                </div>
            </div>

            <!-- Right: Content & Checkmark -->
            <div class="flex-1 max-w-[520px]">
                <!-- Checkmark Icon inside Purple Circle -->
                <div class="rounded-full bg-[#EEF2FF] flex items-center justify-center mb-6 shadow-sm"
                     style="width: 56px; height: 56px;">
                    <svg class="w-6 h-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <!-- Welcome Header -->
                <h1 class="text-[42px] lg:text-[48px] font-bold text-[#191C1D] leading-[48px] lg:leading-[54px] mb-4 tracking-tight">
                    Welcome to Pro,<br>
                    <span class="text-primary"><?= htmlspecialchars($name) ?>.</span>
                </h1>

                <!-- Subtitle / Upgrade details -->
                <p class="text-[16px] leading-[26px] text-[#464555] mb-8">
                    Your account is upgraded. AI recommendations, resume tools, and priority visibility are all live — right now.
                </p>

                <!-- Action Buttons with micro-animations -->
                <div class="flex flex-col sm:flex-row items-center gap-4">
                    <!-- Go to Dashboard -->
                    <a href="<?= url('/') ?>" 
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primary text-white px-6 py-3.5 rounded-lg text-[15px] font-semibold hover:bg-primary-hover hover:shadow-md transition-all duration-200 group">
                        <span>Go to Dashboard</span>
                        <svg class="w-4 h-4 transform transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>

                    <!-- Track Application -->
                    <a href="<?= url('/internships') ?>" 
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white border border-[#E2E8F0] text-[#191C1D] px-6 py-3.5 rounded-lg text-[15px] font-semibold hover:bg-gray-50 hover:border-gray-300 transition-all duration-200 shadow-sm group">
                        <svg class="w-4.5 h-4.5 text-[#464555]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        <span>Track Application</span>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <footer class="w-full flex items-center justify-center py-6 border-t border-gray-100 flex-shrink-0 text-[12px] text-[#464555] font-medium tracking-wider uppercase">
        <span>&copy; 2024 INTERNCONNECT. ALL RIGHTS RESERVED.</span>
    </footer>
</div>
