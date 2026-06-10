<!-- Application Success Page -->
<div x-data="{ visible: false }" x-init="setTimeout(() => visible = true, 100)" class="min-h-screen bg-[#F8FAFC] flex items-center justify-center font-sans px-4 py-16">
    
    <div class="w-full max-w-2xl"
         x-show="visible"
         x-transition:enter="transition ease-out duration-500"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0">
        
        <!-- Success Card -->
        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
            
            <!-- Header Band -->
            <div class="bg-gradient-to-r from-indigo-600 to-violet-700 px-8 py-10 text-center relative overflow-hidden">
                <!-- Subtle Background Pattern -->
                <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'30\' height=\'30\' viewBox=\'0 0 30 30\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Ccircle cx=\'15\' cy=\'15\' r=\'2\'/%3E%3C/g%3E%3C/svg%3E'); background-size: 30px 30px;"></div>
                
                <!-- Animated Checkmark -->
                <div class="relative inline-flex items-center justify-center h-20 w-20 mx-auto mb-5">
                    <div class="absolute inset-0 bg-white/20 rounded-full animate-ping opacity-50"></div>
                    <div class="relative flex items-center justify-center h-20 w-20 bg-white/25 backdrop-blur-sm rounded-full border-2 border-white/40">
                        <svg class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
                
                <h1 class="text-2xl font-bold text-white tracking-tight mb-1">Application Submitted!</h1>
                <p class="text-indigo-100 text-sm">You're one step closer to your dream internship.</p>
            </div>

            <!-- Body -->
            <div class="px-8 py-8">
                
                <!-- Application Reference Summary -->
                <div class="bg-mainbg rounded-2xl p-5 mb-8 border border-brandBorder">
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4">Application Summary</p>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500 font-medium">Company</span>
                            <span class="font-semibold text-primary-text"><?= htmlspecialchars($internship['company'] ?? 'Company') ?></span>
                        </div>
                        <div class="flex items-center justify-between text-sm border-t border-gray-100 pt-3">
                            <span class="text-gray-500 font-medium">Role</span>
                            <span class="font-semibold text-primary-text"><?= htmlspecialchars($internship['title'] ?? 'Internship') ?></span>
                        </div>
                        <div class="flex items-center justify-between text-sm border-t border-gray-100 pt-3">
                            <span class="text-gray-500 font-medium">Submitted</span>
                            <span class="font-semibold text-primary-text"><?= htmlspecialchars($applicationData['submitted_at'] ?? date('Y-m-d H:i:s')) ?></span>
                        </div>
                        <div class="flex items-center justify-between text-sm border-t border-gray-100 pt-3">
                            <span class="text-gray-500 font-medium">Resume</span>
                            <span class="font-semibold text-emerald-600"><?= htmlspecialchars($applicationData['resume_name'] ?? '—') ?></span>
                        </div>
                        <div class="flex items-center justify-between text-sm border-t border-gray-100 pt-3">
                            <span class="text-gray-500 font-medium">Status</span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 inline-block"></span>
                                Under Review
                            </span>
                        </div>
                    </div>
                </div>

                <!-- What Happens Next -->
                <div class="mb-8">
                    <h2 class="text-sm font-bold text-primary-text uppercase tracking-wider mb-4">What happens next?</h2>
                    <div class="space-y-4">
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 h-8 w-8 rounded-full bg-primary-light text-primary text-xs font-bold flex items-center justify-center border border-primary/20">1</div>
                            <div>
                                <p class="text-sm font-semibold text-primary-text">Application Review</p>
                                <p class="text-xs text-gray-500 mt-0.5">The recruiter will review your application within 3–5 business days.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 h-8 w-8 rounded-full bg-primary-light text-primary text-xs font-bold flex items-center justify-center border border-primary/20">2</div>
                            <div>
                                <p class="text-sm font-semibold text-primary-text">Interview Invitation</p>
                                <p class="text-xs text-gray-500 mt-0.5">If shortlisted, you'll receive an interview schedule via email.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 h-8 w-8 rounded-full bg-primary-light text-primary text-xs font-bold flex items-center justify-center border border-primary/20">3</div>
                            <div>
                                <p class="text-sm font-semibold text-primary-text">Final Decision</p>
                                <p class="text-xs text-gray-500 mt-0.5">You'll be notified of the hiring decision within 2 weeks.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-100">
                    <a href="<?= url('/internships') ?>" class="flex-1 flex items-center justify-center gap-2 border border-brandBorder text-gray-700 text-sm font-semibold py-3 px-6 rounded-xl transition hover:bg-gray-50 active:scale-95 shadow-sm">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Browse More Roles
                    </a>
                    <a href="<?= url('/') ?>" class="flex-1 flex items-center justify-center gap-2 bg-primary text-white text-sm font-semibold py-3 px-6 rounded-xl transition hover:bg-primary-hover active:scale-95 shadow-sm">
                        Back to Home
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Footer Note -->
            <div class="px-8 py-5 bg-gray-50 border-t border-gray-100 text-center">
                <p class="text-xs text-gray-400">
                    Confirmation sent to <span class="font-semibold text-gray-600">sarahpeters@internconnect.com</span>
                </p>
            </div>
        </div>

    </div>
</div>
