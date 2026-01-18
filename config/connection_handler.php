<?php
session_start();
include("db.php");

if (!isset($_SESSION['acc_id'])) {
    header("Location: ../config/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $conn_id = $_POST['conn_id'] ?? 0;

    if (!in_array($action, ['accept', 'decline']) || !is_numeric($conn_id)) {
        header("Location: ../alumni/connections.php?error=Invalid");
        exit;
    }

    $conn_id = (int) $conn_id;

    if ($action === 'accept') {
        $stmt = $conn->prepare("UPDATE connections SET status = 'accepted' WHERE id = ?");
    } else if ($action === 'decline') {
        $stmt = $conn->prepare("DELETE FROM connections WHERE id = ?");
    }

    if ($stmt) {
        $stmt->bind_param("i", $conn_id);
        if ($stmt->execute()) {
            header("Location: ../alumni/connections.php?success=" . $action);
        } else {
            header("Location: ../alumni/connections.php?error=Database");
        }
        $stmt->close();
    } else {
        header("Location: ../alumni/connections.php?error=StmtFail");
    }
} else {
    header("Location: ../alumni/connections.php?error=InvalidMethod");
}
