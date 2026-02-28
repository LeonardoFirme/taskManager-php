<?php
// app/Views/dashboard/index.php

if (session_status() === PHP_SESSION_NONE)
    session_start();

require_once __DIR__ . '/../../../core/Security.php';
require_once __DIR__ . '/../../Models/Category.php';

$categoryModel = new Category();
$categories = $categoryModel->getAllByUser((int) $_SESSION['user_id']);

$totalTasks = count($tasks);
$completedTasks = count(array_filter($tasks, fn($t) => $t['status'] === 'completed'));
$pendingTasks = $totalTasks - $completedTasks;
$percentComplete = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

if (!function_exists('getTagColorClasses')) {
    function getTagColorClasses(string $color): string
    {
        return match ($color) {
            'blue' => 'bg-blue-50 text-blue-600 border-blue-100 dark:bg-blue-400/10 dark:text-blue-400 dark:border-blue-400/20',
            'green' => 'bg-green-50 text-green-600 border-green-100 dark:bg-green-400/10 dark:text-green-400 dark:border-green-400/20',
            'red' => 'bg-red-50 text-red-600 border-red-100 dark:bg-red-400/10 dark:text-red-400 dark:border-red-400/20',
            'yellow' => 'bg-yellow-50 text-yellow-600 border-yellow-100 dark:bg-yellow-400/10 dark:text-yellow-400 dark:border-yellow-400/20',
            'purple' => 'bg-purple-50 text-purple-600 border-purple-100 dark:bg-purple-400/10 dark:text-purple-400 dark:border-purple-400/20',
            default => 'bg-gray-50 text-gray-500 border-gray-100 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-700',
        };
    }
}
?>

<section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div
        class="md:col-span-2 bg-gray-50 dark:bg-gray-900/50 border border-gray-100 dark:border-gray-800 p-8 rounded-[2rem] flex flex-col justify-between min-h-[180px]">
        <div>
            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-gray-400 mb-2 block">
                ProdutividadeGlobal
            </span>
            <h3 class="text-3xl font-black text-gray-800 dark:text-gray-50 tracking-tighter mb-6">
                <?= $percentComplete ?>% <span class="text-gray-300 dark:text-gray-700">Concluído</span>
            </h3>
        </div>
        <div
            class="w-full h-4 bg-gray-200 dark:bg-gray-800 rounded-full overflow-hidden p-1 <?= $percentComplete === 100 ? 'ring-2 ring-green-500/20 shadow-lg' : '' ?>">
            <div class="h-full <?= $percentComplete === 100 ? 'bg-green-500' : 'bg-linear-to-br from-green-300 via-green-400 to-green-500' ?> rounded-full transition-all duration-1000 ease-out"
                style="width: <?= $percentComplete ?>%"></div>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div
            class="bg-red-500 dark:bg-gray-950 border border-gray-200 dark:border-gray-800 p-6 rounded-[2rem] flex flex-col items-center justify-center text-center">
            <span class="text-[10px] font-bold uppercase text-gray-100 mb-1">Pendentes</span><span
                class="text-2xl font-black text-gray-100 dark:text-gray-50"><?= $pendingTasks ?></span>
        </div>
        <div
            class="bg-green-500 dark:bg-gray-950 border border-gray-200 dark:border-gray-800 p-6 rounded-[2rem] flex flex-col items-center justify-center text-center">
            <span class="text-[10px] font-bold uppercase text-gray-100 mb-1">Finalizadas</span><span
                class="text-2xl font-black text-gray-100"><?= $completedTasks ?></span>
        </div>
        <div
            class="col-span-2 bg-blue-500 dark:bg-gray-50 p-6 rounded-[2rem] flex items-center justify-between group overflow-hidden relative">
            <div class="relative z-10"><span
                    class="text-[10px] font-bold uppercase text-white/50 dark:text-gray-950/50 mb-1 block">Total de
                    Registros</span><span
                    class="text-2xl font-black text-white dark:text-gray-950"><?= $totalTasks ?></span></div><svg
                class="w-12 h-12 text-white/10 dark:text-gray-950/10 absolute -right-2 -bottom-2" fill="currentColor"
                viewBox="0 0 24 24">
                <path d="M13 10V3L4 14H11V21L20 10H13Z" />
            </svg>
        </div>
    </div>
</section>

