<div class="min-h-screen bg-[#F8FAFC] flex flex-col font-sans">
    
    <div class="flex-grow pt-24 pb-16">
        <div class="container mx-auto px-4 max-w-7xl">
            
            <div class="flex flex-col lg:flex-row gap-12 xl:gap-20">
                
                <!-- Left Sidebar: Progress & Info -->
                <div class="lg:w-1/3 flex flex-col pt-4">
                    <p class="text-primary font-bold text-xs tracking-wider uppercase mb-3">Application Process</p>
                    <h1 class="text-4xl lg:text-5xl font-bold text-primary-text leading-tight mb-6">
                        Take the next step in your <span class="text-primary">career journey.</span>
                    </h1>
                    <p class="text-gray-600 text-lg leading-relaxed mb-10">
                        Apply to the <span class="font-semibold text-primary-text"><?= htmlspecialchars($internship['title']) ?></span> at <span class="font-semibold text-primary-text"><?= htmlspecialchars($internship['company']) ?></span>. Your profile will be shared directly with the hiring committee.
                    </p>

                    <!-- Stepper -->
                    <div class="flex flex-col gap-6 mb-12">
                        <!-- Step 1 -->
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm">
                                1
                            </div>
                            <div>
                                <h3 class="text-primary-text font-bold text-base">Contact Info</h3>
                                <p class="text-primary text-sm">Currently active</p>
                            </div>
                        </div>
                        
                        <!-- Step 2 -->
                        <div class="flex items-start gap-4 opacity-50">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold text-sm">
                                2
                            </div>
                            <div>
                                <h3 class="text-gray-500 font-bold text-base">Resume</h3>
                                <p class="text-gray-400 text-sm">Next step</p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="flex items-start gap-4 opacity-50">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold text-sm">
                                3
                            </div>
                            <div>
                                <h3 class="text-gray-500 font-bold text-base">Cover Letter</h3>
                                <p class="text-gray-400 text-sm">Final step</p>
                            </div>
                        </div>
                    </div>

                    <!-- Trust Quote -->
                    <div class="bg-gray-50 rounded-lg p-6 border-l-4 border-primary">
                        <p class="text-sm text-gray-600 leading-relaxed font-medium">
                            "InternConnect applicants are 3x more likely to receive an interview request thanks to our curated application flow."
                        </p>
                    </div>
                </div>

                <!-- Right Content: The Form -->
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 lg:p-12">
                        <form action="#" method="POST" class="space-y-10">
                            
                            <!-- Personal Details -->
                            <div>
                                <div class="flex items-center gap-3 mb-6">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <h2 class="text-xl font-bold text-primary-text">Personal Details</h2>
                                </div>
                                
                                <div class="space-y-5">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Full Name</label>
                                        <input type="text" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-colors" value="Sarah Peters" readonly>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Email Address</label>
                                            <input type="email" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-colors" value="sarahpeters@internconnect.com" readonly>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Phone Number</label>
                                            <input type="tel" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-colors" value="+234 806 071 XXX">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Academic Credentials -->
                            <div>
                                <div class="flex items-center gap-3 mb-6">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <h2 class="text-xl font-bold text-primary-text">Academic Credentials</h2>
                                </div>
                                
                                <div class="border-2 border-dashed border-gray-300 rounded-xl bg-gray-50 p-10 flex flex-col items-center justify-center text-center hover:bg-gray-100 transition-colors cursor-pointer group">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400 group-hover:text-primary mb-4 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                    <p class="text-primary-text font-semibold mb-1">Drag and drop your CV here</p>
                                    <p class="text-sm text-gray-500">PDF, DOCX up to 10MB</p>
                                </div>
                            </div>

                            <!-- Statement of Intent -->
                            <div>
                                <div class="flex items-center justify-between mb-6">
                                    <div class="flex items-center gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                        <h2 class="text-xl font-bold text-primary-text">Statement of Intent</h2>
                                    </div>
                                    <span class="text-xs text-gray-500 font-medium">Max 2,000 characters</span>
                                </div>
                                
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Cover Letter</label>
                                    <textarea rows="6" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-colors resize-none" placeholder="Tell us why you're a great fit for this role..."></textarea>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="pt-6 border-t border-gray-100">
                                <div class="flex items-center gap-6 mb-6">
                                    <button type="button" class="bg-primary hover:bg-primary-hover text-white font-semibold py-3 px-8 rounded-lg shadow-sm transition-colors focus:ring-4 focus:ring-blue-100">
                                        Submit Application
                                    </button>
                                    <a href="#" class="text-gray-600 hover:text-primary-text font-semibold transition-colors">
                                        Save for later
                                    </a>
                                </div>
                                <p class="text-xs text-gray-400 leading-relaxed text-center lg:text-left max-w-xl">
                                    By clicking "Submit Application", you agree to InternConnect's terms of service and privacy policy regarding recruiter data sharing.
                                </p>
                            </div>
                            
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
