<?php
include 'connection.php';
$stmt = $pdo->query("DESC user");
echo "TABLE STRUCTURE:\n";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));

$stmt = $pdo->prepare("SELECT * FROM user WHERE Email = ?");
$stmt->execute(['mahasiswa@unimal.ac.id']);
echo "\nUSER DATA:\n";
print_r($stmt->fetch(PDO::FETCH_ASSOC));
?>
