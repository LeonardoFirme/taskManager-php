<?php
// app/Views/categories/index.php
// Este arquivo é injetado pelo layout.php e não deve conter tags <html> ou <body>

$csrf_token = Security::generateCSRFToken();
?>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-8 md:gap-12">

    <div class="xl:col-span-1">
        <header class="mb-8 md:mb-10">
            <h1 class="text-3xl font-black text-gray-800 dark:text-gray-50 tracking-tighter uppercase">Rótulos</h1>
            <p class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-[0.2em] mt-2 leading-relaxed">
                Organize seu fluxo de trabalho através de identificadores visuais.
            </p>
        </header>

        <form action="/category/store" method="POST" class="space-y-8">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <div>
                <label
                    class="block text-[10px] font-black uppercase text-gray-800 dark:text-gray-50 tracking-widest mb-3 opacity-70">Nome
                    da Categoria</label>
                <input type="text" name="name" required placeholder="Ex: Financeiro"
                    class="w-full px-5 py-4 rounded-2xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-800 text-gray-800 dark:text-gray-50 focus:outline-none focus:ring-1 focus:ring-gray-800 dark:focus:ring-gray-50 transition-all font-bold placeholder:text-gray-300 dark:placeholder:text-gray-700">
            </div>

            <div>
                <label
                    class="block text-[10px] font-black uppercase text-gray-800 dark:text-gray-50 tracking-widest mb-4 opacity-70">Identificador
                    Visual</label>
                <div class="grid grid-cols-5 gap-3">
                    <?php foreach(['blue', 'green', 'red', 'yellow', 'purple'] as $c): ?>
                    <label class="cursor-pointer group relative">
                        <input type="radio" name="color" value="<?= $c ?>" <?= $c === 'blue' ? 'checked' : '' ?>
                            class="peer hidden">
                        <div
                            class="aspect-square rounded-xl bg-<?= $c ?>-500 border-4 border-transparent peer-checked:border-gray-800 dark:peer-checked:border-gray-50 transition-all shadow-lg shadow-<?= $c ?>-500/20 active:scale-95">
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="submit"
                class="w-full py-5 bg-gray-800 hover:bg-gray-950 dark:bg-gray-50 dark:hover:bg-gray-200 text-white dark:text-gray-950 rounded-[2rem] font-black uppercase text-[10px] tracking-widest shadow-2xl transition-all active:scale-[0.98] cursor-pointer">
                Criar Novo Rótulo
            </button>
        </form>
    </div>

    <div class="xl:col-span-2">
        <h2 class="text-[10px] font-black uppercase text-gray-400 dark:text-gray-500 tracking-[0.3em] mb-8">Categorias
            Ativas</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <?php if(empty($categories)): ?>
            <div
                class="col-span-full py-20 border-2 border-dashed border-gray-100 dark:border-gray-800 rounded-[3rem] flex flex-col items-center justify-center text-center">
                <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Nenhum registro
                    encontrado</span>
            </div>
            <?php endif; ?>

            <?php foreach($categories as $cat): ?>
            <div
                class="group p-6 bg-white dark:bg-gray-950 border border-gray-100 dark:border-gray-800 rounded-2xl flex items-center justify-between hover:border-gray-800 dark:hover:border-gray-50 transition-all duration-300">
                <div class="flex items-center gap-4 truncate">
                    <div
                        class="w-4 h-4 rounded-full bg-<?= htmlspecialchars($cat['color']) ?>-500 shadow-lg shadow-<?= htmlspecialchars($cat['color']) ?>-500/30 shrink-0">
                    </div>
                    <span class="text-sm font-black text-gray-800 dark:text-gray-50 tracking-tight uppercase truncate">
                        <?= htmlspecialchars($cat['name']) ?>
                    </span>
                </div>

                <a href="/category/delete?id=<?= $cat['id'] ?>"
                    class="opacity-100 sm:opacity-0 group-hover:opacity-100 p-2.5 text-red-400 hover:bg-red-50 dark:hover:bg-red-400/10 rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                        </path>
                    </svg>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>