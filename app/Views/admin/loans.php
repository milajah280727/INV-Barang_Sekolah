<?= $this->extend('layout/app') ?>

<?= $this->section('content') ?>

<!-- LIBRARY SCANNER -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<!-- 1. Header dengan Filter Tabs (Fungsional) -->
<div class="mb-6 flex flex-col gap-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Manajemen Peminjaman</h2>
            <p class="text-slate-500 text-sm">Monitor status, verifikasi pengembalian, dan cek keterlambatan.</p>
        </div>
        <a href="/admin/loans" class="flex items-center justify-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-semibold text-slate-600 hover:bg-slate-50 shadow-sm transition w-full sm:w-auto">
            <i class="ph ph-arrows-clockwise text-lg"></i> Refresh
        </a>
    </div>

    <!-- Filter Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar">
        <button onclick="filterTable('all', this)" class="filter-btn active px-4 py-1.5 rounded-full text-sm font-medium bg-indigo-600 text-white shadow-md transition-all">
            Semua
        </button>
        <button onclick="filterTable('Pending', this)" class="filter-btn px-4 py-1.5 rounded-full text-sm font-medium bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 transition-all">
            Pending
        </button>
        <button onclick="filterTable('Aktif', this)" class="filter-btn px-4 py-1.5 rounded-full text-sm font-medium bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 transition-all">
            Aktif
        </button>
        <button onclick="filterTable('Terlambat', this)" class="filter-btn px-4 py-1.5 rounded-full text-sm font-medium bg-white text-red-600 border border-red-200 hover:bg-red-50 transition-all flex items-center gap-1">
            <i class="ph-fill ph-warning"></i> Terlambat
        </button>
        <button onclick="filterTable('Selesai', this)" class="filter-btn px-4 py-1.5 rounded-full text-sm font-medium bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 transition-all">
            Selesai
        </button>
    </div>
</div>

<!-- Alert Messages -->
<?php if (session()->getFlashdata('error')): ?>
    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg flex items-start shadow-sm animate-pulse">
        <i class="ph-fill ph-warning-octagon text-red-500 text-xl mr-3 mt-0.5"></i>
        <div>
            <h4 class="font-bold text-red-800 text-sm">Gagal!</h4>
            <p class="text-red-700 text-sm"><?= session()->getFlashdata('error') ?></p>
        </div>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg flex items-start shadow-sm">
        <i class="ph-fill ph-check-circle text-green-500 text-xl mr-3 mt-0.5"></i>
        <div>
            <h4 class="font-bold text-green-800 text-sm">Berhasil!</h4>
            <p class="text-green-700 text-sm"><?= session()->getFlashdata('success') ?></p>
        </div>
    </div>
<?php endif; ?>

