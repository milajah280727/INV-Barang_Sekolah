<?= $this->extend('layout/app') ?>

<?= $this->section('content') ?>

<!-- Header dengan Search Bar (Fungsional) -->
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Cari Barang</h1>
        <p class="text-slate-500 text-sm mt-1">Temukan dan ajukan peminjaman alat sekolah.</p>
    </div>

    <!-- Input Pencarian -->
    <div class="relative w-full md:w-80 group">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <i class="ph ph-magnifying-glass text-slate-400 text-lg group-focus-within:text-indigo-500 transition-colors"></i>
        </div>
        <input type="text" id="searchInput" onkeyup="filterItems()" 
               class="block w-full pl-10 pr-3 py-2.5 border border-slate-200 rounded-xl text-sm leading-5 bg-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm" 
               placeholder="Cari nama barang atau kode...">
    </div>
</div>

<!-- Flash Message -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg flex items-start shadow-sm">
        <i class="ph-fill ph-check-circle text-green-500 text-xl mr-3 mt-0.5"></i>
        <div>
            <h4 class="font-bold text-green-800 text-sm">Berhasil</h4>
            <p class="text-green-700 text-sm"><?= session()->getFlashdata('success') ?></p>
        </div>
    </div>
<?php endif; ?>

<!-- Grid Barang (Searchable Items) -->
<div id="itemsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    <?php if (!empty($items)): ?>
        <?php foreach ($items as $item): ?>
            
            <!-- Kartu Barang -->
            <div class="item-card bg-white rounded-2xl shadow-sm hover:shadow-xl border border-slate-100 overflow-hidden flex flex-col group transition-all duration-300" data-name="<?= strtolower(esc((string)$item['nama_barang'])) ?>" data-code="<?= strtolower(esc((string)$item['kode_barang'])) ?>">
                
                <!-- Gambar (Aspect Ratio Tetap) -->
                <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
                    <?php 
                        $filename = basename($item['foto']);
                        if ($filename && $filename != 'default.jpg') {
                            $foto = base_url('public/uploads/' . $filename);
                        } else {
                            $foto = 'https://placehold.co/600x400/e2e8f0/64748b?text=No+Image';
                        }
                    ?>
                    <img src="<?= $foto ?>" alt="<?= esc($item['nama_barang']) ?>" 
                         class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500" 
                         onerror="this.src='https://placehold.co/600x400/e2e8f0/64748b?text=Error'">
                    
                    <!-- Status Badge (Pojok Kanan Atas) -->
                    <?php if (isset($loanMap[$item['id']])): ?>
                        <div class="absolute top-3 right-3">
                            <span class="bg-rose-500/90 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-md border border-white/20 flex items-center gap-1">
                                <i class="ph-fill ph-lock-key"></i> Dipinjam
                            </span>
                        </div>
                        <!-- Overlay Gelap Transparan -->
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors"></div>
                    <?php else: ?>
                        <div class="absolute top-3 right-3">
                            <span class="bg-emerald-500/90 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-md border border-white/20 flex items-center gap-1">
                                <i class="ph-fill ph-check-circle"></i> Tersedia
                            </span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Isi Kartu -->
                <div class="p-5 flex flex-col flex-1">
                    <!-- Label Kategori -->
                    <div class="mb-2">
                        <span class="inline-block px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-[10px] font-bold uppercase tracking-wide border border-indigo-100">
                            <?= esc($item['nama_kategori']) ?>
                        </span>
                    </div>
                    
                    <!-- Nama Barang -->
                    <h3 class="font-bold text-slate-800 text-lg mb-1 line-clamp-1 leading-tight" title="<?= esc($item['nama_barang']) ?>">
                        <?= esc($item['nama_barang']) ?>
                    </h3>
                    
                    <!-- Kode Barang -->
                    <p class="text-xs text-slate-500 font-mono bg-slate-50 px-2 py-1 rounded border border-slate-100 inline-block mb-4 select-all">
                        <?= esc($item['kode_barang']) ?>
                    </p>

                    <!-- Area Tombol (Sticky Bottom) -->
                    <div class="mt-auto space-y-2">
                        <?php if (isset($loanMap[$item['id']])): ?>
                            <?php $loan = $loanMap[$item['id']]; ?>
                            
                            <?php if ($loan['user_id'] == $currentUserId): ?>
                                <!-- KASUS 1: Dipinjam SENDIRI -->
                                <a href="/user/loans/return/<?= $loan['id'] ?>" 
                                   onclick="return confirm('Apakah Anda yakin ingin mengembalikan barang ini sekarang?')"
                                   class="flex items-center justify-center gap-2 w-full bg-amber-500 hover:bg-amber-600 text-white py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-amber-200 transition transform active:scale-95">
                                    <i class="ph ph-arrow-u-up-left text-lg"></i> Kembalikan
                                </a>
                            <?php else: ?>
                                <!-- KASUS 2: Dipinjam ORANG LAIN -->
                                <button onclick="openInfoModal('<?= esc($item['nama_barang']) ?>', '<?= esc($loan['peminjam_name']) ?>', '<?= esc($loan['peminjam_kelas']) ?>', '<?= esc($loan['keperluan']) ?>', '<?= date('d M Y, H:i', strtotime($loan['jam_mulai'])) ?>', '<?= date('d M Y, H:i', strtotime($loan['jam_selesai'])) ?>')"
                                        class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 py-2.5 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2 border border-slate-200">
                                    <i class="ph ph-info text-lg"></i> Info Peminjam
                                </button>
                            <?php endif; ?>

                        <?php else: ?>
                            <!-- KASUS 3: Tersedia -->
                            <button onclick="openBorrowModal(<?= $item['id'] ?>, '<?= esc($item['nama_barang']) ?>', '<?= esc($item['kode_barang']) ?>')" 
                                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-indigo-200 transition transform active:scale-95 flex items-center justify-center gap-2">
                                <i class="ph ph-hand-bag text-lg"></i> Pinjam Barang
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-span-full py-16 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-slate-100 mb-4">
                <i class="ph ph-package text-3xl text-slate-400"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Barang tidak ditemukan</h3>
            <p class="text-slate-500 text-sm mt-1">Coba kata kunci pencarian lain.</p>
        </div>
    <?php endif; ?>
