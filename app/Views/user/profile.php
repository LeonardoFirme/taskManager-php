<?php
// app/Views/user/profile.php
// Este arquivo é injetado dinamicamente pelo layout.php via switch case

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../../core/Security.php';

$csrf_token = Security::generateCSRFToken();
?>

<header class="mb-12 text-center md:text-left">
    <h1 class="text-3xl font-black text-gray-800 dark:text-gray-50 tracking-tighter uppercase">Meu Perfil</h1>
    <p class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-[0.2em] mt-2 leading-relaxed">
        Gerencie sua identidade e credenciais de acesso ao sistema.
    </p>
</header>

<div class="max-w-2xl">
    <form action="/profile/update" method="POST" class="space-y-8">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

        <div class="grid grid-cols-1 gap-6">
            <div>
                <label
                    class="block text-[10px] font-black uppercase text-gray-800 dark:text-gray-50 tracking-widest mb-3 opacity-70">Nome
                    Completo</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required
                    class="w-full px-5 py-4 rounded-2xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-800 text-gray-800 dark:text-gray-50 focus:outline-none focus:ring-1 focus:ring-gray-800 dark:focus:ring-gray-50 transition-all font-bold tracking-tight uppercase">
            </div>

            <div>
                <label
                    class="block text-[10px] font-black uppercase text-gray-800 dark:text-gray-50 tracking-widest mb-3 opacity-70">E-mail
                    Profissional</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required
                    class="w-full px-5 py-4 rounded-2xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-800 text-gray-800 dark:text-gray-50 focus:outline-none focus:ring-1 focus:ring-gray-800 dark:focus:ring-gray-50 transition-all font-bold lowercase">
            </div>

            <div>
                <label
                    class="block text-[10px] font-black uppercase text-gray-800 dark:text-gray-50 tracking-widest mb-3 opacity-70">
                    Alterar Senha <span class="text-gray-400 font-medium lowercase italic ml-1">(deixe vazio para
                        manter)</span>
                </label>
                <input type="password" name="password" placeholder="••••••••"
                    class="w-full px-5 py-4 rounded-2xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-800 text-gray-800 dark:text-gray-50 focus:outline-none focus:ring-1 focus:ring-gray-800 dark:focus:ring-gray-50 transition-all font-bold">
            </div>
        </div>

        <div class="pt-8 border-t border-gray-100 dark:border-gray-900 flex flex-col sm:flex-row items-center gap-6">
            <button type="submit"
                class="w-full sm:w-auto px-10 py-5 bg-gray-800 hover:bg-gray-950 dark:bg-gray-50 dark:hover:bg-gray-200 text-white dark:text-gray-950 rounded-[2rem] font-black uppercase text-[10px] tracking-widest shadow-2xl transition-all active:scale-[0.98] cursor-pointer">
                Salvar Alterações
            </button>
            <div class="flex flex-col items-center sm:items-start">
                <span class="text-[9px] text-gray-400 uppercase tracking-widest font-bold">Data de Registro</span>
                <span
                    class="text-[10px] text-gray-800 dark:text-gray-50 font-black tracking-tight italic"><?= date('d/m/Y', strtotime($user['created_at'])) ?></span>
            </div>
        </div>
    </form>
</div>

<script>
<?php if (isset($_GET['success'])): ?>
showToast('Perfil atualizado com sucesso!');
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
showToast('Falha ao processar atualização.', 'error');
<?php endif; ?>
</script>