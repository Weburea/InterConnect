<?php

declare(strict_types=1);

/**
 * View: Internship Detail Page
 * @var array  $internship  Mock internship data passed from InternshipController::show()
 * @var string $title
 */

// Helper: icon SVG map for requirement cards
function requirementIcon(string $type): string
{
    return match ($type) {
        'academic'      => '<svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0v6m-4-4h8" /></svg>',
        'technical'     => '<svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg>',
        'collaboration' => '<svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>',
        'detail'        => '<svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm6 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        default         => '<svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>',
    };
}

// Tag style map
function tagStyle(string $tag): string
{
    return match (strtoupper($tag)) {
        'REMOTE'      => 'bg-gray-100 text-gray-600 border border-gray-200',
        'FULL-TIME'   => 'bg-gray-100 text-gray-600 border border-gray-200',
        'INTERNSHIP'  => 'bg-orange-50 text-orange-600 border border-orange-200',
        'PART-TIME'   => 'bg-gray-100 text-gray-600 border border-gray-200',
        'HYBRID'      => 'bg-blue-50 text-blue-600 border border-blue-200',
        'ON SITE'     => 'bg-gray-100 text-gray-600 border border-gray-200',
        default       => 'bg-gray-100 text-gray-600 border border-gray-200',
    };
}

$i = $internship;
?>