<section class="mb-12">
    <div
        class="bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 p-2 rounded-2xl shadow-sm focus-within:border-gray-400 dark:focus-within:border-gray-600 transition-all">
        <form id="task-form" action="/task/store" method="POST" enctype="multipart/form-data"
            class="flex flex-col md:flex-row items-center gap-2">
            <input type="hidden" name="csrf_token" value="<?= Security::generateCSRFToken() ?>">
            <div class="flex-1 w-full px-4"><input type="text" name="title" placeholder="O que vamos realizar hoje?"
                    required
                    class="w-full py-3 bg-transparent border-none text-gray-800 dark:text-gray-50 focus:outline-none placeholder:text-gray-300 dark:placeholder:text-gray-700 font-medium">
            </div>
            <div class="flex flex-wrap md:flex-nowrap items-center gap-2 w-full md:w-auto p-2">
                <div class="relative flex-1 md:w-48">
                    <input type="hidden" name="category_id" id="selected-category-id" value="">
                    <button type="button" id="category-dropdown-button"
                        class="w-full flex items-center justify-between px-4 py-2 bg-gray-50 dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-xl text-xs font-bold text-gray-500 hover:text-gray-800 dark:hover:text-gray-50 transition-all uppercase tracking-tighter"><span
                            id="category-label" class="truncate">Categoria</span><svg class="w-3 h-3 opacity-50"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg></button>
                    <div id="category-options"
                        class="hidden absolute z-30 w-full mt-2 bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-xl shadow-2xl overflow-hidden p-1">
                        <div onclick="selectCategory('', 'Nenhuma')"
                            class="px-3 py-2 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-900 text-[10px] font-bold uppercase rounded-lg">
                            Nenhuma</div>
                        <?php foreach ($categories as $cat): ?>
                            <div onclick="selectCategory('<?= $cat['id'] ?>', '<?= htmlspecialchars($cat['name']) ?>')"
                                class="px-3 py-2 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-900 text-[10px] font-bold uppercase rounded-lg transition-colors flex items-center gap-2">
                                <div class="w-1.5 h-1.5 rounded-full" style="background-color: <?= $cat['color'] ?>;"></div>
                                <?= htmlspecialchars($cat['name']) ?>
                            </div><?php endforeach; ?>
                    </div>
                </div>
                <div
                    class="flex items-center bg-gray-50 dark:bg-gray-900 rounded-xl border border-gray-100 dark:border-gray-800 px-2 h-10">
                    <input type="date" name="due_date"
                        class="bg-transparent border-none text-[10px] focus:outline-none font-bold uppercase w-28 opacity-60"><input
                        type="file" name="attachment" id="file-upload" class="hidden"><label for="file-upload"
                        class="p-2 cursor-pointer text-gray-400 hover:text-gray-800 dark:hover:text-gray-50 transition-colors"><svg
                            class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                            </path>
                        </svg></label>
                </div>
                <button type="submit"
                    class="flex-1 md:flex-none bg-gray-800 dark:bg-gray-50 text-white dark:text-gray-950 h-10 px-6 rounded-xl font-bold text-xs uppercase hover:bg-gray-950 dark:hover:bg-gray-200 transition-all">Criar</button>
            </div>
        </form>
    </div>
</section>

<div class="flex flex-col md:flex-row justify-between items-stretch md:items-end gap-6 mb-10">
    <div class="w-full md:max-w-sm"><label
            class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500 mb-2 block">Pesquisa Global</label>
        <div class="relative group"><input type="text" id="task-search" placeholder="Localizar tarefa..."
                class="w-full pl-10 pr-4 py-2.5 bg-transparent border-b border-gray-200 dark:border-gray-800 focus:border-gray-800 dark:focus:border-gray-50 focus:outline-none transition-all"><span
                class="absolute left-0 top-3 text-gray-300 group-focus-within:text-gray-800 dark:group-focus-within:text-gray-50"><svg
                    class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg></span></div>
    </div>
    <div class="flex flex-wrap justify-center md:justify-end gap-3"><a href="/tasks/archived"
            class="flex-1 md:flex-none text-center text-[10px] font-black uppercase tracking-widest px-6 py-3 border border-gray-200 dark:border-gray-800 rounded-full hover:bg-gray-50 dark:hover:bg-gray-900 transition-all">Ver
            Arquivo</a><a href="/categories"
            class="flex-1 md:flex-none text-center text-[10px] font-black uppercase tracking-widest px-6 py-3 border border-gray-200 dark:border-gray-800 rounded-full hover:bg-gray-50 dark:hover:bg-gray-900 transition-all">Categorias</a><a
            href="/task/export"
            class="flex-1 md:flex-none text-center text-[10px] font-black uppercase tracking-widest px-6 py-3 bg-gray-800 dark:bg-gray-50 text-white dark:text-gray-950 rounded-full hover:bg-gray-950 transition-all shadow-xl">Exportar
            CSV</a></div>
