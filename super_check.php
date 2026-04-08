<?php
include 'init.php';

echo "FINAL LOGIN VERIFICATION:\n";
$email = 'mahasiswa@unimal.ac.id';
$password = 'mahasiswa123';

echo "Testing User::login method with direct call...\n";
ob_start(); // Buffer to catch redirects
$result = $getFromU->login($email, $password);
$output = ob_get_clean();

if ($result === true) {
    echo "Logic: SUCCESS (Internal redirect triggered)\n";
} else {
    echo "Logic: FAILED\n";
}

echo "\nDEBUGGING DATABASE VALUES:\n";
$stmt = $pdo->prepare("SELECT UserId, Username, Email, Password FROM user WHERE Email = ?");
$stmt->execute([$email]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);
print_r($u);

echo "\nMD5 Check (just in case): " . (md5($password) === $u['Password'] ? 'MATCH' : 'NO MATCH') . "\n";
echo "Bcrypt Check: " . (password_verify($password, $u['Password']) ? 'MATCH' : 'NO MATCH') . "\n";
?>
