<?php
// app/Views/tasks/archived.php
// Este arquivo é injetado dinamicamente pelo layout.php via switch case

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../../../core/Security.php';
require_once __DIR__ . '/../../Models/Category.php';

$categoryModel = new Category();
$categories = $categoryModel->getAllByUser((int)$_SESSION['user_id']);

if (!function_exists('getTagColorClasses')) {
    function getTagColorClasses(string $color): string {
        return match ($color) {
            'blue'  => 'bg-blue-50 text-blue-600 border-blue-100 dark:bg-blue-400/10 dark:text-blue-400 dark:border-blue-400/20',
            'green' => 'bg-green-50 text-green-600 border-green-100 dark:bg-green-400/10 dark:text-green-400 dark:border-green-400/20',
            'red'   => 'bg-red-50 text-red-600 border-red-100 dark:bg-red-400/10 dark:text-red-400 dark:border-red-400/20',
            'yellow'=> 'bg-yellow-50 text-yellow-600 border-yellow-100 dark:bg-yellow-400/10 dark:text-yellow-400 dark:border-yellow-400/20',
            'purple'=> 'bg-purple-50 text-purple-600 border-purple-100 dark:bg-purple-400/10 dark:text-purple-400 dark:border-purple-400/20',
            default => 'bg-gray-50 text-gray-500 border-gray-100 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-700',
        };
    }
}
?>

<header class="mb-12">
    <h1 class="text-3xl font-black text-gray-800 dark:text-gray-50 tracking-tighter uppercase">Histórico de Tarefas</h1>
    <p class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-[0.2em] mt-2 leading-relaxed">
        Registros arquivados para consulta. Estas tarefas não impactam sua produtividade atual.
    </p>
</header>

<div class="grid grid-cols-1 gap-4" id="task-list">
    <?php if (empty($tasks)): ?>
    <div
        class="text-center py-24 border-2 border-dashed border-gray-100 dark:border-gray-800 rounded-[3rem] flex flex-col items-center justify-center">
        <div class="w-12 h-12 bg-gray-50 dark:bg-gray-900 rounded-full flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-gray-300 dark:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
            </svg>
        </div>
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em]">Nenhum registro no arquivo</p>
    </div>
    <?php endif; ?>

    <?php foreach ($tasks as $task): ?>
    <div
        class="task-item group relative flex items-center justify-between p-5 md:p-6 bg-gray-50/50 dark:bg-gray-900/30 border border-gray-100 dark:border-gray-900 rounded-2xl opacity-80 hover:opacity-100 hover:border-gray-300 dark:hover:border-gray-700 transition-all duration-300">

        <div class="flex items-center gap-6 min-w-0">
            <div class="space-y-1.5 min-w-0">
                <div class="flex flex-wrap items-center gap-3">
                    <h4 class="font-bold text-gray-600 dark:text-gray-400 text-sm md:text-base truncate">
                        <?= htmlspecialchars($task['title']) ?>
                    </h4>
                    <?php if(!empty($task['category_id'])):
                        $catIndex = array_search($task['category_id'], array_column($categories, 'id'));
                        if($catIndex !== false): $cat = $categories[$catIndex]; $tagClasses = getTagColorClasses($cat['color']); ?>
                    <span
                        class="text-[8px] md:text-[9px] px-2 py-0.5 rounded-md border font-black uppercase tracking-widest grayscale opacity-60 <?= $tagClasses ?> shrink-0">
                        <?= htmlspecialchars($cat['name']) ?>
                    </span>
                    <?php endif; endif; ?>
                </div>
                <div class="flex items-center gap-4">
                    <span class="flex items-center gap-1.5 text-[9px] font-bold text-gray-400 uppercase tracking-tight">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        Arquivado em: <?= date('d/m/Y', strtotime($task['updated_at'] ?? $task['created_at'])) ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="/task/archive?id=<?= $task['id'] ?>"
                class="flex items-center gap-2 px-4 py-2.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl text-[10px] font-black uppercase tracking-widest text-gray-500 hover:text-gray-800 dark:hover:text-gray-100 hover:shadow-sm transition-all">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                    </path>
                </svg>
                <span class="hidden sm:inline">Restaurar</span>
            </a>

            <button onclick="confirmDeleteTask(<?= $task['id'] ?>)"
                class="p-3 text-red-400 hover:bg-red-50 dark:hover:bg-red-400/10 rounded-xl transition-all cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                    </path>
                </svg>
            </button>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div id="delete-confirm-modal"
    class="fixed inset-0 z-[110] hidden flex items-center justify-center p-4 bg-black/60 backdrop-blur-md transition-all opacity-0">
    <div class="bg-white dark:bg-gray-950 w-full max-w-sm rounded-[2rem] shadow-2xl p-8 border border-gray-100 dark:border-gray-800 scale-90 transition-all"
        id="delete-modal-container">
        <div
            class="w-16 h-16 bg-red-50 dark:bg-red-950/30 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                </path>
            </svg>
        </div>
        <h3 class="text-lg font-black text-gray-800 dark:text-gray-50 uppercase tracking-tighter text-center mb-2">
            Eliminar Registro?</h3>
        <p class="text-xs text-gray-500 text-center uppercase tracking-widest leading-relaxed mb-8">Esta ação removerá
            permanentemente a tarefa do seu histórico.</p>
        <div class="flex gap-3">
            <button onclick="closeDeleteModal()"
                class="flex-1 py-3 text-[10px] font-black uppercase border border-gray-100 dark:border-gray-800 rounded-xl cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-900 transition-colors">Cancelar</button>
            <button id="confirm-delete-btn"
                class="flex-1 py-3 text-[10px] font-black uppercase bg-red-500 text-white rounded-xl shadow-lg cursor-pointer active:scale-95 transition-all">Excluir</button>
        </div>
    </div>
</div>