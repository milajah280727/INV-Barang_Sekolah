<?php

namespace App\Models;

use CodeIgniter\Model;

class ItemModel extends Model
{
    protected $table            = 'items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    // Kolom mana saja yang boleh diisi/ubah secara massal
    protected $allowedFields    = ['category_id', 'nama_barang', 'kode_barang', 'stok', 'foto', 'status'];

    // Dates (opsional, jika mau otomatis handle created_at/updated_at)
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}