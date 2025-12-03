<?php

require_once '../config.php';

$accountObj = new Account();
$categoryObj = new Category();
$transactionObj = new Transaction();

$default_date = date('Y-m-d');
$default_type = isset($_POST['type']) ? $_POST['type'] : 'expense';

$accounts = $accountObj->getAll();

$categories_income = $categoryObj->getByType('income');
$categories_expense = $categoryObj->getByType('expense');

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $amount = str_replace(array('.', ',', 'Rp', ' '), '', $_POST['amount']);
    $type = $_POST['type'];
    $account_id = (int)$_POST['account_id'];
    $category_id = (int)$_POST['category_id'];
    $note = isset($_POST['note']) ? $_POST['note'] : '';
    $date = $_POST['transaction_date'];
    
    //  IF-ELSEIF-ELSE 
    if(empty($amount) || $amount <= 0) {
        Alert::set('error', 'Amount must be greater than 0!');
    } elseif(empty($account_id) || $account_id == 0) {
        Alert::set('error', 'Please select an account!');
    } elseif(empty($category_id) || $category_id == 0) {
        Alert::set('error', 'Please select a category!');
    } else {
        // SETTER 
        $transactionObj->setTransaction($account_id, $category_id, $amount, $type, $note, $date);
        
        $transactionObj->create($account_id, $category_id, $amount, $type, $note, $date);
        
        $accountObj->updateBalance($account_id, (float)$amount, $type);
        
        Alert::set('success', 'Transaction added successfully!');
        Helper::redirect('../index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Transaction - MoneyMate</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h2>Add Transaction</h2>
        </header>

        <?php Alert::show(); ?>

        <form method="POST" class="transaction-form">
            
            <!-- Amount Input -->
            <div class="form-group">
                <label for="amount">Amount</label>
                <input type="number" name="amount" id="amount" placeholder="0" required>
            </div>

            <!-- Type Selection -->
            <div class="form-group">
                <label>Transaction Type</label>
                <div class="type-selector">
                    <label class="type-option">
                        <input type="radio" name="type" value="expense" 
                               <?= $default_type == 'expense' ? 'checked' : '' ?>>
                        <span class="expense-btn">💸 Expense</span>
                    </label>
                    <label class="type-option">
                        <input type="radio" name="type" value="income"
                               <?= $default_type == 'income' ? 'checked' : '' ?>>
                        <span class="income-btn">💰 Income</span>
                    </label>
                </div>
            </div>

            <!-- Account Selection -->
            <div class="form-group">
                <label for="account_id">From Account</label>
                <select name="account_id" id="account_id" required>
                    <option value="">-- Choose Account --</option>
                    <?php
                    // MODUL 3: FOR
                    for($i = 0; $i < count($accounts); $i++) {
                        $acc = $accounts[$i];
                    ?>
                        <option value="<?= $acc['id'] ?>">
                            <?= $acc['icon'] ?> <?= htmlspecialchars($acc['name']) ?> 
                            (<?= Helper::formatRupiah($acc['balance']) ?>)
                        </option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <!-- Category Selection (Expense) -->
            <!-- FIX: Tambah/remove required dinamis dengan JavaScript -->
            <div class="form-group" id="category_expense_group" style="<?= $default_type == 'expense' ? '' : 'display:none;' ?>">
                <label for="category_expense">Expense Categories</label>
                <select name="category_id" id="category_expense" <?= $default_type == 'expense' ? 'required' : '' ?>>
                    <option value="">-- Choose Category --</option>
                    <?php
                    // MODUL 3: FOR
                    for($i = 0; $i < count($categories_expense); $i++) {
                        $cat = $categories_expense[$i];
                    ?>
                        <option value="<?= $cat['id'] ?>">
                            <?= $cat['icon'] ?> <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <!-- Category Selection (Income) -->
            <!-- FIX: Ganti name jadi category_id_income agar tidak bentrok -->
            <div class="form-group" id="category_income_group" style="<?= $default_type == 'income' ? '' : 'display:none;' ?>">
                <label for="category_income">Income Categories</label>
                <select name="category_id_income" id="category_income" <?= $default_type == 'income' ? 'required' : '' ?>>
                    <option value="">-- Choose Category --</option>
                    <?php
                    // MODUL 3: FOR
                    for($i = 0; $i < count($categories_income); $i++) {
                        $cat = $categories_income[$i];
                    ?>
                        <option value="<?= $cat['id'] ?>">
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
                       value="<?= $default_date ?>" required>
            </div>

            <!-- Note -->
            <div class="form-group">
                <label for="note">Note (Optional)</label>
                <textarea name="note" id="note" rows="3" 
                          placeholder="Add Note..."></textarea>
            </div>

            <!-- Submit Button -->
            <button type="submit" name="submit" class="btn-submit">💾 Save Transaction</button>
            <a href="../index.php" class="btn-cancel">Cancel</a>
        </form>
    </div>

    <script>
    // FIX: Toggle category based on type + ubah name dan required attribute
    document.querySelectorAll('input[name="type"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            var expenseGroup = document.getElementById('category_expense_group');
            var incomeGroup = document.getElementById('category_income_group');
            var expenseSelect = document.getElementById('category_expense');
            var incomeSelect = document.getElementById('category_income');
            
            if(this.value == 'expense') {
                // Show expense, hide income
                expenseGroup.style.display = 'block';
                incomeGroup.style.display = 'none';
                
                // FIX: Ubah name dan required
                expenseSelect.name = 'category_id';
                expenseSelect.required = true;
                incomeSelect.name = 'category_id_income';  // Ubah name agar tidak bentrok
                incomeSelect.required = false;
                
            } else {
                // Show income, hide expense
                expenseGroup.style.display = 'none';
                incomeGroup.style.display = 'block';
                
                // FIX: Ubah name dan required
                expenseSelect.name = 'category_id_expense';  // Ubah name agar tidak bentrok
                expenseSelect.required = false;
                incomeSelect.name = 'category_id';
                incomeSelect.required = true;
            }
        });
    });
    
    // Jalankan sekali saat load untuk set initial state
    document.querySelector('input[name="type"]:checked').dispatchEvent(new Event('change'));
    </script>
</body>
</html>