<!-- Table Container -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[850px]">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-slate-200">
                    <th class="p-4">Peminjam & Barang</th>
                    <th class="p-4">Waktu</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-right w-1/3">Aksi Cepat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm" id="loanTableBody">
                <?php if (!empty($loans)): ?>
                    <?php foreach ($loans as $loan): ?>
                        <?php 
                            $now = time();
                            $end = strtotime($loan['jam_selesai']);
                            $isLate = ($end < $now) && in_array($loan['status_peminjaman'], ['Dipinjam', 'Menunggu Pengembalian']);
                            $status = $loan['status_peminjaman'];
                            
                            // Grup status untuk filter
                            $filterGroup = $isLate ? 'Terlambat' : 
                                           ($status == 'Selesai' ? 'Selesai' : 
                                           ($status == 'Pending' ? 'Pending' : 'Aktif'));

                            // Styles
                            if ($isLate) {
                                $rowClass = 'bg-red-50/80 hover:bg-red-50 border-l-4 border-l-red-400';
                                $badgeClass = 'bg-red-100 text-red-700 border border-red-200';
                                $badgeText = 'OVERDUE';
                                $badgeIcon = 'ph-warning-octagon';
                            } elseif ($status == 'Pending') {
                                $rowClass = 'bg-yellow-50/30 hover:bg-yellow-50';
                                $badgeClass = 'bg-yellow-100 text-yellow-800 border border-yellow-200';
                                $badgeText = 'MENUNGGU KONFIRMASI';
                                $badgeIcon = 'ph-hourglass-low';
                            } elseif ($status == 'Menunggu Pengembalian') {
                                $rowClass = 'bg-orange-50/50 hover:bg-orange-50 border-l-4 border-l-orange-400';
                                $badgeClass = 'bg-orange-100 text-orange-800 border border-orange-300 animate-pulse';
                                $badgeText = 'VERIFIKASI';
                                $badgeIcon = 'ph-qr-code';
                            } elseif ($status == 'Dipinjam') {
                                $rowClass = 'bg-white hover:bg-slate-50';
                                $badgeClass = 'bg-blue-100 text-blue-800';
                                $badgeText = 'DIPINJAM';
                                $badgeIcon = 'ph-bag';
                            } elseif ($status == 'Selesai') {
                                $rowClass = 'bg-slate-50/30 text-slate-500';
                                $badgeClass = 'bg-slate-200 text-slate-600';
                                $badgeText = 'SELESAI';
                                $badgeIcon = 'ph-check-circle';
                            } else {
                                $rowClass = 'bg-white hover:bg-slate-50';
                                $badgeClass = 'bg-gray-100 text-gray-600';
                                $badgeText = strtoupper($status);
                                $badgeIcon = 'ph-info';
                            }
                        ?>
                        
                        <!-- ROW UTAMA -->
                        <tr class="transition duration-200 <?= $rowClass ?> group" data-status="<?= $filterGroup ?>">
                            
                            <!-- KOLOM 1: PEMINJAM & BARANG (Gabungan agar hemat ruang) -->
                            <td class="p-4 align-top">
                                <div class="flex gap-3">
                                    <!-- Avatar -->
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-sm shrink-0 border border-indigo-200 shadow-sm">
                                        <?= substr((string)esc($loan['nama_peminjam']), 0, 1) ?>
                                    </div>
                                    <div class="min-w-0">
                                        <!-- Nama Peminjam -->
                                        <div class="font-bold text-slate-900 text-sm truncate" title="<?= esc($loan['nama_peminjam']) ?>">
                                            <?= esc($loan['nama_peminjam']) ?>
                                            <span class="ml-1.5 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-500 border border-slate-200">
                                                <?= esc($loan['peminjam_kelas']) ?>
                                            </span>
                                        </div>
                                        <!-- Info Barang -->
                                        <div class="mt-1 text-slate-600 text-xs">
                                            <span class="font-medium"><?= esc($loan['item_name']) ?></span>
                                            <span class="text-slate-400 font-mono ml-1">• <?= esc($loan['item_code']) ?></span>
                                        </div>
                                        <?php if(!empty($loan['keperluan'])): ?>
                                            <div class="mt-1 text-[10px] text-slate-400 truncate italic max-w-[200px]" title="<?= esc($loan['keperluan']) ?>">
                                                "<?= esc($loan['keperluan']) ?>"
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <input type="hidden" id="real-item-code-<?= $loan['id'] ?>" value="<?= esc($loan['item_code']) ?>">
                            </td>
                            
                            <!-- KOLOM 2: WAKTU -->
                            <td class="p-4 align-top text-slate-600">
                                <div class="flex flex-col gap-2 bg-white/50 p-2 rounded-lg border border-slate-100 inline-block">
                                    <div class="flex items-center gap-2 text-xs">
                                        <i class="ph ph-play-circle text-indigo-500"></i>
                                        <span><?= date('d M H:i', strtotime($loan['jam_mulai'])) ?></span>
                                    </div>
                                    <div class="w-full h-px bg-slate-200 my-0.5"></div>
                                    <div class="flex items-center gap-2 text-xs font-medium <?= $isLate ? 'text-red-600' : 'text-slate-800' ?>">
                                        <i class="ph ph-flag-checkered <?= $isLate ? 'text-red-500' : 'text-slate-400' ?>"></i>
                                        <span><?= date('d M H:i', strtotime($loan['jam_selesai'])) ?></span>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- KOLOM 3: STATUS -->
                            <td class="p-4 align-top">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold uppercase shadow-sm <?= $badgeClass ?>">
                                    <i class="ph-fill <?= $badgeIcon ?>"></i> <?= $badgeText ?>
                                </span>
                                <?php if($isLate): ?>
                                    <div class="mt-2 text-[10px] text-red-600 font-bold bg-red-100 px-2 py-0.5 rounded inline-block border border-red-200">
                                        LEWAT WAKTU!
                                    </div>
                                <?php endif; ?>
                            </td>

                            <!-- KOLOM 4: AKSI CEPAT -->
                            <td class="p-4 align-top text-right">
                                
                                <?php if ($status == 'Pending'): ?>
                                    <div class="flex flex-col gap-2 justify-end">
                                        <a href="/admin/loans/approve/<?= $loan['id'] ?>" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-green-50 text-green-700 border border-green-200 rounded-lg text-xs font-bold hover:bg-green-100 hover:shadow-md transition-all">
                                            <i class="ph ph-check"></i> Setujui
                                        </a>
                                        <a href="/admin/loans/reject/<?= $loan['id'] ?>" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-white text-red-600 border border-slate-200 rounded-lg text-xs font-semibold hover:bg-red-50 hover:border-red-200 transition-all">
                                            <i class="ph ph-x"></i> Tolak
                                        </a>
                                    </div>

                                <?php elseif ($status == 'Menunggu Pengembalian'): ?>
                                    <!-- PANEL VERIFIKASI MODERN -->
                                    <form action="/admin/loans/verify" method="post" class="bg-indigo-50/50 p-3 rounded-xl border border-indigo-100 shadow-inner w-full max-w-[340px] ml-auto">
                                        <?= csrf_field() ?> 
                                        <input type="hidden" name="item_code" id="input-item-code-<?= $loan['id'] ?>" value="<?= esc($loan['item_code']) ?>">
                                        
                                        <div class="space-y-2">
                                            <!-- Input 1: Retur -->
                                            <div class="relative">
                                                <label class="block text-[10px] font-bold text-slate-500 mb-0.5 ml-1">SCAN KODE RETUR</label>
                                                <div class="flex">
                                                    <input type="text" name="return_code" id="input-return-<?= $loan['id'] ?>" placeholder="Kode QR" 
                                                        class="w-full border-l border-t border-b border-slate-300 rounded-l-lg px-2 py-1.5 text-xs font-mono text-center focus:bg-white focus:ring-1 focus:ring-orange-500 outline-none" required>
                                                    <button type="button" onclick="startScanner('input-return-<?= $loan['id'] ?>')" class="bg-orange-100 hover:bg-orange-200 text-orange-700 border-t border-b border-r border-slate-300 rounded-r-lg px-2.5 transition">
                                                        <i class="ph ph-camera text-lg"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Input 2: Barang Fisik -->
                                            <div class="relative">
                                                <label class="block text-[10px] font-bold text-slate-500 mb-0.5 ml-1">SCAN BARANG FISIK</label>
                                                <div class="flex">
                                                    <input type="text" name="item_code_verify" id="input-verify-<?= $loan['id'] ?>" placeholder="Kode Barang" 
                                                        class="w-full border-l border-t border-b border-slate-300 rounded-l-lg px-2 py-1.5 text-xs font-mono text-center focus:bg-white focus:ring-1 focus:ring-indigo-500 outline-none" required>
                                                    <button type="button" onclick="startScanner('input-verify-<?= $loan['id'] ?>')" class="bg-slate-100 hover:bg-slate-200 text-slate-600 border-t border-b border-r border-slate-300 rounded-r-lg px-2.5 transition">
                                                        <i class="ph ph-camera text-lg"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            
                                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold py-2 rounded-lg shadow-md transition transform active:scale-95 flex items-center justify-center gap-1.5 mt-1">
                                                <i class="ph ph-check-circle"></i> VERIFIKASI SELESAI
                                            </button>
                                        </div>
                                    </form>

                                <?php else: ?>
                                    <span class="text-slate-300 text-xs italic px-2">Tidak ada aksi</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="p-16 text-center">
                            <div class="flex flex-col items-center justify-center opacity-50">
                                <i class="ph ph-clipboard-text text-6xl text-slate-300 mb-4"></i>
                                <p class="text-slate-500 font-medium text-sm">Data peminjaman kosong.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL SCANNER FULLSCREEN & MODERN -->
