<?php
$status = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['documento'])) {
    $result = uploadFile($_FILES['documento'], 'documentos/');
    
    if ($result) {
        $status = 'success';
        $message = "Arquivo enviado com sucesso: <strong>$result</strong>";
    } else {
        $status = 'error';
        $message = "Erro ao enviar arquivo. Verifique o tamanho e o formato.";
    }
}
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-10">
        <h1 class="text-3xl font-bold">Upload de Arquivos</h1>
        <p class="text-gray-500">Demonstração de upload seguro no Micro-Framework.</p>
    </div>

    <?php if ($status === 'success'): ?>
        <div class="p-4 mb-6 bg-emerald-500/10 border border-emerald-500/50 text-emerald-500 rounded-xl">
            <?php echo $message; ?>
        </div>
    <?php elseif ($status === 'error'): ?>
        <div class="p-4 mb-6 bg-red-500/10 border border-red-500/50 text-red-500 rounded-xl">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="p-8 rounded-3xl bg-white/5 border border-white/10">
        <form action="?page=admin/upload-demo" method="POST" enctype="multipart/form-data" class="space-y-6">
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">Selecione o arquivo (PDF, JPG, PNG, ZIP)</label>
                <div class="relative group">
                    <input type="file" name="documento" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="w-full p-10 border-2 border-dashed border-white/10 rounded-2xl flex flex-col items-center justify-center group-hover:border-blue-500/50 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <p class="text-sm text-gray-400">Arraste ou clique para selecionar</p>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all">
                Realizar Upload
            </button>
        </form>
    </div>

    <div class="mt-8 p-6 bg-blue-500/5 border border-blue-500/20 rounded-2xl">
        <h3 class="text-sm font-bold text-blue-400 mb-2 uppercase">Dica de Segurança</h3>
        <p class="text-xs text-gray-500 leading-relaxed">
            Os arquivos são renomeados automaticamente para um Hash único e salvos em <code>public/uploads/</code>. 
            A execução de scripts PHP no diretório de destino está desabilitada via <code>.htaccess</code>.
        </p>
    </div>
</div>
