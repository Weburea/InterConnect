<style>
@keyframes riverFlow {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}
.river-flow-bg {
    background: linear-gradient(270deg, #4F47E6, #6366F1, #8F83FF, #4F47E6);
    background-size: 400% 400%;
    animation: riverFlow 3s ease infinite;
}
</style>

<div x-data="{ 
    step: 1, 
    coverLetter: '', 
    fileUploaded: false, 
    uploadedFileName: '', 
    uploadedFileSize: '', 
    dragOver: false, 
    clDragOver: false,
    showPreviewModal: false, 
    phone: '+234 806 071 8932',
    parsedSkills: ['PHP', 'JavaScript', 'Tailwind CSS', 'SQL', 'Alpine.js'],
    jobTitle: '',
    company: '',
    salary: '',
    coverLetterFile: false,
    coverLetterFileName: '',
    
    handleFileChange(event) {
        const file = event.target.files[0];
        if (file) {
            this.processFile(file);
        }
    },
    handleFileDrop(event) {
        this.dragOver = false;
        const file = event.dataTransfer.files[0];
        if (file) {
            this.processFile(file);
        }
    },
    processFile(file) {
        if (file.size > 5 * 1024 * 1024) {
            alert('File size exceeds the 5MB limit.');
            return;
        }
        const ext = file.name.split('.').pop().toLowerCase();
        if (!['pdf', 'docx', 'rtf'].includes(ext)) {
            alert('Unsupported file type. Please upload a PDF, DOCX, or RTF.');
            return;
        }
        this.uploadedFileName = file.name;
        this.uploadedFileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
        this.fileUploaded = true;
    },
    removeResume() {
        this.fileUploaded = false;
        this.uploadedFileName = '';
        this.uploadedFileSize = '';
        if (this.$refs.fileInput) {
            this.$refs.fileInput.value = '';
        }
    },
    handleCoverLetterFile(event) {
        const file = event.target.files[0];
        if (file) {
            this.processCoverLetterFile(file);
        }
    },
    handleCoverLetterDrop(event) {
        this.clDragOver = false;
        const file = event.dataTransfer.files[0];
        if (file) {
            this.processCoverLetterFile(file);
        }
    },
    processCoverLetterFile(file) {
        const ext = file.name.split('.').pop().toLowerCase();
        if (!['pdf','docx','rtf'].includes(ext)) {
            alert('Unsupported type. Please upload a PDF, DOCX, or RTF.');
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            alert('File size exceeds the 5MB limit.');
            return;
        }
        this.coverLetterFile = true;
        this.coverLetterFileName = file.name;
    },
    removeCoverLetterFile() {
        this.coverLetterFile = false;
        this.coverLetterFileName = '';
        if (this.$refs.clFileInput) this.$refs.clFileInput.value = '';
    }
}" class="min-h-screen bg-[#F8FAFC] flex flex-col font-sans">
    
    <div class="flex-grow pt-16 pb-16">
        <div class="container mx-auto px-4 max-w-7xl">
            
            <div class="flex flex-col lg:flex-row gap-8 xl:gap-12 items-start">
                
                <!-- ════════════ Left Sidebar: Progress & Info ════════════ -->
                <div class="lg:w-1/3 w-full flex flex-col gap-4 lg:sticky lg:top-24">

                    <!-- ── Applying For Card (top of sidebar) ── -->
                    <div class="bg-white rounded-2xl border border-brandBorder shadow-sm overflow-hidden">
                        <!-- Top accent bar -->
                        <div class="h-1 w-full river-flow-bg"></div>
                        <div class="p-5">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-primary mb-3">Application Process</p>
                            <h2 class="text-xl font-extrabold text-primary-text leading-tight mb-1">
                                Take the next step in your <span class="text-primary">career journey.</span>
                            </h2>
                            <p class="text-sm text-gray-500 leading-relaxed mt-3">
                                Apply to the <strong class="text-primary-text"><?= htmlspecialchars($internship['title'] ?? 'Internship') ?></strong> at
                                <strong class="text-primary-text"><?= htmlspecialchars($internship['company'] ?? 'Company') ?></strong>.
                                Your profile will be shared directly with the hiring committee.
                            </p>
                            <!-- Status row -->
                            <div class="flex items-center gap-2 mt-4 pt-4 border-t border-gray-100">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse inline-block"></span>
                                    Applications Open
                                </span>
                                <span class="text-[10px] text-gray-400">· Reviewed on a rolling basis</span>
                            </div>
                        </div>
                    </div>

                    <!-- ── Progress Card ── -->
                    <div class="bg-[#F4F7FB] rounded-2xl p-8 border border-gray-100 shadow-sm">
                        <p class="text-primary font-bold text-lg mb-1">Application Progress</p>
                        <p class="text-gray-500 text-sm mb-10" x-text="'Step ' + step + ' of 3'"></p>

                        <!-- Stepper Container — no pl-2, line centered at left-[28px] (p-2 + w-10/2) -->
                        <div class="flex flex-col relative space-y-8 mb-12">
                            <!-- Vertical Line Track: centered on circles (8px step-padding + 20px half circle = 28px) -->
                            <div class="absolute left-[28px] top-8 bottom-8 w-[3px] bg-gray-200 rounded-full overflow-hidden">
                                <!-- Progress fill with river flow animation -->
                                <div class="w-full transition-all duration-700 ease-in-out river-flow-bg"
                                     :style="step === 1 ? 'height: 0%' : (step === 2 ? 'height: 50%' : 'height: 100%')"></div>
                            </div>

                            <!-- Step 1 -->
                            <div class="flex items-center gap-5 relative z-10 p-2 rounded-2xl transition-all duration-300 cursor-pointer" 
                                 @click="step = 1"
                                 :class="{ 'bg-white shadow-sm border border-gray-100': step === 1, 'opacity-70 hover:opacity-100': step !== 1 }">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300"
                                     :class="step > 1 ? 'river-flow-bg text-white shadow-md' : (step === 1 ? 'river-flow-bg text-white shadow-lg ring-4 ring-[#EEF2FF]' : 'bg-white border border-gray-200 text-gray-400')">
                                    <template x-if="step > 1">
                                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </template>
                                    <template x-if="step === 1">
                                        <span>1</span>
                                    </template>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider mb-0.5"
                                       :class="step === 1 ? 'text-primary' : 'text-gray-400'">Contact Details</p>
                                    <h3 class="font-bold text-sm transition-colors" :class="step === 1 ? 'text-primary-text' : 'text-gray-500'">Sarah Peters</h3>
                                </div>
                            </div>
                            
                            <!-- Step 2 -->
                            <div class="flex items-center gap-5 relative z-10 p-2 rounded-2xl transition-all duration-300 cursor-pointer" 
                                 @click="step = 2"
                                 :class="{ 'bg-white shadow-sm border border-gray-100': step === 2, 'opacity-70 hover:opacity-100': step !== 2 }">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300"
                                     :class="step > 2 ? 'river-flow-bg text-white shadow-md' : (step === 2 ? 'river-flow-bg text-white shadow-lg ring-4 ring-[#EEF2FF]' : 'bg-white border border-gray-200 text-gray-400')">
                                    <template x-if="step > 2">
                                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </template>
                                    <template x-if="step <= 2">
                                        <span>2</span>
                                    </template>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider mb-0.5"
                                       :class="step === 2 ? 'text-primary' : 'text-gray-400'">Resume / CV</p>
                                    <h3 class="font-bold text-sm transition-colors" :class="step === 2 ? 'text-primary-text' : 'text-gray-500'">
                                        <span x-show="fileUploaded" x-text="uploadedFileName.length > 15 ? uploadedFileName.slice(0, 15) + '...' : uploadedFileName"></span>
                                        <span x-show="!fileUploaded">Upload PDF/DOCX</span>
                                    </h3>
                                </div>
                            </div>

                            <!-- Step 3 -->
                            <div class="flex items-center gap-5 relative z-10 p-2 rounded-2xl transition-all duration-300 cursor-pointer" 
                                 @click="step = 3"
                                 :class="{ 'bg-white shadow-sm border border-gray-100': step === 3, 'opacity-70 hover:opacity-100': step !== 3 }">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300"
                                     :class="step === 3 ? 'river-flow-bg text-white shadow-lg ring-4 ring-[#EEF2FF]' : 'bg-white border border-gray-200 text-gray-400'">
                                    <span>3</span>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider mb-0.5"
                                       :class="step === 3 ? 'text-primary' : 'text-gray-400'">Final Statement</p>
                                    <h3 class="font-bold text-sm transition-colors" :class="step === 3 ? 'text-primary-text' : 'text-gray-500'">Cover Letter</h3>
                                </div>
                            </div>
                        </div>

                        <!-- Pro Tip Card -->
                        <div class="bg-primary-light border border-primary/20 rounded-xl p-5 mb-8 shadow-sm">
                            <p class="text-sm text-primary-text leading-relaxed font-medium italic mb-4">
                                "InternConnect applicants are 3x more likely to receive an interview request thanks to our curated application flow."
                            </p>
                            <div class="flex items-center gap-2 text-primary font-bold text-xs uppercase tracking-wider">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                                Pro Tip
                            </div>
                        </div>

                        <button type="button" class="w-full flex items-center justify-center space-x-2 border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-semibold py-3 px-6 rounded-xl transition active:scale-95 shadow-sm">
                            <svg class="h-4 w-4 text-gray-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            <span>Save Progress</span>
                        </button>
                    </div>
                </div>


                <!-- ════════════ Right Content: Form Container ════════════ -->
                <div class="lg:w-2/3 w-full">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 lg:p-12 relative overflow-hidden min-h-[550px]">
                        <form action="<?= url('/apply/' . htmlspecialchars($internship['id'] ?? $slug ?? 'software-engineer-intern')) ?>" method="POST" enctype="multipart/form-data" class="relative w-full">
                            <!-- CSRF Token (placeholder — hook into session token when auth is implemented) -->
                            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(bin2hex(random_bytes(16))) ?>">
                            <input type="hidden" name="slug" value="<?= htmlspecialchars($internship['id'] ?? $slug ?? 'software-engineer-intern') ?>">
                            
                            <!-- ================= STEP 1: CONTACT INFO ================= -->
                            <div x-show="step === 1" 
                                 x-transition:enter="transition ease-out duration-300 transform delay-100"
                                 x-transition:enter-start="opacity-0 translate-x-8"
                                 x-transition:enter-end="opacity-100 translate-x-0"
                                 x-transition:leave="transition ease-in duration-200 transform absolute top-0 left-0 right-0 w-full"
                                 x-transition:leave-start="opacity-100 translate-x-0"
                                 x-transition:leave-end="opacity-0 -translate-x-8"
                                 class="w-full pb-4">
                                
                                <h2 class="text-3xl font-bold text-primary-text mb-2">Personal Details</h2>
                                <p class="text-gray-500 mb-10 text-base">Please review your contact information below.</p>
                                
                                <div class="space-y-6">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Full Name</label>
                                        <input type="text" name="full_name" class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-colors font-medium text-primary-text" value="Sarah Peters" readonly>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Email Address</label>
                                            <input type="email" name="email" class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-colors font-medium text-primary-text" value="sarahpeters@internconnect.com" readonly>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Phone Number</label>
                                            <input type="tel" name="phone" x-model="phone" class="w-full px-5 py-4 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors font-medium text-primary-text">
                                        </div>
                                    </div>
                                </div>

                                <!-- Relevant Experience Section -->
                                <div class="mt-10 pt-8 border-t border-gray-100">
                                    <div class="mb-6">
                                        <p class="text-xs font-bold uppercase tracking-widest text-primary mb-1">Relevant Experience</p>
                                        <h3 class="text-base font-bold text-primary-text">Enter a job that shows relevant experience</h3>
                                        <p class="text-sm text-gray-500 mt-1">We share one job title with the employer to introduce you as a candidate.</p>
                                    </div>

                                    <div class="space-y-3">
                                        <!-- 1. Job Title -->
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">
                                                1. Job Title <span class="text-red-500">*</span>
                                            </label>
                                            <input type="text" name="job_title" x-model="jobTitle" required
                                                   placeholder="Frontend Developer Intern"
                                                   class="w-full px-5 py-4 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors font-medium text-primary-text placeholder-gray-400">
                                        </div>

                                        <!-- 2. Company -->
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">
                                                2. Company <span class="text-red-500">*</span>
                                            </label>
                                            <input type="text" name="experience_company" x-model="company" required
                                                   placeholder="TechLabs Nigeria"
                                                   class="w-full px-5 py-4 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors font-medium text-primary-text placeholder-gray-400">
                                        </div>
                                    </div>

                                    <!-- Employer Questions divider -->
                                    <div class="mt-8 mb-5 flex items-center gap-3">
                                        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400 whitespace-nowrap">Answer these questions from the employer</span>
                                        <div class="flex-grow h-px bg-gray-100"></div>
                                    </div>

                                    <!-- 3. Salary Expectation -->
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">
                                            3. Salary Expectation ($/month) <span class="text-red-500">*</span>
                                        </label>
                                        <div class="flex items-center px-5 border border-gray-200 rounded-xl bg-white focus-within:ring-2 focus-within:ring-primary focus-within:border-transparent transition-all">
                                            <span class="text-gray-400 font-medium text-base select-none flex-shrink-0 pr-1">$</span>
                                            <input type="text" name="salary_expectation" x-model="salary" required
                                                   inputmode="decimal"
                                                   placeholder="2,500"
                                                   class="flex-1 py-4 pr-5 bg-transparent focus:outline-none font-medium text-primary-text placeholder-gray-400">
                                        </div>
                                        <p class="text-xs text-gray-400 mt-2">This is shared privately with the employer to assess fit.</p>
                                    </div>
                                </div>

                                <div class="mt-12 flex justify-end">
                                    <button type="button" @click="step = 2" class="bg-primary hover:bg-primary-hover text-white text-sm font-semibold py-3 px-6 rounded-xl transition active:scale-95 shadow-sm flex items-center gap-2">
                                        Next: Resume
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- ================= STEP 2: RESUME ================= -->
                            <div x-show="step === 2" style="display: none;"
                                 x-transition:enter="transition ease-out duration-300 transform delay-100"
                                 x-transition:enter-start="opacity-0 translate-x-8"
                                 x-transition:enter-end="opacity-100 translate-x-0"
                                 x-transition:leave="transition ease-in duration-200 transform absolute top-0 left-0 right-0 w-full"
                                 x-transition:leave-start="opacity-100 translate-x-0"
                                 x-transition:leave-end="opacity-0 -translate-x-8"
                                 class="w-full pb-4">
                                
                                <h2 class="text-3xl font-bold text-primary-text mb-2">Upload your Resume</h2>
                                <p class="text-gray-500 mb-10 text-base">We accept PDF, DOCX, or RTF files. Ensure your file size is under 5MB.</p>
                                
                                <!-- Hidden File Input -->
                                <input type="file" 
                                       name="resume"
                                       x-ref="fileInput" 
                                       @change="handleFileChange($event)" 
                                       class="hidden" 
                                       accept=".pdf,.docx,.rtf">

                                <!-- Drag & Drop Box -->
                                <div @click="$refs.fileInput.click()"
                                     @dragover.prevent="dragOver = true"
                                     @dragleave.prevent="dragOver = false"
                                     @drop.prevent="handleFileDrop($event)"
                                     class="border-2 border-dashed rounded-2xl p-8 lg:p-12 flex flex-col sm:flex-row items-center justify-center gap-6 text-center sm:text-left transition-all duration-300 cursor-pointer group mb-10"
                                     :class="dragOver ? 'border-primary bg-primary-light' : 'border-gray-300 bg-gray-50/50 hover:bg-gray-50 hover:border-primary/50'">
                                     
                                    <div class="h-16 w-16 bg-primary rounded-full flex items-center justify-center flex-shrink-0 shadow-lg group-hover:scale-105 transition-transform"
                                         :class="{ 'river-flow-bg': dragOver }">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-primary-text font-bold text-lg mb-1">Drag and drop your file here</p>
                                        <p class="text-sm text-gray-500">or click to browse from your computer</p>
                                    </div>
                                </div>

                                <!-- Uploaded Files Box -->
                                <div x-show="fileUploaded" class="mb-6">
                                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Uploaded File</p>
                                    <div class="border border-gray-200 rounded-xl p-5 flex flex-col md:flex-row gap-5 items-start justify-between bg-[#F8FAFC] shadow-sm">
                                        <div class="flex items-start gap-4">
                                            <!-- Visual file icon -->
                                            <div class="h-14 w-11 bg-white border border-gray-300 rounded-lg shadow-sm flex-shrink-0 relative overflow-hidden flex flex-col p-1 justify-between">
                                                <div class="absolute right-0 top-0 h-3.5 w-3.5 bg-red-500 text-white font-bold text-[6px] flex items-center justify-center rounded-bl uppercase">PDF</div>
                                                <div class="space-y-1 mt-2.5">
                                                    <div class="h-[1.5px] bg-gray-300 w-full rounded"></div>
                                                    <div class="h-[1.5px] bg-gray-300 w-5/6 rounded"></div>
                                                    <div class="h-[1.5px] bg-gray-300 w-4/5 rounded"></div>
                                                </div>
                                                <div class="h-[1.5px] bg-primary w-1/2 rounded"></div>
                                            </div>
                                            <div>
                                                <p class="text-base font-bold text-primary-text mb-0.5" x-text="uploadedFileName"></p>
                                                <p class="text-sm text-gray-500" x-text="uploadedFileSize + ' • Uploaded just now'"></p>
                                                <!-- Status badges -->
                                                <div class="flex flex-wrap items-center gap-2 mt-2">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-green-50 text-green-700 border border-green-200">Ready for review</span>
                                                    <span class="text-[10px] text-gray-400">✓ Parsed by InternConnect AI</span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Actions -->
                                        <div class="flex gap-2 w-full md:w-auto justify-end flex-shrink-0">
                                            <button type="button" @click="showPreviewModal = true" class="border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-semibold py-2 px-3 rounded-lg transition active:scale-95 flex items-center gap-1.5 shadow-sm flex-shrink-0">
                                                <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span style="white-space: nowrap;">View File</span>
                                            </button>
                                            <button type="button" @click="removeResume()" class="border border-red-200 text-red-600 hover:bg-red-50 text-xs font-semibold py-2 px-3 rounded-lg transition active:scale-95 flex items-center gap-1.5 shadow-sm flex-shrink-0">
                                                <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                <span style="white-space: nowrap;">Delete</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Live Preview Panel inside page -->
                                <div x-show="fileUploaded" class="mt-6 border border-gray-200 rounded-2xl bg-white p-6 shadow-sm">
                                    <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse"></div>
                                            <h4 class="font-bold text-xs text-primary-text uppercase tracking-wider">Document Visualizer</h4>
                                        </div>
                                        <span class="text-[10px] text-gray-400">Mock Parsed View</span>
                                    </div>
                                    
                                    <!-- Simulated Paper Page -->
                                    <div class="border border-gray-100 rounded-xl bg-gray-50/50 p-6 font-mono text-[11px] text-gray-600 leading-relaxed shadow-inner h-[50vh] overflow-hidden relative">
                                        <!-- Watermark -->
                                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-[0.03] rotate-[-12deg]">
                                            <span class="text-5xl font-sans font-bold text-primary">INTERNCONNECT</span>
                                        </div>
                                        
                                        <div class="text-center border-b border-gray-200 pb-4 mb-4">
                                            <h5 class="font-sans font-bold text-sm text-gray-900 tracking-tight" x-text="uploadedFileName.replace(/\.[^/.]+$/, '')"></h5>
                                            <p class="font-sans text-[10px] text-gray-500 mt-1">sarahpeters@internconnect.com • <span x-text="phone"></span> • Lagos, Nigeria</p>
                                        </div>
                                        
                                        <div class="space-y-4 font-sans">
                                            <div>
                                                <p class="font-bold text-[11px] text-primary uppercase tracking-wide mb-1">Education</p>
                                                <div class="pl-2 border-l-2 border-gray-200">
                                                    <p class="font-semibold text-gray-800">B.Sc. Computer Science (First Class Honours)</p>
                                                    <p class="text-gray-500 text-[10px]">University of Lagos • 2022 - Present</p>
                                                </div>
                                            </div>
                                            
                                            <div>
                                                <p class="font-bold text-[11px] text-primary uppercase tracking-wide mb-1">Experience</p>
                                                <div class="pl-2 border-l-2 border-gray-200">
                                                    <p class="font-semibold text-gray-800">Frontend Developer Intern</p>
                                                    <p class="text-gray-500 text-[10px]">TechLabs Nigeria • 6 Months</p>
                                                </div>
                                            </div>
                                            
                                            <div>
                                                <p class="font-bold text-[11px] text-primary uppercase tracking-wide mb-1">Skills Highlight</p>
                                                <div class="flex flex-wrap gap-1.5 pt-1 pl-2">
                                                    <template x-for="skill in parsedSkills">
                                                        <span class="text-[9px] font-semibold bg-[#EEF2FF] text-primary px-2 py-0.5 rounded" x-text="skill"></span>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-12 pt-8 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                                    <button type="button" @click="step = 1" class="w-full sm:w-auto justify-center border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-semibold py-3 px-6 rounded-xl transition active:scale-95 flex items-center gap-2 shadow-sm order-2 sm:order-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" /></svg>
                                        <span style="white-space: nowrap;">Previous</span>
                                    </button>
                                    <button type="button" @click="step = 3" class="w-full sm:w-auto justify-center bg-primary hover:bg-primary-hover text-white text-sm font-semibold py-3 px-6 rounded-xl transition active:scale-95 shadow-sm flex items-center gap-2 order-1 sm:order-2">
                                        <span style="white-space: nowrap;">Next: Cover Letter</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- ================= STEP 3: COVER LETTER ================= -->
                            <div x-show="step === 3" style="display: none;"
                                 x-transition:enter="transition ease-out duration-300 transform delay-100"
                                 x-transition:enter-start="opacity-0 translate-x-8"
                                 x-transition:enter-end="opacity-100 translate-x-0"
                                 x-transition:leave="transition ease-in duration-200 transform absolute top-0 left-0 right-0 w-full"
                                 x-transition:leave-start="opacity-100 translate-x-0"
                                 x-transition:leave-end="opacity-0 -translate-x-8"
                                 class="w-full pb-4">
                                
                                <h2 class="text-3xl font-bold text-primary-text mb-2">Statement of Intent / Cover Letter</h2>
                                <p class="text-gray-500 mb-8 text-base">Explain your motivation for applying and how your skills align with the internship requirements.</p>

                                <!-- Toggle: Type vs Upload -->
                                <div x-data="{ clMode: 'type' }" class="mb-8">
                                    <div class="w-full sm:inline-flex bg-gray-100 rounded-xl p-1 gap-1 mb-8 flex">
                                        <button type="button" @click="clMode = 'type'"
                                                :class="clMode === 'type' ? 'bg-white shadow-sm text-primary font-bold' : 'text-gray-500 hover:text-gray-700'"
                                                class="flex-1 sm:flex-none sm:px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center justify-center gap-2">
                                            <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            <span style="white-space: nowrap;">Type Letter</span>
                                        </button>
                                        <button type="button" @click="clMode = 'upload'"
                                                :class="clMode === 'upload' ? 'bg-white shadow-sm text-primary font-bold' : 'text-gray-500 hover:text-gray-700'"
                                                class="flex-1 sm:flex-none sm:px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center justify-center gap-2">
                                            <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                            <span style="white-space: nowrap;">Upload File</span>
                                        </button>
                                    </div>

                                    <!-- Type mode -->
                                    <div x-show="clMode === 'type'" x-transition>
                                        <label class="block text-xs font-bold text-gray-900 uppercase tracking-wider mb-3">Statement of Intent</label>
                                        <textarea name="cover_letter" x-model="coverLetter" rows="12"
                                                  class="w-full px-6 py-5 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white focus:border-transparent transition-colors resize-none text-gray-700 placeholder-gray-400 text-base leading-relaxed shadow-sm"
                                                  placeholder="Type or paste your cover letter here..."></textarea>
                                        <div class="flex items-center justify-between mt-4 px-1">
                                            <span class="text-sm text-gray-500 font-medium">Professional tone recommended.</span>
                                            <span class="text-sm font-bold" :class="coverLetter.length > 2000 ? 'text-red-500' : 'text-gray-900'" x-text="coverLetter.length + ' / 2,000 characters'"></span>
                                        </div>
                                    </div>

                                    <!-- Upload mode -->
                                    <div x-show="clMode === 'upload'" x-transition style="display:none;">
                                        <input type="file" name="cover_letter_file" x-ref="clFileInput"
                                               @change="handleCoverLetterFile($event)"
                                               class="hidden" accept=".pdf,.docx,.rtf">

                                        <!-- Drop zone (hidden once file uploaded) -->
                                        <div x-show="!coverLetterFile"
                                             @click="$refs.clFileInput.click()"
                                             @dragover.prevent="clDragOver = true"
                                             @dragleave.prevent="clDragOver = false"
                                             @drop.prevent="handleCoverLetterDrop($event)"
                                             :class="clDragOver ? 'border-primary bg-primary-light' : 'border-gray-300 bg-gray-50/50 hover:bg-gray-50 hover:border-primary/50'"
                                             class="border-2 border-dashed rounded-2xl p-8 lg:p-12 flex flex-col sm:flex-row items-center justify-center gap-6 text-center sm:text-left transition-all duration-300 cursor-pointer group mb-10">
                                            <div class="h-16 w-16 bg-primary rounded-full flex items-center justify-center flex-shrink-0 shadow-lg group-hover:scale-105 transition-transform" :class="{ 'river-flow-bg': clDragOver }">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                            </div>
                                            <p class="font-bold text-primary-text mb-1">Upload your cover letter</p>
                                            <p class="text-sm text-gray-500">PDF, DOCX or RTF · Max 5MB</p>
                                        </div>

                                        <!-- Uploaded file row -->
                                        <div x-show="coverLetterFile" class="border border-gray-200 rounded-xl p-4 flex items-center justify-between bg-[#F8FAFC] shadow-sm">
                                            <div class="flex items-center gap-3">
                                                <div class="h-10 w-8 bg-white border border-gray-300 rounded-lg flex items-center justify-center flex-shrink-0">
                                                    <span class="text-[8px] font-bold text-red-500 uppercase">PDF</span>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-primary-text" x-text="coverLetterFileName"></p>
                                                    <span class="text-[10px] font-semibold text-emerald-600">✓ Ready to submit</span>
                                                </div>
                                            </div>
                                            <button type="button" @click="removeCoverLetterFile()"
                                                    class="text-xs text-red-500 hover:text-red-700 font-semibold border border-red-100 hover:bg-red-50 px-3 py-1.5 rounded-lg transition">
                                                Remove
                                            </button>
                                        </div>

                                        <p class="text-xs text-gray-400 mt-4">Upload your pre-written cover letter document. If you also typed a letter above, the uploaded file takes priority.</p>
                                    </div>
                                </div>

                                <div class="mt-8 pt-8 border-t border-gray-200 flex flex-col sm:flex-row items-center gap-3">
                                    <!-- Submit — top on mobile, right on desktop -->
                                    <button type="submit" 
                                            :disabled="!fileUploaded || coverLetter.length > 2000"
                                            class="w-full sm:w-auto sm:ml-auto bg-primary hover:bg-primary-hover disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-semibold py-3 px-6 rounded-xl transition active:scale-95 shadow-sm flex items-center justify-center gap-2 order-1 sm:order-3">
                                        Submit Application
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                        </svg>
                                    </button>

                                    <!-- Save for later — middle on mobile, center on desktop -->
                                    <button type="button" class="w-full sm:w-auto justify-center border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-semibold py-3 px-6 rounded-xl transition active:scale-95 flex items-center gap-2 order-2 shadow-sm">
                                        Save for later
                                    </button>

                                    <!-- Previous — bottom on mobile, left on desktop -->
                                    <button type="button" @click="step = 2" class="w-full sm:w-auto justify-center border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-semibold py-3 px-6 rounded-xl transition active:scale-95 flex items-center gap-2 order-3 sm:order-1 sm:mr-auto shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" /></svg>
                                        Previous
                                    </button>
                                </div>
                            </div>
                            
                        </form>
                    </div>

                    <!-- ════════════ Extra Info Cards (Dynamic per Step) ════════════ -->
                    
                    <!-- Show on Step 2 (Resume) -->
                    <div x-show="step === 2" 
                         x-transition:enter="transition ease-out duration-300 delay-300"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         style="display: none;" 
                         class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                         
                        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm flex gap-4 hover:shadow-md transition-shadow">
                            <div class="flex-shrink-0 h-10 w-10 bg-primary-light text-primary rounded-xl flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-primary-text mb-1">Secure & Confidential</h4>
                                <p class="text-xs text-gray-500 leading-relaxed">Your documents are encrypted and shared only with verified recruiters.</p>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm flex gap-4 hover:shadow-md transition-shadow">
                            <div class="flex-shrink-0 h-10 w-10 bg-primary-light text-primary rounded-xl flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-primary-text mb-1">AI Optimization</h4>
                                <p class="text-xs text-gray-500 leading-relaxed">Our system scans your resume to suggest relevant internships automatically.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Show on Step 3 (Cover Letter) -->
                    <div x-show="step === 3" 
                         x-transition:enter="transition ease-out duration-300 delay-300"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         style="display: none;" 
                         class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                         
                        <div class="bg-blue-50 rounded-2xl border border-blue-100 p-6 shadow-sm flex gap-4 hover:shadow-md transition-shadow">
                            <div class="flex-shrink-0 h-10 w-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-blue-900 mb-1">Personalize it</h4>
                                <p class="text-xs text-blue-700 leading-relaxed">Tailor your letter to the specific company goals mentioned in the job post.</p>
                            </div>
                        </div>
                        
                        <div class="bg-orange-50 rounded-2xl border border-orange-100 p-6 shadow-sm flex gap-4 hover:shadow-md transition-shadow">
                            <div class="flex-shrink-0 h-10 w-10 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-orange-900 mb-1">Highlight Projects</h4>
                                <p class="text-xs text-orange-700 leading-relaxed">Mention 1-2 specific projects where you demonstrated the required tech stack.</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- ════════════ Full Screen Preview Modal ════════════ -->
    <div x-show="showPreviewModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
         
        <!-- Overlay -->
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="showPreviewModal = false"></div>
        
        <!-- Modal Container -->
        <div class="flex min-h-full items-center justify-center p-4 sm:p-6 lg:p-8">
            <div class="relative transform overflow-hidden rounded-2xl bg-white shadow-2xl transition-all w-full max-w-3xl flex flex-col h-[90vh] border border-gray-100">

                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50 flex-shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 bg-red-50 text-red-500 rounded-xl flex items-center justify-center font-bold text-sm border border-red-100">PDF</div>
                        <div>
                            <h3 class="text-base font-bold text-primary-text leading-tight" x-text="uploadedFileName"></h3>
                            <p class="text-xs text-gray-500" x-text="uploadedFileSize + ' • View only'"></p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <!-- Page indicator -->
                        <span class="text-xs text-gray-400 font-medium hidden sm:inline">3 pages</span>
                        <button type="button" @click="showPreviewModal = false" class="p-2 text-gray-400 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Modal Content — Scrollable multi-page document -->
                <div class="flex-grow overflow-y-auto bg-gray-200/60" style="padding: 32px 20px; display: flex; flex-direction: column; align-items: center; gap: 24px;">

                    <!-- ═══ PAGE 1 ═══ -->
                    <div class="bg-white w-full max-w-2xl shadow-md border border-gray-200 rounded-sm" style="padding: 48px 48px 40px;">
                        <!-- Watermark -->
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none" style="opacity: 0.025; transform: rotate(-12deg);">
                                <span class="font-bold text-primary" style="font-size: 48px; letter-spacing: 0.05em;">INTERNCONNECT</span>
                            </div>

                            <!-- Header -->
                            <div class="text-center pb-6 mb-8" style="border-bottom: 2px solid #4F46E5;">
                                <h1 class="font-bold text-gray-900" style="font-size: 22px; letter-spacing: -0.02em;" x-text="uploadedFileName.replace(/\.[^/.]+$/, '')"></h1>
                                <p class="text-gray-500 mt-2" style="font-size: 12px;">sarahpeters@internconnect.com &nbsp;•&nbsp; <span x-text="phone"></span> &nbsp;•&nbsp; Lagos, Nigeria</p>
                                <p class="text-primary font-medium mt-1" style="font-size: 12px;">github.com/sarahpeters &nbsp;•&nbsp; linkedin.com/in/sarahpeters</p>
                            </div>

                            <!-- Professional Summary -->
                            <div class="mb-7">
                                <h2 class="font-bold text-primary uppercase mb-2" style="font-size: 10px; letter-spacing: 0.1em; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px;">Professional Summary</h2>
                                <p class="text-gray-700 leading-relaxed" style="font-size: 12px;">Enthusiastic and detail-oriented Computer Science student with a strong foundation in frontend web technologies and modern frameworks. Passionate about building accessible, performant, and premium user experiences. Proven ability to work collaboratively in agile teams and deliver production-quality code under tight deadlines.</p>
                            </div>

                            <!-- Education -->
                            <div class="mb-7">
                                <h2 class="font-bold text-primary uppercase mb-3" style="font-size: 10px; letter-spacing: 0.1em; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px;">Education</h2>
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-bold text-gray-900" style="font-size: 12px;">B.Sc. in Computer Science (First Class Honours)</p>
                                        <p class="text-gray-600" style="font-size: 11px;">University of Lagos, Nigeria</p>
                                        <p class="text-gray-500 mt-1" style="font-size: 10px;">Relevant Courses: Data Structures, Web Development, Database Systems, Software Engineering</p>
                                    </div>
                                    <span class="text-gray-500 font-medium flex-shrink-0 ml-4" style="font-size: 11px;">2022 – Present</span>
                                </div>
                            </div>

                            <!-- Professional Experience -->
                            <div class="mb-7">
                                <h2 class="font-bold text-primary uppercase mb-3" style="font-size: 10px; letter-spacing: 0.1em; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px;">Professional Experience</h2>
                                <div class="mb-4">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="font-bold text-gray-900" style="font-size: 12px;">Frontend Developer Intern</p>
                                            <p class="text-gray-600" style="font-size: 11px;">TechLabs Nigeria, Lagos</p>
                                        </div>
                                        <span class="text-gray-500 font-medium flex-shrink-0 ml-4" style="font-size: 11px;">Jan 2026 – Present</span>
                                    </div>
                                    <ul style="list-style: disc; padding-left: 16px; margin-top: 6px;">
                                        <li class="text-gray-600" style="font-size: 11px; margin-bottom: 3px;">Collaborated with design teams to translate high-fidelity Figma mockups into clean, semantic HTML/CSS code.</li>
                                        <li class="text-gray-600" style="font-size: 11px; margin-bottom: 3px;">Integrated interactive states and client-side logic using Alpine.js, improving UX responsiveness by 40%.</li>
                                        <li class="text-gray-600" style="font-size: 11px;">Improved website loading speed by 25% through asset optimization and Tailwind pruning.</li>
                                    </ul>
                                </div>
                                <div>
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="font-bold text-gray-900" style="font-size: 12px;">Web Development Assistant (Volunteer)</p>
                                            <p class="text-gray-600" style="font-size: 11px;">Lagos State University Tech Hub</p>
                                        </div>
                                        <span class="text-gray-500 font-medium flex-shrink-0 ml-4" style="font-size: 11px;">Jun 2024 – Dec 2025</span>
                                    </div>
                                    <ul style="list-style: disc; padding-left: 16px; margin-top: 6px;">
                                        <li class="text-gray-600" style="font-size: 11px; margin-bottom: 3px;">Built and maintained the hub's internal learning portal using PHP and MySQL.</li>
                                        <li class="text-gray-600" style="font-size: 11px;">Mentored 15+ junior students on HTML, CSS, and JavaScript fundamentals.</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Page number -->
                            <div class="text-center mt-8" style="border-top: 1px solid #f3f4f6; padding-top: 12px;">
                                <span class="text-gray-300" style="font-size: 9px;">Page 1 of 3</span>
                            </div>
                        </div>
                    </div>

                    <!-- ═══ PAGE 2 ═══ -->
                    <div class="bg-white w-full max-w-2xl shadow-md border border-gray-200 rounded-sm" style="padding: 48px 48px 40px;">
                        <!-- Technical Skills -->
                        <div class="mb-7">
                            <h2 class="font-bold text-primary uppercase mb-3" style="font-size: 10px; letter-spacing: 0.1em; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px;">Technical Skills</h2>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                                <div>
                                    <p class="font-bold text-gray-800 uppercase" style="font-size: 9px; letter-spacing: 0.08em;">Languages &amp; Frameworks</p>
                                    <p class="text-gray-600 mt-1" style="font-size: 11px;">PHP, JavaScript (ES6+), HTML5, CSS3, Tailwind CSS, Alpine.js, Vue.js (basics)</p>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800 uppercase" style="font-size: 9px; letter-spacing: 0.08em;">Tools &amp; Methods</p>
                                    <p class="text-gray-600 mt-1" style="font-size: 11px;">Git, GitHub, VS Code, Figma, Agile/Scrum, REST APIs, MySQL, Postman</p>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800 uppercase" style="font-size: 9px; letter-spacing: 0.08em;">Soft Skills</p>
                                    <p class="text-gray-600 mt-1" style="font-size: 11px;">Team collaboration, critical thinking, attention to detail, technical writing</p>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800 uppercase" style="font-size: 9px; letter-spacing: 0.08em;">Languages Spoken</p>
                                    <p class="text-gray-600 mt-1" style="font-size: 11px;">English (Fluent), Yoruba (Native)</p>
                                </div>
                            </div>
                        </div>

                        <!-- Projects -->
                        <div class="mb-7">
                            <h2 class="font-bold text-primary uppercase mb-3" style="font-size: 10px; letter-spacing: 0.1em; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px;">Projects</h2>
                            <div class="mb-4">
                                <div class="flex justify-between items-start">
                                    <p class="font-bold text-gray-900" style="font-size: 12px;">InternConnect – Internship Platform UI</p>
                                    <span class="text-gray-500 font-medium flex-shrink-0 ml-4" style="font-size: 11px;">2025</span>
                                </div>
                                <p class="text-gray-600 mt-1" style="font-size: 11px;">Designed and built the candidate-facing application flow for an internship management platform using PHP, Alpine.js, and Tailwind CSS. Implemented multi-step forms, file uploads, drag-and-drop, and real-time validation.</p>
                                <p class="text-primary mt-1" style="font-size: 10px;">github.com/sarahpeters/internconnect-ui</p>
                            </div>
                            <div>
                                <div class="flex justify-between items-start">
                                    <p class="font-bold text-gray-900" style="font-size: 12px;">Campus Event Scheduler – Web App</p>
                                    <span class="text-gray-500 font-medium flex-shrink-0 ml-4" style="font-size: 11px;">2024</span>
                                </div>
                                <p class="text-gray-600 mt-1" style="font-size: 11px;">Full-stack scheduling application for student clubs. Features include RSVP management, email notifications, and an admin dashboard. Built with PHP/MySQL backend and vanilla JS frontend.</p>
                                <p class="text-primary mt-1" style="font-size: 10px;">github.com/sarahpeters/campus-scheduler</p>
                            </div>
                        </div>

                        <!-- Certifications -->
                        <div class="mb-7">
                            <h2 class="font-bold text-primary uppercase mb-3" style="font-size: 10px; letter-spacing: 0.1em; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px;">Certifications</h2>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <p class="text-gray-800 font-semibold" style="font-size: 11px;">Responsive Web Design — freeCodeCamp</p>
                                    <span class="text-gray-500" style="font-size: 10px;">2023</span>
                                </div>
                                <div class="flex justify-between">
                                    <p class="text-gray-800 font-semibold" style="font-size: 11px;">JavaScript Algorithms &amp; Data Structures — freeCodeCamp</p>
                                    <span class="text-gray-500" style="font-size: 10px;">2023</span>
                                </div>
                                <div class="flex justify-between">
                                    <p class="text-gray-800 font-semibold" style="font-size: 11px;">Git &amp; GitHub Fundamentals — LinkedIn Learning</p>
                                    <span class="text-gray-500" style="font-size: 10px;">2024</span>
                                </div>
                            </div>
                        </div>

                        <!-- Page number -->
                        <div class="text-center mt-8" style="border-top: 1px solid #f3f4f6; padding-top: 12px;">
                            <span class="text-gray-300" style="font-size: 9px;">Page 2 of 3</span>
                        </div>
                    </div>

                    <!-- ═══ PAGE 3 ═══ -->
                    <div class="bg-white w-full max-w-2xl shadow-md border border-gray-200 rounded-sm" style="padding: 48px 48px 40px;">
                        <!-- Awards & Achievements -->
                        <div class="mb-7">
                            <h2 class="font-bold text-primary uppercase mb-3" style="font-size: 10px; letter-spacing: 0.1em; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px;">Awards &amp; Achievements</h2>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <p class="text-gray-800 font-semibold" style="font-size: 11px;">Best Frontend Project — UNILAG Tech Fair 2025</p>
                                    <span class="text-gray-500" style="font-size: 10px;">2025</span>
                                </div>
                                <div class="flex justify-between">
                                    <p class="text-gray-800 font-semibold" style="font-size: 11px;">Dean's List (Top 5% GPA) — University of Lagos</p>
                                    <span class="text-gray-500" style="font-size: 10px;">2022–2024</span>
                                </div>
                                <div class="flex justify-between">
                                    <p class="text-gray-800 font-semibold" style="font-size: 11px;">Hackathon Runner-Up — Lagos Startup Weekend</p>
                                    <span class="text-gray-500" style="font-size: 10px;">2024</span>
                                </div>
                            </div>
                        </div>

                        <!-- Extracurricular -->
                        <div class="mb-7">
                            <h2 class="font-bold text-primary uppercase mb-3" style="font-size: 10px; letter-spacing: 0.1em; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px;">Extracurricular Activities</h2>
                            <div class="space-y-3">
                                <div>
                                    <p class="font-bold text-gray-900" style="font-size: 12px;">Vice President — Computer Science Students Association (CSSA)</p>
                                    <p class="text-gray-600" style="font-size: 11px;">Organized 3 annual hackathons, managing 200+ participants and sponsor coordination.</p>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900" style="font-size: 12px;">Technical Writer — UNILAG Tech Blog</p>
                                    <p class="text-gray-600" style="font-size: 11px;">Published 12 articles on modern frontend practices reaching 5,000+ monthly readers.</p>
                                </div>
                            </div>
                        </div>

                        <!-- References -->
                        <div class="mb-7">
                            <h2 class="font-bold text-primary uppercase mb-3" style="font-size: 10px; letter-spacing: 0.1em; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px;">References</h2>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                                <div>
                                    <p class="font-bold text-gray-900" style="font-size: 11px;">Dr. Adewale Okonkwo</p>
                                    <p class="text-gray-600" style="font-size: 10px;">Head of Department, Computer Science</p>
                                    <p class="text-gray-500" style="font-size: 10px;">University of Lagos</p>
                                    <p class="text-primary" style="font-size: 10px;">a.okonkwo@unilag.edu.ng</p>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900" style="font-size: 11px;">Mr. Emeka Nwosu</p>
                                    <p class="text-gray-600" style="font-size: 10px;">Lead Engineer, TechLabs Nigeria</p>
                                    <p class="text-gray-500" style="font-size: 10px;">Lagos, Nigeria</p>
                                    <p class="text-primary" style="font-size: 10px;">e.nwosu@techlabs.ng</p>
                                </div>
                            </div>
                        </div>

                        <!-- Verification Footer -->
                        <div class="text-center mt-10" style="border-top: 1px solid #e5e7eb; padding-top: 16px;">
                            <div class="inline-flex items-center gap-2">
                                <svg class="h-3 w-3 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                <span class="text-gray-400" style="font-size: 9px;">Verified by InternConnect Credentialing Engine</span>
                            </div>
                            <p class="text-gray-300 mt-1" style="font-size: 9px;">Page 3 of 3</p>
                        </div>
                    </div>

                </div>
                
                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between bg-gray-50/50 flex-shrink-0">
                    <span class="text-xs text-gray-400">Scroll to view all pages</span>
                    <button type="button" @click="showPreviewModal = false" class="bg-primary hover:bg-primary-hover text-white text-sm font-semibold py-2.5 px-5 rounded-xl transition active:scale-95 shadow-sm">
                        Close Preview
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
