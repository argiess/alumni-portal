<?php
session_start();
include("db.php");

header('Content-Type: application/json');

if (!isset($_SESSION['acc_id'])) {
    echo json_encode(["error" => "Not logged in"]);
    exit;
}

$sender_id = $_SESSION['acc_id'];
$data = json_decode(file_get_contents("php://input"), true);
$receiver_id = intval($data['receiver_id'] ?? 0);

// Prevent self-request
if ($sender_id === $receiver_id || $receiver_id === 0) {
    echo json_encode(["error" => "Invalid connection request."]);
    exit;
}

// Check if connection already exists (either direction)
$check = $conn->prepare("SELECT * FROM connections WHERE 
    (sender_id = ? AND receiver_id = ?) 
    OR (sender_id = ? AND receiver_id = ?)");
$check->bind_param("iiii", $sender_id, $receiver_id, $receiver_id, $sender_id);
$check->execute();
$result = $check->get_result();
$existing = $result->fetch_assoc();

if ($existing) {
    if ($existing['status'] === 'pending') {
        // If they already sent a request to me, auto-accept it
        if ($existing['sender_id'] === $receiver_id && $existing['receiver_id'] === $sender_id) {
            $accept = $conn->prepare("UPDATE connections SET status = 'accepted' WHERE id = ?");
            $accept->bind_param("i", $existing['id']);
            $accept->execute();
            echo json_encode(["message" => "Connection accepted!"]);
            exit;
        } else {
            echo json_encode(["message" => "Request already sent."]);
            exit;
        }
    } elseif ($existing['status'] === 'accepted') {
        echo json_encode(["message" => "You're already connected."]);
        exit;
    }
}

// Insert new request
$stmt = $conn->prepare("INSERT INTO connections (sender_id, receiver_id, status) VALUES (?, ?, 'pending')");
$stmt->bind_param("ii", $sender_id, $receiver_id);
$stmt->execute();

echo json_encode(["message" => "Connection request sent!"]);
?>
