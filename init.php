<?php
    ob_start(); // Buffer output to prevent header errors
    session_start();
    include_once __DIR__ . '/connection.php';
    include_once __DIR__ . '/base.php';
    include_once __DIR__ . '/user.php';
    include_once __DIR__ . '/expense.php';
    include_once __DIR__ . '/budget.php';
    include_once __DIR__ . '/core/classes/account.php';
    include_once __DIR__ . '/core/classes/income.php';
    include_once __DIR__ . '/core/classes/saving.php';
    // Load translations (Bahasa Indonesia)
    include_once __DIR__ . '/core/lang.php';

    global $pdo;

    /** @var User $getFromU */
    $getFromU = new User($pdo);
    /** @var Budget $getFromB */
    $getFromB = new Budget($pdo);
    /** @var Expense $getFromE */
    $getFromE = new Expense($pdo);
    /** @var Account $getFromA */
    $getFromA = new Account($pdo);
    /** @var Income $getFromI */
    $getFromI = new Income($pdo);
    /** @var Saving $getFromS */
    $getFromS = new Saving($pdo);

    // Dynamic BASE_URL detection
    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https://" : "http://";
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    
    // Get the folder path from the physical location (e.g. /tabungan/)
    $this_dir = str_replace('\\', '/', __DIR__);
    $doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    $path = str_replace($doc_root, '', $this_dir);
    
    // Ensure it starts and ends with a slash
    $path = '/' . trim($path, '/') . '/';
    if ($path === '//') $path = '/';

    define("BASE_URL", $protocol . $host . $path);
