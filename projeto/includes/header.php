<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Micro-Framework Start Kit</title>
    <!-- Tailwind CSS for rapid prototyping -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body class="bg-[#0a0a0a] text-white min-h-screen">
    
    <nav class="border-b border-white/5 bg-[#0f0f0f]/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-8">
                    <a href="?page=home" class="text-xl font-bold bg-gradient-to-r from-blue-500 to-emerald-400 bg-clip-text text-transparent">
                        START-KIT
                    </a>
                    <div class="hidden md:flex items-center gap-6 text-sm text-gray-400">
                        <a href="?page=home" class="hover:text-white transition-colors">Home</a>
                        <a href="?page=admin/dashboard" class="hover:text-white transition-colors">Admin</a>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <?php if (isLoggedIn()): ?>
                        <span class="text-xs text-gray-500">Olá, User</span>
                        <a href="?page=logout" class="text-xs px-3 py-1.5 rounded-full border border-white/10 hover:bg-white/5 transition-colors">Sair</a>
                    <?php else: ?>
                        <a href="?page=login" class="text-sm font-semibold text-white px-4 py-2 bg-blue-600 rounded-lg hover:bg-blue-700 transition-all">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
