<?php
// app/Views/partials/nav.php
?>
<nav
    class="sticky top-0 z-40 border-b border-gray-200 dark:border-gray-800 bg-white/80 dark:bg-gray-950/80 backdrop-blur-md px-6 py-4">
    <div class="max-w-full mx-auto flex justify-between items-center">

        <div class="flex items-center gap-2">
            <span
                class="text-[10px] font-black uppercase tracking-[0.4em] text-gray-400 dark:text-gray-500">Workspace</span>
            <span class="text-gray-300 dark:text-gray-800">/</span>
            <h2 class="text-[10px] font-black uppercase tracking-[0.4em] text-gray-800 dark:text-gray-50">
                <?= $title ?? 'Painel' ?></h2>
        </div>

        <div class="flex items-center gap-8">
            <a href="/profile" class="hidden md:flex items-center gap-3 group">
                <div class="flex flex-col items-end">
                    <span
                        class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-none">Bem-vindo</span>
                    <span
                        class="text-xs font-black text-gray-800 dark:text-gray-50 tracking-tight group-hover:text-gray-600 dark:group-hover:text-gray-300 transition-colors">
                        <?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuário') ?>
                    </span>
                </div>
                <div
                    class="w-8 h-8 rounded-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-800 flex items-center justify-center text-[10px] font-black text-gray-800 dark:text-gray-50 group-hover:border-gray-800 dark:group-hover:border-gray-50 transition-all uppercase">
                    <?= substr($_SESSION['user_name'] ?? 'U', 0, 1) ?>
                </div>
            </a>

            <div class="hidden md:block h-6 w-px bg-gray-200 dark:bg-gray-800"></div>

            <a href="/logout"
                class="group flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.2em] text-gray-500 hover:text-red-500 dark:text-gray-400 dark:hover:text-red-400 transition-all">
                Sair
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3">
                    </path>
                </svg>
            </a>
        </div>
    </div>
</nav>