<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * CandidateController
 *
 * Handles all candidate-facing actions including internship application
 * submission and draft persistence.
 *
 * Currently operates in mock mode (no database). Backend integration points
 * are clearly marked with TODO comments for future implementation.
 */
class CandidateController extends Controller
{
    /**
     * Handle POST submission of an internship application.
     *
     * Validates the request, processes the uploaded resume file (mock),
     * and renders a success confirmation view.
     *
     * @param array $params Route parameters, expects 'slug' key.
     */
    public function submitApplication(array $params = []): void
    {
        // --- Security: Only accept POST requests ---
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Method Not Allowed';
            return;
        }

        $slug = $params['slug'] ?? 'software-engineer-intern';

        // --- Input Sanitization ---
        $phone       = trim(strip_tags($_POST['phone'] ?? ''));
        $coverLetter = trim(strip_tags($_POST['cover_letter'] ?? ''));

        // --- Validation ---
        $errors = [];

        if (empty($phone)) {
            $errors[] = 'Phone number is required.';
        }

        if (mb_strlen($coverLetter) > 2000) {
            $errors[] = 'Cover letter must not exceed 2,000 characters.';
        }

        // Resume file validation
        $resumeUploaded = isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK;

        if (!$resumeUploaded) {
            $errors[] = 'A resume file is required.';
        } else {
            $allowedExtensions = ['pdf', 'docx', 'rtf'];
            $originalName      = $_FILES['resume']['name'] ?? '';
            $ext               = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $fileSize          = $_FILES['resume']['size'] ?? 0;

            if (!in_array($ext, $allowedExtensions, true)) {
                $errors[] = 'Unsupported file type. Please upload a PDF, DOCX, or RTF file.';
            }

            if ($fileSize > 5 * 1024 * 1024) {
                $errors[] = 'Resume file must be under 5MB.';
            }
        }

        // --- If errors, redirect back (mock: render error view) ---
        if (!empty($errors)) {
            // TODO: Flash errors to session and redirect back to form
            // For now, re-render the application view with errors passed in
            $this->renderView('candidate/application', [
                'title'      => 'Apply — InternConnect',
                'internship' => ['title' => 'Internship', 'company' => 'Company'],
                'errors'     => $errors,
            ]);
            return;
        }

        // --- Mock Processing (replace with real DB + file storage logic) ---
        // TODO: Move uploaded file to secure storage path (e.g. storage/resumes/)
        // TODO: Parse resume metadata via AI service (09-ai-system.md)
        // TODO: Insert application record into `applications` table (see sql/)
        // TODO: Send confirmation email to candidate (13-notification-system.md)

        $applicationData = [
            'slug'         => $slug,
            'phone'        => $phone,
            'cover_letter' => $coverLetter,
            'resume_name'  => $resumeUploaded ? ($_FILES['resume']['name'] ?? '') : '',
            'submitted_at' => date('Y-m-d H:i:s'),
            'status'       => 'submitted', // pending → submitted → reviewed → interviewing
        ];