</div>

<!-- MODAL 1: FORM PEMINJAMAN (MODERN) -->
<div id="borrowModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4 transition-opacity opacity-0">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all scale-95" id="borrowModalContent">
        <!-- Header -->
        <div class="bg-indigo-600 px-6 py-5 flex justify-between items-center shrink-0">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-white/20 rounded-lg">
                    <i class="ph ph-hand-bag text-2xl text-white"></i>
                </div>
                <div>
                    <h3 class="text-white font-bold text-lg leading-tight">Form Peminjaman</h3>
                    <p class="text-indigo-200 text-xs">Ajukan peminjaman barang</p>
                </div>
            </div>
            <button onclick="closeBorrowModal()" class="text-white/80 hover:text-white transition">
                <i class="ph ph-x text-2xl"></i>
            </button>
        </div>

        <form action="/user/request" method="post" class="p-6 space-y-5 overflow-y-auto max-h-[80vh]">
            <input type="hidden" name="item_id" id="modal_item_id">
            
            <!-- Preview Item -->
            <div class="bg-indigo-50 p-4 rounded-xl border border-indigo-100 flex gap-3 items-center">
                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-indigo-600 font-bold shadow-sm">
                    <i class="ph ph-cube text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-wider">Barang</p>
                    <p class="font-bold text-slate-800 text-sm truncate" id="modal_item_name">Nama Barang</p>
                    <p class="text-xs text-indigo-600 font-mono" id="modal_item_code">KODE</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Nama -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Peminjam <span class="text-red-500">*</span></label>
                    <input type="text" name="peminjam_name" required 
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition" 
                           placeholder="Nama lengkap Anda">
                </div> 
                
                <!-- Kelas -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kelas <span class="text-red-500">*</span></label>
                    <input type="text" name="peminjam_kelas" required placeholder="XII RPL 1" 
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>
                
                <!-- Keperluan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Keperluan</label>
                    <textarea name="keperluan" rows="1" placeholder="Contoh: Presentasi" 
                              class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition resize-none"></textarea>
                </div>
            </div>

            <!-- Waktu -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Mulai</label>
                    <input type="datetime-local" name="jam_mulai" required 
                           class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Selesai</label>
                    <input type="datetime-local" name="jam_selesai" required 
                           class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-bold shadow-lg shadow-indigo-200 transition transform active:scale-95 flex items-center justify-center gap-2 mt-2">
                <i class="ph ph-paper-plane-right text-lg"></i> Kirim Permintaan
            </button>
        </form>
    </div>
