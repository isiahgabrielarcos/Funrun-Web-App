<?php
header('Content-Type: application/json');
require 'db.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

// Grab inputs sent by the form (via FormData)
$firstname  = trim($_POST['firstname']  ?? '');
$middlename = trim($_POST['middlename'] ?? '');
$lastname   = trim($_POST['lastname']   ?? '');
$birthday   = trim($_POST['birthday']   ?? '');
$gender     = trim($_POST['gender']     ?? '');
$email      = trim($_POST['email']      ?? '');
$contact_no = trim($_POST['contact_no'] ?? '');

// Combine the name parts into a single full name (middle name is optional)
$fullname = trim(preg_replace('/\s+/', ' ', "$firstname $middlename $lastname"));

// Basic server-side validation
$errors = [];
if ($firstname === '')
    $errors[] = 'First name is required.';

if ($lastname === '')
    $errors[] = 'Last name is required.';

if ($birthday === '')   
    $errors[] = 'Birthday is required.';

if ($gender === '')     
    $errors[] = 'Gender is required.';

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email is required.';
}

if ($contact_no === '') $errors[] = 'Contact number is required.';

if ($errors) {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => implode(' ', $errors)]);
    exit;
}

// Insert as a transaction (atomic: commit on success, rollback on failure)
try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        'INSERT INTO participants (fullname, birthday, gender, email, contact_no)
         VALUES (:fullname, :birthday, :gender, :email, :contact_no)'
    );
    $stmt->execute([
        ':fullname'   => $fullname,
        ':birthday'   => $birthday,
        ':gender'     => $gender,
        ':email'      => $email,
        ':contact_no' => $contact_no,
    ]);

    $newId = $pdo->lastInsertId();
    $pdo->commit();

    echo json_encode([
        'status'  => 'success',
        'message' => 'Registration successful!',
        'id'      => $newId,
    ]);
} catch (PDOException $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Could not save registration.']);
}
