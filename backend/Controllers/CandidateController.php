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
}
