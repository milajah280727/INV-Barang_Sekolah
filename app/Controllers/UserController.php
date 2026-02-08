<?php

namespace App\Controllers;

use App\Models\ItemModel;
use App\Models\LoanModel;

class UserController extends BaseController
{
    public function index()
    {
        $itemModel = new ItemModel();
        $loanModel = new LoanModel();
        $currentUserId = session()->get('user_id');

        $items = $itemModel->select('items.*, categories.nama_kategori')
                            ->join('categories', 'categories.id = items.category_id')
                            ->findAll();

        // Ambil peminjaman aktif
        $activeLoans = $loanModel->where('status_peminjaman', 'Dipinjam')->findAll();
        $loanMap = [];
        foreach ($activeLoans as $loan) {
            $loanMap[$loan['item_id']] = $loan;
        }

        return view('user/home', [
            'items' => $items,
            'loanMap' => $loanMap,
            'currentUserId' => $currentUserId
        ]);
    }

    public function requestLoan()
    {
        $loanModel = new LoanModel();
        $data = [
            'user_id'           => session()->get('user_id'),
            'item_id'           => $this->request->getPost('item_id'),
            'peminjam_name'     => $this->request->getPost('peminjam_name'),
            'peminjam_kelas'    => $this->request->getPost('peminjam_kelas'),
            'keperluan'        => $this->request->getPost('keperluan'), // TAMBAHKAN INI
            'jam_mulai'         => $this->request->getPost('jam_mulai'),
            'jam_selesai'        => $this->request->getPost('jam_selesai'),
            'status_peminjaman' => 'Pending'
        ];
        $loanModel->insert($data);
        return redirect()->to('/dashboard')->with('success', 'Permintaan peminjaman dikirim.');
    }

    public function requestReturn($loanId)
    {
        $loanModel = new LoanModel();
        $loanModel->update($loanId, ['status_peminjaman' => 'Menunggu Pengembalian']);
        return redirect()->to('/user/loans')->with('success', 'Permintaan pengembalian dikirim.');
    }
}