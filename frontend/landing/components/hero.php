<?php

declare(strict_types=1);

/**
 * Component: Landing Page Hero Section
 */
?>
<section id="hero-section" class="relative overflow-hidden bg-white py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-8 items-center">
            <!-- Left: Text content -->
            <div class="flex flex-col space-y-6 max-w-2xl">
                <!-- Badge -->
                <div class="inline-flex items-center self-start">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-primary-light text-primary uppercase tracking-wider border border-primary-light">
                        Over 10,000+ Students Connected
                    </span>
                </div>
                <!-- Headline -->
                <h1 class="text-3xl sm:text-5xl lg:text-[72px] lg:leading-[68px] font-bold text-gray-900 tracking-tight">
                    Find and Track Your <span class="text-primary">Internship Journey</span> in One Place
                </h1>
                <!-- Subheadline -->
                <p class="text-base sm:text-lg text-gray-500 leading-relaxed max-w-lg">
                    The best platform to find internships, connect with employers, track your applications, and build your career portfolio.
                </p>
                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-2">
                    <a href="<?= url('/internships') ?>" class="inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-semibold rounded-lg text-white bg-primary hover:bg-primary-hover transition duration-150 ease-in-out shadow-md text-center">
                        Find Internships
                    </a>
                    <a href="#" class="inline-flex justify-center items-center px-6 py-3 border border-gray-300 text-base font-semibold rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition duration-150 ease-in-out text-center">
                        For Employers
                    </a>
                </div>
            </div>
            <!-- Right: Hero Illustration -->
            <div class="relative flex justify-center lg:justify-end">
                <div class="w-full max-w-[500px] lg:max-w-full">
                    <img src="<?= asset('assets/images/homepage_hero_illustration.png') ?>" alt="InternConnect Hero Illustration" class="w-full h-auto object-contain max-h-[500px]" loading="eager">
                </div>
            </div>
        </div>
    </div>
</section>
