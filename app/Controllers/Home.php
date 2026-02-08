<?php

namespace App\Controllers;

use App\Models\ItemModel;

class Home extends BaseController
{
    public function index()
    {
        $itemModel = new ItemModel();

        // Ambil data barang
        $data['items'] = $itemModel->select('items.*, categories.nama_kategori')
            ->join('categories', 'categories.id = items.category_id')
            ->findAll();

        // Kirim data ke view
        return view('home', $data);
    }
}
