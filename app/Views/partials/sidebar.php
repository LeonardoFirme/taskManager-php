<?php
// app/Views/partials/sidebar.php
?>
<div id="sidebar-overlay"
    class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden backdrop-blur-[2px] transition-all duration-300"></div>

<aside id="main-sidebar"
    class="fixed top-0 left-0 z-50 h-screen w-72 bg-white dark:bg-gray-950 border-r border-gray-200 dark:border-gray-800 transition-transform duration-300 -translate-x-full lg:translate-x-0 overflow-y-auto no-scrollbar">

    <div class="flex flex-col h-full p-6">
        <div class="flex items-center gap-3 mb-10 px-2">
            <div
                class="w-10 h-10 bg-gray-800 dark:bg-gray-50 rounded-xl flex items-center justify-center shadow-lg shadow-gray-200 dark:shadow-none">
                <span class="text-white dark:text-gray-950 font-black text-lg uppercase tracking-tighter">T</span>
            </div>
            <div class="flex flex-col">
                <h2 class="text-sm font-black text-gray-800 dark:text-gray-50 tracking-tighter uppercase leading-none">
                    Task Manager</h2>
                <span class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.3em] mt-1">Enterprise v1.0</span>
            </div>
        </div>

        <nav class="flex-1 space-y-1">
            <label
                class="px-4 text-[9px] font-black uppercase tracking-[0.4em] text-gray-400 dark:text-gray-500 mb-4 block opacity-70">Workspace</label>

            <a href="/dashboard"
                class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-[13px] font-bold transition-all duration-200 group <?= $_SERVER['REQUEST_URI'] === '/dashboard' ? 'bg-gray-800 text-white shadow-xl shadow-gray-200 dark:bg-gray-50 dark:text-gray-950 dark:shadow-none' : 'text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-900 hover:text-gray-800 dark:hover:text-gray-200' ?>">
                <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                Dashboard
            </a>

            <a href="/categories"
                class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-[13px] font-bold transition-all duration-200 group <?= $_SERVER['REQUEST_URI'] === '/categories' ? 'bg-gray-800 text-white shadow-xl shadow-gray-200 dark:bg-gray-50 dark:text-gray-950 dark:shadow-none' : 'text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-900 hover:text-gray-800 dark:hover:text-gray-200' ?>">
                <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 7h.01M7 11h.01M7 15h.01M13 7h.01M13 11h.01M13 15h.01M17 7h.01M17 11h.01M17 15h.01"></path>
                    <rect width="18" height="18" x="3" y="3" stroke-width="2" rx="2"></rect>
                </svg>
                Categorias
            </a>

            <a href="/tasks/archived"
                class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-[13px] font-bold transition-all duration-200 group <?= $_SERVER['REQUEST_URI'] === '/tasks/archived' ? 'bg-gray-800 text-white shadow-xl shadow-gray-200 dark:bg-gray-50 dark:text-gray-950 dark:shadow-none' : 'text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-900 hover:text-gray-800 dark:hover:text-gray-200' ?>">
                <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                </svg>
                Arquivo Morto
            </a>

            <div class="py-6 px-4">
                <div class="h-px bg-gray-100 dark:bg-gray-800 w-full"></div>
            </div>

            <label
                class="px-4 text-[9px] font-black uppercase tracking-[0.4em] text-gray-400 dark:text-gray-500 mb-4 block opacity-70">Settings</label>

            <a href="/profile"
                class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-[13px] font-bold transition-all duration-200 group <?= $_SERVER['REQUEST_URI'] === '/profile' ? 'bg-gray-800 text-white shadow-xl shadow-gray-200 dark:bg-gray-50 dark:text-gray-950 dark:shadow-none' : 'text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-900 hover:text-gray-800 dark:hover:text-gray-200' ?>">
                <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Meu Perfil
            </a>
        </nav>

        <div class="mt-auto pt-6 border-t border-gray-100 dark:border-gray-800">
            <div
                class="flex items-center gap-3 px-2 mb-6 bg-gray-50/50 dark:bg-gray-900/50 p-3 rounded-2xl border border-gray-100 dark:border-gray-800">
                <div
                    class="w-10 h-10 rounded-xl bg-white dark:bg-gray-950 flex items-center justify-center font-black text-gray-800 dark:text-gray-50 border border-gray-200 dark:border-gray-800 uppercase shadow-sm">
                    <?= substr($_SESSION['user_name'] ?? 'U', 0, 1) ?>
                </div>
                <div class="flex flex-col truncate">
                    <span
                        class="text-xs font-black text-gray-800 dark:text-gray-50 truncate uppercase tracking-tighter">
                        <?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuário') ?>
                    </span>
                    <span class="text-[9px] text-gray-400 uppercase tracking-widest italic font-bold">Senior
                        Developer</span>
                </div>
            </div>

            <a href="/logout"
                class="flex items-center justify-center gap-2 w-full py-4 bg-red-50 hover:bg-red-500 dark:bg-red-500/10 dark:hover:bg-red-500 text-red-500 hover:text-white dark:text-red-400 dark:hover:text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] transition-all duration-300 active:scale-[0.98]">
                Finalizar Sessão
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                    </path>
                </svg>
            </a>
        </div>
    </div>
</aside>

<button onclick="toggleSidebar()"
    class="lg:hidden fixed bottom-6 right-6 z-60 w-14 h-14 bg-gray-800 dark:bg-gray-50 text-white dark:text-gray-950 rounded-full shadow-2xl flex items-center justify-center active:scale-90 hover:scale-105 transition-all">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
    </svg>
</button>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('main-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const isHidden = sidebar.classList.contains('-translate-x-full');

    if (isHidden) {
        sidebar.classList.replace('-translate-x-full', 'translate-x-0');
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Evita scroll no fundo
    } else {
        sidebar.classList.replace('translate-x-0', '-translate-x-full');
        overlay.classList.add('hidden');
        document.body.style.overflow = '';
    }
}
document.getElementById('sidebar-overlay').addEventListener('click', toggleSidebar);
</script>