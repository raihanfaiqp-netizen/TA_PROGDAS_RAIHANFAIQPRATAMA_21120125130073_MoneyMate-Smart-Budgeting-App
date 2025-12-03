<?php

session_start();

define('BASE_URL', 'http://localhost/mymoney/');
define('DATA_DIR', __DIR__ . '/data/');

if(!file_exists(DATA_DIR)) {
    mkdir(DATA_DIR, 0777, true);
}

// Database (Parent Class)
class Database {
    // ENCAPSULATION 
    private $file;
    private $data;
    
    // CONSTRUCTOR
    public function __construct($filename) {
        $this->file = DATA_DIR . $filename;
        $this->data = array();
        $this->loadData();
    }
    
    // METHOD PRIVATE (Encapsulation)
    private function loadData() {
        // IF-ELSE
        if(!file_exists($this->file)) {
            $this->data = array();
        } else {
            $content = file_get_contents($this->file);
            $decoded = json_decode($content, true);
            
            if($decoded == null) {
                $this->data = array();
            } else {
                $this->data = $decoded;
            }
        }
    }
    
    // METHOD protected (Encapsulation)
    protected function saveData() {
        $json_string = json_encode($this->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($this->file, $json_string);
    }
    
    // GETTER 
    public function getAll() {
        return $this->data;
    }
    
    //  METHOD 
    public function getNextId() {
        if(count($this->data) == 0) {
            return 1;
        } else {
            $max_id = 0;
            $total = count($this->data);
            
            for($i = 0; $i < $total; $i++) {
                if($this->data[$i]['id'] > $max_id) {
                    $max_id = $this->data[$i]['id'];
                }
            }
            
            return $max_id + 1;
        }
    }
    
    public function findById($id) {
        $total = count($this->data);
        $index = 0;
        
        while($index < $total) {
            if($this->data[$index]['id'] == $id) {
                return $this->data[$index];
            }
            $index++;
        }
        
        return null;
    }
    
    // METHOD - Insert data
    public function insert($newData) {
        $this->data[] = $newData;
        $this->saveData();
        return true;
    }
    
    // METHOD - Update by ID
    public function update($id, $newData) {
        $total = count($this->data);
        $found = false;

        for($i = 0; $i < $total; $i++) {
            if($this->data[$i]['id'] == $id) {
                $this->data[$i] = array_merge($this->data[$i], $newData);
                $found = true;
                break;
            }
        }

        if($found) {
            $this->saveData();
            return true;
        } else {
            return false;
        }
    }
    
    // METHOD - Delete by ID
    public function delete($id) {
        $new_data = array();
        $total = count($this->data);
        
        for($i = 0; $i < $total; $i++) {
            if($this->data[$i]['id'] != $id) {
                $new_data[] = $this->data[$i];
            }
        }
        
        $this->data = $new_data;
        $this->saveData();
        return true;
    }
}

// Account extends Database Inheritance
class Account extends Database {
    // ENCAPSULATION - Properties private
    private $name;
    private $balance;
    private $icon;

    public function __construct() {
        parent::__construct('accounts.json'); // Panggil constructor parent
    }
// SETTER - Set account properties
    public function setAccount($name, $balance, $icon) {
        $this->name = $name;
        $this->balance = $balance;
        $this->icon = $icon;
    }
    
    // GETTER - Get account name
    public function getName() {
        return $this->name;
    }
    
    // GETTER - Get balance
    public function getBalance() {
        return $this->balance;
    }
    
    // GETTER - Get icon
    public function getIcon() {
        return $this->icon;
    }
    
    // METHOD - Create new account
    public function create($name, $balance, $icon) {
        $data = array(
            'id' => $this->getNextId(),
            'name' => $name,
            'balance' => (float)$balance,
            'icon' => $icon
        );
        
        return $this->insert($data);
    }
    
    // METHOD - Update balance
    public function updateBalance($id, $amount, $type) {
        $account = $this->findById($id);

        if($account != null) {
            $new_balance = 0;

            if($type == 'income') {
                $new_balance = $account['balance'] + $amount;
            } else {
                $new_balance = $account['balance'] - $amount;
            }
            
            return $this->update($id, array('balance' => $new_balance));
        }
        
        return false;
    }
    
    // METHOD - Get total balance
    public function getTotalBalance() {
        $accounts = $this->getAll();
        $total = 0;

        for($i = 0; $i < count($accounts); $i++) {
            $total = $total + $accounts[$i]['balance'];
        }
        
        return $total;
    }
}

// INHERITANCE - Category extends Database
class Category extends Database {
    // ENCAPSULATION - Properties private
    private $name;
    private $type;
    private $icon;
    private $color;

    public function __construct() {
        parent::__construct('categories.json');
    }

    public function setCategory($name, $type, $icon, $color) {
        $this->name = $name;
        $this->type = $type;
        $this->icon = $icon;
        $this->color = $color;
    }
    
