<?= $this->extend('layout/app') ?>

<?= $this->section('content') ?>

<!-- Header Modern dengan Pencarian Fungsional -->
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Inventaris Barang</h1>
        <p class="text-slate-500 text-sm mt-1">Kelola aset sekolah, stok, dan status ketersediaan.</p>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
        <!-- Input Pencarian (Fungsional) -->
        <div class="relative group w-full sm:w-64">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="ph ph-magnifying-glass text-slate-400 text-lg group-focus-within:text-indigo-500 transition-colors"></i>
            </div>
            <input type="text" id="searchInput" onkeyup="filterItems()" placeholder="Cari nama atau kode..." 
                   class="block w-full pl-10 pr-3 py-2.5 border border-slate-200 rounded-xl text-sm leading-5 bg-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm">
        </div>
        
        <!-- Tombol Tambah -->
        <a href="/item/create" class="flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5 active:translate-y-0 w-full sm:w-auto">
            <i class="ph ph-plus-circle text-lg"></i> Tambah Barang
        </a>
    </div>
</div>

<!-- Grid Barang (Searchable Items) -->
<div id="itemsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    <?php if (!empty($items)): ?>
        <?php foreach ($items as $item): ?>
            
            <!-- Kartu Barang -->
            <div class="item-card bg-white rounded-2xl shadow-sm hover:shadow-xl border border-slate-100 overflow-hidden flex flex-col group transition-all duration-300" 
                 data-name="<?= strtolower(esc((string)$item['nama_barang'])) ?>" data-code="<?= strtolower(esc((string)$item['kode_barang'])) ?>">
                
                <!-- Container Gambar (Aspect Ratio 4:3) -->
                <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
                    <?php 
                        $filename = basename($item['foto']);
                        if ($filename && $filename != 'default.jpg') {
                            $foto = base_url('public/uploads/' . $filename);
                        } else {
                            // Placeholder Estetik
                            $foto = 'https://placehold.co/600x400/e2e8f0/64748b?text=No+Image';
                        }
                    ?>
                    <img src="<?= $foto ?>" alt="<?= esc($item['nama_barang']) ?>" 
                         class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500" 
                         onerror="this.src='https://placehold.co/600x400/e2e8f0/64748b?text=Error'">
                    
                    <!-- Badge Status (Floating) -->
                    <div class="absolute top-3 right-3">
                        <?php 
                            $statusBg = ($item['status'] == 'Tersedia') ? 'bg-emerald-500/90 text-white' : 'bg-rose-500/90 text-white';
                            $statusIcon = ($item['status'] == 'Tersedia') ? 'ph-check-circle' : 'ph-prohibit';
                        ?>
                        <span class="<?= $statusBg ?> backdrop-blur-sm text-[10px] font-bold px-2.5 py-1 rounded-full shadow-md border border-white/20 flex items-center gap-1">
                            <i class="ph-fill <?= $statusIcon ?>"></i> <?= $item['status'] ?>
                        </span>
                    </div>
                    
                    <!-- Overlay Hover (Efek visual) -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
                </div>

                <!-- Isi Kartu -->
                <div class="p-4 flex flex-col flex-1">
                    <!-- Label Kategori -->
                    <div class="mb-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                            <?= esc($item['nama_kategori']) ?>
                        </span>
                    </div>
                    
                    <!-- Judul Barang -->
                    <h3 class="font-bold text-slate-800 text-base mb-1 line-clamp-2 leading-tight" title="<?= esc($item['nama_barang']) ?>">
                        <?= esc($item['nama_barang']) ?>
                    </h3>
                    
                    <!-- Kode Barang -->
                    <p class="text-xs text-slate-500 font-mono bg-slate-50 px-2 py-1 rounded border border-slate-100 mb-4 inline-block select-all">
                        <?= esc($item['kode_barang']) ?>
                    </p>

                    <!-- Bagian Aksi (Sticky Bottom) -->
                    <div class="mt-auto space-y-2">
                        <!-- Tombol Edit (Full Width di Mobile untuk kenyamanan) -->
                        <a href="/item/edit/<?= $item['id'] ?>" class="flex items-center justify-center gap-2 w-full bg-white border border-slate-200 text-slate-700 hover:border-indigo-500 hover:text-indigo-600 hover:bg-indigo-50 py-2.5 rounded-lg text-sm font-bold transition-all shadow-sm">
                            <i class="ph ph-pencil-simple text-lg"></i> Edit Data
                        </a>

                        <!-- Tombol Sekunder (Hapus & Print) -->
                        <div class="grid grid-cols-2 gap-2">
                            <a href="/item/printBarcode/<?= $item['id'] ?>" target="_blank" class="flex items-center justify-center gap-1.5 w-full bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 py-2 rounded-lg text-xs font-medium transition-colors">
                                <i class="ph ph-printer text-base"></i> Cetak
                            </a>
                            <a href="/item/delete/<?= $item['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini secara permanen?')" class="flex items-center justify-center gap-1.5 w-full bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 py-2 rounded-lg text-xs font-medium transition-colors">
                                <i class="ph ph-trash text-base"></i> Hapus
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        <?php endforeach; ?>
    <?php else: ?>
        <!-- Empty State Modern -->
        <div class="col-span-full py-20 px-4 text-center">
            <div class="relative mb-6 inline-flex">
                <div class="absolute inset-0 bg-indigo-100 rounded-full blur-2xl opacity-50"></div>
                <div class="relative w-24 h-24 rounded-2xl bg-gradient-to-br from-indigo-50 to-white border border-indigo-100 flex items-center justify-center shadow-sm">
                    <i class="ph ph-package text-4xl text-indigo-500"></i>
                </div>
            </div>
            
            <h3 class="text-xl font-bold text-slate-900 mb-2">Belum Ada Barang</h3>
            <p class="text-slate-500 max-w-sm mx-auto mb-8">
                Inventaris sekolah masih kosong. Mulai tambahkan data barang untuk melihatnya di sini.
            </p>
            
            <a href="/item/create" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5">
                <i class="ph ph-plus-circle text-xl"></i> Tambah Barang Pertama
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- SCRIPT PENCARIAN (Client-Side Filtering) -->
<script>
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
                // Animasi fade in kecil saat muncul (opsional)
                cards[i].classList.add('opacity-100');
            } else {
                cards[i].style.display = "none";
                cards[i].classList.remove('opacity-100');
            }
        }
    }
</script>

<?= $this->endSection() ?>