<div id="scannerModal" class="fixed inset-0 z-[100] hidden">
    <!-- Backdrop Blur -->
    <div class="absolute inset-0 bg-black/80 backdrop-blur-md transition-opacity" onclick="stopScanner()"></div>
    
    <div class="absolute inset-0 flex flex-col items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all scale-100 flex flex-col max-h-[90vh]">
            
            <!-- Header -->
            <div class="bg-slate-900 text-white px-6 py-4 flex justify-between items-center shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center animate-pulse">
                        <i class="ph-fill ph-scan text-white"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-sm tracking-wide">SCANNER BARCODE</h3>
                        <p class="text-[10px] text-slate-400">Mode Kamera Belakang</p>
                    </div>
                </div>
                <button onclick="stopScanner()" class="bg-slate-800 hover:bg-slate-700 text-white p-2 rounded-full transition">
                    <i class="ph ph-x text-xl"></i>
                </button>
            </div>
            
            <!-- Viewport -->
            <div class="bg-black relative w-full h-64 md:h-80 flex items-center justify-center overflow-hidden shrink-0">
                <div id="reader" class="w-full h-full object-cover"></div>
                
                <!-- Loading UI -->
                <div id="camera-loading" class="absolute inset-0 flex flex-col items-center justify-center text-white z-10 bg-black/60 backdrop-blur-sm">
                    <div class="w-12 h-12 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin mb-3"></div>
                    <span class="text-xs font-medium tracking-widest">MEMUAT KAMERA...</span>
                </div>

                <!-- Scanner Overlay UI -->
                <div class="absolute inset-0 pointer-events-none flex flex-col justify-between p-8">
                    <div class="w-full h-8 border-t-4 border-white/30 rounded-t-3xl mx-auto"></div>
                    <!-- Kotak Fokus -->
                    <div class="relative w-64 h-40 border-2 border-white/50 mx-auto">
                        <div class="absolute -top-1 -left-1 w-6 h-6 border-t-4 border-l-4 border-indigo-500 rounded-tl-lg"></div>
                        <div class="absolute -top-1 -right-1 w-6 h-6 border-t-4 border-r-4 border-indigo-500 rounded-tr-lg"></div>
                        <div class="absolute -bottom-1 -left-1 w-6 h-6 border-b-4 border-l-4 border-indigo-500 rounded-bl-lg"></div>
                        <div class="absolute -bottom-1 -right-1 w-6 h-6 border-b-4 border-r-4 border-indigo-500 rounded-br-lg"></div>
                        
                        <!-- Laser Line Animation -->
                        <div class="absolute top-0 left-0 w-full h-0.5 bg-indigo-500/80 shadow-[0_0_10px_rgba(99,102,241,0.8)] animate-[scan_2s_ease-in-out_infinite]"></div>
                    </div>
                    <div class="w-full h-8 border-b-4 border-white/30 rounded-b-3xl mx-auto"></div>
                </div>
            </div>
            
            <!-- Footer Instructions -->
            <div class="bg-gray-50 px-6 py-4 text-center border-t border-gray-100 shrink-0">
                <p class="text-slate-500 text-xs font-medium">
                    Arahkan barcode ke dalam kotak. Sistem akan mendeteksi secara otomatis.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Keyframes Animation untuk Scanner -->
