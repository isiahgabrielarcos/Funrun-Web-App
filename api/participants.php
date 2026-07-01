<?php
header('Content-Type: application/json');
require 'db.php';

try {
    $stmt = $pdo->query(
        'SELECT id, fullname, birthday, gender, email, contact_no
         FROM participants
         ORDER BY id DESC'
    );
    $participants = $stmt->fetchAll();

    echo json_encode(['status' => 'success', 'data' => $participants]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Could not fetch participants.']);
}
