<?php

declare(strict_types=1);

/**
 * Component: Landing Page Call-to-Action Section
 */
?>
<section id="cta-section" class="py-12 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-2xl bg-gray-900 overflow-hidden py-16 px-6 md:px-12 text-center shadow-xl">
            <!-- Background effects -->
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <svg class="absolute top-0 left-0 w-full h-full" fill="none" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 0 L100 100 M100 0 L0 100" stroke="currentColor" stroke-width="0.5" class="text-primary-hover"></path>
                </svg>
            </div>
            
            <div class="relative z-10 max-w-3xl mx-auto flex flex-col space-y-6 items-center">
                <!-- Headline -->
                <h2 class="text-3xl sm:text-4xl lg:text-[48px] lg:leading-[50px] font-bold text-white tracking-tight">
                    Ready to Curate Your Future?
                </h2>
                <!-- Subtext -->
                <p class="text-base sm:text-lg text-gray-300 leading-relaxed max-w-xl">
                    Create your profile today and find your path to success. Access verified internship positions and kickstart your dream career.
                </p>
                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-4 w-full sm:w-auto">
                    <a href="/register" class="inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-semibold rounded-lg text-white bg-primary hover:bg-primary-hover transition duration-150 ease-in-out shadow-md text-center">
                        Join as Student
                    </a>
                    <a href="/register" class="inline-flex justify-center items-center px-6 py-3 border border-gray-600 hover:border-gray-500 text-base font-semibold rounded-lg text-gray-200 hover:text-white bg-transparent hover:bg-gray-800 transition duration-150 ease-in-out text-center">
                        Join as Employer
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
