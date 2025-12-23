<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8">
        <h2 class="text-2xl font-bold text-center mb-6">Login</h2>

        <form action="<?php echo e(route('login')); ?>" method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>

            <div>
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" name="email" required class="w-full border border-gray-300 p-2 rounded-lg focus:ring focus:ring-blue-300 outline-none">
            </div>

            <div>
                <label class="block mb-1 font-medium">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required 
                            class="w-full border border-gray-300 p-2 rounded-lg focus:ring focus:ring-blue-300 outline-none">
                    
                    <button type="button" onclick="togglePassword()" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-blue-600">
                        <i id="eyeIcon" class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition font-semibold">Login</button>
        </form>

        <p class="text-center mt-4 text-sm">Belum punya akun?
            <a href="<?php echo e(route('register')); ?>" class="text-blue-600 hover:underline font-medium">Daftar</a>
        </p>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                // Tampilkan Password
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                // Sembunyikan Password
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html><?php /**PATH C:\laragon\www\projectwebenterprise\resources\views/auth/login.blade.php ENDPATH**/ ?>