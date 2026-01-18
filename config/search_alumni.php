<?php
session_start();
include("db.php");

$acc_id = $_SESSION['acc_id'];
$query = $_GET['query'] ?? '';

$search_stmt = $conn->prepare("SELECT acc_id, first_name, last_name, job_title, company, year_grad, city FROM alumni_acc WHERE (first_name LIKE ? OR last_name LIKE ? OR job_title LIKE ?) AND acc_id != ?");
$like_query = "%{$query}%";
$search_stmt->bind_param("sssi", $like_query, $like_query, $like_query, $acc_id);
$search_stmt->execute();
$result = $search_stmt->get_result();

$alumni = [];
while ($row = $result->fetch_assoc()) {
    $row['connection_status'] = 'none';

    // Check connection status
    $check = $conn->prepare("SELECT status FROM connections 
        WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)");
    $check->bind_param("iiii", $acc_id, $row['acc_id'], $row['acc_id'], $acc_id);
    $check->execute();
    $conn_result = $check->get_result()->fetch_assoc();

    if ($conn_result) {
        $row['connection_status'] = $conn_result['status']; // pending or accepted
    }

    $alumni[] = $row;
}

echo json_encode($alumni);
?>