</div>

<!-- MODAL 2: INFO PEMINJAM (PENGGANTI ALERT) -->
<div id="infoModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4 transition-opacity opacity-0">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden transform transition-all scale-95" id="infoModalContent">
        <div class="p-6">
            <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="ph ph-user text-3xl text-rose-600"></i>
            </div>
            <h3 class="text-xl font-bold text-center text-slate-900 mb-1">Barang Sedang Dipinjam</h3>
            <p class="text-center text-slate-500 text-sm mb-6" id="infoModalItemName">Nama Barang</p>
            
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-500">Peminjam:</span>
                    <span class="font-bold text-slate-800 text-right" id="infoPeminjamName">-</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Kelas:</span>
                    <span class="font-medium text-slate-700 text-right" id="infoPeminjamKelas">-</span>
                </div>
                <div class="border-t border-slate-200 my-2"></div>
                <div>
                    <span class="text-slate-500 block text-xs mb-1">Keperluan:</span>
                    <p class="text-slate-800 italic" id="infoKeperluan">-</p>
                </div>
                <div class="border-t border-slate-200 my-2"></div>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <span class="text-slate-500 block">Mulai:</span>
                        <span class="font-medium text-slate-700" id="infoMulai">-</span>
                    </div>
                    <div class="text-right">
                        <span class="text-slate-500 block">Selesai:</span>
                        <span class="font-medium text-slate-700" id="infoSelesai">-</span>
                    </div>
                </div>
            </div>

            <button onclick="closeInfoModal()" class="w-full mt-6 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-2.5 rounded-xl transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- JAVASCRIPT LOGIC -->
<script>
    // 1. Live Search (Filter Kartu)
    function filterItems() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const grid = document.getElementById('itemsGrid');
        const cards = grid.getElementsByClassName('item-card');

        for (let i = 0; i < cards.length; i++) {
            const name = cards[i].getAttribute('data-name');
            const code = cards[i].getAttribute('data-code');
            
            if (name.includes(filter) || code.includes(filter)) {
                cards[i].style.display = "";
            } else {
                cards[i].style.display = "none";
            }
        }
    }

    // 2. Logic Modal Pinjam
    function openBorrowModal(id, name, code) {
        document.getElementById('modal_item_id').value = id;
        document.getElementById('modal_item_name').innerText = name;
        document.getElementById('modal_item_code').innerText = code;
        
        const modal = document.getElementById('borrowModal');
        const content = document.getElementById('borrowModalContent');
        
        modal.classList.remove('hidden');
        // Timeout agar animasi opacity jalan
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        }, 10);
    }

    function closeBorrowModal() {
        const modal = document.getElementById('borrowModal');
        const content = document.getElementById('borrowModalContent');
        
        modal.classList.add('opacity-0');
        content.classList.remove('scale-100');
        content.classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300); // Tunggu transisi selesai
    }

    // 3. Logic Modal Info
    function openInfoModal(itemName, name, kelas, keperluan, mulai, selesai) {
        document.getElementById('infoModalItemName').innerText = itemName;
        document.getElementById('infoPeminjamName').innerText = name;
        document.getElementById('infoPeminjamKelas').innerText = kelas;
        document.getElementById('infoKeperluan').innerText = keperluan;
        document.getElementById('infoMulai').innerText = mulai;
        document.getElementById('infoSelesai').innerText = selesai;

        const modal = document.getElementById('infoModal');
        const content = document.getElementById('infoModalContent');
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        }, 10);
    }

    function closeInfoModal() {
        const modal = document.getElementById('infoModal');
        const content = document.getElementById('infoModalContent');
        
        modal.classList.add('opacity-0');
        content.classList.remove('scale-100');
        content.classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    // Close modal on click outside
    window.onclick = function(event) {
        const borrowModal = document.getElementById('borrowModal');
        const infoModal = document.getElementById('infoModal');
        if (event.target == borrowModal) closeBorrowModal();
        if (event.target == infoModal) closeInfoModal();
    }
</script>

<?= $this->endSection() ?>