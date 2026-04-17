<?php include __DIR__ . '/../../includes/header.php'; ?>

<div class="flex items-center justify-center min-h-[70vh]">
    <div class="w-full max-w-md p-10 rounded-3xl bg-[#0f0f0f] border border-white/5 shadow-2xl">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold">Bem-vindo</h2>
            <p class="text-gray-500 mt-2">Acesse sua conta para continuar</p>
        </div>

        <form action="#" method="POST" class="space-y-6">
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Email</label>
                <input type="email" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors" placeholder="seu@email.com">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Senha</label>
                <input type="password" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors" placeholder="••••••••">
            </div>

            <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all transform active:scale-95 shadow-lg shadow-blue-600/20">
                Entrar
            </button>
        </form>

        <p class="text-center text-gray-600 text-sm mt-8">
            Não tem uma conta? <a href="#" class="text-blue-500 hover:underline">Solicite acesso</a>
        </p>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