<div class="bg-white min-h-screen">

    <!-- ───────────────────────────── BREADCRUMB ───────────────────────────── -->
    <div class="border-b border-gray-100 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center space-x-2 text-sm text-gray-500" aria-label="Breadcrumb">
                <a href="<?= url('/internships') ?>" class="hover:text-blue-600 transition">Internships</a>
                <svg class="h-4 w-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-500"><?= htmlspecialchars($i['category']) ?></span>
                <svg class="h-4 w-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-800 font-medium"><?= htmlspecialchars($i['sub_category']) ?></span>
            </nav>
        </div>
    </div>

    <!-- ─────────────────────────── MAIN CONTENT ──────────────────────────── -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- ═══════════════════ LEFT COLUMN ═══════════════════ -->
            <div class="lg:col-span-8 space-y-10">

                <!-- ── Job Title & Company Header ── -->
                <div>
                    <!-- Tags row -->
                    <div class="flex flex-wrap gap-2 mb-5">
                        <?php foreach ($i['tags'] as $tag): ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold tracking-wide <?= tagStyle($tag) ?>">
                                <?= htmlspecialchars($tag) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight mb-4">
                        <?= htmlspecialchars($i['title']) ?>
                    </h1>

                    <!-- Company / location row -->
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                        <div class="flex items-center space-x-1.5">
                            <!-- Company logo placeholder -->
                            <div class="h-7 w-7 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold text-sm flex-shrink-0">
                                <?= htmlspecialchars(substr($i['company'], 0, 1)) ?>
                            </div>
                            <a href="<?= htmlspecialchars($i['company_url']) ?>"
                               class="text-blue-600 font-semibold hover:underline text-sm">
                                <?= htmlspecialchars($i['company']) ?>
                            </a>
                            <span class="text-gray-300">•</span>
                            <span class="text-blue-600 font-semibold text-sm"><?= htmlspecialchars($i['location']) ?></span>
                        </div>
                        <div class="flex items-center space-x-1 text-sm text-gray-500">
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span><?= htmlspecialchars($i['location']) ?> (<?= htmlspecialchars($i['work_mode']) ?>)</span>
                        </div>
                    </div>
                </div>

                <!-- ── Role Overview ── -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-5">Role Overview</h2>
                    <div class="space-y-4">
                        <?php foreach ($i['overview'] as $para): ?>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                <?= htmlspecialchars($para) ?>
                            </p>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- ── Key Responsibilities ── -->
                <section>
                    <div class="bg-gray-50 border border-gray-100 rounded-2xl p-6 sm:p-8">
                        <h2 class="text-lg font-bold text-gray-900 mb-5">Key Responsibilities</h2>
                        <ul class="space-y-3">
                            <?php foreach ($i['responsibilities'] as $item): ?>
                                <li class="flex items-start space-x-3">
                                    <span class="flex-shrink-0 mt-0.5">
                                        <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </span>
                                    <span class="text-sm text-gray-700 leading-relaxed"><?= htmlspecialchars($item) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </section>

                <!-- ── What We're Looking For ── -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-6">What We're Looking For</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php foreach ($i['requirements'] as $req): ?>
                            <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
                                <div class="mb-3">
                                    <?= requirementIcon($req['icon']) ?>
                                </div>
                                <h3 class="font-semibold text-gray-900 text-sm mb-1"><?= htmlspecialchars($req['title']) ?></h3>
                                <p class="text-xs text-gray-500 leading-relaxed"><?= htmlspecialchars($req['desc']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- ── Program Benefits + Application Window ── -->
                <section>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                        <!-- Benefits -->
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 mb-4">Program Benefits</h2>
                            <ul class="space-y-3">
                                <?php foreach ($i['benefits'] as $benefit): ?>
                                    <li class="flex items-center space-x-3">
                                        <span class="flex-shrink-0 h-8 w-8 rounded-lg bg-blue-50 flex items-center justify-center">
                                            <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <span class="text-sm text-gray-700 font-medium"><?= htmlspecialchars($benefit) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <!-- Application Window -->
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 mb-4">Application Window</h2>
                            <p class="text-sm text-gray-600 leading-relaxed">
                                <?= htmlspecialchars($i['application_window']) ?>
                            </p>
                        </div>

                    </div>
                </section>

            </div><!-- /left column -->

            <!-- ═══════════════════ RIGHT SIDEBAR ═══════════════════ -->
            <div class="lg:col-span-4">
                <div class="sticky top-24 space-y-4">

                    <!-- ── Salary + Actions card ── -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">

                        <!-- Salary -->
                        <div class="mb-6">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">
                                <?= htmlspecialchars($i['salary_label']) ?>
                            </p>
                            <p class="text-3xl font-bold text-gray-900">
                                <?= htmlspecialchars($i['salary_min']) ?> &ndash; <?= htmlspecialchars($i['salary_max']) ?>
                            </p>
                        </div>

                        <!-- Apply Now -->
                        <a href="#"
                           id="apply-now-btn"
                           class="w-full flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-3.5 px-6 rounded-xl transition shadow-sm mb-3 active:scale-95">
                            Apply Now
                        </a>

                        <!-- Save for Later -->
                        <button id="save-later-btn"
                                class="w-full flex items-center justify-center space-x-2 border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-semibold py-3.5 px-6 rounded-xl transition active:scale-95">
                            <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                            <span>Save for Later</span>
                        </button>
                    </div>

                    <!-- ── Quick Stats card ── -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <h3 class="text-sm font-bold text-gray-900 mb-4">Quick Stats</h3>
                        <dl class="space-y-3">
                            <div class="flex items-center justify-between">
                                <dt class="text-sm text-gray-500">Applicants</dt>
                                <dd class="text-sm font-semibold text-gray-900"><?= htmlspecialchars((string) $i['applicants']) ?></dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm text-gray-500">Posted</dt>
                                <dd class="text-sm font-semibold text-gray-900"><?= htmlspecialchars($i['posted']) ?></dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm text-gray-500">Level</dt>
                                <dd class="text-sm font-semibold text-gray-900"><?= htmlspecialchars($i['level']) ?></dd>
                            </div>
                        </dl>
                    </div>

                    <!-- ── Share Role card ── -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Share Role</p>
                        <div class="flex items-center space-x-3">
                            <!-- Copy link -->
                            <button id="share-copy-btn"
                                    title="Copy link"
                                    onclick="navigator.clipboard.writeText(window.location.href); this.classList.add('bg-blue-50','text-blue-600'); setTimeout(()=>this.classList.remove('bg-blue-50','text-blue-600'),1500)"
                                    class="h-9 w-9 flex items-center justify-center rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-500 hover:text-blue-600 hover:border-blue-300 transition">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                </svg>
                            </button>
                            <!-- Email -->
                            <a href="mailto:?subject=Check+this+internship&body=<?= urlencode($i['title'] . ' at ' . $i['company']) ?>"
                               title="Share via email"
                               class="h-9 w-9 flex items-center justify-center rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-500 hover:text-blue-600 hover:border-blue-300 transition">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </a>
                            <!-- Native share / fallback -->
                            <button id="share-native-btn"
                                    title="Share"
                                    onclick="if(navigator.share){navigator.share({title:'<?= addslashes(htmlspecialchars($i['title'])) ?>',url:window.location.href})}"
                                    class="h-9 w-9 flex items-center justify-center rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-500 hover:text-blue-600 hover:border-blue-300 transition">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                </div><!-- /sticky wrapper -->
            </div><!-- /right sidebar -->

        </div><!-- /grid -->
    </div><!-- /max-w-7xl -->

</div><!-- /bg-white -->
