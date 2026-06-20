<?php

declare(strict_types=1);

/**
 * Page: Verify Code
 *
 * Allows users to verify their 6-digit recovery code.
 */

$isError = ($_GET['error'] ?? '') === 'invalid';
?>
<section id="verify-code-page" class="flex w-full h-screen overflow-hidden font-sans" style="background-color: #F8F9FA;">

    <!-- ═══════════════════════════════════════════════════ -->
    <!-- Left Section: Form                                   -->
    <!-- ═══════════════════════════════════════════════════ -->
    <div class="w-full md:w-1/2 flex flex-col p-8 lg:p-12 overflow-y-auto" style="background-color: #F8F9FA;">

        <!-- Logo -->
        <a href="<?= url('/') ?>" class="flex-shrink-0 flex items-center mb-6">
            <img src="<?= asset('assets/images/logos/logo_color_name.svg') ?>" alt="InternConnect" class="h-6 w-auto">
        </a>

        <!-- Card -->
        <div class="w-full max-w-[460px] mx-auto my-auto rounded-3xl flex flex-col items-center px-10 py-12" style="background-color: #ffffff; border: 1px solid #E2E8F0;">

            <!-- Icon -->
            <div class="w-16 h-16 rounded-full flex items-center justify-center mb-6" style="background-color: #EEF2FF;">
                <svg class="w-8 h-8" style="color: #4F47E6;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
            </div>

            <!-- Title & Description -->
            <h1 class="text-[26px] leading-[32px] font-bold text-[#191C1D] mb-2 text-center tracking-tight">
                Enter Verification Code
            </h1>
            <p class="text-[14px] leading-[22px] text-[#464555] mb-8 text-center max-w-[320px]">
                We've sent a 6-digit verification code to your email. Please also check your spam or trash folder.
            </p>

            <!-- Error Alert -->
            <?php if ($isError): ?>
                <div class="w-full text-center py-2.5 px-4 rounded-lg text-[13px] font-medium mb-4" style="background-color: #FDE8E8; color: #E02424; border: 1px solid #F8B4B4;">
                    Invalid verification code. Please try again.
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="<?= url('/verify-code') ?>" method="POST" class="w-full max-w-[380px]" style="display: flex; flex-direction: column; gap: 1.25rem;">

                <!-- Hidden Input to store full code -->
                <input type="hidden" name="code" id="verification-code" required>

                <!-- 6 Box Inputs -->
                <div x-data="codeInputs()" class="flex justify-between gap-2.5 max-w-[340px] mx-auto w-full">
                    <template x-for="i in 6" :key="i">
                        <input
                            type="text"
                            maxlength="1"
                            pattern="[0-9]"
                            inputmode="numeric"
                            :id="'code-' + i"
                            class="w-12 h-12 text-center text-xl font-bold rounded-lg border border-brandBorder bg-white focus:ring-2 focus:ring-primary focus:border-primary focus:outline-none transition-all duration-150 transform focus:scale-105"
                            @input="handleInput($event, i)"
                            @keydown.backspace="handleBackspace($event, i)"
                            @paste="handlePaste($event)"
                            required
                        >
                    </template>
                </div>

                <!-- Timer / Expiration Countdown -->
                <div x-data="timer(60)" class="text-center text-[14px] text-[#464555] mt-2 mb-4">
                    <template x-if="timeLeft > 0">
                        <span>Resend code in <strong class="text-primary" x-text="formatTime(timeLeft)">1:00</strong></span>
                    </template>
                    <template x-if="timeLeft === 0">
                        <div>
                            Didn't receive the code? 
                            <a href="#" @click.prevent="resend()" class="text-primary font-medium hover:text-primary-hover transition-colors">Resend Code</a>
                        </div>
                    </template>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    id="verify-code-btn"
                    class="w-full bg-primary text-white py-3 rounded-lg text-[16px] font-medium hover:bg-primary-hover transition-colors shadow-sm flex items-center justify-center gap-2"
                >
                    Verify Code
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>

            </form>

            <!-- Back to Forgot Password -->
            <div class="mt-8 text-center">
                <a href="<?= url('/forgot-password') ?>" class="inline-flex items-center gap-1.5 text-[14px] font-medium transition-colors" style="color: #4F47E6;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Back to Forgot Password
                </a>
            </div>

        </div>
        <!-- /Card -->

        <!-- Footer -->
        <div class="flex-shrink-0 flex justify-between items-center text-[12px] text-[#464555] font-medium uppercase tracking-wider pt-4">
            <span>&copy; 2024 INTERNCONNECT.</span>
            <div class="space-x-6">
                <a href="#" class="hover:text-[#191C1D] transition-colors">PRIVACY</a>
                <a href="#" class="hover:text-[#191C1D] transition-colors">TERMS</a>
            </div>
        </div>

    </div>
    <!-- /Left Section -->

    <!-- ═══════════════════════════════════════════════════ -->
    <!-- Right Section: Presentation                          -->
    <!-- ═══════════════════════════════════════════════════ -->
    <div class="hidden md:flex w-1/2 text-white flex-col relative items-center justify-center p-12 overflow-hidden" style="background-color: #1A1C3C;">

        <!-- Background gradient -->
        <div class="absolute inset-0 bg-gradient-to-br from-[#1E234B] to-[#12142B] z-0"></div>

        <!-- Plant image backdrop blended -->
        <div class="absolute inset-0 bg-cover bg-bottom mix-blend-overlay z-0" style="opacity: 0.35; background-image: url('<?= asset('assets/images/plant.png') ?>');"></div>

        <!-- Subtle pattern overlay -->
        <div class="absolute inset-0 mix-blend-overlay z-0" style="opacity: 0.05; background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>

        <!-- Large abstract geometry in background -->
        <div class="absolute z-0" style="bottom: -10%; right: -10%; width: 75%; height: 75%; border: 40px solid rgba(255,255,255,0.05); border-top-left-radius: 80px;"></div>

        <!-- Content -->
        <div class="relative z-10 w-full max-w-[500px]">

            <!-- Badge -->
            <div class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 mb-6" style="border: 1px solid rgba(255,255,255,0.2); background-color: rgba(255,255,255,0.05); backdrop-filter: blur(4px);">
                <svg class="w-4 h-4" style="color: rgba(255,255,255,0.8);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-[12px] font-semibold tracking-wider uppercase" style="color: rgba(255,255,255,0.9);">Secure Account Recovery</span>
            </div>

            <!-- Headline -->
            <h2 class="font-bold mb-4 tracking-tight text-white" style="font-size: 48px; line-height: 50px;">
                Verify your<br>
                identity to<br>
                protect your <span class="font-serif italic font-light" style="color: rgba(255,255,255,0.9);">account.</span>
            </h2>

            <!-- Description -->
            <p class="mb-12 max-w-md" style="font-size: 18px; line-height: 28px; color: rgba(255,255,255,0.7);">
                Enter the six-digit verification code sent to your email to verify your access.
            </p>

            <!-- Info Cards -->
            <div class="flex gap-4">

                <!-- Card 1: Protected Access -->
                <div class="rounded-xl p-4 flex-1 transition-all cursor-default" style="background-color: rgba(36,42,77,0.8); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(12px);">
                    <div class="mb-3">
                        <svg class="w-5 h-5" style="color: rgba(255,255,255,0.8);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                    </div>
                    <div class="text-[10px] font-bold tracking-widest uppercase mb-1" style="color: rgba(255,255,255,0.6);">Protected Access</div>
                    <div class="font-semibold text-white text-[15px]">Your account stays secure</div>
                </div>

                <!-- Card 2: Quick Recovery -->
                <div class="rounded-xl p-4 flex-1 transition-all cursor-default" style="background-color: rgba(36,42,77,0.8); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(12px);">
                    <div class="mb-3">
                        <svg class="w-5 h-5" style="color: rgba(255,255,255,0.8);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 13.5 10.5 6.75 14.25 10.5 20.25 4.5M3.75 13.5H9m-5.25 0V9" />
                        </svg>
                    </div>
                    <div class="text-[10px] font-bold tracking-widest uppercase mb-1" style="color: rgba(255,255,255,0.6);">Quick Recovery</div>
                    <div class="font-semibold text-white text-[15px]">Reset in just a few steps</div>
                </div>

            </div>
            <!-- /Info Cards -->

        </div>
        <!-- /Content -->

    </div>
    <!-- /Right Section -->