        // Render success confirmation
        $this->renderView('candidate/application-success', [
            'title'           => 'Application Submitted — InternConnect',
            'applicationData' => $applicationData,
            'internship'      => ['title' => 'Internship', 'company' => 'Company'],
        ]);
    }

    /**
     * Candidate Dashboard
     * Renders the main dashboard view with mock data.
     */
    public function dashboard(): void
    {
        $candidateIconSvg = '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>';

        $candidate = [
            'name'        => 'Sarah Peters',
            'role'        => 'Student Applicant',
            'avatar'      => asset('assets/images/profile.png'),
            'profile_pct' => 75,
            'checklist'   => [
                ['label' => 'Upload Resume',       'done' => true],
                ['label' => 'Technical Skills',    'done' => true],
                ['label' => 'Education Details',   'done' => false],
                ['label' => 'Experience History',  'done' => true],
            ],
        ];

        $stats = [
            [
                'label'      => 'Total Applications',
                'value'      => 24,
                'badge'      => '+2',
                'badge_type' => 'up',
                'desc'       => '',
                'color'      => 'blue',
                'icon'       => '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>',
            ],
            [
                'label'      => 'Accepted',
                'value'      => 8,
                'badge'      => '+12%',
                'badge_type' => 'up',
                'desc'       => 'View details and next steps for your offers.',
                'color'      => 'green',
                'icon'       => '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            ],
            [
                'label'      => 'Rejected',
                'value'      => 4,
                'badge'      => 'Steady',
                'badge_type' => 'steady',
                'desc'       => 'Keep trying! New opportunities are added daily.',
                'color'      => 'red',
                'icon'       => '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            ],
        ];

        $recommendations = [
            [
                'title'    => 'UI/UX Design Intern',
                'company'  => 'DesignStudio Pro',
                'location' => 'Lagos, NG',
                'tags'     => ['User Testing', 'Figma'],
                'salary'   => '$4,500/mo',
                'slug'     => 'uiux-design-intern-designstudio',
                'icon'     => '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>',
            ],
            [
                'title'    => 'Digital Marketing',
                'company'  => 'Global Pulse Media',
                'location' => 'Lagos, NG',
                'tags'     => ['Strategy', 'Analytics'],
                'salary'   => '$3,800/mo',
                'slug'     => 'digital-marketing-global-pulse',
                'icon'     => '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>',
            ],
            [
                'title'    => 'Backend Developer',
                'company'  => 'FinTech Systems',
                'location' => 'Lagos, NG',
                'tags'     => ['React', 'Node.js'],
                'salary'   => '$5,200/mo',
                'slug'     => 'backend-developer-fintech-systems',
                'icon'     => '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/></svg>',
            ],
            [
                'title'    => 'Frontend Developer',
                'company'  => 'TechCorp Inc.',
                'location' => 'Lagos, NG',
                'tags'     => ['HTML/CSS', 'Vue.js'],
                'salary'   => '$4,800/mo',
                'slug'     => 'frontend-developer-techcorp',
                'icon'     => '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>',
            ],
        ];

        $applications = [
            ['company' => 'TechCorp Inc.',  'role' => 'Software Engineering Intern', 'date' => 'Oct 12, 2023', 'status' => 'Under Review',  'status_class' => 'review'],
            ['company' => 'DesignHub',      'role' => 'UX/UI Design Intern',          'date' => 'Oct 10, 2023', 'status' => 'Interviewing',  'status_class' => 'interviewing'],
            ['company' => 'FinanceFlow',    'role' => 'Finance Analyst Intern',       'date' => 'Oct 08, 2023', 'status' => 'Accepted',      'status_class' => 'accepted'],
            ['company' => 'Global Pulse Media', 'role' => 'Digital Marketing',    'date' => 'Oct 05, 2023', 'status' => 'Rejected',      'status_class' => 'rejected'],
            ['company' => 'Uber',           'role' => 'Frontend Intern',              'date' => 'Oct 01, 2023', 'status' => 'Under Review',  'status_class' => 'review'],
            ['company' => 'Figma',          'role' => 'Product Design Intern',        'date' => 'Sep 28, 2023', 'status' => 'Interviewing',  'status_class' => 'interviewing'],
        ];

        $alerts = [
            [
                'title' => 'Interview Scheduled',
                'desc'  => 'Slack • Frontend Intern Position',
                'time'  => 'Tomorrow, 10:00 AM',
                'color' => 'blue',
                'icon'  => '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>',
            ],
            [
                'title' => 'Application Received',
                'desc'  => 'Your application for Uber was received.',
                'time'  => '2 hours ago',
                'color' => 'green',
                'icon'  => '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            ],
            [
                'title' => 'New Message',
                'desc'  => 'Recruiter from Figma sent you a message.',
                'time'  => '4 hours ago',
                'color' => 'purple',
                'icon'  => '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>',
            ],
        ];

        $this->renderView('candidate/dashboard/index', [
            'title'           => 'Dashboard — InternConnect',
            'candidate'       => $candidate,
            'stats'           => $stats,
            'recommendations' => $recommendations,
            'applications'    => $applications,
            'alerts'          => $alerts,
            'showLoader'      => false,
        ], 'dashboard');
    }
}
