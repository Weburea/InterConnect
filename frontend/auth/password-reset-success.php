<?php

declare(strict_types=1);

/**
 * View: Password Reset Success Screen
 * Layout: auth (no navbar / footer — clean slate)
 */

$extraCss = ['assets/css/welcome.css'];
?>

<style>
@keyframes wlcBadgeRipple {
    0% { box-shadow: 0 0 0 0 rgba(222, 247, 236, 1); }
    50% { box-shadow: 0 0 0 16px rgba(222, 247, 236, 0.6); }
    100% { box-shadow: 0 0 0 0 rgba(222, 247, 236, 0); }
}
@keyframes wlcCheckDraw {
    0% { stroke-dashoffset: 40; opacity: 0; }
    20% { stroke-dashoffset: 0; opacity: 1; }
    80% { stroke-dashoffset: 0; opacity: 1; }
    100% { stroke-dashoffset: -40; opacity: 0; }
}
.wlc-badge-animated {
    animation: wlcBadgeRipple 2.5s infinite ease-in-out !important;
}
.wlc-check-animated {
    stroke-dasharray: 40;
    stroke-dashoffset: 40;
    animation: wlcCheckDraw 2.5s infinite ease-in-out !important;
}
</style>

<div class="wlc-page">

    <!-- ── Header ── -->
    <header class="wlc-header">
        <a href="<?= url('/') ?>" class="wlc-logo" aria-label="InternConnect home">
            <img src="<?= asset('assets/images/logos/logo_color_name.svg') ?>" alt="InternConnect">
        </a>

        <!-- Authenticated Navbar Concept -->
        <nav class="wlc-nav-links" aria-label="Main navigation">
            <a href="<?= url('/internships') ?>" class="wlc-nav-link">Browse Internships</a>
            <a href="<?= url('/dashboard') ?>" class="wlc-nav-link">Dashboard</a>
            <a href="<?= url('/saved') ?>" class="wlc-nav-link">Saved</a>
        </nav>

        <!-- Empty placeholder to balance header flex justify-between -->
        <div style="width: 140px;" aria-hidden="true"></div>
    </header>

    <!-- ── Main ── -->
    <main class="wlc-main">
        <div class="wlc-grid">

            <!-- Left: Image Card -->
            <div class="wlc-card" role="img" aria-label="Professional career illustration">
                <img src="<?= asset('assets/images/password_image.jpg') ?>" alt="Welcome">
                <div class="wlc-card-overlay" aria-hidden="true"></div>
                <div class="wlc-card-quote">
                    <h3>Your account has been<br>secured successfully.</h3>
                    <div class="wlc-card-bar" aria-hidden="true"></div>
                </div>
            </div>

            <!-- Right: Content -->
            <div class="wlc-right">

                <!-- Checkmark Badge -->
                <div class="wlc-badge wlc-badge-animated" aria-hidden="true" style="background-color: #DEF7EC; border: none; display: flex; align-items: center; justify-content: center; width: 56px; height: 56px; border-radius: 9999px; box-shadow: none;">
                    <svg fill="none" viewBox="0 0 24 24" stroke="#0E9F6E" stroke-width="3" style="width: 28px; height: 28px; color: #0E9F6E;">
                        <path class="wlc-check-animated" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" style="stroke: #0E9F6E;" />
                    </svg>
                </div>

                <!-- Heading -->
                <h1 class="wlc-h1" style="font-size: 56px; line-height: 58px; font-weight: 700; margin-bottom: 24px; color: #191C1D;">
                    Password<br>
                    Reset.
                </h1>

                <!-- Subtitle -->
                <p class="wlc-sub" style="font-size: 16px; line-height: 26px; color: #464555; margin-bottom: 32px; max-w-md;">
                    Your password has been reset successfully. You can now use your new password to log into your account securely.
                </p>

                <!-- CTA Buttons -->
                <div class="wlc-actions" style="display: flex; gap: 16px;">
                    <a href="<?= url('/dashboard') ?>" class="wlc-btn-dash">
                        <span>Go to Dashboard</span>
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                    <a href="<?= url('/internships') ?>" class="wlc-btn-track">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                        <span>Browse Internships</span>
                    </a>
                </div>

            </div>
        </div>
    </main>

    <!-- ── Footer ── -->
    <footer class="wlc-footer">
        <span>© 2024 InternConnect. All rights reserved.</span>
    </footer>

</div>