</section>

<!-- Alpine.js functions for 6-Digit input boxes and countdown timer -->
<script>
    function codeInputs() {
        return {
            handleInput(e, index) {
                const val = e.target.value;
                // Keep only numeric digit
                e.target.value = val.replace(/[^0-9]/g, '');
                if (e.target.value && index < 6) {
                    const nextInput = document.getElementById('code-' + (index + 1));
                    if (nextInput) nextInput.focus();
                }
                this.updateHiddenField();
            },
            handleBackspace(e, index) {
                if (!e.target.value && index > 1) {
                    const prevInput = document.getElementById('code-' + (index - 1));
                    if (prevInput) {
                        prevInput.focus();
                        prevInput.value = '';
                    }
                }
                this.updateHiddenField();
            },
            handlePaste(e) {
                e.preventDefault();
                const pasteData = (e.clipboardData || window.clipboardData).getData('text').trim();
                if (/^\d{6}$/.test(pasteData)) {
                    for (let i = 1; i <= 6; i++) {
                        const input = document.getElementById('code-' + i);
                        if (input) input.value = pasteData[i - 1];
                    }
                    const lastInput = document.getElementById('code-6');
                    if (lastInput) lastInput.focus();
                    this.updateHiddenField();
                }
            },
            updateHiddenField() {
                let code = '';
                for (let i = 1; i <= 6; i++) {
                    const input = document.getElementById('code-' + i);
                    if (input) {
                        code += input.value;
                    }
                }
                document.getElementById('verification-code').value = code;
            }
        };
    }

    function timer(seconds) {
        return {
            timeLeft: seconds,
            init() {
                const interval = setInterval(() => {
                    if (this.timeLeft > 0) {
                        this.timeLeft--;
                    } else {
                        clearInterval(interval);
                    }
                }, 1000);
            },
            formatTime(secs) {
                const minutes = Math.floor(secs / 60);
                const seconds = secs % 60;
                return `${minutes}:${seconds.toString().padStart(2, '0')}`;
            },
            resend() {
                // In production, trigger code resend endpoint.
                // Reset timer for demo purposes:
                this.timeLeft = 60;
                this.init();
            }
        };
    }
</script>