</div>

<div class="grid grid-cols-1 gap-4" id="task-list">
    <?php $lastStatus = null;
    foreach ($tasks as $task):
        if ($lastStatus === 'pending' && $task['status'] === 'completed'): ?>
            <div class="flex items-center gap-4 py-6">
                <div class="h-px flex-1 bg-gray-100 dark:bg-gray-800"></div><span
                    class="text-[10px] font-black uppercase tracking-[0.3em] text-gray-300 dark:text-gray-600">Finalizadas
                    (Auto-arquivo em 24h)</span>
                <div class="h-px flex-1 bg-gray-100 dark:bg-gray-800"></div>
            </div>
        <?php endif;
        $lastStatus = $task['status']; ?>

        <div class="task-item group relative flex items-center justify-between p-4 md:p-5 bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-2xl hover:border-gray-800 dark:hover:border-gray-50 transition-all duration-300"
            data-title="<?= strtolower(htmlspecialchars($task['title'])) ?>">
            <div class="flex items-center gap-4 md:gap-5 min-w-0">
                <div class="relative flex items-center justify-center shrink-0">
                    <input type="checkbox" <?= $task['status'] === 'completed' ? 'checked' : '' ?>
                        onchange="updateTaskStatus(<?= $task['id'] ?>, this.checked)"
                        class="peer appearance-none w-6 h-6 border-2 border-gray-200 dark:border-gray-800 rounded-lg checked:bg-gray-800 dark:checked:bg-gray-50 checked:border-gray-800 dark:checked:bg-gray-50 cursor-pointer transition-all">
                    <svg class="absolute w-4 h-4 text-white dark:text-gray-950 pointer-events-none hidden peer-checked:block"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>

                <?php if (!empty($task['attachment'])):
                    $fileUrl = '/uploads/' . $task['attachment'];
                    $ext = strtolower(pathinfo($task['attachment'], PATHINFO_EXTENSION));
                    $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                    ?>
                    <button onclick="openModal('<?= $fileUrl ?>')"
                        class="relative shrink-0 w-10 h-10 rounded-lg overflow-hidden border border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 group/thumb cursor-pointer">
                        <?php if ($isImg): ?>
                            <img src="<?= $fileUrl ?>"
                                class="w-full h-full object-cover transition-transform group-hover/thumb:scale-110">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        <?php endif; ?>
                        <div
                            class="absolute inset-0 bg-gray-800/20 opacity-0 group-hover/thumb:opacity-100 transition-opacity flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                </path>
                            </svg>
                        </div>
                    </button>
                <?php endif; ?>

                <div class="space-y-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h4
                            class="font-bold text-gray-800 dark:text-gray-50 transition-all truncate <?= $task['status'] === 'completed' ? 'line-through opacity-30 italic' : '' ?>">
                            <?= htmlspecialchars($task['title']) ?>
                        </h4>
                        <?php if (!empty($task['category_id'])):
                            $catIndex = array_search($task['category_id'], array_column($categories, 'id'));
                            if ($catIndex !== false):
                                $cat = $categories[$catIndex];
                                $tagClasses = getTagColorClasses($cat['color']); ?>
                                <span
                                    class="text-[9px] px-2 py-0.5 rounded-md border font-black uppercase tracking-widest <?= $tagClasses ?> shrink-0"><?= htmlspecialchars($cat['name']) ?></span>
                            <?php endif; endif; ?>
                    </div>
                    <div class="flex items-center gap-4">
                        <span
                            class="flex items-center gap-1.5 text-[10px] font-bold text-gray-400 uppercase tracking-tight">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <?= $task['due_date'] ? date('d/m/Y', strtotime($task['due_date'])) : 'SEM PRAZO' ?>
                        </span>
                    </div>
                </div>
            </div>
            <button onclick="confirmDeleteTask(<?= $task['id'] ?>)"
                class="opacity-100 md:opacity-0 md:group-hover:opacity-100 p-3 text-red-400 hover:bg-red-50 dark:hover:bg-red-400/10 rounded-xl transition-all cursor-pointer shrink-0"><svg
                    class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                    </path>
                </svg></button>
        </div>
    <?php endforeach; ?>
</div>

