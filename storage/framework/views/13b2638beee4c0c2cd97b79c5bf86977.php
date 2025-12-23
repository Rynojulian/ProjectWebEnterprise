<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Plagiarisme - Smart Checker</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        .float { animation: float 4s ease-in-out infinite; }

        .fade-in {
            animation: fadeIn 1.2s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.98); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm fixed w-full top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
            <h1 class="text-xl font-bold text-blue-600">SmartChecker</h1>
            <div class="space-x-6 hidden md:block">
                <a href="#fitur" class="hover:text-blue-600">Fitur</a>
                <a href="#cara" class="hover:text-blue-600">Cara Kerja</a>
                <a href="#mulai" class="hover:text-blue-600">Mulai</a>
                <a href="<?php echo e(route('login')); ?>" class="hover:text-blue-600">Login</a>
                <a href="<?php echo e(route('register')); ?>" class="hover:text-blue-600">Register</a>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="pt-40 pb-32">
        <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-12 items-center fade-in">

            <div>
                <h2 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
                    Cek Plagiarisme <span class="text-blue-600">Dengan Cepat & Akurat</span>
                </h2>

                <p class="text-gray-600 text-lg mb-8">
                    Upload dokumen kamu dan dapatkan hasil similarity lengkap beserta highlight fragmen yang mirip. 
                    Dibuat khusus untuk tugas kampus & sekolah.
                </p>

                <a href="<?php echo e(route('submissions.create')); ?>" 
                    class="px-6 py-3 bg-blue-600 text-white rounded-xl shadow hover:bg-blue-700 transition">
                    Cek Sekarang
                </a>
            </div>

            <div class="text-center">
                <img src="https://cdn-icons-png.flaticon.com/512/1161/1161388.png" 
                    class="w-80 mx-auto float drop-shadow-xl" 
                    alt="Plagiarism Illustration">
            </div>

        </div>
    </section>

    <!-- FITUR UTAMA -->
    <section id="fitur" class="mt-20 py-24 bg-white">
        <div class="max-w-6xl mx-auto px-4 text-center">

            <h3 class="text-3xl font-bold mb-4">Fitur Utama</h3>
            <p class="text-gray-600 mb-14">Sistem lengkap untuk cek plagiarisme</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <div class="p-7 bg-gray-50 rounded-xl shadow hover:shadow-md transition">
                    <img src="https://cdn-icons-png.flaticon.com/512/747/747310.png" class="w-16 mx-auto mb-4">
                    <h4 class="font-semibold text-lg mb-2">Scan Dokumen</h4>
                    <p class="text-sm text-gray-600">Upload file dan sistem membaca seluruh isi dokumen.</p>
                </div>

                <div class="p-7 bg-gray-50 rounded-xl shadow hover:shadow-md transition">
                    <img src="https://cdn-icons-png.flaticon.com/512/942/942748.png" class="w-16 mx-auto mb-4">
                    <h4 class="font-semibold text-lg mb-2">Similarity Report</h4>
                    <p class="text-sm text-gray-600">Lihat persentase similarity & sumber pembanding.</p>
                </div>

                <div class="p-7 bg-gray-50 rounded-xl shadow hover:shadow-md transition">
                    <img src="https://cdn-icons-png.flaticon.com/512/4207/4207245.png" class="w-16 mx-auto mb-4">
                    <h4 class="font-semibold text-lg mb-2">Highlight Fragmen</h4>
                    <p class="text-sm text-gray-600">Fragmen mirip otomatis diberi tanda untuk pengecekan.</p>
                </div>

            </div>

        </div>
    </section>

    <!-- CARA KERJA -->
    <section id="cara" class="py-24 bg-gray-50">
        <div class="max-w-5xl mx-auto px-4 text-center">

            <h3 class="text-3xl font-bold mb-3">Cara Kerja</h3>
            <p class="text-gray-600 mb-14">3 langkah mudah</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

                <div class="space-y-2">
                    <div class="w-12 h-12 mx-auto bg-blue-600 text-white flex items-center justify-center rounded-full text-xl font-bold">1</div>
                    <h4 class="font-semibold text-lg">Upload File</h4>
                    <p class="text-gray-600 text-sm">Unggah dokumen .txt, .pdf, atau .docx</p>
                </div>

                <div class="space-y-2">
                    <div class="w-12 h-12 mx-auto bg-blue-600 text-white flex items-center justify-center rounded-full text-xl font-bold">2</div>
                    <h4 class="font-semibold text-lg">Tunggu Analisis</h4>
                    <p class="text-gray-600 text-sm">Sistem memproses teks & mencari kesamaan</p>
                </div>

                <div class="space-y-2">
                    <div class="w-12 h-12 mx-auto bg-blue-600 text-white flex items-center justify-center rounded-full text-xl font-bold">3</div>
                    <h4 class="font-semibold text-lg">Dapatkan Report</h4>
                    <p class="text-gray-600 text-sm">Hasil similarity + highlight fragmen mirip</p>
                </div>

            </div>

        </div>
    </section>

    <!-- CTA -->
    <section id="mulai" class="py-24 bg-blue-600 text-white text-center">
        <h3 class="text-3xl font-bold mb-4">Siap Cek Plagiat?</h3>
        <p class="text-white/90 mb-6">Mulai upload dokumen kamu sekarang.</p>
        <a href="<?php echo e(route('submissions.create')); ?>" 
            class="px-6 py-3 bg-white text-blue-700 font-semibold rounded-xl hover:bg-gray-100 transition">
            Mulai Sekarang
        </a>
    </section>

    <!-- FOOTER -->
    <footer class="py-8 text-center text-gray-600 text-sm">
        © <?php echo e(date('Y')); ?> SmartChecker — Dibuat untuk Project Laravel
    </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\projectwebenterprise\resources\views/welcome.blade.php ENDPATH**/ ?>