<style>
    @keyframes scan {
        0%, 100% { top: 0%; opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        50% { top: 100%; }
    }
</style>

<!-- SCRIPTS -->
<script>
    // 1. Logic Filter Table (Client Side)
    function filterTable(status, btn) {
        // Update UI Buttons
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.classList.remove('bg-indigo-600', 'text-white', 'shadow-md');
            b.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
            if(b.classList.contains('text-red-600')) {
                b.classList.add('text-red-600', 'border-red-200');
            }
        });
        
        // Set Active Button Style
        btn.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200', 'text-red-600', 'border-red-200');
        btn.classList.add('bg-indigo-600', 'text-white', 'shadow-md');

        // Filter Rows
        const rows = document.querySelectorAll('#loanTableBody tr[data-status]');
        rows.forEach(row => {
            if (status === 'all' || row.getAttribute('data-status') === status) {
                row.style.display = '';
                // Add fade in animation
                row.classList.add('animate-fade-in');
                setTimeout(() => row.classList.remove('animate-fade-in'), 300);
            } else {
                row.style.display = 'none';
            }
        });
    }

    // 2. Logic Scanner
    let html5QrCode;
    let currentTargetInputId;

    function startScanner(inputId) {
        currentTargetInputId = inputId;
        const modal = document.getElementById('scannerModal');
        const loading = document.getElementById('camera-loading');
        
        modal.classList.remove('hidden');
        loading.style.display = 'flex';
        
        // Clear input sebelum scan
        document.getElementById(inputId).value = ''; 

        if (typeof Html5Qrcode !== 'undefined') {
            if (html5QrCode) {
                try { html5QrCode.stop(); } catch(e) {}
                html5QrCode.clear();
            }
            
            html5QrCode = new Html5Qrcode("reader");
            const config = { fps: 10, qrbox: { width: 250, height: 250 }, aspectRatio: 1.0 };
            
            html5QrCode.start(
                { facingMode: "environment" }, 
                config,
                (decodedText) => {
                    loading.style.display = 'none';
                    const inputTarget = document.getElementById(currentTargetInputId);
                    inputTarget.value = decodedText;
                    
                    // Efek Visual Berhasil
                    inputTarget.parentElement.classList.add('ring-2', 'ring-green-500', 'ring-offset-2');
                    setTimeout(() => {
                        inputTarget.parentElement.classList.remove('ring-2', 'ring-green-500', 'ring-offset-2');
                    }, 1000);

                    html5QrCode.stop();
                    setTimeout(() => modal.classList.add('hidden'), 500);
                },
                () => {} 
            ).catch(err => {
                console.error(err);
                alert("Gagal akses kamera.");
                stopScanner();
            });
        } else {
            alert("Library belum termuat.");
        }
    }

    function stopScanner() {
        if (html5QrCode) {
            try { html5QrCode.stop(); html5QrCode.clear(); } catch(e) {}
        }
        document.getElementById('scannerModal').classList.add('hidden');
    }
</script>

<?= $this->endSection() ?>