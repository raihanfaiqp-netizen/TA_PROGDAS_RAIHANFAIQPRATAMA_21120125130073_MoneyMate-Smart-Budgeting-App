<?php

require_once '../config.php';

$categoryObj = new Category();

// IF untuk handle delete 
if($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    $categoryObj->delete($id);
    
    Alert::set('success', 'Category deleted successfully!');
    Helper::redirect('categories.php');
}

// IF untuk handle form submit 
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $name = trim($_POST['category_name']);
    $type = $_POST['category_type'];
    $icon = $_POST['category_icon'];
    $color = isset($_POST['category_color']) ? $_POST['category_color'] : '#6b7280';
    
    // IF-ELSE
    if(empty($name)) {
        Alert::set('error', 'Category name cannot be empty!');
    } else {
        // SETTER
        $categoryObj->setCategory($name, $type, $icon, $color);
        
       // Panggil method create
        $categoryObj->create($name, $type, $icon, $color);
        
        Alert::set('success', 'Category added successfully!');
        Helper::redirect('categories.php');
    }
}

// Ambil data 
$categories_income = $categoryObj->getByType('income');
$categories_expense = $categoryObj->getByType('expense');

// BUBBLE SORT untuk urutkan by name (Income) 
$total_income = count($categories_income);
for($i = 0; $i < $total_income - 1; $i++) {
    for($j = 0; $j < $total_income - $i - 1; $j++) {
        if($categories_income[$j]['name'] > $categories_income[$j + 1]['name']) {
            $temp = $categories_income[$j];
            $categories_income[$j] = $categories_income[$j + 1];
            $categories_income[$j + 1] = $temp;
        }
    }
}

// BUBBLE SORT untuk urutkan by name (Expense)
$total_expense = count($categories_expense);
for($i = 0; $i < $total_expense - 1; $i++) {
    for($j = 0; $j < $total_expense - $i - 1; $j++) {
        // IF
        if($categories_expense[$j]['name'] > $categories_expense[$j + 1]['name']) {
            $temp = $categories_expense[$j];
            $categories_expense[$j] = $categories_expense[$j + 1];
            $categories_expense[$j + 1] = $temp;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - MoneyMate</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-center">
                <h1>Categories</h1>
            </div>
        </header>

        <?php Alert::show(); ?>

        <!-- Income Categories -->
        <div class="categories-section">
            <h3 class="section-title">Income Categories</h3>
            <div class="categories-list">
                <?php
                // MODUL 2: IF
                if(count($categories_income) > 0) {
                    // MODUL 3: FOR
                    for($i = 0; $i < count($categories_income); $i++) {
                        $cat = $categories_income[$i];
                ?>
                        <div class="category-item">
                            <div class="category-menu">
                                <a href="?delete=<?= $cat['id'] ?>" onclick="return confirm('Delete this category?')">⋮</a>
                            </div>
                            <div class="category-icon" style="background-color: <?= $cat['color'] ?>">
                                <?= $cat['icon'] ?>
                            </div>
                            <div class="category-name"><?= htmlspecialchars($cat['name']) ?></div>
                        </div>
                <?php
                    }
                } else {
                    echo '<p style="text-align:center; color:#999;">No income categories yet.</p>';
                }
                ?>
            </div>
        </div>

        <!-- Expense Categories -->
        <div class="categories-section">
            <h3 class="section-title">Expense Categories</h3>
            <div class="categories-list">
                <?php
                // MODUL 2: IF
                if(count($categories_expense) > 0) {
                    // MODUL 3: FOR
                    for($i = 0; $i < count($categories_expense); $i++) {
                        $cat = $categories_expense[$i];
                ?>
                        <div class="category-item">
                            <div class="category-menu">
                                <a href="?delete=<?= $cat['id'] ?>" onclick="return confirm('Delete this category?')">⋮</a>
                            </div>
                            <div class="category-icon" style="background-color: <?= $cat['color'] ?>">
                                <?= $cat['icon'] ?>
                            </div>
                            <div class="category-name"><?= htmlspecialchars($cat['name']) ?></div>
                        </div>
                <?php
                    }
                } else {
                    echo '<p style="text-align:center; color:#999;">No expense categories yet.</p>';
                }
                ?>
            </div>
        </div>

        <!-- Add Category Form --> 
        <div class="add-form-section"> 
            <h3>Add New Category</h3> 
            <form method="POST" class="add-account-form"> 
                <div class="form-row"> 
                    <input type="text" name="category_name" placeholder="Category Name" required> 
                </div>
                
                <div class="form-row">
                    <label>Type:</label>
                    <select name="category_type" required>
                        <option value="expense">💸 Expense</option>
                        <option value="income">💰 Income</option>
                    </select>
                </div>
                
                <div class="form-row">
                    <label>Icon:</label>
                    <select name="category_icon">
                        <option value="🍔">🍔 Food</option>
                        <option value="🚗">🚗 Transport</option>
                        <option value="🛒">🛒 Shopping</option>
                        <option value="💡">💡 Utilities</option>
                        <option value="🎮">🎮 Entertainment</option>
                        <option value="🏥">🏥 Health</option>
                        <option value="📚">📚 Education</option>
                        <option value="👕">👕 Clothes</option>
                        <option value="✈️">✈️ Travel</option>
                        <option value="🎁">🎁 Gifts</option>
                        <option value="💼">💼 Business</option>
                        <option value="💰">💰 Salary</option>
                        <option value="📈">📈 Investment</option>
                    </select>
                </div>
                
                <input type="hidden" name="category_color" value="#6b7280">
                
                <button type="submit" name="add_category" class="btn-add-category">
                    Add Category
                </button>
            </form>
        </div>

        <!-- Bottom Navigation -->
        <nav class="bottom-nav">
            <a href="../index.php" class="nav-item">
                <span class="nav-icon">📝</span>
                <span class="nav-label">Records</span>
            </a>
            <a href="accounts.php" class="nav-item">
                <span class="nav-icon">💼</span>
                <span class="nav-label">Accounts</span>
            </a>
            <a href="categories.php" class="nav-item active">
                <span class="nav-icon">🏷️</span>
                <span class="nav-label">Categories</span>
            </a>
        </nav>
    </div>
</body>
</html>