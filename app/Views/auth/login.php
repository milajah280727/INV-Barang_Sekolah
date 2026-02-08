<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - InvSekolah</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#4F46E5', // Indigo 600
                    }
                }
            }
        }
    </script>

    <style>
        /* Custom Scrollbar for nice touch */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-gray-50 h-screen flex flex-col md:flex-row overflow-hidden font-sans">

    <!-- 1. LEFT PANEL: BRANDING (Hidden on Mobile, Visible on Desktop) -->
    <div class="hidden md:flex md:w-1/2 lg:w-3/5 bg-gradient-to-br from-indigo-900 to-slate-900 text-white p-12 flex-col justify-between relative overflow-hidden">
        
        <!-- Background Pattern (Abstract Circles) -->
        <div class="absolute top-0 left-0 w-64 h-64 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 translate-x-1/2 translate-y-1/2"></div>

        <!-- Content Top -->
        <div class="relative z-10">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/20">
                    <i class="ph-fill ph-cube text-3xl text-indigo-300"></i>
                </div>
                <h1 class="text-3xl font-bold tracking-tight">INV<span class="text-indigo-400">Sekolah</span></h1>
            </div>
            <h2 class="text-4xl font-bold leading-tight mb-6">Kelola Inventaris Sekolah dengan Mudah.</h2>
            <p class="text-indigo-200 text-lg max-w-md leading-relaxed">
                Sistem manajemen peminjaman barang terintegrasi. Lacak stok, verifikasi barcode, dan kelola aset sekolah dalam satu pintu.
            </p>
        </div>

        <!-- Content Bottom (Testimonials/Features) -->
        <div class="relative z-10 mt-12">
            <div class="grid grid-cols-2 gap-6">
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-4 rounded-xl">
                    <i class="ph-fill ph-lightning text-yellow-400 text-2xl mb-2"></i>
                    <h3 class="font-semibold mb-1">Cepat</h3>
                    <p class="text-xs text-indigo-200">Verifikasi barcode instan.</p>
                </div>
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-4 rounded-xl">
                    <i class="ph-fill ph-shield-check text-green-400 text-2xl mb-2"></i>
                    <h3 class="font-semibold mb-1">Aman</h3>
                    <p class="text-xs text-indigo-200">Data terenkripsi aman.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. RIGHT PANEL: LOGIN FORM -->
    <div class="w-full md:w-1/2 lg:w-2/5 flex items-center justify-center p-6 md:p-12 bg-white overflow-y-auto">
        
        <div class="w-full max-w-md">
            <!-- Mobile Logo (Only visible on small screens) -->
            <div class="md:hidden flex items-center justify-center mb-8 gap-2">
                <i class="ph-fill ph-cube text-3xl text-indigo-600"></i>
                <h1 class="text-2xl font-bold text-slate-900">INV<span class="text-indigo-600">Sekolah</span></h1>
            </div>

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-slate-900">Selamat Datang Kembali</h2>
                <p class="text-slate-500 mt-2 text-sm">Silakan masuk untuk mengelola inventaris.</p>
            </div>

            <!-- Flashdata (Alert Modern) -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg flex items-start shadow-sm animate-pulse">
                    <div class="flex-shrink-0 text-red-500">
                        <i class="ph-fill ph-warning-circle text-xl"></i>
                    </div>
                    <div class="ml-3 w-0 flex-1">
                        <p class="text-sm font-medium text-red-800">Gagal Masuk</p>
                        <p class="text-sm text-red-700 mt-1"><?= session()->getFlashdata('error') ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg flex items-start shadow-sm">
                    <div class="flex-shrink-0 text-green-500">
                        <i class="ph-fill ph-check-circle text-xl"></i>
                    </div>
                    <div class="ml-3 w-0 flex-1">
                        <p class="text-sm font-medium text-green-800">Berhasil</p>
                        <p class="text-sm text-green-700 mt-1"><?= session()->getFlashdata('success') ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <form action="/login" method="post" class="space-y-5" onsubmit="handleLogin(event)">
                
                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="ph ph-envelope-simple text-slate-400 text-lg"></i>
                        </div>
                        <input type="email" name="email" id="email" required 
                               class="pl-10 block w-full px-3 py-2.5 border border-slate-300 rounded-lg text-slate-900 placeholder-slate-400 focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition shadow-sm"
                               placeholder="nama@sekolah.com">
                    </div>
                </div>

                <!-- Password Input -->
                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                        <a href="#" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium transition">Lupa Password?</a>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="ph ph-lock-key text-slate-400 text-lg"></i>
                        </div>
                        <input type="password" name="password" id="password" required 
                               class="pl-10 pr-10 block w-full px-3 py-2.5 border border-slate-300 rounded-lg text-slate-900 placeholder-slate-400 focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition shadow-sm"
                               placeholder="••••••••">
                        
                        <!-- Toggle Password Button -->
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer">
                            <i id="eyeIcon" class="ph ph-eye text-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded cursor-pointer">
                    <label for="remember-me" class="ml-2 block text-sm text-slate-600 cursor-pointer select-none">
                        Ingat saya di perangkat ini
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="loginBtn" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-lg text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all transform active:scale-95">
                    <span id="btnText">Masuk ke Dashboard</span>
                    <i id="btnIcon" class="ph ph-arrow-right ml-2"></i>
                </button>
            </form>

            <!-- Demo Credentials Info Box -->
            <div class="mt-8 bg-slate-50 border border-slate-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <div class="p-2 bg-indigo-100 rounded-lg text-indigo-600">
                        <i class="ph-fill ph-info text-lg"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Akun Demo</h4>
                        <p class="text-xs text-slate-500 mt-1">Gunakan akun berikut untuk mencoba:</p>
                        
                        <div class="mt-2 space-y-1 text-xs font-mono text-slate-600 bg-white p-2 rounded border border-slate-200">
                            <div class="flex justify-between">
                                <span>Admin:</span>
                                <span class="text-indigo-600 font-bold">admin@sekolah.com</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Pass:</span>
                                <span>admin123</span>
                            </div>
                            <div class="w-full h-px bg-slate-100 my-1"></div>
                            <div class="flex justify-between">
                                <span>Siswa:</span>
                                <span class="text-indigo-600 font-bold">siswa@sekolah.com</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Pass:</span>
                                <span>user123</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <p class="mt-6 text-center text-xs text-slate-400">
                &copy; <?= date('Y') ?> InvSekolah System. All rights reserved.
            </p>

        </div>
    </div>

    <!-- FUNCTIONALITY SCRIPTS -->
    <script>
        // 1. Toggle Password Visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('ph-eye');
                eyeIcon.classList.add('ph-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('ph-eye-slash');
                eyeIcon.classList.add('ph-eye');
            }
        }

        // 2. Handle Login Loading State
        function handleLogin(event) {
            const btn = document.getElementById('loginBtn');
            const btnText = document.getElementById('btnText');
            const btnIcon = document.getElementById('btnIcon');

            // Ubah tombol menjadi state loading
            btnText.innerText = "Memproses...";
            btnIcon.className = "ph ph-spinner animate-spin ml-2"; // Ikon loading berputar
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            btn.disabled = true;

            // Biarkan form submit secara normal
            // (Tombol akan reload halaman, jadi state loading hanya visual sejenak)
            // Jika pakai AJAX, di sini logikanya akan berbeda.
        }
    </script>
</body>
</html>