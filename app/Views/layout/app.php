<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Manajemen Peminjaman Sekolah</title>

    <!-- Font Inter untuk tampilan modern -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- TAILWIND CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- ICONS -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Konfigurasi Tema Warna -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#4F46E5', // Indigo 600
                        secondary: '#64748B', // Slate 500
                        slate: {
                            850: '#151F32', // Custom dark sidebar
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Hide scrollbar for clean look */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Smooth transitions */
        .sidebar-transition { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
</head>

<body class="bg-gray-50 font-sans antialiased text-slate-800 h-screen flex overflow-hidden">

    <?php
    // LOGIKA DETEKSI MENU AKTIF
    $currentPath = service('uri')->getPath();
    $userRole = session()->get('role');
    $userName = session()->get('name');

    // Helper class active state
    $setActive = function ($url) use ($currentPath) {
        if ($url === 'dashboard') {
            return (strpos($currentPath, 'dashboard') !== false) 
                ? 'bg-indigo-600 text-white shadow-md' 
                : 'text-slate-300 hover:bg-slate-800 hover:text-white';
        }
        if (strpos($currentPath, $url) !== false) {
            return 'bg-indigo-600 text-white shadow-md';
        }
        return 'text-slate-300 hover:bg-slate-800 hover:text-white';
    };
    ?>

    <!-- BACKDROP MOBILE (Overlay Gelap) -->
    <div id="mobile-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-30 hidden md:hidden transition-opacity opacity-0 backdrop-blur-sm"></div>

    <!-- SIDEBAR -->
    <!-- Logic: 
         - fixed: Selalu menempel di layar.
         - transform: Geser ke kiri (-translate-x-full) di Mobile.
         - md:translate-x-0: Kembali ke posisi asli di Desktop.
    -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-white shadow-2xl sidebar-transition transform -translate-x-full md:translate-x-0 flex flex-col">
        
        <!-- Logo Header Sidebar -->
        <div class="flex items-center justify-between h-16 px-6 border-b border-slate-800 bg-slate-950 shrink-0">
            <a href="/dashboard" class="flex items-center gap-2 group">
                <i class="ph-fill ph-cube text-2xl text-indigo-500 group-hover:scale-110 transition-transform"></i>
                <span class="text-xl font-bold tracking-tight text-white">INV<span class="text-indigo-500">Sekolah</span></span>
            </a>
            <!-- Close Button Mobile Only -->
            <button onclick="toggleSidebar()" class="md:hidden text-slate-400 hover:text-white focus:outline-none">
                <i class="ph ph-x text-2xl"></i>
            </button>
        </div>

        <!-- Navigation Menu -->
        <div class="flex-1 overflow-y-auto py-4 px-3 space-y-1 no-scrollbar">
            <nav>
                <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-2">Menu Utama</p>
                
                <!-- Dashboard -->
                <a href="/dashboard" onclick="closeSidebarMobile()" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group <?= $setActive('dashboard') ?>">
                    <i class="ph ph-house text-xl mr-3 group-hover:text-indigo-400 transition-colors"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <!-- Menu Admin -->
                <?php if ($userRole === 'admin'): ?>
                    <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6">Admin Area</p>
                    
                    <a href="/item/create" onclick="closeSidebarMobile()" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group <?= $setActive('item/create') ?>">
                        <i class="ph ph-package-plus text-xl mr-3 group-hover:text-indigo-400 transition-colors"></i>
                        <span class="font-medium">Tambah Barang</span>
                    </a>

                    <a href="/category/create" onclick="closeSidebarMobile()" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group <?= $setActive('category/create') ?>">
                        <i class="ph ph-tag-plus text-xl mr-3 group-hover:text-indigo-400 transition-colors"></i>
                        <span class="font-medium">Tambah Kategori</span>
                    </a>

                    <a href="/admin/loans" onclick="closeSidebarMobile()" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group <?= $setActive('admin/loans') ?>">
                        <i class="ph ph-clock-countdown text-xl mr-3 group-hover:text-indigo-400 transition-colors"></i>
                        <span class="font-medium">Kelola Peminjaman</span>
                    </a>
                <?php endif; ?>
                
                <!-- Menu User -->
                <?php if ($userRole === 'user'): ?>
                    <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6">User Area</p>
                    
                    <a href="/user/loans" onclick="closeSidebarMobile()" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group <?= $setActive('user/loans') ?>">
                        <i class="ph ph-clock-counter-clockwise text-xl mr-3 group-hover:text-indigo-400 transition-colors"></i>
                        <span class="font-medium">Riwayat Peminjaman</span>
                    </a>
                <?php endif; ?>
            </nav>
        </div>

        <!-- Sidebar Footer (User Profile) -->
        <div class="p-4 border-t border-slate-800 bg-slate-900 shrink-0">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold shadow-lg ring-2 ring-indigo-500/30 shrink-0">
                    <?= substr($userName, 0, 1) ?? 'A' ?>
                </div>
                <div class="flex-1 overflow-hidden">
                    <p class="text-sm font-bold text-white truncate" title="<?= esc($userName) ?>"><?= esc($userName) ?></p>
                    <p class="text-xs text-slate-400 capitalize flex items-center gap-1.5 mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                        <?= esc($userRole) ?>
                    </p>
                </div>
            </div>
            <a href="/logout" class="flex items-center justify-center w-full px-4 py-2 text-sm font-medium text-red-200 bg-red-500/10 hover:bg-red-600 hover:text-white rounded-lg transition-all border border-red-500/20">
                <i class="ph ph-sign-out mr-2"></i> Logout
            </a>
        </div>
    </aside>

    <!-- KONTEN UTAMA (Kanan) -->
    <!-- Logic: 
         - flex-1: Mengambil sisa ruang.
         - md:ml-64: Memberi margin kiri seukuran sidebar saat di Desktop (agar tidak tertutup sidebar).
    -->
    <div class="flex-1 flex flex-col h-full relative w-full transition-all duration-300 md:ml-64 bg-gray-50">
        
        <!-- HEADER (Sticky Top) -->
        <header class="flex items-center justify-between px-4 md:px-8 py-4 bg-white shadow-sm sticky top-0 z-20">
            <div class="flex items-center gap-4">
                <!-- Hamburger Button (Mobile Only) -->
                <button onclick="toggleSidebar()" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-indigo-600 md:hidden focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                    <i class="ph ph-list text-2xl"></i>
                </button>
                
                <!-- Breadcrumbs / Page Title -->
                <div class="flex flex-col">
                    <h1 id="page-title" class="text-xl md:text-2xl font-bold text-slate-800 leading-tight">
                        <?= isset($page_title) ? esc($page_title) : 'Dashboard' ?>
                    </h1>
                    <!-- Breadcrumb kecil di bawah judul -->
                    <nav class="flex text-xs font-medium text-slate-500 mt-1">
                        <a href="/dashboard" class="hover:text-indigo-600 transition">Home</a>
                        <?php if(isset($page_title)): ?>
                            <span class="mx-2 text-slate-300">/</span>
                            <span class="text-slate-800 font-semibold"><?= esc($page_title) ?></span>
                        <?php endif; ?>
                    </nav>
                </div>
            </div>

            <!-- Right Actions (Desktop Only / Optional) -->
            <div class="hidden md:flex items-center gap-4">
                <button class="p-2 text-slate-400 hover:text-indigo-600 transition relative">
                    <i class="ph ph-bell text-xl"></i>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                </button>
            </div>
        </header>
        
        <!-- MAIN CONTENT SCROLL AREA -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 md:p-8 scroll-smooth">
            <!-- Dinamis Content dari View Anak -->
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <!-- JAVASCRIPT LOGIC SIDEBAR -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('mobile-backdrop');
            
            // Cek apakah sidebar sedang hidden (class -translate-x-full ada)
            const isHidden = sidebar.classList.contains('-translate-x-full');

            if (isHidden) {
                // Buka Sidebar
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
                
                // Tampilkan Backdrop (fade in)
                backdrop.classList.remove('hidden');
                // Sedikit delay agar transisi opacity jalan
                setTimeout(() => backdrop.classList.remove('opacity-0'), 10);
            } else {
                // Tutup Sidebar
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                
                // Sembunyikan Backdrop (fade out)
                backdrop.classList.add('opacity-0');
                setTimeout(() => backdrop.classList.add('hidden'), 300); // Tunggu transisi selesai (0.3s)
            }
        }

        // Helper: Tutup sidebar otomatis saat link diklik (Mobile UX)
        function closeSidebarMobile() {
            if (window.innerWidth < 768) { // Hanya berjalan di mobile
                const sidebar = document.getElementById('sidebar');
                const backdrop = document.getElementById('mobile-backdrop');
                
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                backdrop.classList.add('opacity-0');
                setTimeout(() => backdrop.classList.add('hidden'), 300);
            }
        }

        // Close sidebar on window resize if switching to desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                const backdrop = document.getElementById('mobile-backdrop');
                backdrop.classList.add('hidden', 'opacity-0');
            }
        });
    </script>
</body>
</html>