<?= $this->extend('layout/app') ?>

<?= $this->section('content') ?>

<!-- Library Barcode -->
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

<!-- Header Halaman -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Riwayat Peminjaman</h1>
    <p class="text-slate-500 text-sm mt-1">Lihat status peminjaman aktif dan riwayat pengembalian barang.</p>
</div>

<!-- Flash Message -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg flex items-start shadow-sm animate-pulse">
        <i class="ph-fill ph-check-circle text-green-500 text-xl mr-3 mt-0.5"></i>
        <div>
            <h4 class="font-bold text-green-800 text-sm">Berhasil</h4>
            <p class="text-green-700 text-sm"><?= session()->getFlashdata('success') ?></p>
        </div>
    </div>
<?php endif; ?>

<!-- Container Tabel -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    
    <!-- Area Scroll Horizontal (Wajib agar tabel rapi di HP) -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-slate-200">
                    <th class="p-5">Barang & Kode</th>
                    <th class="p-5">Waktu Peminjaman</th>
                    <th class="p-5">Status</th>
                    <th class="p-5 text-center">Bukti Pengembalian</th>
                    <th class="p-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if (!empty($loans)): ?>
                    <?php foreach ($loans as $loan): ?>
                        <?php 
                            $status = $loan['status_peminjaman'];
                            
                            // Style Logic
                            if ($status == 'Pending') {
                                $badgeClass = 'bg-yellow-100 text-yellow-800 border border-yellow-200';
                                $badgeIcon = 'ph-hourglass-low';
                                $badgeText = 'Menunggu Persetujuan';
                            } elseif ($status == 'Dipinjam') {
                                $badgeClass = 'bg-blue-100 text-blue-800 border border-blue-200';
                                $badgeIcon = 'ph-bag';
                                $badgeText = 'Sedang Dipinjam';
                            } elseif ($status == 'Menunggu Pengembalian') {
                                $badgeClass = 'bg-orange-100 text-orange-800 border border-orange-300 animate-pulse shadow-sm';
                                $badgeIcon = 'ph-qr-code';
                                $badgeText = 'Siap Dikembalikan';
                            } elseif ($status == 'Selesai') {
                                $badgeClass = 'bg-green-100 text-green-800 border border-green-200';
                                $badgeIcon = 'ph-check-circle';
                                $badgeText = 'Selesai';
                            } else { // Ditolak
                                $badgeClass = 'bg-slate-100 text-slate-600 border border-slate-200';
                                $badgeIcon = 'ph-x-circle';
                                $badgeText = 'Ditolak';
                            }
                            
                            $returnCode = "RN-" . str_pad($loan['id'], 5, '0', STR_PAD_LEFT);
                        ?>
                        
                        <tr class="hover:bg-slate-50 transition duration-150">
                            <!-- Kolom Barang -->
                            <td class="p-5 align-top">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-indigo-50 flex items-center justify-center shrink-0 text-indigo-600 border border-indigo-100">
                                        <i class="ph ph-cube text-xl"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 text-base"><?= esc($loan['item_name']) ?></div>
                                        <div class="text-xs text-slate-500 font-mono mt-0.5"><?= esc($loan['kode_barang']) ?></div>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Kolom Waktu -->
                            <td class="p-5 align-top text-slate-600">
                                <div class="flex flex-col gap-1 bg-slate-50 p-2 rounded-lg border border-slate-100 inline-block">
                                    <div class="flex items-center gap-2 text-xs">
                                        <i class="ph ph-calendar-blank text-slate-400"></i>
                                        <span><?= date('d M Y', strtotime($loan['jam_mulai'])) ?></span>
                                    </div>
                                    <div class="flex items-center gap-2 text-xs font-medium">
                                        <i class="ph ph-clock text-slate-400"></i>
                                        <span><?= date('H:i', strtotime($loan['jam_mulai'])) ?> - <?= date('H:i', strtotime($loan['jam_selesai'])) ?></span>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Kolom Status -->
                            <td class="p-5 align-top">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold uppercase shadow-sm <?= $badgeClass ?>">
                                    <i class="ph-fill <?= $badgeIcon ?>"></i> <?= $badgeText ?>
                                </span>
                            </td>
                            
                            <!-- Kolom Barcode/QR -->
                            <td class="p-5 align-top text-center">
                                <?php if ($status == 'Menunggu Pengembalian'): ?>
                                    <button onclick="openReturnModal('<?= $returnCode ?>', '<?= esc($loan['item_name']) ?>')" 
                                            class="inline-flex items-center justify-center gap-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 py-2.5 px-4 rounded-xl text-xs font-bold transition duration-200 shadow-sm hover:shadow-md w-full mx-auto max-w-[160px]">
                                        <i class="ph ph-qr-code text-lg"></i>
                                        <span>Tunjukkan QR</span>
                                    </button>
                                <?php elseif ($status == 'Selesai'): ?>
                                    <span class="inline-flex items-center gap-1 text-slate-400 text-xs">
                                        <i class="ph ph-check"></i> Sudah Dikembalikan
                                    </span>
                                <?php else: ?>
                                    <span class="text-slate-300 text-xs">-</span>
                                <?php endif; ?>
                            </td>

                            <!-- Kolom Aksi -->
                            <td class="p-5 align-top text-right">
                                <?php if ($status == 'Dipinjam'): ?>
                                    <a href="/user/loans/return/<?= $loan['id'] ?>" 
                                       onclick="return confirm('Apakah Anda sudah berada di lokasi pengembalian?')" 
                                       class="inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-600 text-white py-2.5 px-4 rounded-xl text-xs font-bold shadow-lg shadow-amber-200 transition transform active:scale-95 w-full sm:w-auto">
                                        <i class="ph ph-hand-return text-lg"></i> Ajukan Kembali
                                    </a>
                                <?php elseif ($status == 'Pending'): ?>
                                    <button disabled class="inline-flex items-center justify-center gap-2 bg-slate-100 text-slate-400 py-2 px-3 rounded-lg text-xs font-semibold cursor-not-allowed w-full sm:w-auto">
                                        Menunggu...
                                    </button>
                                <?php else: ?>
                                    <span class="text-slate-300 text-xs italic">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="p-16 text-center">
                            <div class="flex flex-col items-center justify-center opacity-60">
                                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mb-4">
                                    <i class="ph ph-clipboard-text text-3xl text-slate-400"></i>
                                </div>
                                <h3 class="text-slate-900 font-bold text-sm">Belum Ada Riwayat</h3>
                                <p class="text-slate-500 text-xs mt-1">Anda belum pernah meminjam barang.</p>
                                <a href="/user/home" class="mt-4 text-indigo-600 text-xs font-bold hover:underline">Cari Barang Sekarang</a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL: TIKET PENGEMBALIAN (DESAIN RECEIPT/TIKET) -->
