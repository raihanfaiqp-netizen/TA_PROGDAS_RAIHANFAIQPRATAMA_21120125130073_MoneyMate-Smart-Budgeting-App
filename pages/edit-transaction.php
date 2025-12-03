<?php

require_once '../config.php';

$accountObj = new Account();
$categoryObj = new Category();
$transactionObj = new Transaction();

// VARIABEL 
$id = (int)(isset($_GET['id']) ? $_GET['id'] : 0);

// Ambil data transaksi 
$transaction = $transactionObj->findById($id);

// IF
if($transaction == null) {
    Alert::set('error', 'Transaction not found!');
    Helper::redirect('../index.php');
}

$accounts = $accountObj->getAll();
$categories_income = $categoryObj->getByType('income');
$categories_expense = $categoryObj->getByType('expense');

// IF untuk proses update 
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_amount = str_replace(array('.', ',', 'Rp', ' '), '', $_POST['amount']);
    $new_type = $_POST['type'];
    $new_account_id = (int)$_POST['account_id'];
    $new_category_id = (int)$_POST['category_id'];
    $new_note = isset($_POST['note']) ? $_POST['note'] : '';
    $new_date = $_POST['transaction_date'];
    
    // IF-ELSEIF-ELSE untuk validasi
    if(empty($new_amount) || $new_amount <= 0) {
        Alert::set('error', 'Amount must be greater than 0!');
    } elseif(empty($new_account_id) || $new_account_id == 0) {
        Alert::set('error', 'Please select an account!');
    } elseif(empty($new_category_id) || $new_category_id == 0) {
        Alert::set('error', 'Please select a category!');
    } else {
        // Kembalikan balance dari akun LAMA
        // IF-ELSE
        if($transaction['type'] == 'income') {
            $accountObj->updateBalance($transaction['account_id'], $transaction['amount'], 'expense');
        } else {
            $accountObj->updateBalance($transaction['account_id'], $transaction['amount'], 'income');
        }
        
        // Update data transaksi 
        $updated_data = array(
            'account_id' => $new_account_id,
            'category_id' => $new_category_id,
            'amount' => (float)$new_amount,
            'type' => $new_type,
            'note' => $new_note,
            'transaction_date' => $new_date
        );
        
        // Update menggunakan method
        $transactionObj->update($id, $updated_data);
        
        // Terapkan balance BARU ke akun BARU =====
        $accountObj->updateBalance($new_account_id, (float)$new_amount, $new_type);
        
        Alert::set('success', 'Transaction updated successfully!');
        Helper::redirect('../index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaction - MoneyMate</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h2>Edit Transaction</h2>
        </header>

        <?php Alert::show(); ?>

        <form method="POST" class="transaction-form"> 
            
            <!-- Amount -->
            <div class="form-group">
                <label for="amount">Amount</label>
                <input type="number" name="amount" id="amount" 
                       value="<?= number_format($transaction['amount'], 0, '', '') ?>" required>
            </div>

            <!-- Type Selection -->
            <div class="form-group">
                <label>Transaction Type</label>
                <div class="type-selector">
                    <label class="type-option">
                        <input type="radio" name="type" value="expense" 
                               <?= $transaction['type'] == 'expense' ? 'checked' : '' ?>>
                        <span class="expense-btn">💸 Expense</span>
                    </label>
                    <label class="type-option">
                        <input type="radio" name="type" value="income"
                               <?= $transaction['type'] == 'income' ? 'checked' : '' ?>>
                        <span class="income-btn">💰 Income</span>
                    </label>
                </div>
            </div>

            <!-- Account Selection -->
            <div class="form-group">
                <label for="account_id">From Account</label>
                <select name="account_id" id="account_id" required>
                    <?php
                    // MODUL 3: FOR
                    for($i = 0; $i < count($accounts); $i++) {
                        $acc = $accounts[$i];
                        // MODUL 2: IF
                        $selected = ($acc['id'] == $transaction['account_id']) ? 'selected' : '';
                    ?>
                        <option value="<?= $acc['id'] ?>" <?= $selected ?>>
                            <?= $acc['icon'] ?> <?= htmlspecialchars($acc['name']) ?>
                        </option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <!-- Category Selection (Expense) -->
            <div class="form-group" id="category_expense_group" style="<?= $transaction['type'] == 'expense' ? '' : 'display:none;' ?>">
                <label for="category_id">Expense Category</label>
                <select name="category_id" id="category_expense">
                    <?php
                    // MODUL 3: FOR
                    for($i = 0; $i < count($categories_expense); $i++) {
                        $cat = $categories_expense[$i];
                        // MODUL 2: IF
                        $selected = ($cat['id'] == $transaction['category_id']) ? 'selected' : '';
                    ?>
                        <option value="<?= $cat['id'] ?>" <?= $selected ?>>
                            <?= $cat['icon'] ?> <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <!-- Category Selection (Income) -->
            <div class="form-group" id="category_income_group" style="<?= $transaction['type'] == 'income' ? '' : 'display:none;' ?>">
                <label for="category_id">Income Category</label>
                <select name="category_id" id="category_income">
                    <?php
                    // MODUL 3: FOR
                    for($i = 0; $i < count($categories_income); $i++) {
                        $cat = $categories_income[$i];
                        // MODUL 2: IF
                        $selected = ($cat['id'] == $transaction['category_id']) ? 'selected' : '';
                    ?>
                        <option value="<?= $cat['id'] ?>" <?= $selected ?>>
                            <?= $cat['icon'] ?> <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <!-- Date -->
            <div class="form-group">
                <label for="transaction_date">Date</label>
                <input type="date" name="transaction_date" id="transaction_date" 
                       value="<?= $transaction['transaction_date'] ?>" required>
            </div>

            <!-- Note -->
            <div class="form-group">
                <label for="note">Note</label>
                <textarea name="note" id="note" rows="3"><?= htmlspecialchars($transaction['note']) ?></textarea>
            </div>

            <!-- Buttons -->
            <button type="submit" class="btn-submit">💾 Update Transaction</button>
            <a href="../index.php" class="btn-cancel">Cancel</a>
        </form>
    </div>

    <script>
    // Toggle category based on type
    document.querySelectorAll('input[name="type"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            var expenseGroup = document.getElementById('category_expense_group');
            var incomeGroup = document.getElementById('category_income_group');
            
            if(this.value == 'expense') {
                expenseGroup.style.display = 'block';
                incomeGroup.style.display = 'none';
            } else {
                expenseGroup.style.display = 'none';
                incomeGroup.style.display = 'block';
            }
        });
    });
    </script>
</body>
</html>