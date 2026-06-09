<?php

declare(strict_types=1);

/**
 * Component: Landing Page Features Section
 */
?>
<section id="features-section" class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            
            <!-- Left: Feature Info and List -->
            <div class="flex flex-col space-y-8">
                <div class="flex flex-col space-y-4">
                    <span class="text-xs font-semibold text-primary uppercase tracking-widest">Why Choose Us</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[48px] lg:leading-[50px] font-bold text-gray-900 tracking-tight">
                        Expertly Curated Paths
                    </h2>
                    <p class="text-base text-gray-500 leading-relaxed max-w-lg">
                        Navigate your career path with structured learning, projects, and mentorship designed to bridge the gap between academic knowledge and industrial demands.
                    </p>
                </div>
                
                <!-- Feature List Items -->
                <div class="flex flex-col space-y-6">
                    <!-- Item 1 -->
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-lg bg-primary-light text-primary">
                            <!-- Icon: Academic Cap -->
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.62 48.62 0 0112 20.9c2.79 0 5.422-.72 7.729-1.996a60.431 60.431 0 00-.491-6.347m-15.482 0a48.58 48.58 0 0115.482 0m-15.482 0L12 5.25l7.73 4.897M3.75 13.5v.008M21 13.5v.008" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Custom Curated Curriculums</h3>
                            <p class="mt-1 text-sm text-gray-500 leading-relaxed">
                                Structured step-by-step career path guides compiled by industry experts to teach you what actually matters in the workforce.
                            </p>
                        </div>
                    </div>
                    
                    <!-- Item 2 -->
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-lg bg-primary-light text-primary">
                            <!-- Icon: Briefcase -->
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 .621-.504 1.125-1.125 1.125H4.875A1.125 1.125 0 013.75 18.4v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.45.258-.717.258H3.75c-.266 0-.523-.093-.717-.258m16.5 0V8.706c0-1.08-.768-2.014-1.837-2.174a48.114 48.114 0 00-3.413-.387M9 5.25h6M9 3h6m-6 2.25H6.75A2.25 2.25 0 004.5 7.5v.206m9-2.456h2.25a2.25 2.25 0 012.25 2.25V7.7" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Practical Case Studies</h3>
                            <p class="mt-1 text-sm text-gray-500 leading-relaxed">
                                Work on real-world problems and projects to build a robust, verified portfolio that commands attention from recruiters.
                            </p>
                        </div>
                    </div>
                    
                    <!-- Item 3 -->
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-lg bg-primary-light text-primary">
                            <!-- Icon: Users -->
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94-3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Mentorship &amp; Guidance</h3>
                            <p class="mt-1 text-sm text-gray-500 leading-relaxed">
                                Get direct feedback and support from industry veterans who have walked the path before you and can guide your steps.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right: Feature Graphic Showcase -->
            <div class="relative flex justify-center lg:justify-end">
                <div class="w-full max-w-[500px] lg:max-w-full">
                    <img src="<?= asset('assets/images/homepage_feature_showcase.png') ?>" alt="Expertly Curated Features" class="w-full h-auto object-contain max-h-[500px]" loading="lazy">
                </div>
            </div>
            
        </div>
    </div>
</section>
