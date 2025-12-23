

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto p-4">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Unggah Dokumen</h1>
            <p class="text-gray-500 mt-1">Mulai analisis plagiarisme dengan teknologi pemindaian teks cerdas.</p>
        </div>
        <div class="bg-blue-50 px-4 py-2 rounded-2xl border border-blue-100 hidden md:block">
            <span class="text-xs font-bold text-blue-600 uppercase">Sisa Kuota Hari Ini</span>
            <p class="text-lg font-black text-blue-700">∞ <span class="text-sm font-normal">Dokumen</span></p>
        </div>
    </div>

    <?php if(session('status')): ?>
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl flex items-center gap-3 animate-bounce">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-semibold"><?php echo e(session('status')); ?></span>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('submissions.store')); ?>" method="POST" enctype="multipart/form-data" id="uploadForm" class="bg-white p-8 rounded-3xl border border-gray-100 shadow-xl shadow-gray-200/50">
        <?php echo csrf_field(); ?>
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2 ml-1">Judul Dokumen (Opsional)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                        <i class="fas fa-heading"></i>
                    </span>
                    <input type="text" name="title" 
                            class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all" 
                            placeholder="Misal: Skripsi Akhir - Revisi 2">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2 ml-1">Pilih File</label>
                <div id="drop-area" class="relative group border-2 border-dashed border-gray-300 rounded-3xl p-8 text-center bg-gray-50 hover:bg-blue-50/50 hover:border-blue-400 transition-all cursor-pointer">
                    <input type="file" name="file" id="file-input" 
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" 
                            required accept=".pdf,.docx,.txt">
                    
                    <div id="file-preview-zone">
                        <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-cloud-upload-alt text-2xl text-blue-600"></i>
                        </div>
                        <h3 class="text-gray-800 font-bold" id="file-label">Tarik file ke sini atau klik</h3>
                        <p class="text-xs text-gray-400 mt-2 font-medium uppercase tracking-wider">PDF, DOCX, TXT • Maksimal 10MB</p>
                    </div>
                </div>
            </div>

            <div id="loading-zone" class="hidden">
                <div class="flex justify-between mb-2">
                    <span class="text-sm font-bold text-blue-600 animate-pulse">Sedang mengunggah...</span>
                    <span id="progress-percent" class="text-sm font-bold text-blue-600">0%</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-3">
                    <div id="progress-bar" class="bg-blue-600 h-3 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
            </div>

            <button type="submit" id="submit-btn" class="w-full py-4 bg-blue-600 text-white font-black rounded-2xl hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-500/30 transition-all flex items-center justify-center gap-3 active:scale-95">
                <i class="fas fa-rocket mr-1"></i>
                <span id="btn-text">MULAI ANALISIS DOKUMEN</span>
            </button>
        </div>
    </form>

    <div class="mt-12 flex items-center justify-between mb-6">
        <h2 class="text-xl font-black text-gray-800 flex items-center gap-2">
            <i class="fas fa-history text-blue-600"></i> Aktivitas Terakhir
        </h2>
        <a href="<?php echo e(route('dashboard')); ?>" class="text-sm font-bold text-blue-600 hover:underline">Lihat Semua</a>
    </div>

    <div class="grid grid-cols-1 gap-4">
        <?php $__empty_1 = true; $__currentLoopData = $subs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="group bg-white p-5 rounded-3xl border border-gray-100 shadow-sm flex items-center justify-between hover:border-blue-200 hover:shadow-xl hover:shadow-blue-500/5 transition-all">
            <div class="flex items-center gap-5">
                <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="fas fa-file-alt text-lg"></i>
                </div>
                <div>
                    <div class="font-black text-gray-800 text-base leading-tight"><?php echo e($s->title ?? 'Untitled Document'); ?></div>
                    <div class="flex items-center gap-2 mt-1">
                        <?php if($s->status == 'completed'): ?>
                            <span class="px-2 py-0.5 bg-green-100 text-green-700 text-[10px] font-black rounded-md uppercase tracking-wider">Berhasil</span>
                        <?php else: ?>
                            <span class="px-2 py-0.5 bg-orange-100 text-orange-700 text-[10px] font-black rounded-md uppercase tracking-wider">Proses</span>
                        <?php endif; ?>
                        <span class="text-gray-300">•</span>
                        <span class="text-xs font-medium text-gray-500">Skor: <b class="<?php echo e($s->max_similarity > 20 ? 'text-red-500' : 'text-green-600'); ?>"><?php echo e($s->max_similarity ?? 0); ?>%</b></span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden md:block text-right mr-4">
                    <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest leading-none">Waktu Unggah</div>
                    <div class="text-xs font-bold text-gray-600"><?php echo e($s->created_at->diffForHumans()); ?></div>
                </div>
                <a href="<?php echo e(route('submissions.report', $s->id)); ?>" class="w-10 h-10 bg-gray-50 text-gray-400 rounded-xl flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                    <i class="fas fa-chevron-right text-sm"></i>
                </a>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-16 bg-white rounded-3xl border border-dashed border-gray-200 shadow-sm">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-folder-open text-gray-300 text-2xl"></i>
                </div>
                <p class="text-gray-400 font-medium">Belum ada riwayat unggahan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    const fileInput = document.getElementById('file-input');
    const fileLabel = document.getElementById('file-label');
    const uploadForm = document.getElementById('uploadForm');

    // Tampilkan nama file saat dipilih
    fileInput.addEventListener('change', function(e) {
        if(this.files && this.files.length > 0) {
            const name = this.files[0].name;
            fileLabel.innerHTML = `<span class="text-blue-600">Terpilih:</span> ${name}`;
            document.getElementById('drop-area').classList.add('border-blue-400', 'bg-blue-50');
        }
    });

    // Efek saat submit
    uploadForm.addEventListener('submit', function() {
        const btn = document.getElementById('submit-btn');
        const btnText = document.getElementById('btn-text');
        const loadingZone = document.getElementById('loading-zone');
        const progressBar = document.getElementById('progress-bar');
        const progressPercent = document.getElementById('progress-percent');

        // Ganti state tombol
        btn.disabled = true;
        btn.classList.add('opacity-70', 'cursor-not-allowed');
        btnText.innerHTML = "MEMPROSES DOKUMEN...";
        
        // Munculkan progress bar bohongan agar user merasa proses berjalan
        loadingZone.classList.remove('hidden');
        let width = 0;
        const interval = setInterval(() => {
            if (width >= 90) {
                clearInterval(interval);
            } else {
                width += 1;
                progressBar.style.width = width + '%';
                progressPercent.innerText = width + '%';
            }
        }, 30);
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projectwebenterprise\resources\views/submissions/upload.blade.php ENDPATH**/ ?>