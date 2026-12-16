<?php
/**
 * tools/create-user.php
 * Krijon përdorues nga linja e komandës (pa fjalëkalime të fiksuara në SQL).
 * Përdorimi:
 *   C:\xampp\php\php.exe tools\create-user.php "Emri Mbiemri" email@shembull.com admin
 *   C:\xampp\php\php.exe tools\create-user.php "Emri Mbiemri" email@shembull.com perdorues
 * Fjalëkalimi gjenerohet rastësisht dhe shfaqet vetëm një herë.
 */

if (PHP_SAPI !== 'cli') {
    exit('Ky skedar ekzekutohet vetëm nga terminali.');
}

[$script, $name, $email, $role] = array_pad($argv, 4, null);

if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($role, ['admin', 'perdorues'], true)) {
    exit("Përdorimi: php create-user.php \"Emri\" email admin|perdorues\n");
}

$pdo = require __DIR__ . '/../config/database.php';

$password = bin2hex(random_bytes(5));                         // fjalëkalim i rastësishëm 10 karaktere
$hash     = password_hash($password, PASSWORD_DEFAULT);       // asnjëherë nuk ruhet fjalëkalimi i hapur

$stmt = $pdo->prepare(
    'INSERT INTO perdoruesit (emri_plote, email, fjalekalimi_hash, roli) VALUES (:emri, :email, :hash, :roli)'
);
$stmt->execute(['emri' => $name, 'email' => $email, 'hash' => $hash, 'roli' => $role]);

echo "U krijua: $email ($role)\nFjalëkalimi (shfaqet vetëm tani): $password\n";
