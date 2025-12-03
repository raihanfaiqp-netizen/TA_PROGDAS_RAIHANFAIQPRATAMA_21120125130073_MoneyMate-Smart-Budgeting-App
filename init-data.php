<?php

require_once 'config.php';

// membuat objek dri class
$accountObj = new Account();
$categoryObj = new Category();
$transactionObj = new Transaction();

// Encapsulation 
$accounts = $accountObj->getAll();
$categories = $categoryObj->getAll();
$transactions = $transactionObj->getAll();

echo "<h2>✅ Data berhasil diinisialisasi!</h2>";
echo "<p>📁 Accounts: " . count($accounts) . " items</p>";
echo "<p>📁 Categories: " . count($categories) . " items</p>";
echo "<p>📁 Transactions: " . count($transactions) . " items</p>";
echo "<br><a href='index.php' style='background: #4CAF50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>➡️ Go to MoneyMate</a>";
?>