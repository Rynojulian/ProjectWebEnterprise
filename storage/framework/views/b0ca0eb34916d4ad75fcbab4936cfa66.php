

<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    /* Styling khusus untuk highlight teks yang mirip */
    .mark-match {
        background-color: #fef08a; /* Kuning soft */
        color: #854d0e;
        border-radius: 4px;
        padding: 2px 0;
        cursor: help;
        border-bottom: 2px solid #eab308;
        transition: all 0.2s ease;
    }
    .mark-match:hover {
        background-color: #fde047;
        box-shadow: 0 0 10px rgba(234, 179, 8, 0.3);
    }
    .mark-match.pulse {
        animation: highlightPulse 2s infinite;
    }
    @keyframes highlightPulse {
        0%, 100% { background-color: rgba(254, 240, 138, 0.6); }
        50% { background-color: rgba(253, 224, 71, 1); }
    }
    
    #textPreview {
        font-family: 'Inter', 'Georgia', serif;
        line-height: 1.8;
        color: #374151;
    }

    .sticky-header {
        position: sticky;
        top: 0;
        z-index: 40;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(8px);
    }

    @media print {
        .no-print { display: none; }
        .print-only { display: block; }
    }
</style>

<div class="max-w-6xl mx-auto p-4 md:p-6" x-data="reportApp(<?php echo json_encode($submission, 15, 512) ?>)" x-init="init()">
    
    <div class="sticky-header mb-6 p-4 rounded-2xl border border-gray-100 shadow-sm flex flex-wrap items-center justify-between gap-4 no-print">
        <div class="flex items-center gap-4">
            <a href="<?php echo e(route('dashboard')); ?>" class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-xl font-black text-gray-800 leading-tight" x-text="state.title"></h1>
                <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest">ID Submission: #<?php echo e($submission->id); ?></p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button @click="toggleFragments" :class="showFragments ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-2 rounded-xl text-sm font-bold transition flex items-center gap-2 shadow-sm">
                <i class="fas" :class="showFragments ? 'fa-eye' : 'fa-eye-slash'"></i>
                <span x-text="showFragments ? 'Sembunyikan Highlight' : 'Tampilkan Highlight'"></span>
            </button>
            <div class="h-8 w-px bg-gray-200 mx-1"></div>
            <button onclick="window.print()" class="p-2 w-10 h-10 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 transition" title="Cetak Laporan">
                <i class="fas fa-print"></i>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <div class="lg:col-span-8 space-y-6">
            
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-6">
                <div class="relative flex-shrink-0">
                    <svg class="w-24 h-24" viewBox="0 0 36 36">
                        <circle cx="18" cy="18" r="16" fill="none" stroke="#f3f4f6" stroke-width="3"></circle>
                        <circle cx="18" cy="18" r="16" fill="none" stroke-linecap="round" stroke-width="3"
                                :stroke="strokeGradient" 
                                stroke-dasharray="100" 
                                :stroke-dashoffset="100 - maxScore" 
                                transform="rotate(-90 18 18)"
                                class="transition-all duration-1000 ease-out"></circle>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-black text-gray-800" x-text="maxScore + '%'"></span>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-black text-gray-800">Tingkat Kemiripan</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Sistem menemukan kecocokan teks sebesar <span class="font-bold text-gray-700" x-text="maxScore + '%'"></span> dibandingkan dengan database dokumen yang tersedia.</p>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Pratinjau Dokumen</span>
                    <span class="text-[10px] text-gray-400 font-bold" x-text="state.text.length + ' KARAKTER'"></span>
                </div>
                
                <div class="p-8 md:p-10 bg-white min-h-[500px]">
                    <div id="textPreview" 
                         class="prose max-w-none text-base break-words text-justify" 
                         x-html="previewHtml">
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            
            <div class="bg-gray-900 text-white p-6 rounded-3xl shadow-lg no-print">
                <h3 class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-4">Indikator</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-gray-300">Tinggi (≥ 60%)</span>
                        <div class="h-2 w-16 bg-red-500 rounded-full"></div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-gray-300">Sedang (30-59%)</span>
                        <div class="h-2 w-16 bg-orange-500 rounded-full"></div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-gray-300">Rendah (< 30%)</span>
                        <div class="h-2 w-16 bg-green-500 rounded-full"></div>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4 ml-2">Sumber Kemiripan</h3>
                <div class="space-y-3">
                    <template x-for="res in state.similarities" :key="res.submission_id">
                        <div class="p-4 bg-white rounded-2xl border border-gray-100 shadow-sm hover:border-blue-200 transition-all">
                            <div class="flex justify-between items-start mb-2">
                                <div class="w-4/5">
                                    <h4 class="text-sm font-bold text-gray-800 truncate" x-text="res.title"></h4>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase">ID: <span x-text="res.submission_id"></span></p>
                                </div>
                                <span class="text-sm font-black" 
                                      :class="res.score >= 60 ? 'text-red-600' : (res.score >= 30 ? 'text-orange-600' : 'text-green-600')"
                                      x-text="res.score + '%'"></span>
                            </div>
                        </div>
                    </template>

                    <template x-if="!state.similarities || state.similarities.length === 0">
                        <div class="p-8 text-center bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Tidak ada kemiripan</p>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function escapeRegExp(string) {
    return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

function markText(content, fragments, show = true) {
    if (!content) return '';
    if (!fragments || !fragments.length || !show) return content;

    // Bersihkan HTML dari content asli untuk keamanan
    let out = content.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    
    // Sort fragments dari yang terpanjang agar tidak merusak tag yang sudah diinsert
    const sortedFragments = Array.from(new Set(fragments)).sort((a,b) => b.length - a.length);

    sortedFragments.forEach(f => {
        if (f.trim().length < 5) return; // Abaikan fragmen yang terlalu pendek (noise)
        try {
            const pattern = new RegExp(escapeRegExp(f), 'gi');
            out = out.replace(pattern, (match) => `<span class="mark-match pulse">${match}</span>`);
        } catch (e) {
            console.error("Regex error:", e);
        }
    });
    return out;
}

function reportApp(sub) {
    return {
        state: sub,
        showFragments: true,
        maxScore: 0,
        previewHtml: '',
        strokeGradient: '#10b981',

        init() {
            // Hitung skor maksimal dari array similarities
            const scores = (this.state.similarities || []).map(s => s.score);
            this.maxScore = scores.length ? Math.round(Math.max(...scores)) : 0;

            // Tentukan warna gauge
            if (this.maxScore >= 60) this.strokeGradient = '#ef4444';
            else if (this.maxScore >= 30) this.strokeGradient = '#f59e0b';
            else this.strokeGradient = '#10b981';

            this.renderPreview();
        },

        renderPreview() {
            const fragments = [];
            (this.state.similarities || []).forEach(r => {
                if (r.fragments) r.fragments.forEach(f => fragments.push(f));
            });
            this.previewHtml = markText(this.state.text, fragments, this.showFragments);
        },

        toggleFragments() {
            this.showFragments = !this.showFragments;
            this.renderPreview();
        }
    }
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projectwebenterprise\resources\views/dashboard/report.blade.php ENDPATH**/ ?>