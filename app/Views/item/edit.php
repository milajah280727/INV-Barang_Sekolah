<?= $this->extend('layout/app') ?>

<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto w-full">
    
    <!-- Header Form -->
    <div class="mb-8">
        <a href="/dashboard" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-2 transition-colors">
            <i class="ph ph-arrow-left mr-1"></i> Kembali ke Dashboard
        </a>
        <h1 class="text-2xl font-bold text-slate-900">Edit Barang</h1>
        <p class="text-slate-500 text-sm mt-1">Perbarui data inventaris dan informasi barang.</p>
    </div>

    <!-- Container Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="/item/update/<?= $item['id'] ?>" method="post" enctype="multipart/form-data" class="p-6 md:p-8 space-y-8">
            <?= csrf_field() ?>

            <!-- 1. Informasi Dasar -->
            <div class="space-y-6">
                <div>
                    <label for="nama_barang" class="block text-sm font-semibold text-slate-700 mb-2">Nama Barang <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_barang" id="nama_barang" value="<?= old('nama_barang', $item['nama_barang']) ?>" required
                           class="w-full px-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kategori -->
                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select name="category_id" id="category_id" required
                                    class="w-full px-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-900 appearance-none focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm cursor-pointer">
                                <option value="" disabled>Pilih Kategori</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= old('category_id', $item['category_id']) == $cat['id'] ? 'selected' : '' ?>>
                                        <?= esc($cat['nama_kategori']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none">
                                <i class="ph ph-caret-down text-slate-400"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label for="stok" class="block text-sm font-semibold text-slate-700 mb-2">Jumlah Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="stok" id="stok" value="<?= old('stok', $item['stok']) ?>" required min="1"
                               class="w-full px-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm">
                    </div>
                </div>
            </div>

            <hr class="border-slate-100">

            <!-- 2. Status Peminjaman (Modern Radio Cards) -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-3">Status Barang</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    
                    <!-- Opsi: Tersedia -->
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="status" value="Tersedia" <?= old('status', $item['status']) == 'Tersedia' ? 'checked' : '' ?> class="peer sr-only">
                        <div class="p-4 rounded-xl border-2 border-slate-200 bg-white hover:border-indigo-300 hover:bg-indigo-50 transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:shadow-md">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                                    <i class="ph ph-check-circle text-lg"></i>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-800 text-sm">Tersedia</span>
                                    <span class="block text-xs text-slate-500">Siap dipinjam</span>
                                </div>
                            </div>
                        </div>
                    </label>

                    <!-- Opsi: Dipinjam -->
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="status" value="Dipinjam" <?= old('status', $item['status']) == 'Dipinjam' ? 'checked' : '' ?> class="peer sr-only">
                        <div class="p-4 rounded-xl border-2 border-slate-200 bg-white hover:border-indigo-300 hover:bg-indigo-50 transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:shadow-md">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                    <i class="ph ph-hand-palm text-lg"></i>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-800 text-sm">Dipinjam</span>
                                    <span class="block text-xs text-slate-500">Sedang keluar</span>
                                </div>
                            </div>
                        </div>
                    </label>

                    <!-- Opsi: Rusak -->
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="status" value="Rusak" <?= old('status', $item['status']) == 'Rusak' ? 'checked' : '' ?> class="peer sr-only">
                        <div class="p-4 rounded-xl border-2 border-slate-200 bg-white hover:border-indigo-300 hover:bg-indigo-50 transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:shadow-md">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                                    <i class="ph ph-prohibit text-lg"></i>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-800 text-sm">Rusak</span>
                                    <span class="block text-xs text-slate-500">Tidak bisa dipakai</span>
                                </div>
                            </div>
                        </div>
                    </label>

                </div>
            </div>

            <hr class="border-slate-100">

            <!-- 3. Foto Barang -->
            <div class="space-y-4">
                <label class="block text-sm font-semibold text-slate-700">Foto Barang</label>
                
                <!-- Tampilkan Foto Saat Ini -->
                <?php 
                    $currentFoto = basename($item['foto']);
                    if ($currentFoto && $currentFoto != 'default.jpg') {
                        $urlFoto = base_url('public/uploads/' . $currentFoto);
                ?>
                    <div class="flex items-start gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <img src="<?= $urlFoto ?>" alt="Foto Lama" class="w-24 h-24 object-cover rounded-lg border border-slate-300 shadow-sm bg-white">
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-slate-800">Foto Saat Ini</p>
                            <p class="text-xs text-slate-500 mt-1">Unggah foto baru di bawah untuk menggantinya.</p>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-xl border border-slate-200 border-dashed">
                        <div class="w-10 h-10 bg-slate-200 rounded-full flex items-center justify-center text-slate-400">
                            <i class="ph ph-image"></i>
                        </div>
                        <p class="text-sm text-slate-500">Belum ada foto.</p>
                    </div>
                <?php } ?>

                <!-- Upload Zone -->
                <div class="relative group">
                    <input type="file" name="foto" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center group-hover:border-indigo-500 group-hover:bg-indigo-50/30 transition-all duration-200">
                        <div class="flex flex-col items-center justify-center">
                            <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                                <i class="ph ph-upload-simple text-xl text-indigo-600"></i>
                            </div>
                            <p class="text-sm font-semibold text-slate-700">Ganti Foto (Opsional)</p>
                            <p class="text-xs text-slate-500 mt-1">Klik atau drag file baru</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Barcode (Read Only Display) -->
            <div class="bg-slate-50 rounded-xl border border-slate-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="ph ph-barcode text-xl text-indigo-600"></i> Kode Barcode
                        </h3>
                        <p class="text-xs text-slate-500 mt-1">Kode unik ini tidak dapat diubah.</p>
                    </div>
                </div>
                
                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm flex flex-col items-center justify-center">
                    <!-- Render Barcode PHP (Picqer) -->
                    <div class="w-full max-w-xs flex justify-center">
                        <?php 
                            // Pastikan library Picqer sudah terinstall/composer require picqer/php-barcode-generator
                            $generator = new \Picqer\Barcode\BarcodeGeneratorHTML();
                            echo $generator->getBarcode($item['kode_barang'], $generator::TYPE_CODE_128);
                        ?>
                    </div>
                    <div class="font-mono font-bold text-indigo-700 text-xl mt-4 tracking-widest select-all">
                        <?= esc($item['kode_barang']) ?>
                    </div>
                </div>
                <input type="hidden" name="kode_barang" value="<?= old('kode_barang', $item['kode_barang']) ?>">
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-4 border-t border-slate-100 mt-6">
                <a href="/dashboard" class="w-full sm:w-auto px-6 py-3 rounded-xl text-slate-600 font-semibold hover:bg-slate-100 transition text-center">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-bold shadow-lg shadow-indigo-200 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                    <i class="ph ph-floppy-disk text-lg"></i> Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>