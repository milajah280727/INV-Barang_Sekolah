<?php

namespace App\Controllers;

use App\Models\LoanModel;

class UserLoanController extends BaseController
{
    public function index()
    {
        $loanModel = new LoanModel();
        $userId = session()->get('user_id');

        // Ambil riwayat peminjaman user yang sedang login
        $myLoans = $loanModel->select('loans.*, items.nama_barang as item_name, items.kode_barang')
            ->join('items', 'items.id = loans.item_id')
            ->where('loans.user_id', $userId)
            ->orderBy('loans.created_at', 'DESC')
            ->findAll();

        return view('user/my_loans', ['loans' => $myLoans]);
    }
}
