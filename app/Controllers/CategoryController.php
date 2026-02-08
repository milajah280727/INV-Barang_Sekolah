<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    // Tampilkan Form Tambah Kategori
    public function create()
    {
        return view('category/create');
    }

    // Proses Simpan Kategori
    public function store()
    {
        // Validasi Sederhana
        $rules = [
            'nama_kategori' => 'required|min_length[3]|is_unique[categories.nama_kategori]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Ambil Data
        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
        ];

        // Simpan
        $this->categoryModel->insert($data);

        // Redirect ke form lagi (agar bisa input kategori lain) atau ke Home
        return redirect()->to('/category/create')->with('success', 'Kategori berhasil ditambahkan!');
    }
}