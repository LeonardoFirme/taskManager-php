<?php
// app/Views/layout.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../core/Security.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'TaskManager' ?> | ERP</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
</head>

<body
    class="bg-white dark:bg-gray-950 min-h-screen text-gray-400 dark:text-gray-200 transition-colors duration-200 selection:bg-gray-800 selection:text-white lg:flex overflow-x-hidden">

    <div id="toast-container" class="fixed top-6 right-6 z-100 flex flex-col gap-3 w-full max-w-xs"></div>

    <?php require_once __DIR__ . '/partials/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-h-screen lg:ml-72">

        <?php require_once __DIR__ . '/partials/nav.php'; ?>

        <main class="p-4 md:p-10">
            <?php
            switch ($view) {
                case 'dashboard':
                    require_once __DIR__ . '/dashboard/index.php';
                    break;
                case 'profile':
                    require_once __DIR__ . '/user/profile.php';
                    break;
                case 'categories':
                    require_once __DIR__ . '/categories/index.php';
                    break;
                case 'archived':
                    require_once __DIR__ . '/tasks/archived.php';
                    break;
                default:
                    echo '<div class="flex flex-col items-center justify-center min-h-[60vh] text-center">
                            <h1 class="text-6xl font-black text-gray-800 dark:text-gray-50 tracking-tighter">404</h1>
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mt-4">Módulo não localizado</p>
                          </div>';
                    break;
            }
            ?>
        </main>
    </div>

    <script src="/assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
</body>

</html>