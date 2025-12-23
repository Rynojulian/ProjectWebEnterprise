

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Utama</h1>
            <p class="text-sm text-gray-500">Selamat datang kembali! Berikut ringkasan aktivitas pengecekan Anda.</p>
        </div>
        <a href="<?php echo e(route('submissions.create')); ?>" class="inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 text-white font-medium rounded-xl hover:bg-blue-700 transition shadow-sm gap-2">
            <i class="fas fa-plus"></i>
            <span>Cek Dokumen Baru</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Dokumen</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo e($subs->count()); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fas fa-check-double"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Rata-rata Skor</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo e(number_format($subs->avg('max_similarity') ?? 0, 1)); ?>%</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm sm:col-span-2 lg:col-span-1">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Update Terakhir</p>
                    <p class="text-lg font-bold text-gray-800"><?php echo e($subs->first() ? $subs->first()->created_at->diffForHumans() : '-'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex items-center justify-between">
            <h2 class="font-bold text-gray-800 text-lg">Riwayat Pengecekan Terbaru</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50">
                        <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase">Nama Dokumen</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase">Tanggal Unggah</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase text-center">Skor Similarity</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php $__empty_1 = true; $__currentLoopData = $subs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-file-pdf text-red-500 text-lg"></i>
                                <span class="font-medium text-gray-700 truncate max-w-[200px]"><?php echo e($s->title); ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <?php echo e($s->created_at->format('d M Y')); ?>

                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold <?php echo e($s->max_similarity >= 50 ? 'bg-red-100 text-red-600' : ($s->max_similarity >= 20 ? 'bg-yellow-100 text-yellow-600' : 'bg-green-100 text-green-600')); ?>">
                                <?php echo e($s->max_similarity); ?>%
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center text-sm">
                            <a href="<?php echo e(route('submissions.report', $s->id)); ?>" class="inline-flex items-center gap-1.5 text-blue-600 hover:text-blue-800 font-semibold transition">
                                <i class="fas fa-external-link-alt text-xs"></i>
                                Lihat Laporan
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-inbox text-4xl text-gray-200 mb-4"></i>
                                <p class="text-gray-400">Belum ada dokumen yang diunggah.</p>
                                <a href="<?php echo e(route('submissions.create')); ?>" class="mt-2 text-blue-600 hover:underline text-sm font-medium">Klik di sini untuk upload pertama kali</a>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projectwebenterprise\resources\views/dashboard/index.blade.php ENDPATH**/ ?>