<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso Seguro | TaskManager ERP</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
</head>

<body
    class="bg-white dark:bg-gray-950 min-h-screen flex items-center justify-center p-6 transition-colors duration-500 selection:bg-gray-800 selection:text-white overflow-hidden relative">

    <div class="absolute inset-0 z-0 pointer-events-none">
        <div
            class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] dark:bg-[radial-gradient(#1f2937_1px,transparent_1px)] [background-size:32px_32px] opacity-40">
        </div>
        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-linear-to-br from-gray-100 to-transparent dark:from-gray-900 rounded-full blur-[120px] opacity-50">
        </div>
    </div>

    <div class="relative z-10 w-full max-w-[440px] perspective-[1000px]">

        <div class="flex flex-col items-center mb-12 text-center translate-z-10 transform-3d">
            <div
                class="w-16 h-16 bg-gray-800 dark:bg-gray-50 rounded-2xl flex items-center justify-center shadow-[0_20px_50px_rgba(0,0,0,0.3)] dark:shadow-[0_20px_50px_rgba(255,255,255,0.1)] mb-6 border border-gray-700 dark:border-gray-200 rotate-x-[-10deg] rotate-y-[10deg]">
                <span class="text-white dark:text-gray-950 font-black text-3xl uppercase tracking-tighter">T</span>
            </div>
            <h1 class="text-3xl font-black text-gray-800 dark:text-gray-50 tracking-tighter uppercase mb-2">TaskManager
            </h1>
            <p class="text-[10px] text-gray-500 dark:text-gray-100 uppercase tracking-[0.4em] font-bold opacity-70">
                SISTEMA DE GESTÃO AVANÇADO</p>
        </div>

        <div
            class="bg-white/80 dark:bg-gray-950/80 backdrop-blur-xl border border-gray-200 dark:border-gray-800 p-10 rounded-[2rem] shadow-[0_50px_100px_-20px_rgba(0,0,0,0.15)] dark:shadow-[0_50px_100px_-20px_rgba(0,0,0,0.7)] relative overflow-hidden transform-3d rotate-x-[5deg]">

            <div
                class="absolute -top-32 -left-32 w-64 h-64 bg-gray-100 dark:bg-gray-900 rounded-full blur-3xl opacity-50">
            </div>

            <form action="/login" method="POST" class="space-y-8 relative z-10">
                <div class="space-y-6">
                    <div class="group">
                        <label
                            class="block text-[10px] font-black uppercase text-gray-500 dark:text-gray-100 tracking-widest mb-3 px-1">Credencial
                            de E-mail</label>
                        <div class="relative">
                            <input type="email" name="email" required placeholder="seu@email.com.br"
                                class="w-full px-6 py-4 rounded-xl bg-gray-50/50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-800 text-gray-800 dark:text-gray-50 focus:outline-none focus:ring-1 focus:ring-gray-800 dark:focus:ring-gray-50 transition-all font-bold placeholder:font-normal placeholder:text-gray-300 dark:placeholder:text-gray-700">
                            <div
                                class="absolute inset-0 rounded-xl border-b-2 border-gray-100 dark:border-gray-950 pointer-events-none opacity-50">
                            </div>
                        </div>
                    </div>

                    <div class="group">
                        <label
                            class="block text-[10px] font-black uppercase text-gray-500 dark:text-gray-100 tracking-widest mb-3 px-1">Chave
                            de Segurança</label>
                        <div class="relative">
                            <input type="password" name="password" required placeholder="••••••••"
                                class="w-full px-6 py-4 rounded-xl bg-gray-50/50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-800 text-gray-800 dark:text-gray-50 focus:outline-none focus:ring-1 focus:ring-gray-800 dark:focus:ring-gray-50 transition-all font-bold placeholder:text-gray-300 dark:placeholder:text-gray-700">
                            <div
                                class="absolute inset-0 rounded-xl border-b-2 border-gray-100 dark:border-gray-950 pointer-events-none opacity-50">
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-5 bg-linear-to-b from-gray-700 to-gray-800 dark:from-gray-100 dark:to-gray-200 text-white dark:text-gray-950 font-black uppercase text-xs tracking-[0.3em] rounded-xl shadow-[0_10px_30px_rgba(0,0,0,0.3)] dark:shadow-[0_10px_30px_rgba(255,255,255,0.1)] transition-all cursor-pointer active:scale-[0.97] active:shadow-none relative overflow-hidden group">
                    Autenticar Agora
                    <div
                        class="absolute inset-0 bg-linear-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000">
                    </div>
                </button>
            </form>
        </div>

        <div class="mt-12 text-center">
            <p class="text-[9px] text-gray-400 dark:text-gray-500 uppercase tracking-[0.4em] font-bold">
                Leonardo Firme • Precisão ERP 2026
            </p>
        </div>
    </div>

</body>

</html>