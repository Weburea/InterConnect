<?php

declare(strict_types=1);

/**
 * Component: Landing Page Pricing Section
 */
?>
<section id="pricing-section" class="py-16 md:py-24 bg-gray-50 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16 flex flex-col space-y-4">
            <span class="text-xs font-semibold text-primary uppercase tracking-widest">Pricing Plans</span>
            <h2 class="text-3xl sm:text-4xl lg:text-[48px] lg:leading-[50px] font-bold text-gray-900 tracking-tight">
                Flexible Pricing Plans
            </h2>
            <p class="text-base text-gray-500 leading-relaxed">
                Choose the right plan to accelerate your career or find the best interns for your organization.
            </p>
        </div>

        <!-- Pricing Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
            <!-- Free Plan -->
            <div class="bg-white rounded-xl p-8 border border-gray-100 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Free</h3>
                        <p class="mt-2 text-sm text-gray-500">Perfect for exploring opportunities</p>
                    </div>
                    <div class="flex items-baseline text-gray-900">
                        <span class="text-4xl font-extrabold tracking-tight">$0</span>
                        <span class="ml-1 text-sm font-semibold text-gray-500">/month</span>
                    </div>
                    <!-- Features -->
                    <ul class="space-y-3 border-t border-gray-50 pt-6">
                        <li class="flex items-center text-sm text-gray-500">
                            <svg class="h-4 w-4 mr-2 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            Apply to up to 5 roles/mo
                        </li>
                        <li class="flex items-center text-sm text-gray-500">
                            <svg class="h-4 w-4 mr-2 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            Access to basic internship posts
                        </li>
                        <li class="flex items-center text-sm text-gray-500">
                            <svg class="h-4 w-4 mr-2 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            Standard matching algorithm
                        </li>
                    </ul>
                </div>
                <div class="mt-8">
                    <a href="/register" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-sm text-center">
                        Get Started
                    </a>
                </div>
            </div>

            <!-- Pro Plan -->
            <div class="bg-white rounded-xl p-8 border-2 border-primary shadow-md flex flex-col justify-between relative transform md:-translate-y-2 hover:shadow-lg transition-all">
                <div class="absolute top-0 right-1/2 transform translate-x-1/2 -translate-y-1/2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-primary text-white uppercase tracking-wider shadow-sm">
                        Most Popular
                    </span>
                </div>
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Pro</h3>
                        <p class="mt-2 text-sm text-gray-500">Accelerate your career placement</p>
                    </div>
                    <div class="flex items-baseline text-gray-900">
                        <span class="text-4xl font-extrabold tracking-tight">$19</span>
                        <span class="ml-1 text-sm font-semibold text-gray-500">/month</span>
                    </div>
                    <!-- Features -->
                    <ul class="space-y-3 border-t border-gray-50 pt-6">
                        <li class="flex items-center text-sm text-gray-500">
                            <svg class="h-4 w-4 mr-2 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            Apply to unlimited roles
                        </li>
                        <li class="flex items-center text-sm text-gray-500">
                            <svg class="h-4 w-4 mr-2 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            Priority matching algorithm
                        </li>
                        <li class="flex items-center text-sm text-gray-500">
                            <svg class="h-4 w-4 mr-2 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            Direct messaging with employers
                        </li>
                        <li class="flex items-center text-sm text-gray-500">
                            <svg class="h-4 w-4 mr-2 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            AI resume optimization tools
                        </li>
                    </ul>
                </div>
                <div class="mt-8">
                    <a href="/register" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-transparent rounded-lg text-sm font-semibold text-white bg-primary hover:bg-primary-dark transition-colors shadow-sm text-center">
                        Choose Pro
                    </a>
                </div>
            </div>

            <!-- Premium Plan -->
            <div class="bg-white rounded-xl p-8 border border-gray-100 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Premium</h3>
                        <p class="mt-2 text-sm text-gray-500">All-in-one elite career path support</p>
                    </div>
                    <div class="flex items-baseline text-gray-900">
                        <span class="text-4xl font-extrabold tracking-tight">$49</span>
                        <span class="ml-1 text-sm font-semibold text-gray-500">/month</span>
                    </div>
                    <!-- Features -->
                    <ul class="space-y-3 border-t border-gray-50 pt-6">
                        <li class="flex items-center text-sm text-gray-500">
                            <svg class="h-4 w-4 mr-2 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            Everything in Pro plan
                        </li>
                        <li class="flex items-center text-sm text-gray-500">
                            <svg class="h-4 w-4 mr-2 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            1-on-1 mentorship sessions
                        </li>
                        <li class="flex items-center text-sm text-gray-500">
                            <svg class="h-4 w-4 mr-2 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            Dedicated recruiter support
                        </li>
                        <li class="flex items-center text-sm text-gray-500">
                            <svg class="h-4 w-4 mr-2 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            Featured candidate profile badge
                        </li>
                    </ul>
                </div>
                <div class="mt-8">
                    <a href="/register" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-sm text-center">
                        Choose Premium
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
