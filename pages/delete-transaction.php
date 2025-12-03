<?php

require_once '../config.php';

$accountObj = new Account();
$transactionObj = new Transaction();

// IF untuk cek apakah ada ID
if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $trans = $transactionObj->findById($id);
    
    // IF-ELSE
    if($trans != null) {
        // Kembalikan balance ke akun (reverse transaction)
        // IF-ELSE 
        if($trans['type'] == 'income') {
            // Jika income, kurangi balance (kembalikan)
            $accountObj->updateBalance($trans['account_id'], $trans['amount'], 'expense');
        } else {
            // Jika expense, tambah balance (kembalikan)
            $accountObj->updateBalance($trans['account_id'], $trans['amount'], 'income');
        }
        
        // Hapus transaksi menggunakan method
        $transactionObj->delete($id);
        
        Alert::set('success', 'Transaction deleted successfully!');
    } else {
        Alert::set('error', 'Transaction not found!');
    }
} else {
    Alert::set('error', 'Invalid transaction ID!');
}

// Redirect menggunakan static method
Helper::redirect('../index.php');
?>