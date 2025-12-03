<?php

require_once '../config.php';

// constructor
$accountObj = new Account();

// IF 
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_account'])) {
    // VARIABEL
    $name = trim($_POST['account_name']);
    $icon = $_POST['account_icon'];
    $initial_balance = str_replace(array('.', ',', 'Rp', ' '), '', $_POST['initial_balance']);
    
    // IF-ELSE 
    if(empty($name)) {
        Alert::set('error', 'Account name cannot be empty!');
    } else {
        // SETTER 
        $accountObj->setAccount($name, $initial_balance, $icon);
        
        // memanggil method create
        $accountObj->create($name, $initial_balance, $icon);
        
        Alert::set('success', 'Account added successfully!');
        Helper::redirect('accounts.php');
    }
}

if($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // memanggil method delete
    $accountObj->delete($id);
    
    Alert::set('success', 'Account deleted successfully!');
    Helper::redirect('accounts.php');
}

$accounts = $accountObj->getAll();

$total = count($accounts);

for($i = 0; $i < $total - 1; $i++) {
    for($j = 0; $j < $total - $i - 1; $j++) {
        // IF
        if($accounts[$j]['name'] > $accounts[$j + 1]['name']) {
            $temp = $accounts[$j];
            $accounts[$j] = $accounts[$j + 1];
            $accounts[$j + 1] = $temp;
        }
    }
}

$total_balance = $accountObj->getTotalBalance();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accounts - MoneyMate</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-center">
                <h1>Accounts</h1>
            </div>
        </header>
        
        <?php Alert::show(); // MODUL 5: Static method call ?>

        <!-- Accounts List -->
        <div class="accounts-list">
            <?php
            // MODUL 2: IF
            if(count($accounts) > 0) {
                // MODUL 3: PERULANGAN FOR
                for($i = 0; $i < count($accounts); $i++) {
                    $acc = $accounts[$i];
            ?>
                    <div class="account-card">
                        <div class="account-icon"><?= $acc['icon'] ?></div>
                        <div class="account-info">
                            <div class="account-name"><?= htmlspecialchars($acc['name']) ?></div>
                            <div class="account-balance">
                                Balance: <?= Helper::formatRupiah($acc['balance']) ?>
                            </div>
                        </div>
                        <div class="account-menu">
                            <a href="?delete=<?= $acc['id'] ?>" onclick="return confirm('Delete this account?')">⋮</a>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo '<div class="no-data">No accounts yet. Add your first account below!</div>';
            }
            ?>
        </div>

        <!-- Add Account Form -->
        <div class="add-form-section">
            <h3>Add New Account</h3>
            <form method="POST" class="add-account-form">
                <div class="form-row">
                   <input type="text" name="account_name" placeholder="Account Name" required>
                </div>
                
                <div class="form-row">
                    <label>Icon:</label>
                    <select name="account_icon">
                        <option value="💰">💰 Default</option>
                        <option value="🏦">🏦 Bank</option>
                        <option value="💵">💵 Cash</option>
                        <option value="💳">💳 Card</option>
                        <option value="🏖">🏖 Savings</option>
                        <option value="🛒">🛒 E-Wallet</option>
                        <option value="🚗">🚗 Transport</option>
                        <option value="🆘">🆘 Urgent</option>
                    </select>
                </div>
                
                <div class="form-row">
                    <input type="number" name="initial_balance" placeholder="Initial Balance" required>
                </div>
                
                <button type="submit" name="add_account" class="btn-add-account">
                    Add Account
                </button>
            </form>
        </div>

        <!-- Bottom Navigation -->
        <nav class="bottom-nav">
            <a href="../index.php" class="nav-item">
                <span class="nav-icon">📝</span>
                <span class="nav-label">Records</span>
            </a>
            <a href="accounts.php" class="nav-item active">
                <span class="nav-icon">💼</span>
                <span class="nav-label">Accounts</span>
            </a>
            <a href="categories.php" class="nav-item">
                <span class="nav-icon">🏷️</span>
                <span class="nav-label">Categories</span>
            </a>
        </nav>
    </div>
</body>
</html>