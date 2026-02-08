<?php

namespace App\Controllers;

use App\Models\LoanModel;
use App\Models\ItemModel;

class AdminLoanController extends BaseController
{
    public function index()
    {
        $loanModel = new LoanModel();

        // Kita ubah select agar mengambil 'loans.peminjam_name' (Nama yang diinput user)
        // Saya tidak menghapus join users, tapi di tabel kolom "Peminjam" kita pakai data manual
        $loans = $loanModel->select('loans.*, loans.peminjam_name as nama_peminjam, items.nama_barang as item_name, items.kode_barang as item_code')
                          ->join('users', 'users.id = loans.user_id')
                          ->join('items', 'items.id = loans.item_id')
                          ->orderBy('loans.created_at', 'DESC')
                          ->findAll();

        return view('admin/loans', ['loans' => $loans]);
    }

    public function approve($id)
    {
        $loanModel = new LoanModel();
        $itemModel = new ItemModel();

        $loan = $loanModel->find($id);

        if ($loan) {
            $loanModel->update($id, ['status_peminjaman' => 'Dipinjam']);
            $itemModel->update($loan['item_id'], ['status' => 'Dipinjam']);
        }

        return redirect()->to('/admin/loans')->with('success', 'Peminjaman disetujui.');
    }

    public function verifyReturn()
    {
        $loanModel = new LoanModel();
        $itemModel = new ItemModel();

        $returnCode      = $this->request->getPost('return_code'); 
        $scannedItemCode = $this->request->getPost('item_code');   
        
        $loanId = ltrim(str_replace('RN-', '', $returnCode), '0');
        
        $loan = $loanModel->select('loans.*, items.kode_barang as item_code')
                             ->join('items', 'items.id = loans.item_id')
                             ->where('loans.id', $loanId)
                             ->first();
        
        if (!$loan) {
            return redirect()->to('/admin/loans')->with('error', 'Barcode Pengembalian tidak valid!');
        }

        if ($loan['item_code'] !== $scannedItemCode) {
            return redirect()->to('/admin/loans')->with('error', 'Kode Barang tidak sesuai dengan yang dipinjam! Cek fisik barang.');
        }

        $loanModel->update($loanId, ['status_peminjaman' => 'Selesai']);
        $itemModel->update($loan['item_id'], ['status' => 'Tersedia']);

        return redirect()->to('/admin/loans')->with('success', 'Barang berhasil diverifikasi dan dikembalikan.');
    }

    public function reject($id)
    {
        $loanModel = new LoanModel();
        $loanModel->update($id, ['status_peminjaman' => 'Ditolak']);
        return redirect()->to('/admin/loans')->with('success', 'Peminjaman ditolak.');
    }
}