<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(config('app.name', 'Plagiarism Checker')); ?></title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .mark-match { background-color: #fef08a; color: #854d0e; border-radius: 0.2rem; padding: 0 0.1rem; }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-900">

    <div class="flex h-screen overflow-hidden" x-data="{ mobileSidebar: false }">
        
        <aside class="hidden md:flex md:flex-shrink-0 w-64 bg-white border-r border-gray-200 flex-col">
            <div class="flex flex-col flex-grow pt-5 pb-4 overflow-y-auto">
                <div class="flex items-center flex-shrink-0 px-6 mb-8">
                    <span class="text-2xl font-bold text-blue-600 flex items-center gap-2">
                        <i class="fas fa-shield-halved"></i> CekPlagiat
                    </span>
                </div>
                <nav class="flex-1 px-4 space-y-2">
                    <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Menu</p>
                    
                    <a href="<?php echo e(route('dashboard')); ?>" 
                        class="flex items-center px-3 py-3 text-sm font-medium rounded-xl transition-all <?php echo e(request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'); ?>">
                        <i class="fas fa-chart-line mr-3 text-lg"></i> Dashboard
                    </a>

                    <a href="<?php echo e(route('submissions.create')); ?>" 
                        class="flex items-center px-3 py-3 text-sm font-medium rounded-xl transition-all <?php echo e(request()->routeIs('submissions.create') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'); ?>">
                        <i class="fas fa-upload mr-3 text-lg"></i> Cek Dokumen
                    </a>

                    <a href="<?php echo e(route('submissions.index')); ?>" 
                        class="flex items-center px-3 py-3 text-sm font-medium rounded-xl transition-all <?php echo e(request()->routeIs('submissions.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'); ?>">
                        <i class="fas fa-folder-open mr-3 text-lg"></i> Riwayat Tugas
                    </a>

                    <div class="pt-4 mt-4 border-t border-gray-100">
                        <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Akun</p>
                        
                        <form action="<?php echo e(route('logout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full flex items-center px-3 py-3 text-sm font-medium text-red-500 rounded-xl hover:bg-red-50 transition-all">
                                <i class="fas fa-right-from-bracket mr-3 text-lg"></i> Keluar (Logout)
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
            
            <div class="flex-shrink-0 flex border-t border-gray-200 p-4">
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                        <?php echo e(strtoupper(substr(Auth::user()->name ?? 'U', 0, 1))); ?>

                    </div>
                    <div class="ml-1 overflow-hidden">
                        <p class="text-sm font-medium text-gray-700 truncate"><?php echo e(Auth::user()->name ?? 'User'); ?></p>
                        <p class="text-xs text-gray-500 truncate capitalize"><?php echo e(Auth::user()->role ?? 'Member'); ?></p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex flex-col w-0 flex-1 overflow-hidden">
            
            <header class="md:hidden flex items-center justify-between bg-white border-b border-gray-200 px-4 py-3">
                <span class="text-xl font-bold text-blue-600">CekPlagiat</span>
                <button @click="mobileSidebar = true" class="p-2 rounded-md text-gray-600 hover:bg-gray-100">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </header>

            <main class="flex-1 relative overflow-y-auto focus:outline-none py-6 px-4 md:px-8">
                <?php if(session('success')): ?>
                    <div class="max-w-4xl mx-auto mb-4 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl flex items-center gap-3">
                        <i class="fas fa-check-circle"></i>
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>

        <div x-show="mobileSidebar" x-cloak class="fixed inset-0 z-40 md:hidden" role="dialog">
            <div class="fixed inset-0 bg-gray-600 bg-opacity-75" @click="mobileSidebar = false"></div>
            <div class="relative flex-1 flex flex-col max-w-xs w-full bg-white shadow-xl">
                <div class="p-6">
                    <button @click="mobileSidebar = false" class="absolute top-4 right-4 text-gray-500">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                    <span class="text-2xl font-bold text-blue-600">CekPlagiat</span>
                    <nav class="mt-8 space-y-4">
                        <a href="<?php echo e(route('dashboard')); ?>" class="block px-4 py-2 text-gray-700">Dashboard</a>
                        <a href="<?php echo e(route('submissions.create')); ?>" class="block px-4 py-2 text-gray-700">Cek Dokumen</a>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\projectwebenterprise\resources\views/layouts/app.blade.php ENDPATH**/ ?>