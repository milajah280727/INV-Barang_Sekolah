<?= $this->extend('layout/app') ?>

<?= $this->section('content') ?>

<div class="max-w-2xl mx-auto w-full">
    
    <!-- Header Section -->
    <div class="mb-8">
        <a href="/dashboard" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-600 mb-2 transition-colors">
            <i class="ph ph-arrow-left mr-1"></i> Kembali ke Dashboard
        </a>
        <h1 class="text-2xl font-bold text-slate-900">Tambah Kategori Baru</h1>
        <p class="text-slate-500 text-sm mt-1">Buat grup baru untuk mengklasifikasikan jenis barang inventaris.</p>
    </div>

    <!-- Container Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="/category/store" method="post" class="p-6 md:p-8 space-y-6">
            <?= csrf_field() ?>

            <!-- Alert Sukses (Modern Style) -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="flex items-start p-4 rounded-lg bg-green-50 border border-green-200">
                    <div class="flex-shrink-0">
                        <i class="ph-fill ph-check-circle text-green-500 text-xl"></i>
                    </div>
                    <div class="ml-3 w-0 flex-1 pt-0.5">
                        <p class="text-sm font-medium text-green-800">Berhasil</p>
                        <p class="mt-1 text-sm text-green-700"><?= session()->getFlashdata('success') ?></p>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                        <button onclick="this.closest('.flex').remove()" class="bg-green-50 rounded-md inline-flex text-green-500 hover:text-green-700 focus:outline-none">
                            <span class="sr-only">Close</span>
                            <i class="ph ph-x text-lg"></i>
                        </button>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Alert Error (Modern Style) -->
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="flex items-start p-4 rounded-lg bg-red-50 border border-red-200">
                    <div class="flex-shrink-0">
                        <i class="ph-fill ph-warning-circle text-red-500 text-xl"></i>
                    </div>
                    <div class="ml-3 w-0 flex-1 pt-0.5">
                        <p class="text-sm font-medium text-red-800">Terjadi Kesalahan</p>
                        <p class="mt-1 text-sm text-red-700">
                            <?= session()->getFlashdata('errors')['nama_kategori'] ?? 'Silakan periksa input Anda kembali.' ?>
                        </p>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                        <button onclick="this.closest('.flex').remove()" class="bg-red-50 rounded-md inline-flex text-red-500 hover:text-red-700 focus:outline-none">
                            <span class="sr-only">Close</span>
                            <i class="ph ph-x text-lg"></i>
                        </button>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 1. Nama Kategori -->
            <div>
                <label for="nama_kategori" class="block text-sm font-semibold text-slate-700 mb-2">Nama Kategori <span class="text-red-500">*</span></label>
                <div class="relative rounded-xl shadow-sm">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <i class="ph ph-tag text-slate-400 text-lg"></i>
                    </div>
                    <input type="text" name="nama_kategori" id="nama_kategori" value="<?= old('nama_kategori') ?>" required 
                           placeholder="Contoh: Elektronik, Ruangan, Alat Tulis"
                           class="block w-full pl-10 pr-3 py-3 border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm">
                </div>
            </div>

            <!-- 2. Deskripsi -->
            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi (Opsional)</label>
                <div class="relative rounded-xl shadow-sm">
                    <div class="pointer-events-none absolute top-3 left-3">
                        <i class="ph ph-text-t text-slate-400 text-lg"></i>
                    </div>
                    <textarea name="deskripsi" id="deskripsi" rows="3" 
                              class="block w-full pl-10 pr-3 py-3 border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm resize-none"
                              placeholder="Jelaskan jenis barang apa saja yang termasuk dalam kategori ini..."><?= old('deskripsi') ?></textarea>
                </div>
            </div>

            <!-- 3. Kode Prefix -->
            <div class="bg-slate-50 rounded-xl p-5 border border-slate-200">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <label for="prefix" class="block text-sm font-semibold text-slate-700 mb-1">Kode Prefix <span class="text-red-500">*</span></label>
                        <p class="text-xs text-slate-500">Maksimal 3 huruf kapital. Akan menjadi awalan kode barang.</p>
                    </div>
                    <div class="bg-white border border-slate-300 px-3 py-1 rounded-lg shadow-sm">
                        <span class="text-xs font-mono text-indigo-600 font-bold">AUTO GEN</span>
                    </div>
                </div>

                <div class="relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <span class="text-slate-400 font-mono font-bold">[ ]</span>
                    </div>
                    <input type="text" name="prefix" id="prefix" value="<?= old('prefix') ?>" required placeholder="ELK" maxlength="3"
                           class="block w-full pl-10 pr-12 py-3 border-2 border-slate-300 rounded-xl text-slate-900 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all font-mono font-bold text-lg uppercase tracking-widest bg-white">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <span class="text-xs text-slate-400 font-mono">/ 3</span>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 mt-6">
                <a href="/dashboard" class="w-full sm:w-auto px-6 py-3 rounded-xl text-slate-600 font-semibold hover:bg-slate-100 transition text-center">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold shadow-lg shadow-indigo-200 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                    <i class="ph ph-plus-circle text-lg"></i> Simpan Kategori
                </button>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>