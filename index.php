<?php

require_once 'config.php';

// membuat objek dari kelas
$accountObj = new Account();
$categoryObj = new Category();
$transactionObj = new Transaction();

// pengkondisian dan variabel
if (isset($_GET['month'])) {
    $month = $_GET['month'];
} else {
    $month = date('Y-m');
}

$accounts = $accountObj->getAll();
$categories = $categoryObj->getAll();

// mengambil method total balance
$total_all = $accountObj->getTotalBalance();

    $filtered_transactions = $transactionObj->getByMonth($month);

    $total_filtered = count($filtered_transactions);

    // loop for
    for($i = 0; $i < $total_filtered - 1; $i++) {
        for($j = 0; $j < $total_filtered - $i - 1; $j++) {
            $date1 = strtotime($filtered_transactions[$j]['transaction_date']);
            $date2 = strtotime($filtered_transactions[$j + 1]['transaction_date']);
            
            // pengkondisian
            if($date1 < $date2) {
                $temp = $filtered_transactions[$j];
                $filtered_transactions[$j] = $filtered_transactions[$j + 1];
                $filtered_transactions[$j + 1] = $temp;
            }
        }
    }

    for($i = 0; $i < $total_filtered; $i++) {
       // menggabungkan data transaksi dgn akun dan kagetori
        $account = $accountObj->findById($filtered_transactions[$i]['account_id']);
        $category = $categoryObj->findById($filtered_transactions[$i]['category_id']);
        
    // pengkondisian
    if($account != null) {
        $filtered_transactions[$i]['account_name'] = $account['name'];
    } else {
        $filtered_transactions[$i]['account_name'] = 'Unknown';
    }
    
    if($category != null) {
        $filtered_transactions[$i]['category_name'] = $category['name'];
        $filtered_transactions[$i]['icon'] = $category['icon'];
    } else {
        $filtered_transactions[$i]['category_name'] = 'Unknown';
        $filtered_transactions[$i]['icon'] = '📦';
    }
}

// menghitung total income & expense menggunakan method 
$total_income = $transactionObj->getTotalByType($filtered_transactions, 'income');
$total_expense = $transactionObj->getTotalByType($filtered_transactions, 'expense');

// Format bulan untuk display
$monthName = date('F, Y', strtotime($month . '-01'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoneyMate - Records</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header>
            <div class="header-content">
                <div></div>
                <h1>MoneyMate</h1>
                <a href="#"></a>
            </div>
        </header>

        <?php Alert::show(); ?>

        <!-- Summary Balance -->
        <div class="balance-summary">
            <div class="balance-total">
                [ All Accounts <?= Helper::formatRupiah($total_all) ?> ]
            </div>
            <div class="balance-details">
                <div class="expense">
                    <small>EXPENSE SO FAR</small>
                    <div><?= Helper::formatRupiah($total_expense) ?></div>
                </div>
                <div class="income">
                    <small>INCOME SO FAR</small>
                    <div><?= Helper::formatRupiah($total_income) ?></div>
                </div>
            </div>
        </div>

        <!-- Month Navigation -->
        <div class="month-navigation">
            <?php
            $date = strtotime($month . '-01');
            $prev_month = date('Y-m', strtotime('-1 month', $date));
            $next_month = date('Y-m', strtotime('+1 month', $date));
            ?>
            <a href="?month=<?= $prev_month ?>" class="nav-arrow">◀</a>
            <span class="current-month"><?= $monthName ?></span>
            <a href="?month=<?= $next_month ?>" class="nav-arrow">▶</a>
        </div>

        <!-- Transactions List -->
        <div class="transactions-list">
            <?php
            // pengkondisian IF
            if(count($filtered_transactions) > 0) {
                
                $previous_date = '';
                
                // PERULANGAN FOR
                for($i = 0; $i < count($filtered_transactions); $i++) {
                    $trans = $filtered_transactions[$i];
                    $transDate = date('M j, l', strtotime($trans['transaction_date']));
                    $current_date = date('Y-m-d', strtotime($trans['transaction_date']));
                    
                    //  IF
                    if($current_date != $previous_date) {
                        if($i > 0) {
                            echo '</div>';
                        }
                        echo '<div class="date-group">';
                        echo '<h3 class="date-header">' . $transDate . '</h3>';
                        $previous_date = $current_date;
                    }
                    
                    // IF-ELSE
                    if($trans['type'] == 'expense') {
                        $amountClass = 'expense';
                        $sign = '-';
                    } else {
                        $amountClass = 'income';
                        $sign = '+';
                    }
                    ?>
                    
                    <div class="transaction-item">
                        <div class="trans-icon"><?= $trans['icon'] ?></div>
                        <div class="trans-info">
                            <div class="trans-category"><?= htmlspecialchars($trans['category_name']) ?></div>
                            <div class="trans-account"><?= htmlspecialchars($trans['account_name']) ?></div>
                            <?php 
                            //  IF
                            if(!empty($trans['note'])): 
                            ?>
                                <div class="trans-note"><?= htmlspecialchars($trans['note']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="trans-amount <?= $amountClass ?>">
                            <?= $sign ?><?= Helper::formatRupiah($trans['amount']) ?>
                        </div>
                        <div class="trans-menu">
                            <a href="pages/edit-transaction.php?id=<?= $trans['id'] ?>">✏️</a>
                            <a href="pages/delete-transaction.php?id=<?= $trans['id'] ?>" 
                               onclick="return confirm('Hapus transaksi ini?')">🗑️</a>
                        </div>
                    </div>
                    
                    <?php
                }
                echo '</div>';
                
            } else {
                echo '<div class="no-data">No record in this month. Tap + to add new expense or income</div>';
            }
            ?>
        </div>

        <!-- Floating Add Button -->
        <a href="pages/add-transaction.php" class="btn-add">+</a>

        <!-- Bottom Navigation -->
        <nav class="bottom-nav">
            <a href="index.php" class="nav-item active">
                <span class="nav-icon">📝</span>
                <span class="nav-label">Records</span>
            </a>
            <a href="pages/accounts.php" class="nav-item">
                <span class="nav-icon">💼</span>
                <span class="nav-label">Accounts</span>
            </a>
            <a href="pages/categories.php" class="nav-item">
                <span class="nav-icon">🏷️</span>
                <span class="nav-label">Categories</span>
            </a>
        </nav>
    </div>
</body>
</html>