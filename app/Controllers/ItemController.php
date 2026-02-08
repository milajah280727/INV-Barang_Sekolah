<?php

namespace App\Controllers;

use App\Models\ItemModel;
use App\Models\CategoryModel;
use Picqer\Barcode\BarcodeGeneratorHTML;
use Dompdf\Dompdf;

class ItemController extends BaseController
{
    protected $itemModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->itemModel = new ItemModel();
        $this->categoryModel = new CategoryModel();
    }

    // --- CREATE (Sudah Ada) ---
    public function create()
    {
        $data['categories'] = $this->categoryModel->findAll();
        return view('item/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_barang' => 'required|min_length[3]',
            'kode_barang' => 'required|is_unique[items.kode_barang]',
            'category_id' => 'required',
            'stok'        => 'required|numeric',
            'status'      => 'required',
            'foto'        => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fileFoto = $this->request->getFile('foto');
        $namaFoto = 'default.jpg';
        if ($fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('public/uploads', $namaFoto);
        }

        $data = [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kode_barang' => $this->request->getPost('kode_barang'),
            'category_id' => $this->request->getPost('category_id'),
            'stok'        => $this->request->getPost('stok'),
            'status'      => $this->request->getPost('status'),
            'foto'        => $namaFoto
        ];

        $this->itemModel->insert($data);
        return redirect()->to('/')->with('success', "Barang berhasil ditambahkan!");
    }

    // --- EDIT (BARU) ---
    public function edit($id)
    {
        // Ambil data barang berdasarkan ID
        $item = $this->itemModel->find($id);
        
        if (!$item) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Barang tidak ditemukan');
        }

        $data = [
            'item' => $item,
            'categories' => $this->categoryModel->findAll()
        ];

        return view('item/edit', $data);
    }

    public function update($id)
    {
        // Ambil data lama
        $itemLama = $this->itemModel->find($id);

        // Validasi (Kode barang harus unik, KECUALI untuk ID ini sendiri)
        $rules = [
            'nama_barang' => 'required|min_length[3]',
            'kode_barang' => "required|is_unique[items.kode_barang,id,{$id}",
            'category_id' => 'required',
            'stok'        => 'required|numeric',
            'status'      => 'required',
            'foto'        => 'max_size[foto,2048]|is_image[foto]' // Uploaded dihilangkan karena foto opsional saat edit
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $itemLama['foto']; // Default pakai foto lama

        // Cek apakah user upload foto baru
        if ($fileFoto->isValid() && !$fileFoto->hasMoved()) {
            // Hapus foto lama jika bukan default
            if ($itemLama['foto'] != 'default.jpg' && file_exists('public/uploads/' . $itemLama['foto'])) {
                unlink('public/uploads/' . $itemLama['foto']);
            }
            // Simpan foto baru
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('public/uploads', $namaFoto);
        }

        $data = [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kode_barang' => $this->request->getPost('kode_barang'),
            'category_id' => $this->request->getPost('category_id'),
            'stok'        => $this->request->getPost('stok'),
            'status'      => $this->request->getPost('status'),
            'foto'        => $namaFoto
        ];

        $this->itemModel->update($id, $data);
        return redirect()->to('/')->with('success', "Data barang berhasil diupdate!");
    }

    // --- DELETE (BARU) ---
    public function delete($id)
    {
        $item = $this->itemModel->find($id);
        
        if ($item) {
            // Hapus file fisik foto
            if ($item['foto'] != 'default.jpg' && file_exists('public/uploads/' . $item['foto'])) {
                unlink('public/uploads/' . $item['foto']);
            }
            // Hapus data dari DB
            $this->itemModel->delete($id);
        }

        return redirect()->to('/')->with('success', "Barang berhasil dihapus.");
    }

    // --- PRINT (Sudah Ada) ---
    public function printBarcode($id)
    {
        $item = $this->itemModel->select('items.*, categories.nama_kategori')
                                ->join('categories', 'categories.id = items.category_id')
                                ->find($id);

        if (!$item) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Barang tidak ditemukan');
        }

        $generator = new BarcodeGeneratorHTML();
        $barcodeHtml = $generator->getBarcode((string)$item['kode_barang'], $generator::TYPE_CODE_128);

        $data = [
            'item' => $item,
            'barcode' => $barcodeHtml
        ];

        $html = view('item/print_layout', $data);

        $dompdf = new Dompdf();
        $widthMm = 100;
        $heightMm = 60;
        $dompdf->setPaper([0, 0, $widthMm * 2.835, $heightMm * 2.835]);
        $dompdf->loadHtml($html);
        $dompdf->render();

        $dompdf->stream("barcode-{$item['kode_barang']}.pdf", array("Attachment" => true));
    }
}