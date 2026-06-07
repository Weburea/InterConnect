<?php

declare(strict_types=1);

/**
 * Layout: Authentication Base Layout Placeholder
 * @var string $content
 * @var string $title
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Authenticate - InternConnect') ?></title>
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50 flex items-center justify-center min-h-screen">
    
    <!-- Auth Main Container -->
    <div class="w-full max-w-md px-4 py-8">
        <?= $content ?>
    </div>

</body>
</html>
