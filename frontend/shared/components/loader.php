<?php
/**
 * Component: Global Page Loader
 * Displays a premium loading screen with custom SVG logo animation during page transitions.
 */
?>
<div id="global-page-loader"
     class="fixed inset-0 flex flex-col items-center justify-center bg-white transition-opacity duration-500 ease-out"
     style="z-index: 9999999 !important;">
    <div class="flex flex-col items-center">
         <!-- SVG Brand Loader Animation — viewBox padded on all sides so anchors & ball never clip -->
         <svg class="w-64 md:w-80 h-auto"
              viewBox="-40 -70 420 270"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
              style="overflow: visible;">

             <!-- Left Anchor Circle -->
             <circle id="left-anchor" cx="57.467" cy="108.11" r="57.467" fill="#4F47E6" />

             <!-- Bridge Curve -->
             <path id="bridge-path"
                   d="M 112.915 120.29
                      C 121.83 109.298 133.107 100.456 145.909 94.42
                      C 158.71 88.3841 172.707 85.3096 186.859 85.4249
                      C 201.011 85.5402 214.956 88.8423 227.657 95.086
                      C 240.359 101.33 251.49 110.354 260.225 121.49
                      L 258.235 103.06
                      C 249.4 92.5319 238.37 84.063 225.918 78.247
                      C 213.465 72.431 199.891 69.4084 186.147 69.3913
                      C 172.403 69.3741 158.822 72.3627 146.354 78.1477
                      C 133.887 83.9326 122.836 92.374 113.975 102.88 Z"
                   fill="#4F47E6" />

             <!-- Right Anchor Circle -->
             <circle id="right-anchor" cx="298.407" cy="108.11" r="40.718" fill="#191C1D" />

             <!-- Bouncing Top Circle (sits on top of everything) -->
             <circle id="bouncing-ball" cx="57.467" cy="108.11" r="23.16" fill="#4F47E6" />
         </svg>

         <!-- Loading Label -->
         <span class="mt-8 text-xs font-bold uppercase tracking-widest text-[#464555] animate-pulse">
             Loading InterConnect
         </span>
     </div>
 </div>

 <style>
 /* ─── Transform-box: ensures scale/translate origins work in SVG space ─── */
 #left-anchor,
 #right-anchor,
 #bouncing-ball,
 #bridge-path {
     transform-box: view-box;
 }

 /* ─── Left anchor: scale up and transitions color on left-side impact ─── */
 #left-anchor {
     transform-origin: 57.467px 108.11px;
     animation:
         pulseLeft        2.4s infinite ease-in-out,
         leftAnchorColor  2.4s infinite ease-in-out;
 }

 /* ─── Right anchor: scale up and transitions color on right-side impact ─── */
 #right-anchor {
     transform-origin: 298.407px 108.11px;
     animation:
         pulseRight       2.4s infinite ease-in-out,
         rightAnchorColor 2.4s infinite ease-in-out;
 }

 /* ─── Bridge path follows the color transition of active color flow ─── */
 #bridge-path {
     animation: bridgeColor 2.4s infinite ease-in-out;
 }

 /* ─── Bouncing ball: parabolic arc + color active carrier logic ─── */
 #bouncing-ball {
     animation:
         bounce    1.2s infinite ease-in-out alternate,
         ballColor 2.4s infinite ease-in-out;
 }

 /* ─── Parabolic bounce: ball travels left → peak → right, then alternates back ─── */
 @keyframes bounce {
     0% {
         transform: translate(0px, -23.16px);
         animation-timing-function: cubic-bezier(0.25, 0.46, 0.45, 0.94); /* ease-out rising */
     }
     50% {
         transform: translate(120.47px, -80px);
         animation-timing-function: cubic-bezier(0.55, 0.085, 0.68, 0.53); /* ease-in falling */
     }
     100% {
         transform: translate(240.94px, -23.16px);
     }
 }

 /* ─── Left anchor: gentle scale-up on ball impact (t=0 / t=2.4s) ─── */
 @keyframes pulseLeft {
     0%, 100% {
         transform: scale(1.1);
     }
     15%, 85% {
         transform: scale(1);
     }
 }

 /* ─── Right anchor: gentle scale-up at mid-cycle (t=1.2s) ─── */
 @keyframes pulseRight {
     0%, 100% {
         transform: scale(1);
     }
     50% {
         transform: scale(1.12);
     }
 }

 /* ─── Left Anchor: active purple on left impact, toggles to black when ball leaves ─── */
 @keyframes leftAnchorColor {
     0%, 100% {
         fill: #4F47E6; /* Active Purple */
     }
     50% {
         fill: #191C1D; /* Inactive Black */
     }
 }

 /* ─── Right Anchor: inactive black on left impact, receives active purple on right impact ─── */
 @keyframes rightAnchorColor {
     0%, 100% {
         fill: #191C1D; /* Inactive Black */
     }
     50% {
         fill: #4F47E6; /* Active Purple */
     }
 }

 /* ─── Bridge path: color transition follows the flow between purple and black ─── */
 @keyframes bridgeColor {
     0%, 100% {
         fill: #4F47E6;
     }
     50% {
         fill: #191C1D;
     }
 }

 /* ─── Bouncing Ball: carrier of active color (purple L->R, black R->L) ─── */
 @keyframes ballColor {
     0%, 49% {
         fill: #4F47E6; /* Purple flight L -> R */
     }
     50%, 99% {
         fill: #191C1D; /* Black flight R -> L */
     }
 }
 </style>

<script>
(function() {
    const loader = document.getElementById('global-page-loader');
    if (loader) {
        // Prevent scrolling while the loading screen is active
        document.body.style.overflow = 'hidden';

        // Enforce exactly 8 seconds loading duration
        setTimeout(dismissLoader, 8000);
    }

    function dismissLoader() {
        loader.style.opacity = '0';
        // Restore scrolling when loading finishes
        document.body.style.overflow = '';
        setTimeout(() => {
            loader.style.display = 'none';
        }, 500);
    }
})();
</script>
