<?= $this->extend('layout/app') ?>

<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto w-full">
    
    <!-- Header Form -->
    <div class="mb-8">
        <a href="/dashboard" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-2 transition-colors">
            <i class="ph ph-arrow-left mr-1"></i> Kembali ke Dashboard
        </a>
        <h1 class="text-2xl font-bold text-slate-900">Tambah Barang Baru</h1>
        <p class="text-slate-500 text-sm mt-1">Lengkapi data inventaris di bawah ini untuk menambahkan ke stok sekolah.</p>
    </div>

    <!-- Alert Error -->
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="ph-fill ph-warning-circle text-red-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Terjadi Kesalahan Validasi</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Container Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="/item/store" method="post" enctype="multipart/form-data" class="p-6 md:p-8 space-y-8">
            <?= csrf_field() ?>

            <!-- 1. Informasi Dasar -->
            <div class="space-y-6">
                <div>
                    <label for="nama_barang" class="block text-sm font-semibold text-slate-700 mb-2">Nama Barang <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_barang" id="nama_barang" value="<?= old('nama_barang') ?>" required
                           class="w-full px-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm"
                           placeholder="Contoh: Proyektor Epson X41">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kategori -->
                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select name="category_id" id="category_id" required onchange="generatePreview()"
                                    class="w-full px-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-900 appearance-none focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm cursor-pointer">
                                <option value="" disabled selected>Pilih Kategori</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" data-prefix="<?= esc($cat['prefix'] ?? '') ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>>
                                        <?= esc($cat['nama_kategori']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <!-- Custom Arrow Icon -->
                            <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none">
                                <i class="ph ph-caret-down text-slate-400"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label for="stok" class="block text-sm font-semibold text-slate-700 mb-2">Jumlah Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="stok" id="stok" value="<?= old('stok', 1) ?>" required min="1"
                               class="w-full px-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm">
                    </div>
                </div>
            </div>

            <hr class="border-slate-100">

            <!-- 2. Status Peminjaman (Modern Radio Cards) -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-3">Status Awal Barang</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    
                    <!-- Opsi: Tersedia -->
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="status" value="Tersedia" checked class="peer sr-only">
                        <div class="p-4 rounded-xl border-2 border-slate-200 bg-white hover:border-indigo-300 hover:bg-indigo-50 transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:shadow-md">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                                    <i class="ph ph-check-circle text-lg"></i>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-800 text-sm">Tersedia</span>
                                    <span class="block text-xs text-slate-500">Bisa dipinjam</span>
                                </div>
                            </div>
                        </div>
                    </label>

                    <!-- Opsi: Dipinjam -->
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="status" value="Dipinjam" class="peer sr-only">
                        <div class="p-4 rounded-xl border-2 border-slate-200 bg-white hover:border-indigo-300 hover:bg-indigo-50 transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:shadow-md">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                    <i class="ph ph-hand-palm text-lg"></i>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-800 text-sm">Dipinjam</span>
                                    <span class="block text-xs text-slate-500">Sedang digunakan</span>
                                </div>
                            </div>
                        </div>
                    </label>

                    <!-- Opsi: Rusak -->
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="status" value="Rusak" class="peer sr-only">
                        <div class="p-4 rounded-xl border-2 border-slate-200 bg-white hover:border-indigo-300 hover:bg-indigo-50 transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:shadow-md">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                                    <i class="ph ph-prohibit text-lg"></i>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-800 text-sm">Rusak</span>
                                    <span class="block text-xs text-slate-500">Perlu perbaikan</span>
                                </div>
                            </div>
                        </div>
                    </label>

                </div>
            </div>

            <hr class="border-slate-100">

            <!-- 3. Foto Barang (Upload Zone) -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Foto Barang</label>
                <div class="relative group">
                    <input type="file" name="foto" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="border-2 border-dashed border-slate-300 rounded-xl p-8 text-center group-hover:border-indigo-500 group-hover:bg-indigo-50/30 transition-all duration-200">
                        <div class="flex flex-col items-center justify-center">
                            <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                <i class="ph ph-upload-simple text-2xl text-indigo-600"></i>
                            </div>
                            <p class="text-sm font-semibold text-slate-700">Klik untuk upload foto</p>
                            <p class="text-xs text-slate-500 mt-1">PNG, JPG hingga 2MB</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Barcode Generator -->
            <div class="bg-slate-50 rounded-xl border border-slate-200 p-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                    <div>
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="ph ph-barcode text-xl text-indigo-600"></i> Kode Barcode
                        </h3>
                        <p class="text-xs text-slate-500 mt-1">Kode unik ini akan digunakan untuk scan.</p>
                    </div>
                    <button type="button" onclick="generateRandomBarcode()" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 bg-white border border-indigo-200 hover:bg-indigo-50 px-4 py-2 rounded-lg transition flex items-center gap-2 shadow-sm">
                        <i class="ph ph-arrows-clockwise"></i> Generate Ulang
                    </button>
                </div>
                
                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm flex flex-col items-center justify-center">
                    <!-- Container Barcode -->
                    <div class="w-full max-w-xs overflow-hidden">
                        <svg id="barcode-preview" class="w-full h-16"></svg>
                    </div>
                    <div id="barcode-text-display" class="font-mono font-bold text-indigo-700 text-xl mt-4 tracking-widest select-all"></div>
                </div>
                <input type="hidden" name="kode_barang" id="kode_barang_hidden" value="<?= old('kode_barang') ?>">
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-4 border-t border-slate-100 mt-6">
                <a href="/dashboard" class="w-full sm:w-auto px-6 py-3 rounded-xl text-slate-600 font-semibold hover:bg-slate-100 transition text-center">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold shadow-lg shadow-indigo-200 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                    <i class="ph ph-floppy-disk text-lg"></i> Simpan Barang
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Library JsBarcode -->
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

<script>
    function generateRandomBarcode() {
        // Generate angka random 12 digit
        const randomNum = Math.floor(100000000000 + Math.random() * 900000000000).toString();
        
        const kodeInputHidden = document.getElementById('kode_barang_hidden');
        const barcodeSvg = document.getElementById('barcode-preview');
        const barcodeText = document.getElementById('barcode-text-display');

        kodeInputHidden.value = randomNum;
        
        try {
            JsBarcode("#barcode-preview", randomNum, {
                format: "CODE128", 
                lineColor: "#000", 
                width: 2, 
                height: 60, 
                displayValue: false, 
                margin: 10,
                fontOptions: "bold"
            });
            barcodeText.innerText = randomNum;
            
            // Efek visual flash saat generate
            barcodeSvg.parentElement.classList.add('animate-pulse');
            setTimeout(() => barcodeSvg.parentElement.classList.remove('animate-pulse'), 500);
            
        } catch (e) { 
            console.error("Gagal generate barcode", e); 
        }
    }

    // Initialize saat halaman dimuat
    window.addEventListener('DOMContentLoaded', (event) => {
        const existingVal = document.getElementById('kode_barang_hidden').value;
        if (existingVal) {
            document.getElementById('barcode-text-display').innerText = existingVal;
            JsBarcode("#barcode-preview", existingVal, {
                format: "CODE128", lineColor: "#000", width: 2, height: 60, displayValue: false, margin: 10
            });
        } else {
            generateRandomBarcode();
        }
    });
</script>

<?= $this->endSection() ?>