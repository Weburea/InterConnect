<?php

declare(strict_types=1);

/**
 * Page: Register Placeholder
 */
?>
<section id="register-page" class="flex w-full min-h-screen font-sans bg-white">
    <!-- Left Section: Form -->
    <div class="w-full md:w-1/2 flex flex-col p-8 md:p-12 lg:p-[72px]">
        <!-- Logo -->
        <a href="<?= url('/') ?>" class="flex-shrink-0 flex items-center mb-auto">
            <span class="text-[24px] font-bold text-[#191C1D]">Intern<span class="text-primary">Connect</span></span>
        </a>

        <!-- Form Container -->
        <div class="w-full max-w-[420px] mx-auto mt-16 mb-auto">
            <h1 class="text-[48px] leading-[50px] font-bold text-[#191C1D] mb-4 tracking-tight">Secure your future.</h1>
            <p class="text-[14px] leading-[24px] text-[#464555] mb-8">
                Join InterConnect to track your applications and discover the most exclusive internship opportunities curated for you.
            </p>

            <!-- Google button -->
            <button type="button" class="w-full flex items-center justify-center gap-3 border border-brandBorder rounded-lg py-3 text-[14px] font-medium text-[#191C1D] hover:bg-gray-50 transition-colors mb-8 shadow-sm">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5">
                Continue with Google
            </button>

            <div class="flex items-center mb-8">
                <div class="flex-grow border-t border-brandBorder"></div>
                <span class="px-4 text-[12px] font-medium text-[#464555] tracking-widest uppercase">Or use email</span>
                <div class="flex-grow border-t border-brandBorder"></div>
            </div>

            <form action="<?= url('/register') ?>" method="POST" class="space-y-6">
                <div>
                    <label for="name" class="block text-[12px] font-bold text-[#191C1D] uppercase tracking-wider mb-2">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Sarah Peters" class="w-full px-4 py-3 rounded-lg border border-brandBorder focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all text-[14px] text-[#191C1D]" required>
                </div>

                <div>
                    <label for="email" class="block text-[12px] font-bold text-[#191C1D] uppercase tracking-wider mb-2">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="applicant@internconnect.com" class="w-full px-4 py-3 rounded-lg border border-brandBorder focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all text-[14px] text-[#191C1D]" required>
                </div>
                
                <div>
                    <label for="password" class="block text-[12px] font-bold text-[#191C1D] uppercase tracking-wider mb-2">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" class="w-full px-4 py-3 rounded-lg border border-brandBorder focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all text-[14px] tracking-widest text-[#191C1D]" required>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[12px] font-bold text-[#191C1D] uppercase tracking-wider mb-2">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" class="w-full px-4 py-3 rounded-lg border border-brandBorder focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all text-[14px] tracking-widest text-[#191C1D]" required>
                </div>

                <button type="submit" class="w-full bg-primary text-white py-3.5 rounded-lg text-[16px] font-medium hover:bg-primary-hover transition-colors shadow-sm mt-4">
                    Sign Up
                </button>
            </form>

            <div class="mt-8 text-center text-[14px] text-[#464555]">
                Already have an account? <a href="<?= url('/login') ?>" class="text-primary font-medium hover:text-primary-hover">Log In</a>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex justify-between items-center text-[12px] text-[#464555] font-medium uppercase tracking-wider mt-12">
            <span>&copy; 2024 INTERNCONNECT.</span>
            <div class="space-x-6">
                <a href="#" class="hover:text-[#191C1D] transition-colors">PRIVACY</a>
                <a href="#" class="hover:text-[#191C1D] transition-colors">TERMS</a>
            </div>
        </div>
    </div>

    <!-- Right Section: Presentation (Plant Image) -->
    <div class="hidden md:flex w-1/2 bg-[#1A1C3C] flex-col relative items-center justify-center p-12 lg:p-20 overflow-hidden">
        <!-- Background gradient -->
        <div class="absolute inset-0 bg-gradient-to-br from-[#1E234B] to-[#12142B] z-0"></div>
        
        <!-- Plant image backdrop blended -->
        <div class="absolute inset-0 bg-cover bg-left-bottom opacity-[0.25] mix-blend-overlay z-0" style="background-image: url('<?= asset('assets/images/plant.png') ?>');"></div>
        
        <!-- Subtle pattern overlay -->
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5 mix-blend-overlay z-0"></div>
        
        <!-- Large abstract geometry in background -->
        <div class="absolute bottom-[-10%] right-[-10%] w-3/4 h-3/4 border-[40px] border-white/5 rounded-tl-[80px] z-0"></div>
    </div>
</section>
