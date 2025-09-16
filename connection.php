<?php
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'mnipro';

$conn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
if (!$conn) {
    http_response_code(500);
    echo 'Database connection error: ' . htmlspecialchars(mysqli_connect_error());
    exit;
}
mysqli_set_charset($conn, 'utf8mb4');

function fail($msg, $code = 400) {
    http_response_code($code);
    echo $msg;
    exit;
}

$nom      = isset($_POST['nom'])      ? trim($_POST['nom'])      : '';
$prenom   = isset($_POST['prenom'])   ? trim($_POST['prenom'])   : '';
$bac_raw  = isset($_POST['bac'])      ? trim($_POST['bac'])      : '';
$code_bac = isset($_POST['code_bac']) ? trim($_POST['code_bac']) : '';
$email    = isset($_POST['email'])    ? trim($_POST['email'])    : '';
$region   = isset($_POST['region'])   ? trim($_POST['region'])   : '';

if ($nom === '' || $prenom === '' || $bac_raw === '' || $code_bac === '' || $email === '' || $region === '') {
    fail('Please fill in all required fields.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fail('Please provide a valid email address.');
}

if (!is_numeric($bac_raw)) {
    fail('BAC must be a number.');
}
$bac = (float) $bac_raw;
if ($bac < 0 || $bac > 20) {
    fail('BAC must be between 0 and 20.');
}

if (mb_strlen($nom) > 100 || mb_strlen($prenom) > 100 || mb_strlen($code_bac) > 50 || mb_strlen($email) > 150 || mb_strlen($region) > 100) {
    fail('One of the fields is too long.');
}

$checkSql = "SELECT id FROM students WHERE email = ? OR code_bac = ? LIMIT 1";
if ($stmt = mysqli_prepare($conn, $checkSql)) {
    mysqli_stmt_bind_param($stmt, "ss", $email, $code_bac);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $exists = mysqli_stmt_num_rows($stmt) > 0;
    mysqli_stmt_close($stmt);

    if ($exists) {
        fail('A registration with this email or BAC code already exists.', 409);
    }
} else {
    fail('Database error (prepare failed).');
}

$insertSql = "INSERT INTO students (nom, prenom, bac, code_bac, email, region, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())";
if ($stmt = mysqli_prepare($conn, $insertSql)) {
    mysqli_stmt_bind_param($stmt, "ssdsss", $nom, $prenom, $bac, $code_bac, $email, $region);

    if (mysqli_stmt_execute($stmt)) {
        http_response_code(200);
        echo 'Registration successful. Thank you!';
    } else {
        http_response_code(500);
        echo 'Database insert error: ' . htmlspecialchars(mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
} else {
    fail('Database error (prepare failed).');
}

mysqli_close($conn);
