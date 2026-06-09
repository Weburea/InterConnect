<?php

declare(strict_types=1);

/**
 * Component: Reusable Footer
 */
?>
<footer id="site-footer" class="bg-white border-t border-gray-100 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <!-- Brand Column -->
            <div class="col-span-2 md:col-span-1 flex flex-col space-y-4">
                <a href="<?= url('/') ?>" class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-bold text-gray-900">Intern<span class="text-indigo-600">Connect</span></span>
                </a>
                <p class="text-sm text-gray-500 max-w-xs leading-relaxed">
                    Global Connection Hub — Connecting talented candidates and students with global internship opportunities.
                </p>
            </div>
            
            <!-- Explore Column -->
            <div>
                <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Explore</h3>
                <ul class="space-y-3">
                    <li><a href="<?= url('/internships') ?>" class="text-sm text-gray-500 hover:text-indigo-600 transition-colors">Find Internships</a></li>
                    <li><a href="<?= url('/#features') ?>" class="text-sm text-gray-500 hover:text-indigo-600 transition-colors">How It Works</a></li>
                    <li><a href="<?= url('/#pricing') ?>" class="text-sm text-gray-500 hover:text-indigo-600 transition-colors">For Employers</a></li>
                    <li><a href="<?= url('/#testimonials') ?>" class="text-sm text-gray-500 hover:text-indigo-600 transition-colors">Success Story</a></li>
                </ul>
            </div>
            
            <!-- Resources Column -->
            <div>
                <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Resources</h3>
                <ul class="space-y-3">
                    <li><a href="#" class="text-sm text-gray-500 hover:text-indigo-600 transition-colors">Blog</a></li>
                    <li><a href="#" class="text-sm text-gray-500 hover:text-indigo-600 transition-colors">Help Center</a></li>
                    <li><a href="#" class="text-sm text-gray-500 hover:text-indigo-600 transition-colors">Guides</a></li>
                </ul>
            </div>
            
            <!-- Legal Column -->
            <div>
                <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Legal</h3>
                <ul class="space-y-3">
                    <li><a href="#" class="text-sm text-gray-500 hover:text-indigo-600 transition-colors">Privacy Policy</a></li>
                    <li><a href="#" class="text-sm text-gray-500 hover:text-indigo-600 transition-colors">Terms of Service</a></li>
                    <li><a href="#" class="text-sm text-gray-500 hover:text-indigo-600 transition-colors">Cookies</a></li>
                </ul>
            </div>
        </div>
        
        <!-- Bottom Bar -->
        <div class="mt-12 pt-6 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
            <p class="text-sm text-gray-400">
                &copy; <?= date('Y') ?> InternConnect. All rights reserved. Made in Nigeria.
            </p>
            <!-- Social Icons -->
            <div class="flex space-x-6 text-gray-400">
                <a href="#" class="hover:text-indigo-600 transition-colors">
                    <span class="sr-only">Twitter</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                    </svg>
                </a>
                <a href="#" class="hover:text-indigo-600 transition-colors">
                    <span class="sr-only">LinkedIn</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="#" class="hover:text-indigo-600 transition-colors">
                    <span class="sr-only">GitHub</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 4.42 2.865 8.166 6.839 9.489.5.092.682-.217.682-.482 0-.237-.008-.866-.013-1.7-2.782.603-3.369-1.34-3.369-1.34-.454-1.156-1.11-1.464-1.11-1.464-.908-.62.069-.608.069-.608 1.003.07 1.531 1.03 1.531 1.03.892 1.529 2.341 1.087 2.91.831.092-.646.35-1.086.636-1.336-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.269 2.75 1.025A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.294 2.747-1.025 2.747-1.025.546 1.377.203 2.394.1 2.646.64.699 1.026 1.592 1.026 2.683 0 3.842-2.337 4.687-4.565 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.578.688.48C19.138 20.162 22 16.418 22 12c0-5.523-4.478-10-10-10z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</footer>