<div id="attachment-modal"
    class="fixed inset-0 z-120 hidden items-center justify-center p-4 bg-black/60 backdrop-blur-md transition-all opacity-0">
    <div id="modal-container"
        class="bg-white dark:bg-gray-950 w-full max-w-4xl rounded-[2rem] shadow-2xl overflow-hidden border border-gray-100 dark:border-gray-800 scale-95 transition-all">
        <div
            class="flex justify-between items-center p-6 border-b border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-950">
            <h3 class="text-[10px] font-black text-gray-800 dark:text-gray-50 uppercase tracking-[0.2em]">Visualizador
                de Documentos</h3>
            <div class="flex items-center gap-3">
                <a id="modal-download-btn" href="#" download
                    class="flex items-center gap-2 px-4 py-2 bg-gray-800 dark:bg-gray-50 text-white dark:text-gray-950 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-gray-950 dark:hover:bg-gray-200 transition-all shadow-lg"><svg
                        class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg> Download</a>
                <button onclick="closeModal()"
                    class="p-2 text-gray-400 hover:text-gray-800 dark:hover:text-gray-50 cursor-pointer"><svg
                        class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg></button>
            </div>
        </div>
        <div id="modal-content" class="p-4 flex justify-center bg-gray-50 dark:bg-gray-900 min-h-[400px] overflow-auto">
        </div>
    </div>
</div>

<div id="delete-confirm-modal"
    class="fixed inset-0 z-110 hidden  items-center justify-center p-4 bg-black/60 backdrop-blur-md transition-all opacity-0">
    <div id="delete-modal-container"
        class="bg-white dark:bg-gray-950 w-full max-w-sm rounded-[2rem] shadow-2xl p-8 border border-gray-100 dark:border-gray-800 scale-90 transition-all">
        <div
            class="w-16 h-16 bg-red-50 dark:bg-red-950/30 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                </path>
            </svg>
        </div>
        <h3 class="text-lg font-black text-gray-800 dark:text-gray-50 uppercase tracking-tighter text-center mb-2">
            Excluir Tarefa?</h3>
        <p class="text-xs text-gray-500 text-center uppercase tracking-widest mb-8">Ação permanente e irreversível.</p>
        <div class="flex gap-3"><button onclick="closeDeleteModal()"
                class="flex-1 py-3 text-[10px] font-black uppercase border border-gray-100 dark:border-gray-800 rounded-xl cursor-pointer">Manter</button><button
                id="confirm-delete-btn"
                class="flex-1 py-3 text-[10px] font-black uppercase bg-red-500 text-white rounded-xl shadow-lg cursor-pointer">Excluir</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script>
    // Scripts de interface permanecem inalterados conforme sua estrutura original
    document.addEventListener('DOMContentLoaded', () => {
        const progress = <?= $percentComplete ?>;
        if (progress === 100 && <?= $totalTasks ?> > 0) {
            const count = 1000;
            const defaults = {
                origin: {
                    y: 1
                },
                zIndex: 1000
            };

            function fire(particleRatio, opts) {
                confetti({
                    ...defaults,
                    ...opts,
                    particleCount: Math.floor(count * particleRatio),
                    colors: ['#3b82f6', '#ff0000', '#ff6600', '#f700ff', '#00ff00', '#00ffff', '#10b981',
                        '#a855f7', '#f59e0b', '#ffffff'
                    ]
                });
            }
            fire(0.25, {
                spread: 26,
                startVelocity: 55
            });
            fire(0.2, {
                spread: 60
            });
            fire(0.35, {
                spread: 100,
                decay: 0.91,
                scalar: 0.8
            });
        }
    });

    let taskIdToDelete = null;

    function confirmDeleteTask(id) {
        taskIdToDelete = id;
        const modal = document.getElementById('delete-confirm-modal');
        const container = document.getElementById('delete-modal-container');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.replace('opacity-0', 'opacity-100');
            container.classList.replace('scale-90', 'scale-100');
        }, 10);
    }

    function closeDeleteModal() {
        const modal = document.getElementById('delete-confirm-modal');
        const container = document.getElementById('delete-modal-container');
        modal.classList.replace('opacity-100', 'opacity-0');
        container.classList.replace('scale-100', 'scale-90');
        setTimeout(() => modal.classList.add('hidden'), 300);
        taskIdToDelete = null;
    }
    document.getElementById('confirm-delete-btn').addEventListener('click', () => {
        if (taskIdToDelete) {
            deleteTask(taskIdToDelete);
            closeDeleteModal();
        }
    });
</script>