    // GETTER
    public function getCategoryName() {
        return $this->name;
    }
    
    public function getType() {
        return $this->type;
    }
    
    // METHOD - Create category
    public function create($name, $type, $icon, $color) {
        $data = array(
            'id' => $this->getNextId(),
            'name' => $name,
            'type' => $type,
            'icon' => $icon,
            'color' => $color
        );
        
        return $this->insert($data);
    }
    
    // METHOD - Get by type
    public function getByType($type) {
        $all_categories = $this->getAll();
        $filtered = array();
        
        for($i = 0; $i < count($all_categories); $i++) {
            if($all_categories[$i]['type'] == $type) {
                $filtered[] = $all_categories[$i];
            }
        }
        
        return $filtered;
    }
}

// INHERITANCE - Transaction extends Database
class Transaction extends Database {
    // ENCAPSULATION - Properties private
    private $account_id;
    private $category_id;
    private $amount;
    private $type;
    private $note;
    private $transaction_date;
    
    // CONSTRUCTOR
    public function __construct() {
        parent::__construct('transactions.json');
    }
    
    public function setTransaction($account_id, $category_id, $amount, $type, $note, $date) {
        $this->account_id = $account_id;
        $this->category_id = $category_id;
        $this->amount = $amount;
        $this->type = $type;
        $this->note = $note;
        $this->transaction_date = $date;
    }
    
    public function getAmount() {
        return $this->amount;
    }
    
    public function getTransactionType() {
        return $this->type;
    }
    
    // METHOD - Create transaction
    public function create($account_id, $category_id, $amount, $type, $note, $date) {
        $data = array(
            'id' => $this->getNextId(),
            'account_id' => $account_id,
            'category_id' => $category_id,
            'amount' => (float)$amount,
            'type' => $type,
            'note' => $note,
            'transaction_date' => $date
        );
        
        return $this->insert($data);
    }
    
    // METHOD - Get by month
    public function getByMonth($month) {
        $all_trans = $this->getAll();
        $filtered = array();
        
        // PERULANGAN FOR
        for($i = 0; $i < count($all_trans); $i++) {
            $trans_month = date('Y-m', strtotime($all_trans[$i]['transaction_date']));
            
            // IF
            if($trans_month == $month) {
                $filtered[] = $all_trans[$i];
            }
        }
        
        return $filtered;
    }
    
    // METHOD - Calculate total by type
    public function getTotalByType($transactions, $type) {
        $total = 0;
        
        // PERULANGAN FOR
        for($i = 0; $i < count($transactions); $i++) {
            if($transactions[$i]['type'] == $type) {
                $total = $total + $transactions[$i]['amount'];
            }
        }
        
        return $total;
    }
}

// MODUL 5: CLASS - Helper (Utility Class)
class Helper {
    // STATIC METHOD - Format Rupiah
    public static function formatRupiah($angka) {
        return "Rp" . number_format($angka, 0, ',', '.');
    }
    
    // STATIC METHOD - Format Tanggal
    public static function formatTanggalIndo($tanggal) {
        $bulan = array(
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        );
        
        $hari = array(
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 
            'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        );
        
        $pecahkan = explode('-', $tanggal);
        $nama_hari = date('l', strtotime($tanggal));
        
        return $hari[$nama_hari] . ', ' . $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
    }
    
    // STATIC METHOD - Redirect
    public static function redirect($url) {
        if($url == 'index.php') {
            header("Location: " . BASE_URL . $url);
        } else {
            header("Location: " . BASE_URL . "pages/" . $url);
        }
        exit();
    }
}

// MODUL 5: CLASS - Alert (Notification Class)
class Alert {
    // STATIC METHOD - Set alert
    public static function set($type, $message) {
        $_SESSION['alert_type'] = $type;
        $_SESSION['alert_message'] = $message;
    }
    
    // STATIC METHOD - Show alert
    public static function show() {
        if(isset($_SESSION['alert_type']) && isset($_SESSION['alert_message'])) {
            $type = $_SESSION['alert_type'];
            $message = $_SESSION['alert_message'];

            $colors = array(
                'success' => '#4CAF50',
                'error' => '#f44336',
                'warning' => '#ff9800',
                'info' => '#2196F3'
            );
            
            echo '<div style="padding: 15px; background: '.$colors[$type].'; color: white; margin-bottom: 20px; border-radius: 5px;">';
            echo $message;
            echo '</div>';
            
            unset($_SESSION['alert_type']);
            unset($_SESSION['alert_message']);
        }
    }
}

// ===== Initialize Data Files =====
$files = array('accounts.json', 'categories.json', 'transactions.json');
$total_files = count($files);

// PERULANGAN FOR
for($i = 0; $i < $total_files; $i++) {
    $path = DATA_DIR . $files[$i];
    
    if(!file_exists($path)) {
        file_put_contents($path, '[]');
    }
}
?>