<div id="returnModal" class="fixed inset-0 z-[60] hidden">
    <!-- Backdrop Blur -->
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeReturnModal()"></div>
    
    <!-- Modal Content -->
    <div class="absolute inset-0 flex items-center justify-center p-4 pointer-events-none">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden transform transition-all scale-95 pointer-events-auto flex flex-col">
            
            <!-- Header Tiket (Dengan Gelasur Pemotong Siku) -->
            <div class="bg-indigo-600 px-6 pt-8 pb-10 text-center rounded-t-3xl relative overflow-hidden">
                <!-- Pola Background -->
                <div class="absolute top-0 left-0 w-full h-full opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
                
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mx-auto mb-4 border border-white/30">
                        <i class="ph-fill ph-qr-code text-3xl text-white"></i>
                    </div>
                    <h3 class="text-white font-bold text-lg">Bukti Serah Terima</h3>
                    <p class="text-indigo-200 text-xs mt-1" id="modalItemName">Nama Barang</p>
                </div>
            </div>

            <!-- Body Tiket (Garis Putus-putus) -->
            <div class="relative">
                <!-- Gelasur Pemotong -->
                <div class="absolute top-0 left-0 w-full h-6 bg-white -mt-3 rounded-b-3xl"></div>
                <div class="absolute -top-3 left-0 w-full h-6 overflow-hidden">
                    <div class="w-full h-12 bg-slate-50 rounded-full border-y-2 border-dashed border-slate-200 -mt-4"></div>
                </div>

                <div class="px-6 py-6 bg-slate-50 flex flex-col items-center">
                    <!-- Barcode Area -->
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100 w-full flex flex-col items-center justify-center mb-4">
                        <svg id="modal-barcode-preview" class="w-full h-16"></svg>
                        <div id="modal-barcode-text" class="font-mono font-bold text-slate-800 text-lg mt-2 tracking-widest select-all"></div>
                    </div>

                    <p class="text-slate-500 text-xs text-center leading-relaxed mb-6 px-2">
                        Tunjukkan kode QR ini kepada Admin atau petugas untuk validasi bahwa Anda telah menyelesaikan peminjaman.
                    </p>

                    <button onclick="closeReturnModal()" class="w-full py-3 bg-white border border-slate-300 text-slate-700 font-bold rounded-xl hover:bg-slate-50 transition shadow-sm">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script Logic -->
<script>
    function openReturnModal(code, itemName) {
        // Set Data
        const barcodeText = document.getElementById('modal-barcode-text');
        const modalItemName = document.getElementById('modalItemName');
        
        barcodeText.innerText = code;
        modalItemName.innerText = itemName;
        
        // Render Barcode
        try {
            if (typeof JsBarcode === 'undefined') {
                alert("Library Barcode gagal dimuat. Refresh halaman.");
                return;
            }

            JsBarcode("#modal-barcode-preview", code, {
                format: "CODE128", 
                lineColor: "#000", 
                width: 2, 
                height: 70, 
                displayValue: false, 
                margin: 0
            });
        } catch (e) {
            console.error("Barcode Error:", e);
        }

        // Show Modal with Animation
        const modal = document.getElementById('returnModal');
        const content = modal.querySelector('div.pointer-events-auto');
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        }, 10);
    }

    function closeReturnModal() {
        const modal = document.getElementById('returnModal');
        const content = modal.querySelector('div.pointer-events-auto');
        
        content.classList.remove('scale-100');
        content.classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }

    // Close on outside click
    document.getElementById('returnModal').addEventListener('click', function(e) {
        if (e.target === this || e.target.classList.contains('backdrop-blur-sm')) {
            closeReturnModal();
        }
    });
</script>

<?= $this->endSection() ?>